<?php

namespace App\Http\Controllers;

use App\DTOs\Finance\StatementFilterDTO;
use App\Enums\Asset\AssetUnit;
use App\Enums\Portal\PortalPermission;
use App\Enums\Report\Maintenance\AssetMaintenanceReportStatus;
use App\Enums\User\UserRole;
use App\Models\FinanceReport;
use App\Models\Log\MaintenanceLog;
use App\Services\AccessControl\PermissionService;
use App\Services\Koperasi\KoperasiSummaryService;
use App\Services\Koperasi\PinjamanDendaService;
use App\Services\Asset\AssetService;
use App\Services\Finance\FinancialStatementService;
use App\Services\Report\MaintenanceNotificationService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    private const WIB_TIMEZONE = 'Asia/Jakarta';

    public function __construct(
        private AssetService $assetService,
        private FinancialStatementService $financialStatementService,
        private MaintenanceNotificationService $maintenanceNotificationService
    ) {}

    public function index(): View
    {
        return view('dashboard.index', $this->buildDashboardPayload());
    }

    public function chartData(): JsonResponse
    {
        return response()->json($this->buildDashboardPayload());
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDashboardPayload(): array
    {
        $currentUser = auth()->user();
        $permissionService = app(PermissionService::class);

        $showFinanceWidgets = $currentUser !== null
            && $permissionService->checkAccess(
                $currentUser,
                PortalPermission::FINANCE_REPORT_READ->value
            );

        $isSuperAdmin = $currentUser !== null
            && in_array($currentUser->role, [
                UserRole::IT_SUPPORT->value,
                UserRole::SYSTEM_MANAGEMENT->value,
            ], true);

        $financeSeries = null;
        $saldo = null;
        $saldoUpdatedAt = null;

        $assetStatisticsByUnit = $this->assetService->getAssetStatisticByUnit();

        // Unit bisnis Koperasi: tampil untuk role yang boleh melihat dashboard koperasi
        // (superadmin, Pembina, Admin Koperasi), datanya dihitung langsung dari database.
        $showKoperasiWidgets = $currentUser !== null
            && $permissionService->checkAccess($currentUser, PortalPermission::KOPERASI_DASHBOARD_READ->value)
            && KoperasiSummaryService::tersedia();
        $koperasiSummary = null;
        $koperasiChart = null;

        if ($showKoperasiWidgets) {
            PinjamanDendaService::sinkronHarianJikaPerlu();
            $koperasiSummary = KoperasiSummaryService::ringkasan();
            $koperasiChart = KoperasiSummaryService::arusDana(KoperasiSummaryService::periodeBulanan(6))
                + ['url' => route('koperasi.dashboard')];
        }

        if ($showFinanceWidgets) {
            $financeSeries = $this->buildFinanceSeries();
            $dashboardSummary = $this->financialStatementService->getDashboardSummary(
                StatementFilterDTO::fromArray([
                    'period_type' => 'ALL',
                    'per_page' => 10,
                ])
            );

            $saldo = round((float) data_get(
                $dashboardSummary,
                'journal_overview.total_posted_nominal',
                0
            ), 2);

            $latestPostedAt = data_get($dashboardSummary, 'journal_overview.latest_posted_at');
            $saldoUpdatedAt = $latestPostedAt
                ? Carbon::parse($latestPostedAt)
                    ->timezone(self::WIB_TIMEZONE)
                    ->format('d/m/Y H:i:s')
                : null;
        }

        return [
            'isSuperAdmin' => $isSuperAdmin,
            'showFinanceWidgets' => $showFinanceWidgets,
            'saldo' => $saldo,
            'saldoUpdatedAt' => $saldoUpdatedAt,
            'maintenanceNotificationRecipients' => $isSuperAdmin
                ? $this->maintenanceNotificationService->getRecipientPayload()
                : null,
            'incomeChart' => $showFinanceWidgets ? [
                'labels' => $financeSeries['labels'],
                'values' => $financeSeries['income'],
                'url' => route('finance.report.snapshots', ['period_type' => 'MONTHLY']),
            ] : null,
            'expenseChart' => $showFinanceWidgets ? [
                'labels' => $financeSeries['labels'],
                'expenseValues' => $financeSeries['expense'],
                'depreciationValues' => $financeSeries['depreciation'],
                'url' => route('finance.depreciation.index'),
            ] : null,
            'assetStatisticsByUnit' => $assetStatisticsByUnit,
            'assetChart' => $this->buildAssetUnitSeries($assetStatisticsByUnit),
            'maintenanceChart' => $this->buildMaintenanceSeries(),
            'showKoperasiWidgets' => $showKoperasiWidgets,
            'koperasiSummary' => $koperasiSummary,
            'koperasiChart' => $koperasiChart,
        ];
    }

    /**
     * Jumlah aset per unit; unit yang belum punya aset tetap tampil dengan nilai 0.
     *
     * @return array{labels:array<int,string>,values:array<int,int>}
     */
    private function buildAssetUnitSeries(\Illuminate\Support\Collection $statistics): array
    {
        $totals = [];
        foreach (AssetUnit::cases() as $unit) {
            $totals[$unit->value] = 0;
        }

        foreach ($statistics as $row) {
            $totals[(string) ($row->unit ?? __('app.dashboard.unassigned'))] = (int) $row->total_assets;
        }

        return ['labels' => array_map('strval', array_keys($totals)), 'values' => array_values($totals)];
    }

    /**
     * Jumlah laporan service aset 6 bulan terakhir: semua laporan dan yang sudah disetujui.
     *
     * @return array{labels:array<int,string>,total:array<int,int>,approved:array<int,int>}
     */
    private function buildMaintenanceSeries(): array
    {
        $series = ['labels' => [], 'total' => [], 'approved' => []];

        foreach (KoperasiSummaryService::periodeBulanan(6) as [$label, $start, $end]) {
            $query = MaintenanceLog::query()->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

            $series['labels'][] = $label;
            $series['total'][] = (clone $query)->count();
            $series['approved'][] = $query->where('status', AssetMaintenanceReportStatus::APPROVED->value)->count();
        }

        return $series;
    }

    /**
     * @return array{labels:array<int,string>,income:array<int,float>,expense:array<int,float>,depreciation:array<int,float>}
     */
    private function buildFinanceSeries(): array
    {
        $reports = FinanceReport::query()
            ->with('period:id,year,month,day,period_type,start_date')
            ->where('is_read_only', true)
            ->orderByDesc('generated_at')
            ->orderByDesc('version_no')
            ->get()
            ->filter(static function (FinanceReport $report): bool {
                return $report->period !== null;
            })
            ->unique('period_id')
            ->sortBy(static function (FinanceReport $report): string {
                $period = $report->period;
                if ($period?->start_date !== null) {
                    return $period->start_date->format('Y-m-d');
                }

                return sprintf(
                    '%04d-%02d-%02d',
                    (int) $period?->year,
                    (int) $period?->month,
                    (int) $period?->day
                );
            })
            ->values();

        if ($reports->isEmpty()) {
            return [
                'labels' => [],
                'income' => [],
                'expense' => [],
                'depreciation' => [],
            ];
        }

        return [
            'labels' => $reports->map(static function (FinanceReport $report): string {
                $period = $report->period;
                $periodType = strtoupper((string) $period?->period_type);

                if ($periodType === 'DAILY' && $period?->start_date !== null) {
                    return $period->start_date->format('d/m/Y');
                }

                if ($periodType === 'YEARLY') {
                    return (string) (int) ($period?->year ?? 0);
                }

                return sprintf(
                    '%02d/%04d',
                    (int) ($period?->month ?? 0),
                    (int) ($period?->year ?? 0)
                );
            })->all(),
            'income' => $reports->map(static function (FinanceReport $report): float {
                return round((float) data_get($report->summary, 'total_income', 0), 2);
            })->all(),
            'expense' => $reports->map(static function (FinanceReport $report): float {
                return round((float) data_get($report->summary, 'total_expense', 0), 2);
            })->all(),
            'depreciation' => $reports->map(static function (FinanceReport $report): float {
                return round((float) data_get($report->summary, 'total_depreciation', 0), 2);
            })->all(),
        ];
    }
}
