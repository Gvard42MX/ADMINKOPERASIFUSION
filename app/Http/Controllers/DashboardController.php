<?php

namespace App\Http\Controllers;

use App\DTOs\Finance\StatementFilterDTO;
use App\Enums\Portal\PortalPermission;
use App\Enums\User\UserRole;
use App\Models\FinanceReport;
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
            'showKoperasiWidgets' => $showKoperasiWidgets,
            'koperasiSummary' => $koperasiSummary,
            'koperasiChart' => $koperasiChart,
        ];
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
