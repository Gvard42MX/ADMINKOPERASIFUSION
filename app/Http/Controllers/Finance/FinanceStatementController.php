<?php

namespace App\Http\Controllers\Finance;

use App\DTOs\Finance\StatementFilterDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Finance\FinanceGeneralLedgerEntryStoreRequest;
use App\Http\Requests\Finance\FinanceGeneralLedgerEntryUpdateRequest;
use App\Http\Requests\Finance\FinanceGeneralLedgerImportRequest;
use App\Http\Requests\Finance\FinanceStatementAccountMappingRequest;
use App\Http\Requests\Finance\FinanceStatementFilterRequest;
use App\Http\Requests\Finance\FinanceStatementImportRequest;
use App\Http\Requests\Finance\FinanceStatementRowStoreRequest;
use App\Http\Requests\Finance\FinanceStatementRowUpdateRequest;
use App\Models\FinanceAccount;
use App\Models\FinanceAccountLog;
use App\Models\FinanceGeneralLedgerEntry;
use App\Models\FinanceStatementBatch;
use App\Models\FinanceStatementRow;
use App\Services\Finance\FinanceGeneralLedgerService;
use App\Services\Finance\FinanceImportedStatementService;
use App\Services\Finance\FinancialStatementDocumentService;
use App\Services\Finance\FinancialStatementSpreadsheetService;
use App\Services\Finance\FinancialStatementService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class FinanceStatementController extends Controller
{
    public function __construct(
        private FinancialStatementService $financialStatementService,
        private FinanceGeneralLedgerService $financeGeneralLedgerService,
        private FinanceImportedStatementService $financeImportedStatementService,
        private FinancialStatementDocumentService $financialStatementDocumentService,
        private FinancialStatementSpreadsheetService $financialStatementSpreadsheetService
    ) {}

    public function balanceSheet(FinanceStatementFilterRequest $request)
    {
        return $this->renderBalanceSheetPage($request, false);
    }

    public function profitLoss(FinanceStatementFilterRequest $request)
    {
        return $this->renderProfitLossPage($request, false);
    }

    public function auditComparison(FinanceStatementFilterRequest $request)
    {
        $dto = StatementFilterDTO::fromArray($request->validated());
        $categoryId = $dto->categoryId;
        
        $batches = $this->financeImportedStatementService->hasAuditStatusColumn()
            ? FinanceStatementBatch::query()
                ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
                ->whereIn('audit_status', ['PRE_AUDIT', 'AUDITED'])
                ->orderByDesc('imported_at')
                ->get()
            : FinanceStatementBatch::query()->whereRaw('1 = 0')->get();
            
        $preAuditFirst = $batches->where('audit_status', 'PRE_AUDIT')->first();
        $auditedFirst = $batches->where('audit_status', 'AUDITED')->first();
        $preAuditBatch = $preAuditFirst ? clone $preAuditFirst : null;
        $auditedBatch = $auditedFirst ? clone $auditedFirst : null;
        
        $preAuditData = [];
        $auditedData = [];
        $statementType = $request->query('statement_type', 'BALANCE_SHEET');

        if ($preAuditBatch) {
            if ($statementType === 'BALANCE_SHEET') {
                $preAuditData = $this->financeImportedStatementService->getImportedBalanceSheetReport($dto, $preAuditBatch->id);
            } else {
                $preAuditData = $this->financeImportedStatementService->getImportedProfitLossReport($dto, $preAuditBatch->id);
            }
        }
        
        if ($auditedBatch) {
            if ($statementType === 'BALANCE_SHEET') {
                $auditedData = $this->financeImportedStatementService->getImportedBalanceSheetReport($dto, $auditedBatch->id);
            } else {
                $auditedData = $this->financeImportedStatementService->getImportedProfitLossReport($dto, $auditedBatch->id);
            }
        }

        // financeCategoryOptions disediakan oleh View composer 'finance.*' di AppServiceProvider.
        return view('finance.audit-comparison', compact(
            'preAuditBatch',
            'auditedBatch',
            'preAuditData',
            'auditedData',
            'statementType',
            'dto'
        ));
    }

    public function manageBalanceSheet(FinanceStatementFilterRequest $request)
    {
        return $this->renderBalanceSheetPage($request, true);
    }

    public function manageProfitLoss(FinanceStatementFilterRequest $request)
    {
        return $this->renderProfitLossPage($request, true);
    }

    private function renderBalanceSheetPage(FinanceStatementFilterRequest $request, bool $isManageMode)
    {
        try {
            $filter = StatementFilterDTO::fromArray($request->validated());
            if ($request->query->has('category_id') && $filter->categoryId === null) {
                $filter->statementBatchId = null;
            }

            [$statementDataSource, $resolvedBatchId, $batchOptions] = $this->resolveStatementDataContext(
                $request,
                $filter,
                FinanceStatementBatch::TYPE_BALANCE_SHEET,
                $isManageMode
            );

            $filter->statementDataSource = $statementDataSource;
            $filter->statementBatchId = $resolvedBatchId;

            $report = $this->resolveBalanceSheetReportData($filter, $resolvedBatchId);

            $resolvedBatchId = $resolvedBatchId ?? data_get($report, 'batch.id');
            $filter->statementBatchId = $resolvedBatchId;
            $editRow = $statementDataSource === 'imported'
                ? $this->financeImportedStatementService->findRow((string) $request->query('edit_row', ''))
                : null;

            return view('finance.balance-sheet', [
                'report' => $report,
                'filters' => array_merge($this->buildFilterPayload($filter), [
                    'statement_data_source' => $statementDataSource,
                    'statement_batch_id' => $resolvedBatchId,
                ]),
                'periodLabel' => $this->buildPeriodLabel($filter),
                'filterQuery' => array_filter(array_merge($filter->toQueryArray(), [
                    'statement_data_source' => $statementDataSource,
                    'statement_batch_id' => $resolvedBatchId,
                ]), static fn ($value): bool => $value !== null && $value !== ''),
                'baseFilterQuery' => $this->buildBaseFilterQuery($filter),
                'statementDataSource' => $statementDataSource,
                'selectedBatchId' => $resolvedBatchId,
                'batchOptions' => $report['batches'] ?? $batchOptions->all(),
                'selectedBatch' => $report['batch'] ?? null,
                'importedRows' => $report['imported_rows'] ?? [],
                'editImportedRow' => $editRow !== null ? $this->serializeImportedStatementRow($editRow) : null,
                'isManageMode' => $isManageMode,
                'pageRouteName' => $isManageMode
                    ? 'finance.report.balance-sheet.manage'
                    : 'finance.report.balance-sheet',
                'mainStatementRouteName' => 'finance.report.balance-sheet',
                'manageStatementRouteName' => 'finance.report.balance-sheet.manage',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('finance.dashboard')
                ->with('error', 'Gagal memuat laporan lembar saldo.');
        }
    }

    private function renderProfitLossPage(FinanceStatementFilterRequest $request, bool $isManageMode)
    {
        try {
            $filter = StatementFilterDTO::fromArray($request->validated());
            if ($request->query->has('category_id') && $filter->categoryId === null) {
                $filter->statementBatchId = null;
            }

            [$statementDataSource, $resolvedBatchId, $batchOptions] = $this->resolveStatementDataContext(
                $request,
                $filter,
                FinanceStatementBatch::TYPE_PROFIT_LOSS,
                $isManageMode
            );

            $filter->statementDataSource = $statementDataSource;
            $filter->statementBatchId = $resolvedBatchId;

            $report = $this->resolveProfitLossReportData($filter, $resolvedBatchId);

            $resolvedBatchId = $resolvedBatchId ?? data_get($report, 'batch.id');
            $filter->statementBatchId = $resolvedBatchId;
            $editRow = $statementDataSource === 'imported'
                ? $this->financeImportedStatementService->findRow((string) $request->query('edit_row', ''))
                : null;

            return view('finance.profit-loss-statement', [
                'report' => $report,
                'filters' => array_merge($this->buildFilterPayload($filter), [
                    'statement_data_source' => $statementDataSource,
                    'statement_batch_id' => $resolvedBatchId,
                ]),
                'periodLabel' => $this->buildPeriodLabel($filter),
                'filterQuery' => array_filter(array_merge($filter->toQueryArray(), [
                    'statement_data_source' => $statementDataSource,
                    'statement_batch_id' => $resolvedBatchId,
                ]), static fn ($value): bool => $value !== null && $value !== ''),
                'baseFilterQuery' => $this->buildBaseFilterQuery($filter),
                'statementDataSource' => $statementDataSource,
                'selectedBatchId' => $resolvedBatchId,
                'batchOptions' => $report['batches'] ?? $batchOptions->all(),
                'selectedBatch' => $report['batch'] ?? null,
                'importedRows' => $report['imported_rows'] ?? [],
                'editImportedRow' => $editRow !== null ? $this->serializeImportedStatementRow($editRow) : null,
                'isManageMode' => $isManageMode,
                'pageRouteName' => $isManageMode
                    ? 'finance.report.profit-loss.manage'
                    : 'finance.report.profit-loss',
                'mainStatementRouteName' => 'finance.report.profit-loss',
                'manageStatementRouteName' => 'finance.report.profit-loss.manage',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('finance.dashboard')
                ->with('error', 'Gagal memuat laporan laba rugi.');
        }
    }

    public function generalLedger(FinanceStatementFilterRequest $request)
    {
        return $this->renderGeneralLedgerPage($request, false);
    }

    public function manageGeneralLedger(FinanceStatementFilterRequest $request)
    {
        return $this->renderGeneralLedgerPage($request, true);
    }

    private function renderGeneralLedgerPage(FinanceStatementFilterRequest $request, bool $isManageMode)
    {
        try {
            $filter = StatementFilterDTO::fromArray($request->validated());
            if ($request->query->has('category_id') && $filter->categoryId === null) {
                $filter->ledgerBatchId = null;
            }

            $batchOptions = $this->financeGeneralLedgerService->getBatchOptions();
            $hasImportedBatches = $batchOptions->isNotEmpty();
            $hasExplicitSource = $request->query->has('ledger_source') && $request->query('ledger_source') !== '';
            $defaultLedgerSource = $isManageMode
                ? 'imported'
                : ($hasImportedBatches ? 'combined' : 'system');
            $ledgerSource = $hasExplicitSource
                ? ($filter->ledgerSource ?? $defaultLedgerSource)
                : $defaultLedgerSource;

            if ($ledgerSource === 'combined' && !$hasImportedBatches) {
                $ledgerSource = 'system';
            }

            $filter->ledgerSource = $ledgerSource;
            if ($ledgerSource === 'imported' && !$this->hasExplicitGeneralLedgerPeriodInput($request)) {
                $this->applyAllPeriodToGeneralLedgerFilter($filter);
            }

            $report = $this->resolveGeneralLedgerReportData($filter, $filter->ledgerBatchId);
            $resolvedBatchId = $filter->ledgerBatchId ?? data_get($report, 'batch.id');
            $filter->ledgerBatchId = $resolvedBatchId;
            $accountOptions = $this->resolveGeneralLedgerAccountOptions($filter, $resolvedBatchId);
            $editEntry = $ledgerSource === 'imported'
                ? $this->financeGeneralLedgerService->findEntry((string) $request->query('edit_entry', ''))
                : null;
            $filters = array_merge($this->buildFilterPayload($filter), [
                'ledger_source' => $ledgerSource,
                'ledger_batch_id' => $resolvedBatchId,
            ]);
            $filterQuery = array_filter(array_merge($filter->toQueryArray(), [
                'ledger_source' => $ledgerSource,
                'ledger_batch_id' => $resolvedBatchId,
            ]), static fn ($value): bool => $value !== null && $value !== '');

            return view('finance.general-ledger', [
                'report' => $report,
                'filters' => $filters,
                'periodLabel' => $this->buildPeriodLabel($filter),
                'filterQuery' => $filterQuery,
                'baseFilterQuery' => $this->buildBaseFilterQuery($filter),
                'selectedAccountCode' => $filter->accountCode,
                'accountOptions' => $accountOptions,
                'ledgerSource' => $ledgerSource,
                'selectedBatchId' => $resolvedBatchId,
                'batchOptions' => $report['batches'] ?? $batchOptions->all(),
                'selectedBatch' => $report['batch'] ?? null,
                'editEntry' => $editEntry !== null ? $this->serializeImportedLedgerEntry($editEntry) : null,
                'isManageMode' => $isManageMode,
                'pageRouteName' => $isManageMode
                    ? 'finance.report.general-ledger.manage'
                    : 'finance.report.general-ledger',
                'mainLedgerRouteName' => 'finance.report.general-ledger',
                'manageLedgerRouteName' => 'finance.report.general-ledger.manage',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('finance.dashboard')
                ->with('error', 'Gagal memuat buku besar.');
        }
    }

    public function downloadBalanceSheet(FinanceStatementFilterRequest $request)
    {
        return $this->downloadStatementDocument($request, 'balance_sheet');
    }

    public function downloadBalanceSheetTemplate()
    {
        $templatePath = resource_path('finance-templates/balance-sheet/Lembar Saldo 2025.xlsx');

        if (!is_file($templatePath)) {
            return redirect()
                ->route('finance.report.balance-sheet.manage')
                ->with('error', __('app.finance.balance_sheet_template_missing'));
        }

        return response()->download($templatePath, 'template-import-lembar-saldo-ypik.xlsx');
    }

    public function downloadProfitLoss(FinanceStatementFilterRequest $request)
    {
        return $this->downloadStatementDocument($request, 'profit_loss');
    }

    public function downloadProfitLossTemplate()
    {
        $templatePath = resource_path('finance-templates/profit-loss/Laba Rugi 2025.xlsx');

        if (!is_file($templatePath)) {
            return redirect()
                ->route('finance.report.profit-loss.manage')
                ->with('error', __('app.finance.profit_loss_template_missing'));
        }

        return response()->download($templatePath, 'template-import-laba-rugi-ypik.xlsx');
    }

    public function downloadGeneralLedger(FinanceStatementFilterRequest $request)
    {
        return $this->downloadStatementDocument($request, 'general_ledger');
    }

    public function downloadGeneralLedgerTemplate()
    {
        $templatePath = resource_path('finance-templates/general-ledger/Rincian Buku Besar 2025.xlsx');

        if (!is_file($templatePath)) {
            return redirect()
                ->route('finance.report.general-ledger.manage')
                ->with('error', __('app.finance.general_ledger_template_missing'));
        }

        return response()->download($templatePath, 'template-import-buku-besar-ypik.xlsx');
    }

    public function importBalanceSheetExcel(FinanceStatementImportRequest $request)
    {
        return $this->importStatementExcel($request, FinanceStatementBatch::TYPE_BALANCE_SHEET);
    }

    public function importProfitLossExcel(FinanceStatementImportRequest $request)
    {
        return $this->importStatementExcel($request, FinanceStatementBatch::TYPE_PROFIT_LOSS);
    }

    public function journalItems(FinanceStatementFilterRequest $request)
    {
        try {
            $filter = StatementFilterDTO::fromArray($request->validated());

            return view('finance.journal-items', [
                'report' => $this->financialStatementService->getJournalItemsReport($filter),
                'filters' => $this->buildFilterPayload($filter),
                'periodLabel' => $this->buildPeriodLabel($filter),
                'filterQuery' => $filter->toQueryArray(),
                'baseFilterQuery' => $this->buildBaseFilterQuery($filter),
                'selectedAccountCode' => $filter->accountCode,
                'statementSource' => $filter->statementSource,
                'statementSourceLabel' => $this->resolveStatementSourceLabel($filter->statementSource),
                'statementBackUrl' => route(
                    $this->resolveStatementSourceRoute($filter->statementSource),
                    $this->buildBaseFilterQuery($filter)
                ),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('finance.dashboard')
                ->with('error', 'Gagal memuat item jurnal laporan finance.');
        }
    }

    public function downloadJournalItems(FinanceStatementFilterRequest $request)
    {
        return $this->downloadStatementDocument($request, 'journal_items');
    }

    public function importGeneralLedgerExcel(FinanceGeneralLedgerImportRequest $request)
    {
        $uploadedFile = $request->file('file');
        if ($uploadedFile === null) {
            return redirect()
                ->route('finance.report.general-ledger.manage', ['ledger_source' => 'imported'])
                ->with('error', 'File import buku besar tidak ditemukan.');
        }

        try {
            $summary = $this->financeGeneralLedgerService->importFromExcel(
                $uploadedFile->getPathname(),
                $uploadedFile->getClientOriginalName(),
                $request->validated()['category_id'],
                $request->validated()['batch_name'] ?? null,
                $request->validated()['notes'] ?? null,
                auth()->id() ? (string) auth()->id() : null
            );

            return redirect()
                ->route('finance.report.general-ledger.manage', [
                    'ledger_source' => 'imported',
                    'ledger_batch_id' => (string) $summary['batch']->id,
                    'category_id' => $request->validated()['category_id'],
                    'period_type' => 'ALL',
                ])
                ->with(
                    'success',
                    'Import buku besar selesai. '
                    . $summary['inserted'] . ' baris dan '
                    . $summary['account_count'] . ' akun berhasil dibaca.'
                );
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Import Excel buku besar gagal: ' . $exception->getMessage());
        }
    }

    public function storeGeneralLedgerEntry(FinanceGeneralLedgerEntryStoreRequest $request)
    {
        try {
            $entry = $this->financeGeneralLedgerService->createEntry(
                $request->validated(),
                auth()->id() ? (string) auth()->id() : null
            );

            return redirect()
                ->route('finance.report.general-ledger.manage', array_merge($this->extractGeneralLedgerRedirectQuery($request), [
                    'ledger_source' => 'imported',
                    'ledger_batch_id' => (string) $entry->batch_id,
                ]))
                ->with('success', 'Baris buku besar berhasil ditambahkan.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan baris buku besar.');
        }
    }

    public function updateGeneralLedgerEntry(
        FinanceGeneralLedgerEntryUpdateRequest $request,
        FinanceGeneralLedgerEntry $entry
    ) {
        try {
            $updatedEntry = $this->financeGeneralLedgerService->updateEntry(
                $entry,
                $request->validated(),
                auth()->id() ? (string) auth()->id() : null
            );

            return redirect()
                ->route('finance.report.general-ledger.manage', array_merge($this->extractGeneralLedgerRedirectQuery($request), [
                    'ledger_source' => 'imported',
                    'ledger_batch_id' => (string) $updatedEntry->batch_id,
                ]))
                ->with('success', 'Baris buku besar berhasil diperbarui.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui baris buku besar.');
        }
    }

    public function bulkUpdateGeneralLedgerEntriesCategory(Request $request)
    {
        $validated = $this->validateBulkCategoryUpdate($request, 'entry_ids');

        try {
            $updatedCount = $this->financeGeneralLedgerService->bulkUpdateCategory(
                $validated['entry_ids'],
                $validated['category_id'],
                auth()->id() ? (string) auth()->id() : null
            );

            return back()->with(
                $updatedCount > 0 ? 'success' : 'error',
                $updatedCount > 0
                    ? __('app.finance.bulk_category_update_success', ['count' => number_format($updatedCount, 0, ',', '.')])
                    : __('app.finance.bulk_category_update_empty')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', __('app.finance.bulk_category_update_failed'));
        }
    }

    public function destroyGeneralLedgerEntry(FinanceStatementFilterRequest $request, FinanceGeneralLedgerEntry $entry)
    {
        try {
            $batchId = (string) $entry->batch_id;
            $filter = StatementFilterDTO::fromArray($request->validated());
            $this->financeGeneralLedgerService->deleteEntry($entry);

            return redirect()
                ->route('finance.report.general-ledger.manage', array_merge(
                    $filter->toQueryArray(),
                    [
                        'ledger_source' => 'imported',
                        'ledger_batch_id' => $batchId,
                    ]
                ))
                ->with('success', 'Baris buku besar berhasil dihapus.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus baris buku besar.');
        }
    }

    public function destroyAllGeneralLedgerEntries()
    {
        try {
            \App\Models\FinanceGeneralLedgerBatch::query()->delete();
            return back()->with('success', 'Semua data Buku Besar berhasil dihapus.');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to delete all general ledger entries: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus semua data Buku Besar.');
        }
    }

    public function storeBalanceSheetRow(FinanceStatementRowStoreRequest $request)
    {
        return $this->storeStatementRow($request, FinanceStatementBatch::TYPE_BALANCE_SHEET);
    }

    public function updateBalanceSheetRow(FinanceStatementRowUpdateRequest $request, FinanceStatementRow $row)
    {
        return $this->updateStatementRow($request, $row, FinanceStatementBatch::TYPE_BALANCE_SHEET);
    }

    public function bulkUpdateBalanceSheetRowsCategory(Request $request)
    {
        return $this->bulkUpdateStatementRowsCategory($request, FinanceStatementBatch::TYPE_BALANCE_SHEET);
    }

    public function destroyBalanceSheetRow(FinanceStatementFilterRequest $request, FinanceStatementRow $row)
    {
        return $this->destroyStatementRow($request, $row, FinanceStatementBatch::TYPE_BALANCE_SHEET);
    }

    public function destroyAllBalanceSheetRows()
    {
        try {
            FinanceStatementBatch::where('statement_type', FinanceStatementBatch::TYPE_BALANCE_SHEET)->delete();
            return back()->with('success', 'Semua data Lembar Saldo berhasil dihapus.');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to delete all balance sheet rows: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus semua data Lembar Saldo.');
        }
    }

    public function storeProfitLossRow(FinanceStatementRowStoreRequest $request)
    {
        return $this->storeStatementRow($request, FinanceStatementBatch::TYPE_PROFIT_LOSS);
    }

    public function updateProfitLossRow(FinanceStatementRowUpdateRequest $request, FinanceStatementRow $row)
    {
        return $this->updateStatementRow($request, $row, FinanceStatementBatch::TYPE_PROFIT_LOSS);
    }

    public function bulkUpdateProfitLossRowsCategory(Request $request)
    {
        return $this->bulkUpdateStatementRowsCategory($request, FinanceStatementBatch::TYPE_PROFIT_LOSS);
    }

    public function destroyProfitLossRow(FinanceStatementFilterRequest $request, FinanceStatementRow $row)
    {
        return $this->destroyStatementRow($request, $row, FinanceStatementBatch::TYPE_PROFIT_LOSS);
    }

    public function destroyAllProfitLossRows()
    {
        try {
            FinanceStatementBatch::where('statement_type', FinanceStatementBatch::TYPE_PROFIT_LOSS)->delete();
            return back()->with('success', 'Semua data Laba Rugi berhasil dihapus.');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to delete all profit loss rows: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus semua data Laba Rugi.');
        }
    }

    public function saveAccountMapping(FinanceStatementAccountMappingRequest $request)
    {
        try {
            $validated = $request->validated();
            $actorId = auth()->id() ? (string) auth()->id() : null;
            $type = (string) $validated['statement_type'];
            $classNo = FinanceAccount::classForType($type);

            $account = FinanceAccount::query()
                ->where('code', (string) $validated['account_code'])
                ->first();

            $beforeData = $account?->exists ? $this->serializeAccount($account) : null;

            if ($account === null) {
                $account = FinanceAccount::query()->create([
                    'code' => (string) $validated['account_code'],
                    'name' => (string) ($validated['account_name'] !== '' ? $validated['account_name'] : $validated['account_code']),
                    'type' => $type,
                    'class_no' => $classNo,
                    'is_active' => true,
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]);

                $this->writeAccountLog(
                    account: $account,
                    action: FinanceAccountLog::ACTION_CREATED,
                    actorId: $actorId,
                    beforeData: null,
                    afterData: $this->serializeAccount($account)
                );
            } else {
                $account->update([
                    'name' => (string) ($validated['account_name'] !== '' ? $validated['account_name'] : $account->name),
                    'type' => $type,
                    'class_no' => $classNo,
                    'is_active' => true,
                    'updated_by' => $actorId,
                ]);

                $account->refresh();

                $this->writeAccountLog(
                    account: $account,
                    action: FinanceAccountLog::ACTION_UPDATED,
                    actorId: $actorId,
                    beforeData: $beforeData,
                    afterData: $this->serializeAccount($account)
                );
            }

            $targetLabel = FinanceAccount::TYPE_LABELS[$type] ?? $type;

            return redirect()
                ->back()
                ->with('success', 'Akun ' . $account->code . ' berhasil dipetakan ke kategori ' . $targetLabel . '.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan pemetaan akun laporan.');
        }
    }

    private function importStatementExcel(FinanceStatementImportRequest $request, string $statementType)
    {
        $uploadedFile = $request->file('file');
        $routeName = $statementType === FinanceStatementBatch::TYPE_BALANCE_SHEET
            ? 'finance.report.balance-sheet.manage'
            : 'finance.report.profit-loss.manage';

        if ($uploadedFile === null) {
            return redirect()
                ->route($routeName, ['statement_data_source' => 'imported'])
                ->with('error', 'File import laporan tidak ditemukan.');
        }

        try {
            $summary = $this->financeImportedStatementService->importFromExcel(
                $statementType,
                $uploadedFile->getPathname(),
                $uploadedFile->getClientOriginalName(),
                $request->validated()['category_id'],
                $request->validated()['batch_name'] ?? null,
                $request->validated()['notes'] ?? null,
                auth()->id() ? (string) auth()->id() : null,
                $request->validated()['audit_status'] ?? null
            );

            return redirect()
                ->route($routeName, [
                    'statement_data_source' => 'imported',
                    'statement_batch_id' => (string) $summary['batch']->id,
                    'category_id' => $request->validated()['category_id'],
                    'period_type' => 'ALL',
                ])
                ->with('success', 'Import laporan selesai. ' . $summary['row_count'] . ' baris berhasil dibaca.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Import Excel laporan gagal: ' . $exception->getMessage());
        }
    }

    private function bulkUpdateStatementRowsCategory(Request $request, string $statementType)
    {
        $validated = $this->validateBulkCategoryUpdate($request, 'row_ids');

        try {
            $updatedCount = $this->financeImportedStatementService->bulkUpdateCategory(
                $statementType,
                $validated['row_ids'],
                $validated['category_id'],
                auth()->id() ? (string) auth()->id() : null
            );

            return back()->with(
                $updatedCount > 0 ? 'success' : 'error',
                $updatedCount > 0
                    ? __('app.finance.bulk_category_update_success', ['count' => number_format($updatedCount, 0, ',', '.')])
                    : __('app.finance.bulk_category_update_empty')
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', __('app.finance.bulk_category_update_failed'));
        }
    }

    private function validateBulkCategoryUpdate(Request $request, string $idField): array
    {
        return $request->validate([
            'category_id' => [
                'required',
                'uuid',
                Rule::exists('finance_categories', 'id')->where('status', 'active'),
            ],
            $idField => ['required', 'array', 'min:1'],
            $idField . '.*' => ['required', 'uuid', 'distinct'],
        ]);
    }

    private function storeStatementRow(FinanceStatementRowStoreRequest $request, string $statementType)
    {
        try {
            $row = $this->financeImportedStatementService->createRow(
                $statementType,
                $request->validated(),
                auth()->id() ? (string) auth()->id() : null
            );

            return redirect()
                ->route($this->statementManageRoute($statementType), array_merge(
                    $this->extractStatementRedirectQuery($request),
                    [
                        'statement_data_source' => 'imported',
                        'statement_batch_id' => (string) $row->batch_id,
                    ]
                ))
                ->with('success', 'Baris laporan berhasil ditambahkan.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan baris laporan.');
        }
    }

    private function updateStatementRow(
        FinanceStatementRowUpdateRequest $request,
        FinanceStatementRow $row,
        string $statementType
    ) {
        try {
            if ((string) $row->batch?->statement_type !== $statementType) {
                throw new \RuntimeException('Baris laporan tidak cocok dengan jenis laporan.');
            }

            $updatedRow = $this->financeImportedStatementService->updateRow(
                $row,
                $statementType,
                $request->validated(),
                auth()->id() ? (string) auth()->id() : null
            );

            return redirect()
                ->route($this->statementManageRoute($statementType), array_merge(
                    $this->extractStatementRedirectQuery($request),
                    [
                        'statement_data_source' => 'imported',
                        'statement_batch_id' => (string) $updatedRow->batch_id,
                    ]
                ))
                ->with('success', 'Baris laporan berhasil diperbarui.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui baris laporan.');
        }
    }

    private function destroyStatementRow(
        FinanceStatementFilterRequest $request,
        FinanceStatementRow $row,
        string $statementType
    ) {
        try {
            if ((string) $row->batch?->statement_type !== $statementType) {
                throw new \RuntimeException('Baris laporan tidak cocok dengan jenis laporan.');
            }

            $batchId = (string) $row->batch_id;
            $filter = StatementFilterDTO::fromArray($request->validated());
            $returnMode = $request->input('return_to') === 'main' ? 'main' : 'manage';
            $statementDataSource = $returnMode === 'main'
                ? ((string) ($filter->statementDataSource ?: 'imported'))
                : 'imported';
            $this->financeImportedStatementService->deleteRow($row);

            return redirect()
                ->route($this->statementPageRoute($statementType, $returnMode === 'manage'), array_merge(
                    $filter->toQueryArray(),
                    [
                        'statement_data_source' => $statementDataSource,
                        'statement_batch_id' => $batchId,
                    ]
                ))
                ->with('success', 'Baris laporan berhasil dihapus.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus baris laporan.');
        }
    }

    /**
     * @return array<string, int|string|null>
     */
    private function buildFilterPayload(StatementFilterDTO $filter): array
    {
        return [
            'period_type' => $filter->periodType ?? 'ALL',
            'start_date' => $filter->startDate,
            'end_date' => $filter->endDate,
            'start_month' => $filter->startMonth,
            'end_month' => $filter->endMonth,
            'start_year' => $filter->startYear,
            'end_year' => $filter->endYear,
            'report_date' => $filter->reportDate,
            'month' => $filter->month,
            'year' => $filter->year,
            'account_code' => $filter->accountCode,
            'search' => $filter->search,
            'statement_source' => $filter->statementSource,
            'statement_data_source' => $filter->statementDataSource,
            'statement_batch_id' => $filter->statementBatchId,
            'ledger_source' => $filter->ledgerSource,
            'ledger_batch_id' => $filter->ledgerBatchId,
            'category_id' => $filter->categoryId,
            'per_page' => $filter->perPage,
        ];
    }

    /**
     * @return array<string, int|string>
     */
    private function buildBaseFilterQuery(StatementFilterDTO $filter): array
    {
        return array_filter([
            'period_type' => $filter->periodType ?? 'ALL',
            'start_date' => $filter->startDate,
            'end_date' => $filter->endDate,
            'start_month' => $filter->startMonth,
            'end_month' => $filter->endMonth,
            'start_year' => $filter->startYear,
            'end_year' => $filter->endYear,
            'report_date' => $filter->reportDate,
            'month' => $filter->month,
            'year' => $filter->year,
            'category_id' => $filter->categoryId,
            'per_page' => $filter->perPage,
        ], static fn ($value): bool => $value !== null && $value !== '');
    }

    private function buildPeriodLabel(StatementFilterDTO $filter): string
    {
        $periodType = $filter->periodType ?? 'ALL';

        if ($periodType === 'DAILY' && !empty($filter->startDate)) {
            $startDate = Carbon::parse($filter->startDate);
            $endDate = !empty($filter->endDate)
                ? Carbon::parse($filter->endDate)
                : $startDate->copy();

            if ($startDate->equalTo($endDate)) {
                return $startDate->translatedFormat('d F Y');
            }

            return $startDate->translatedFormat('d F Y') . __('app.finance.date_range_separator') . $endDate->translatedFormat('d F Y');
        }

        if (
            $periodType === 'MONTHLY'
            && $filter->startYear !== null
            && $filter->startMonth !== null
        ) {
            $startMonth = Carbon::create($filter->startYear, $filter->startMonth, 1);
            $endMonth = Carbon::create(
                $filter->endYear ?? $filter->startYear,
                $filter->endMonth ?? $filter->startMonth,
                1
            );

            if ($startMonth->equalTo($endMonth)) {
                return $startMonth->translatedFormat('F Y');
            }

            return $startMonth->translatedFormat('F Y') . __('app.finance.date_range_separator') . $endMonth->translatedFormat('F Y');
        }

        if ($periodType === 'YEARLY' && $filter->startYear !== null) {
            if (($filter->endYear ?? $filter->startYear) === $filter->startYear) {
                return (string) $filter->startYear;
            }

            return $filter->startYear . __('app.finance.date_range_separator') . ($filter->endYear ?? $filter->startYear);
        }

        return __('app.finance.all_periods');
    }

    private function downloadStatementDocument(FinanceStatementFilterRequest $request, string $statementType)
    {
        try {
            $validated = $request->validated();
            $filter = StatementFilterDTO::fromArray($validated);
            $format = strtolower((string) $request->query('format', 'pdf'));
            if ($format === 'xlsx') {
                $format = 'excel';
            }

            if (!in_array($format, ['pdf', 'excel'], true)) {
                return redirect()
                    ->back()
                    ->with('error', 'Format dokumen laporan tidak dikenali.');
            }

            if ($statementType === 'journal_items') {
                $exportScope = strtolower((string) ($validated['export_scope'] ?? 'filter'));

                if ($exportScope === 'all') {
                    $filter = new StatementFilterDTO(
                        periodType: null,
                        statementSource: $filter->statementSource,
                        statementDataSource: $filter->statementDataSource,
                        ledgerSource: $filter->ledgerSource,
                        page: 1,
                        perPage: 5000
                    );
                } elseif ($exportScope === 'to_date') {
                    $toDate = Carbon::parse((string) ($validated['to_date'] ?? now()->toDateString()))->toDateString();
                    $filter = new StatementFilterDTO(
                        periodType: null,
                        endDate: $toDate,
                        statementSource: $filter->statementSource,
                        statementDataSource: $filter->statementDataSource,
                        ledgerSource: $filter->ledgerSource,
                        categoryId: $filter->categoryId,
                        page: 1,
                        perPage: 5000
                    );
                }
            }

            $exportFilter = new StatementFilterDTO(
                periodType: $filter->periodType,
                reportDate: $filter->reportDate,
                year: $filter->year,
                month: $filter->month,
                startDate: $filter->startDate,
                endDate: $filter->endDate,
                startMonth: $filter->startMonth,
                endMonth: $filter->endMonth,
                startYear: $filter->startYear,
                endYear: $filter->endYear,
                accountCode: $filter->accountCode,
                search: $filter->search,
                statementSource: $filter->statementSource,
                statementDataSource: $filter->statementDataSource,
                statementBatchId: $filter->statementBatchId,
                ledgerSource: $filter->ledgerSource,
                ledgerBatchId: $filter->ledgerBatchId,
                categoryId: $filter->categoryId,
                selectedIds: $filter->selectedIds,
                page: 1,
                perPage: 5000
            );

            $exported = match ($statementType) {
                'balance_sheet' => $format === 'excel'
                    ? $this->financialStatementSpreadsheetService->exportBalanceSheet(
                        $this->resolveBalanceSheetReportData($exportFilter, $filter->statementBatchId),
                        $exportFilter
                    )
                    : $this->financialStatementDocumentService->exportBalanceSheet(
                        $this->resolveBalanceSheetReportData($exportFilter, $filter->statementBatchId),
                        $exportFilter
                    ),
                'profit_loss' => $format === 'excel'
                    ? $this->financialStatementSpreadsheetService->exportProfitLoss(
                        $this->resolveProfitLossReportData($exportFilter, $filter->statementBatchId),
                        $exportFilter
                    )
                    : $this->financialStatementDocumentService->exportProfitLoss(
                        $this->resolveProfitLossReportData($exportFilter, $filter->statementBatchId),
                        $exportFilter
                    ),
                'general_ledger' => $format === 'excel'
                    ? $this->financialStatementSpreadsheetService->exportGeneralLedger(
                        $this->resolveGeneralLedgerReportData($exportFilter, $filter->ledgerBatchId, false),
                        $exportFilter
                    )
                    : $this->financialStatementDocumentService->exportGeneralLedger(
                        $this->resolveGeneralLedgerReportData($exportFilter, $filter->ledgerBatchId, false),
                        $exportFilter
                    ),
                'journal_items' => $format === 'excel'
                    ? $this->financialStatementSpreadsheetService->exportJournalItems(
                        $this->financialStatementService->getJournalItemsReport($exportFilter, false),
                        $exportFilter
                    )
                    : $this->financialStatementDocumentService->exportJournalItems(
                        $this->financialStatementService->getJournalItemsReport($exportFilter, false),
                        $exportFilter
                    ),
                default => null,
            };

            if ($exported === null) {
                return redirect()
                    ->route('finance.dashboard')
                    ->with('error', 'Format dokumen laporan tidak dikenali.');
            }

            return response($exported['content'], 200, [
                'Content-Type' => $exported['mime'],
                'Content-Disposition' => 'attachment; filename="' . $exported['filename'] . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->back()
                ->with('error', 'Gagal mengunduh dokumen laporan finance.');
        }
    }

    /**
     * @return array{0:string,1:?string,2:\Illuminate\Support\Collection<int, array<string, mixed>>}
     */
    private function resolveStatementDataContext(
        FinanceStatementFilterRequest $request,
        StatementFilterDTO $filter,
        string $statementType,
        bool $isManageMode
    ): array {
        $batchOptions = $this->financeImportedStatementService->getBatchOptions($statementType);
        $hasImportedBatches = $batchOptions->isNotEmpty();
        $hasExplicitSource = $request->query->has('statement_data_source')
            && $request->query('statement_data_source') !== '';
        $defaultSource = $isManageMode
            ? 'imported'
            : ($hasImportedBatches ? 'combined' : 'system');
        $statementDataSource = $hasExplicitSource
            ? ($filter->statementDataSource ?? $defaultSource)
            : $defaultSource;

        if ($statementDataSource === 'combined' && !$hasImportedBatches) {
            $statementDataSource = 'system';
        }

        $resolvedBatchId = $filter->statementBatchId;

        if ($statementDataSource === 'imported' && !$this->hasExplicitStatementPeriodInput($request)) {
            $this->applyAllPeriodToStatementFilter($filter);
        }

        return [$statementDataSource, $resolvedBatchId, $batchOptions];
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveBalanceSheetReportData(StatementFilterDTO $filter, ?string $batchId): array
    {
        $statementDataSource = $filter->statementDataSource ?? 'system';

        if ($statementDataSource === 'imported') {
            return $this->financeImportedStatementService->getImportedBalanceSheetReport($filter, $batchId);
        }

        $systemReport = $this->financialStatementService->getBalanceSheetReport($filter);

        if ($statementDataSource === 'combined') {
            return $this->mergeBalanceSheetReports(
                $systemReport,
                $this->financeImportedStatementService->getImportedBalanceSheetReport($filter, $batchId),
                $batchId
            );
        }

        return $systemReport;
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveProfitLossReportData(StatementFilterDTO $filter, ?string $batchId): array
    {
        $statementDataSource = $filter->statementDataSource ?? 'system';

        if ($statementDataSource === 'imported') {
            return $this->financeImportedStatementService->getImportedProfitLossReport($filter, $batchId);
        }

        $systemReport = $this->financialStatementService->getProfitLossReport($filter);

        if ($statementDataSource === 'combined') {
            return $this->mergeProfitLossReports(
                $systemReport,
                $this->financeImportedStatementService->getImportedProfitLossReport($filter, $batchId),
                $batchId
            );
        }

        return $systemReport;
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveGeneralLedgerReportData(
        StatementFilterDTO $filter,
        ?string $batchId,
        bool $paginate = true
    ): array {
        $ledgerSource = $filter->ledgerSource ?? 'system';

        if ($ledgerSource === 'imported') {
            return $this->financeGeneralLedgerService->getImportedGeneralLedgerReport($filter, $batchId, $paginate);
        }

        $systemReport = $this->financialStatementService->getGeneralLedgerReport(
            $filter,
            $ledgerSource === 'combined' ? false : $paginate
        );

        if ($ledgerSource === 'combined') {
            return $this->mergeGeneralLedgerReports(
                $systemReport,
                $this->financeGeneralLedgerService->getImportedGeneralLedgerReport($filter, $batchId, false),
                $filter,
                $paginate
            );
        }

        return $systemReport;
    }

    /**
     * @return array<int, array{account_code:string,account_name:string,finance_type:string}>
     */
    private function resolveGeneralLedgerAccountOptions(StatementFilterDTO $filter, ?string $batchId): array
    {
        $ledgerSource = $filter->ledgerSource ?? 'system';

        if ($ledgerSource === 'imported') {
            return $this->financeGeneralLedgerService->getImportedAccountOptions($filter, $batchId);
        }

        $systemOptions = $this->financialStatementService->getGeneralLedgerAccountOptions($filter);
        if ($ledgerSource !== 'combined') {
            return $systemOptions;
        }

        $importedOptions = $this->financeGeneralLedgerService->getImportedAccountOptions($filter, $batchId);
        $merged = [];

        foreach (array_merge($systemOptions, $importedOptions) as $option) {
            $accountCode = strtoupper(trim((string) ($option['account_code'] ?? '')));
            if ($accountCode === '') {
                continue;
            }

            if (!isset($merged[$accountCode])) {
                $merged[$accountCode] = [
                    'account_code' => $accountCode,
                    'account_name' => (string) ($option['account_name'] ?? '-'),
                    'finance_type' => (string) ($option['finance_type'] ?? ''),
                ];

                continue;
            }

            if (($merged[$accountCode]['account_name'] ?? '-') === '-' && !empty($option['account_name'])) {
                $merged[$accountCode]['account_name'] = (string) $option['account_name'];
            }
        }

        ksort($merged, SORT_NATURAL);

        return array_values($merged);
    }

    /**
     * @param array<string, mixed> $systemReport
     * @param array<string, mixed> $importedReport
     * @return array<string, mixed>
     */
    private function mergeBalanceSheetReports(array $systemReport, array $importedReport, ?string $selectedBatchId): array
    {
        $resolvedBatchId = $selectedBatchId ?? data_get($importedReport, 'batch.id');
        $sectionOrder = ['liabilitas', 'piutang', 'kas', 'aset'];
        $sections = [];

        foreach ($sectionOrder as $sectionKey) {
            $sections[$sectionKey] = [
                'key' => $sectionKey,
                'label' => $this->resolveMergedSectionLabel(
                    $systemReport['sections'] ?? [],
                    $importedReport['sections'] ?? [],
                    $sectionKey
                ),
                'rows' => [],
                'total' => 0.0,
            ];
        }

        foreach ($sectionOrder as $sectionKey) {
            $systemSection = collect($systemReport['sections'] ?? [])->firstWhere('key', $sectionKey) ?? [];
            $importedSection = collect($importedReport['sections'] ?? [])->firstWhere('key', $sectionKey) ?? [];
            $sections[$sectionKey]['rows'] = $this->mergeStatementRows(
                $systemSection['rows'] ?? [],
                $importedSection['rows'] ?? [],
                'balance',
                $resolvedBatchId
            );
            $sections[$sectionKey]['total'] = round(
                collect($sections[$sectionKey]['rows'])->sum(
                    static fn (array $row): float => (float) ($row['balance'] ?? 0)
                ),
                2
            );
        }

        $uncategorizedRows = array_merge(
            $this->decorateUncategorizedRows($systemReport['uncategorized_rows'] ?? [], true, null),
            $this->decorateUncategorizedRows($importedReport['uncategorized_rows'] ?? [], false, $resolvedBatchId)
        );
        $uncategorizedRows = $this->sortMergedStatementRows($uncategorizedRows);

        $kasTotal = (float) ($sections['kas']['total'] ?? 0);
        $piutangTotal = (float) ($sections['piutang']['total'] ?? 0);
        $asetTotal = (float) ($sections['aset']['total'] ?? 0);
        $liabilitasTotal = (float) ($sections['liabilitas']['total'] ?? 0);

        return [
            'sections' => array_values($sections),
            'summary' => [
                'kas_total' => $kasTotal,
                'piutang_total' => $piutangTotal,
                'aset_total' => $asetTotal,
                'liabilitas_total' => $liabilitasTotal,
                'asset_side_total' => round($kasTotal + $piutangTotal + $asetTotal, 2),
                'account_count' => collect($sections)->sum(
                    static fn (array $section): int => count($section['rows'] ?? [])
                ),
            ],
            'uncategorized_count' => count($uncategorizedRows),
            'uncategorized_rows' => $uncategorizedRows,
            'uncategorized_summary' => [
                'profit_loss_count' => (int) data_get($systemReport, 'uncategorized_summary.profit_loss_count', 0)
                    + (int) data_get($importedReport, 'uncategorized_summary.profit_loss_count', 0),
                'other_count' => (int) data_get($systemReport, 'uncategorized_summary.other_count', 0)
                    + (int) data_get($importedReport, 'uncategorized_summary.other_count', 0),
                'unmapped_count' => (int) data_get($systemReport, 'uncategorized_summary.unmapped_count', 0)
                    + (int) data_get($importedReport, 'uncategorized_summary.unmapped_count', 0),
            ],
            'batch' => $importedReport['batch'] ?? null,
            'batches' => $importedReport['batches'] ?? [],
            'imported_rows' => $importedReport['imported_rows'] ?? [],
        ];
    }

    /**
     * @param array<string, mixed> $systemReport
     * @param array<string, mixed> $importedReport
     * @return array<string, mixed>
     */
    private function mergeProfitLossReports(array $systemReport, array $importedReport, ?string $selectedBatchId): array
    {
        $resolvedBatchId = $selectedBatchId ?? data_get($importedReport, 'batch.id');
        $incomeRows = $this->mergeStatementRows(
            $systemReport['income_rows'] ?? [],
            $importedReport['income_rows'] ?? [],
            'amount',
            $resolvedBatchId
        );
        $expenseRows = $this->mergeStatementRows(
            $systemReport['expense_rows'] ?? [],
            $importedReport['expense_rows'] ?? [],
            'amount',
            $resolvedBatchId
        );

        $totalIncome = round(
            collect($incomeRows)->sum(static fn (array $row): float => (float) ($row['amount'] ?? 0)),
            2
        );
        $totalExpense = round(
            collect($expenseRows)->sum(static fn (array $row): float => (float) ($row['amount'] ?? 0)),
            2
        );

        return [
            'income_rows' => $incomeRows,
            'expense_rows' => $expenseRows,
            'totals' => [
                'income' => $totalIncome,
                'expense' => $totalExpense,
                'net_result' => round($totalIncome - $totalExpense, 2),
            ],
            'batch' => $importedReport['batch'] ?? null,
            'batches' => $importedReport['batches'] ?? [],
            'imported_rows' => $importedReport['imported_rows'] ?? [],
        ];
    }

    /**
     * @param array<string, mixed> $systemReport
     * @param array<string, mixed> $importedReport
     * @return array<string, mixed>
     */
    private function mergeGeneralLedgerReports(
        array $systemReport,
        array $importedReport,
        StatementFilterDTO $filter,
        bool $paginate
    ): array {
        $resolvedBatchId = data_get($importedReport, 'batch.id');
        $mergedGroups = [];

        foreach ($systemReport['groups'] ?? [] as $group) {
            $this->mergeGeneralLedgerGroupIntoCollection($mergedGroups, $group, true, null);
        }

        foreach ($importedReport['groups'] ?? [] as $group) {
            $this->mergeGeneralLedgerGroupIntoCollection($mergedGroups, $group, false, $resolvedBatchId);
        }

        $sortedGroups = array_values($mergedGroups);
        usort($sortedGroups, function (array $left, array $right): int {
            $leftCode = strtoupper(trim((string) ($left['account_code'] ?? '')));
            $rightCode = strtoupper(trim((string) ($right['account_code'] ?? '')));

            if ($leftCode === '' || $leftCode === '-') {
                return ($rightCode === '' || $rightCode === '-')
                    ? strcasecmp((string) ($left['account_name'] ?? ''), (string) ($right['account_name'] ?? ''))
                    : 1;
            }

            if ($rightCode === '' || $rightCode === '-') {
                return -1;
            }

            $codeComparison = strcasecmp($leftCode, $rightCode);
            if ($codeComparison !== 0) {
                return $codeComparison;
            }

            return strcasecmp((string) ($left['account_name'] ?? ''), (string) ($right['account_name'] ?? ''));
        });

        $accountItems = array_map(static function (array $group): array {
            return [
                'account_code' => $group['account_code'],
                'account_name' => $group['account_name'],
                'finance_type' => $group['finance_type'],
                'total_debit' => $group['total_debit'],
                'total_credit' => $group['total_credit'],
            ];
        }, $sortedGroups);

        if ($paginate) {
            $totalAccounts = count($sortedGroups);
            $offset = max(0, ($filter->page - 1) * $filter->perPage);
            $visibleGroups = array_slice($sortedGroups, $offset, $filter->perPage);
            $accounts = new LengthAwarePaginator(
                array_slice($accountItems, $offset, $filter->perPage),
                $totalAccounts,
                $filter->perPage,
                $filter->page,
                [
                    'path' => request()->url(),
                    'query' => request()->query(),
                ]
            );
        } else {
            $visibleGroups = $sortedGroups;
            $accounts = collect($accountItems);
        }

        $totalDebit = round(
            collect($sortedGroups)->sum(static fn (array $group): float => (float) ($group['total_debit'] ?? 0)),
            2
        );
        $totalCredit = round(
            collect($sortedGroups)->sum(static fn (array $group): float => (float) ($group['total_credit'] ?? 0)),
            2
        );

        return [
            'groups' => $visibleGroups,
            'accounts' => $accounts,
            'summary' => [
                'account_count' => count($sortedGroups),
                'entry_count' => (int) data_get($systemReport, 'summary.entry_count', 0)
                    + (int) data_get($importedReport, 'summary.entry_count', 0),
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'balance_gap' => round($totalDebit - $totalCredit, 2),
            ],
            'batch' => $importedReport['batch'] ?? null,
            'batches' => $importedReport['batches'] ?? [],
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $systemRows
     * @param array<int, array<string, mixed>> $importedRows
     * @return array<int, array<string, mixed>>
     */
    private function mergeStatementRows(
        array $systemRows,
        array $importedRows,
        string $valueKey,
        ?string $selectedBatchId
    ): array {
        $mergedRows = [];

        foreach ([['rows' => $systemRows, 'is_system' => true], ['rows' => $importedRows, 'is_system' => false]] as $sourceSet) {
            foreach ($sourceSet['rows'] as $row) {
                $mergeKey = $this->buildStatementMergeKey($row);
                $existingRow = $mergedRows[$mergeKey] ?? [
                    'id' => $row['id'] ?? null,
                    'account_code' => (string) ($row['account_code'] ?? '-'),
                    'account_name' => (string) ($row['account_name'] ?? '-'),
                    'finance_type' => (string) ($row['finance_type'] ?? ''),
                    'group_label' => $row['group_label'] ?? null,
                    'is_manual' => (bool) ($row['is_manual'] ?? false),
                    $valueKey => 0.0,
                    'has_journal_source' => false,
                    'has_imported_source' => false,
                    'imported_batch_id' => null,
                ];

                if (empty($existingRow['id']) && !empty($row['id'])) {
                    $existingRow['id'] = $row['id'];
                }

                if (
                    (($existingRow['account_name'] ?? '') === '-' || trim((string) ($existingRow['account_name'] ?? '')) === '')
                    && !empty($row['account_name'])
                ) {
                    $existingRow['account_name'] = (string) $row['account_name'];
                }

                if (empty($existingRow['finance_type']) && !empty($row['finance_type'])) {
                    $existingRow['finance_type'] = (string) $row['finance_type'];
                }

                if (empty($existingRow['group_label']) && !empty($row['group_label'])) {
                    $existingRow['group_label'] = (string) $row['group_label'];
                }

                $existingRow[$valueKey] = round(
                    (float) ($existingRow[$valueKey] ?? 0) + (float) ($row[$valueKey] ?? 0),
                    2
                );
                $existingRow['is_manual'] = (bool) ($existingRow['is_manual'] ?? false)
                    || (bool) ($row['is_manual'] ?? false);

                if ($sourceSet['is_system']) {
                    $existingRow['has_journal_source'] = true;
                } else {
                    $existingRow['has_imported_source'] = true;
                    $existingRow['imported_batch_id'] = $selectedBatchId ?? ($existingRow['imported_batch_id'] ?? null);
                }

                $mergedRows[$mergeKey] = $existingRow;
            }
        }

        return $this->sortMergedStatementRows(array_values($mergedRows));
    }

    /**
     * @param array<string, array<string, mixed>> $mergedGroups
     * @param array<string, mixed> $group
     */
    private function mergeGeneralLedgerGroupIntoCollection(
        array &$mergedGroups,
        array $group,
        bool $isJournalSource,
        ?string $selectedBatchId
    ): void {
        $groupKey = $this->buildGeneralLedgerGroupKey($group);
        $existingGroup = $mergedGroups[$groupKey] ?? [
            'account_code' => (string) ($group['account_code'] ?? '-'),
            'account_name' => (string) ($group['account_name'] ?? '-'),
            'finance_type' => (string) ($group['finance_type'] ?? ''),
            'normal_side' => (string) ($group['normal_side'] ?? 'DEBIT'),
            'total_debit' => 0.0,
            'total_credit' => 0.0,
            'closing_balance' => 0.0,
            'entries' => [],
            'has_journal_source' => false,
            'has_imported_source' => false,
            'imported_batch_id' => null,
        ];

        if (empty($existingGroup['finance_type']) && !empty($group['finance_type'])) {
            $existingGroup['finance_type'] = (string) $group['finance_type'];
        }

        if (
            (($existingGroup['account_name'] ?? '') === '-' || trim((string) ($existingGroup['account_name'] ?? '')) === '')
            && !empty($group['account_name'])
        ) {
            $existingGroup['account_name'] = (string) $group['account_name'];
        }

        if (empty($existingGroup['normal_side']) && !empty($group['normal_side'])) {
            $existingGroup['normal_side'] = (string) $group['normal_side'];
        }

        $existingGroup['total_debit'] = round(
            (float) ($existingGroup['total_debit'] ?? 0) + (float) ($group['total_debit'] ?? 0),
            2
        );
        $existingGroup['total_credit'] = round(
            (float) ($existingGroup['total_credit'] ?? 0) + (float) ($group['total_credit'] ?? 0),
            2
        );

        if ($isJournalSource) {
            $existingGroup['has_journal_source'] = true;
        } else {
            $existingGroup['has_imported_source'] = true;
            $existingGroup['imported_batch_id'] = $selectedBatchId ?? ($existingGroup['imported_batch_id'] ?? null);
        }

        foreach ($group['entries'] ?? [] as $entry) {
            $existingGroup['entries'][] = $this->decorateMergedGeneralLedgerEntry(
                $entry,
                $isJournalSource,
                $selectedBatchId
            );
        }

        $existingGroup['entries'] = $this->recalculateMergedGeneralLedgerEntries(
            $existingGroup['entries'],
            (string) ($existingGroup['normal_side'] ?? 'DEBIT')
        );
        $existingGroup['closing_balance'] = round(
            (float) data_get(end($existingGroup['entries']), 'running_balance', 0),
            2
        );

        $mergedGroups[$groupKey] = $existingGroup;
    }

    /**
     * @param array<string, mixed> $group
     */
    private function buildGeneralLedgerGroupKey(array $group): string
    {
        $accountCode = strtoupper(trim((string) ($group['account_code'] ?? '')));
        if ($accountCode !== '' && $accountCode !== '-') {
            return 'code:' . $accountCode;
        }

        return 'name:' . strtoupper(trim((string) ($group['account_name'] ?? '-')));
    }

    /**
     * @param array<string, mixed> $entry
     * @return array<string, mixed>
     */
    private function decorateMergedGeneralLedgerEntry(
        array $entry,
        bool $isJournalSource,
        ?string $selectedBatchId
    ): array {
        return array_merge($entry, [
            'has_journal_source' => $isJournalSource,
            'has_imported_source' => !$isJournalSource,
            'source_label' => $isJournalSource
                ? 'Jurnal'
                : (!empty($entry['is_manual']) ? 'Manual' : 'Import'),
            'imported_batch_id' => $isJournalSource ? null : $selectedBatchId,
            'can_edit' => !$isJournalSource && !empty($entry['can_edit']),
            'invoice_id' => $isJournalSource ? ($entry['invoice_id'] ?? null) : null,
        ]);
    }

    /**
     * @param array<int, array<string, mixed>> $entries
     * @return array<int, array<string, mixed>>
     */
    private function recalculateMergedGeneralLedgerEntries(array $entries, string $normalSide): array
    {
        usort($entries, function (array $left, array $right): int {
            $leftTypeWeight = strtoupper((string) ($left['row_type'] ?? 'ENTRY')) === 'OPENING' ? 0 : 1;
            $rightTypeWeight = strtoupper((string) ($right['row_type'] ?? 'ENTRY')) === 'OPENING' ? 0 : 1;

            if ($leftTypeWeight !== $rightTypeWeight) {
                return $leftTypeWeight <=> $rightTypeWeight;
            }

            $leftDate = !empty($left['accounting_date']) ? (string) $left['accounting_date'] : '9999-12-31';
            $rightDate = !empty($right['accounting_date']) ? (string) $right['accounting_date'] : '9999-12-31';
            $dateComparison = strcmp($leftDate, $rightDate);
            if ($dateComparison !== 0) {
                return $dateComparison;
            }

            $leftDocument = strtoupper((string) ($left['invoice_no'] ?? ''));
            $rightDocument = strtoupper((string) ($right['invoice_no'] ?? ''));
            $documentComparison = strcmp($leftDocument, $rightDocument);
            if ($documentComparison !== 0) {
                return $documentComparison;
            }

            return strcmp((string) ($left['entry_id'] ?? ''), (string) ($right['entry_id'] ?? ''));
        });

        $runningBalance = 0.0;
        $resolvedNormalSide = strtoupper(trim($normalSide)) === 'CREDIT' ? 'CREDIT' : 'DEBIT';
        // Saldo awal jurnal sistem dijumlahkan dengan saldo awal hasil impor
        // (bukan saling menimpa) saat sumber data digabungkan.
        $systemOpening = 0.0;
        $importedOpening = 0.0;

        foreach ($entries as $index => $entry) {
            if (strtoupper((string) ($entry['row_type'] ?? 'ENTRY')) === 'OPENING') {
                $openingAmount = round((float) ($entry['running_balance'] ?? 0), 2);
                if (!empty($entry['is_system_opening'])) {
                    $systemOpening = round($systemOpening + $openingAmount, 2);
                } else {
                    $importedOpening = $openingAmount;
                }
                $runningBalance = round($systemOpening + $importedOpening, 2);
                $entry['debit'] = 0.0;
                $entry['credit'] = 0.0;
                $entry['running_balance'] = $runningBalance;
                $entries[$index] = $entry;
                continue;
            }

            $runningBalance = $resolvedNormalSide === 'CREDIT'
                ? round($runningBalance + ((float) ($entry['credit'] ?? 0) - (float) ($entry['debit'] ?? 0)), 2)
                : round($runningBalance + ((float) ($entry['debit'] ?? 0) - (float) ($entry['credit'] ?? 0)), 2);

            $entry['running_balance'] = $runningBalance;
            $entries[$index] = $entry;
        }

        return $entries;
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    private function decorateUncategorizedRows(array $rows, bool $isSystemSource, ?string $selectedBatchId): array
    {
        return array_map(
            function (array $row) use ($isSystemSource, $selectedBatchId): array {
                return array_merge($row, [
                    'has_journal_source' => $isSystemSource,
                    'has_imported_source' => !$isSystemSource,
                    'source_label' => $isSystemSource ? 'Jurnal' : 'Import',
                    'imported_batch_id' => $isSystemSource ? null : $selectedBatchId,
                    'is_manual' => (bool) ($row['is_manual'] ?? false),
                ]);
            },
            $rows
        );
    }

    /**
     * @param array<int, array<string, mixed>> $systemSections
     * @param array<int, array<string, mixed>> $importedSections
     */
    private function resolveMergedSectionLabel(array $systemSections, array $importedSections, string $sectionKey): string
    {
        $label = data_get(collect($systemSections)->firstWhere('key', $sectionKey), 'label')
            ?? data_get(collect($importedSections)->firstWhere('key', $sectionKey), 'label');

        if (is_string($label) && $label !== '') {
            return $label;
        }

        return Str::headline(str_replace('_', ' ', $sectionKey));
    }

    /**
     * @param array<string, mixed> $row
     */
    private function buildStatementMergeKey(array $row): string
    {
        $accountCode = strtoupper(trim((string) ($row['account_code'] ?? '')));
        if ($accountCode !== '' && $accountCode !== '-') {
            return 'code:' . $accountCode;
        }

        return 'name:' . strtoupper(trim((string) ($row['account_name'] ?? '-')))
            . '|group:' . strtoupper(trim((string) ($row['group_label'] ?? '')));
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    private function sortMergedStatementRows(array $rows): array
    {
        usort($rows, function (array $left, array $right): int {
            $leftCode = strtoupper(trim((string) ($left['account_code'] ?? '')));
            $rightCode = strtoupper(trim((string) ($right['account_code'] ?? '')));

            if ($leftCode === '' || $leftCode === '-') {
                return ($rightCode === '' || $rightCode === '-')
                    ? strcasecmp((string) ($left['account_name'] ?? ''), (string) ($right['account_name'] ?? ''))
                    : 1;
            }

            if ($rightCode === '' || $rightCode === '-') {
                return -1;
            }

            $codeComparison = strcasecmp($leftCode, $rightCode);
            if ($codeComparison !== 0) {
                return $codeComparison;
            }

            return strcasecmp((string) ($left['account_name'] ?? ''), (string) ($right['account_name'] ?? ''));
        });

        return $rows;
    }

    private function resolveStatementSourceLabel(?string $statementSource): string
    {
        return match ($statementSource) {
            'balance_sheet' => 'Lembar Saldo',
            'profit_loss' => 'Laba Rugi',
            'general_ledger' => 'Buku Besar',
            default => 'Laporan Finance',
        };
    }

    private function resolveStatementSourceRoute(?string $statementSource): string
    {
        return match ($statementSource) {
            'balance_sheet' => 'finance.report.balance-sheet',
            'profit_loss' => 'finance.report.profit-loss',
            default => 'finance.report.general-ledger',
        };
    }

    private function writeAccountLog(
        FinanceAccount $account,
        string $action,
        ?string $actorId,
        ?array $beforeData,
        ?array $afterData
    ): void {
        if (!Schema::hasTable('finance_account_logs')) {
            return;
        }

        FinanceAccountLog::query()->create([
            'finance_account_id' => (string) $account->id,
            'action' => $action,
            'before_data' => $beforeData,
            'after_data' => $afterData,
            'actor_id' => $actorId,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeAccount(FinanceAccount $account): array
    {
        return [
            'id' => (string) $account->id,
            'code' => (string) $account->code,
            'name' => (string) $account->name,
            'type' => (string) $account->type,
            'type_label' => (string) $account->type_label,
            'class_no' => (int) $account->class_no,
            'is_active' => (bool) $account->is_active,
        ];
    }

    /**
     * @return array<string, int|string>
     */
    private function extractGeneralLedgerRedirectQuery(
        FinanceGeneralLedgerEntryStoreRequest|FinanceGeneralLedgerEntryUpdateRequest $request
    ): array {
        return array_filter([
            'period_type' => $request->input('period_type'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'start_month' => $request->input('start_month'),
            'end_month' => $request->input('end_month'),
            'start_year' => $request->input('start_year'),
            'end_year' => $request->input('end_year'),
            'report_date' => $request->input('report_date'),
            'month' => $request->input('month'),
            'year' => $request->input('year'),
            'category_id' => $request->input('category_id'),
            'account_code' => $request->input('account_code_filter'),
            'search' => $request->input('search_filter'),
            'per_page' => $request->input('per_page'),
        ], static fn ($value): bool => $value !== null && $value !== '');
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeImportedLedgerEntry(FinanceGeneralLedgerEntry $entry): array
    {
        return [
            'id' => (string) $entry->id,
            'batch_id' => (string) $entry->batch_id,
            'category_id' => $entry->category_id !== null ? (string) $entry->category_id : null,
            'row_type' => (string) $entry->row_type,
            'entry_date' => $entry->entry_date?->toDateString(),
            'account_code' => (string) $entry->account_code,
            'account_name' => (string) $entry->account_name,
            'transaction_no' => $entry->transaction_no !== null ? (string) $entry->transaction_no : null,
            'communication' => $entry->communication !== null ? (string) $entry->communication : null,
            'partner_name' => $entry->partner_name !== null ? (string) $entry->partner_name : null,
            'currency' => $entry->currency !== null ? (string) $entry->currency : 'IDR',
            'label' => $entry->label !== null ? (string) $entry->label : null,
            'reference' => $entry->reference !== null ? (string) $entry->reference : null,
            'analytic_distribution' => $entry->analytic_distribution !== null
                ? (string) $entry->analytic_distribution
                : null,
            'opening_balance' => round((float) $entry->opening_balance, 2),
            'debit' => round((float) $entry->debit, 2),
            'credit' => round((float) $entry->credit, 2),
            'is_manual' => (bool) $entry->is_manual,
        ];
    }

    private function hasExplicitGeneralLedgerPeriodInput(FinanceStatementFilterRequest $request): bool
    {
        return $request->filled('period_type')
            || $request->filled('report_date')
            || $request->filled('month')
            || $request->filled('year')
            || $request->filled('start_date')
            || $request->filled('end_date')
            || $request->filled('start_month')
            || $request->filled('end_month')
            || $request->filled('start_year')
            || $request->filled('end_year');
    }

    private function applyAllPeriodToGeneralLedgerFilter(StatementFilterDTO $filter): void
    {
        $filter->periodType = null;
        $filter->reportDate = null;
        $filter->year = null;
        $filter->month = null;
        $filter->startDate = null;
        $filter->endDate = null;
        $filter->startMonth = null;
        $filter->endMonth = null;
        $filter->startYear = null;
        $filter->endYear = null;
    }

    /**
     * @return array<string, int|string>
     */
    private function extractStatementRedirectQuery(
        FinanceStatementRowStoreRequest|FinanceStatementRowUpdateRequest $request
    ): array {
        return array_filter([
            'period_type' => $request->input('period_type'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'start_month' => $request->input('start_month'),
            'end_month' => $request->input('end_month'),
            'start_year' => $request->input('start_year'),
            'end_year' => $request->input('end_year'),
            'report_date' => $request->input('report_date'),
            'month' => $request->input('month'),
            'year' => $request->input('year'),
            'category_id' => $request->input('category_id'),
            'account_code' => $request->input('account_code_filter'),
            'search' => $request->input('search_filter'),
        ], static fn ($value): bool => $value !== null && $value !== '');
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeImportedStatementRow(FinanceStatementRow $row): array
    {
        return [
            'id' => (string) $row->id,
            'batch_id' => (string) $row->batch_id,
            'section_key' => $row->section_key !== null ? (string) $row->section_key : null,
            'section_label' => $row->section_label !== null ? (string) $row->section_label : null,
            'group_label' => $row->group_label !== null ? (string) $row->group_label : null,
            'account_code' => $row->account_code !== null ? (string) $row->account_code : null,
            'account_name' => (string) $row->account_name,
            'finance_type' => $row->finance_type !== null ? (string) $row->finance_type : null,
            'amount' => round((float) $row->amount, 2),
            'is_manual' => (bool) $row->is_manual,
        ];
    }

    private function statementManageRoute(string $statementType): string
    {
        return match ($statementType) {
            FinanceStatementBatch::TYPE_BALANCE_SHEET => 'finance.report.balance-sheet.manage',
            FinanceStatementBatch::TYPE_PROFIT_LOSS => 'finance.report.profit-loss.manage',
            default => 'finance.dashboard',
        };
    }

    private function statementPageRoute(string $statementType, bool $isManageMode): string
    {
        if ($isManageMode) {
            return $this->statementManageRoute($statementType);
        }

        return match ($statementType) {
            FinanceStatementBatch::TYPE_BALANCE_SHEET => 'finance.report.balance-sheet',
            FinanceStatementBatch::TYPE_PROFIT_LOSS => 'finance.report.profit-loss',
            default => 'finance.dashboard',
        };
    }

    private function hasExplicitStatementPeriodInput(FinanceStatementFilterRequest $request): bool
    {
        return $request->filled('period_type')
            || $request->filled('report_date')
            || $request->filled('month')
            || $request->filled('year')
            || $request->filled('start_date')
            || $request->filled('end_date')
            || $request->filled('start_month')
            || $request->filled('end_month')
            || $request->filled('start_year')
            || $request->filled('end_year');
    }

    private function applyAllPeriodToStatementFilter(StatementFilterDTO $filter): void
    {
        $filter->periodType = null;
        $filter->reportDate = null;
        $filter->year = null;
        $filter->month = null;
        $filter->startDate = null;
        $filter->endDate = null;
        $filter->startMonth = null;
        $filter->endMonth = null;
        $filter->startYear = null;
        $filter->endYear = null;
    }
}
