<?php

namespace App\Services\Finance;

use App\DTOs\Finance\StatementFilterDTO;
use App\Models\FinanceAccount;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FinancialStatementService
{
    /**
     * @var array<string, bool>
     */
    private array $schemaCache = [];

    /**
     * @return array{
     *   sections: array<int, array{key:string,label:string,rows:array<int, array<string, mixed>>,total:float}>,
     *   summary: array<string, float|int>,
     *   uncategorized_count: int,
     *   uncategorized_rows: array<int, array<string, mixed>>,
     *   uncategorized_summary: array<string, int>
     * }
     */
    public function getBalanceSheetReport(StatementFilterDTO $filter): array
    {
        // Lembar saldo = posisi saldo per AKHIR periode (kumulatif), bukan mutasi bulan itu saja.
        // Dengan begitu jurnal sejak awal (mis. SMK mulai Juni 2026) tetap terbawa ke saldo
        // bulan-bulan berikutnya.
        $rows = $this->makeFilteredItemQuery($this->toCumulativeBalanceFilter($filter))
            ->selectRaw('fii.account_code as account_code')
            ->selectRaw("COALESCE(MAX(fa.name), MAX(fii.label), fii.account_code) as account_name")
            ->selectRaw("UPPER(COALESCE(MAX(fa.type), '')) as finance_type")
            ->selectRaw('MAX(a.account_code) as asset_account_code')
            ->selectRaw('COUNT(fii.id) as entry_count')
            ->selectRaw('SUM(fii.debit) as total_debit')
            ->selectRaw('SUM(fii.credit) as total_credit')
            ->groupBy('fii.account_code')
            ->orderBy('fii.account_code')
            ->get();

        $sections = [
            'liabilitas' => [
                'key' => 'liabilitas',
                'label' => 'Liabilitas',
                'rows' => [],
                'total' => 0.0,
            ],
            'piutang' => [
                'key' => 'piutang',
                'label' => 'Piutang',
                'rows' => [],
                'total' => 0.0,
            ],
            'kas' => [
                'key' => 'kas',
                'label' => 'Kas',
                'rows' => [],
                'total' => 0.0,
            ],
            'aset' => [
                'key' => 'aset',
                'label' => 'Aset',
                'rows' => [],
                'total' => 0.0,
            ],
        ];

        $uncategorizedCount = 0;
        $uncategorizedRows = [];
        $uncategorizedSummary = [
            'profit_loss_count' => 0,
            'other_count' => 0,
            'unmapped_count' => 0,
        ];

        foreach ($rows as $row) {
            $financeType = (string) ($row->finance_type ?? '');
            $hasAssetRecord = $row->asset_account_code !== null;
            $sectionKey = $this->resolveBalanceSheetSection(
                $financeType,
                $hasAssetRecord
            );

            if ($sectionKey === null) {
                $uncategorizedCount++;
                $statementPlacement = $this->describeStatementPlacement($financeType, $hasAssetRecord);
                $uncategorizedSummary[$statementPlacement['summary_key']]++;
                $uncategorizedRows[] = [
                    'account_code' => (string) $row->account_code,
                    'account_name' => (string) $row->account_name,
                    'finance_type' => $financeType,
                    'entry_count' => (int) ($row->entry_count ?? 0),
                    'total_debit' => round((float) ($row->total_debit ?? 0), 2),
                    'total_credit' => round((float) ($row->total_credit ?? 0), 2),
                    'current_statement' => $statementPlacement['statement_label'],
                    'current_section' => $statementPlacement['section_label'],
                    'summary_key' => $statementPlacement['summary_key'],
                    'reason' => $statementPlacement['reason'],
                ];
                continue;
            }

            $balance = $sectionKey === 'liabilitas'
                ? $this->calculateCreditNormalBalance($row->total_debit, $row->total_credit)
                : $this->calculateDebitNormalBalance($row->total_debit, $row->total_credit);

            if (!$this->hasMeaningfulAmount($balance)) {
                continue;
            }

            $sections[$sectionKey]['rows'][] = [
                'account_code' => (string) $row->account_code,
                'account_name' => (string) $row->account_name,
                'finance_type' => (string) $row->finance_type,
                'balance' => $balance,
            ];
            $sections[$sectionKey]['total'] = round($sections[$sectionKey]['total'] + $balance, 2);
        }

        $kasTotal = (float) $sections['kas']['total'];
        $piutangTotal = (float) $sections['piutang']['total'];
        $asetTotal = (float) $sections['aset']['total'];
        $liabilitasTotal = (float) $sections['liabilitas']['total'];

        return [
            'sections' => array_values($sections),
            'summary' => [
                'kas_total' => $kasTotal,
                'piutang_total' => $piutangTotal,
                'aset_total' => $asetTotal,
                'liabilitas_total' => $liabilitasTotal,
                'asset_side_total' => round($kasTotal + $piutangTotal + $asetTotal, 2),
                'account_count' => collect($sections)->sum(
                    static fn (array $section): int => count($section['rows'])
                ),
            ],
            'uncategorized_count' => $uncategorizedCount,
            'uncategorized_rows' => $uncategorizedRows,
            'uncategorized_summary' => $uncategorizedSummary,
        ];
    }

    /**
     * @return array{
     *   income_rows: array<int, array<string, mixed>>,
     *   expense_rows: array<int, array<string, mixed>>,
     *   totals: array{income:float,expense:float,net_result:float}
     * }
     */
    public function getProfitLossReport(StatementFilterDTO $filter): array
    {
        $rows = $this->makeFilteredItemQuery($filter)
            ->selectRaw('fii.account_code as account_code')
            ->selectRaw("COALESCE(MAX(fa.name), MAX(fii.label), fii.account_code) as account_name")
            ->selectRaw("UPPER(COALESCE(MAX(fa.type), '')) as finance_type")
            ->selectRaw('SUM(fii.debit) as total_debit')
            ->selectRaw('SUM(fii.credit) as total_credit')
            ->groupBy('fii.account_code')
            ->orderBy('fii.account_code')
            ->get();

        $incomeRows = [];
        $expenseRows = [];
        $totalIncome = 0.0;
        $totalExpense = 0.0;

        foreach ($rows as $row) {
            $financeType = strtoupper(trim((string) ($row->finance_type ?? '')));
            if (in_array($financeType, FinanceAccount::incomeTypes(), true)) {
                $amount = $this->calculateCreditNormalBalance($row->total_debit, $row->total_credit);
                if ($this->hasMeaningfulAmount($amount)) {
                    $incomeRows[] = [
                        'account_code' => (string) $row->account_code,
                        'account_name' => (string) $row->account_name,
                        'finance_type' => $financeType,
                        'amount' => $amount,
                    ];
                    $totalIncome = round($totalIncome + $amount, 2);
                }

                continue;
            }

            if ($financeType !== FinanceAccount::TYPE_PENGELUARAN) {
                continue;
            }

            $amount = $this->calculateDebitNormalBalance($row->total_debit, $row->total_credit);
            if (!$this->hasMeaningfulAmount($amount)) {
                continue;
            }

            $expenseRows[] = [
                'account_code' => (string) $row->account_code,
                'account_name' => (string) $row->account_name,
                'finance_type' => $financeType,
                'amount' => $amount,
            ];
            $totalExpense = round($totalExpense + $amount, 2);
        }

        return [
            'income_rows' => $incomeRows,
            'expense_rows' => $expenseRows,
            'totals' => [
                'income' => $totalIncome,
                'expense' => $totalExpense,
                'net_result' => round($totalIncome - $totalExpense, 2),
            ],
        ];
    }

    /**
     * @return array{
     *   groups: array<int, array<string, mixed>>,
     *   accounts: mixed,
     *   summary: array{account_count:int,entry_count:int,total_debit:float,total_credit:float,balance_gap:float}
     * }
     */
    public function getGeneralLedgerReport(StatementFilterDTO $filter, bool $paginate = true): array
    {
        $periodStart = !empty($filter->startDate)
            ? \Carbon\Carbon::parse((string) $filter->startDate)->toDateString()
            : null;

        if ($periodStart !== null) {
            // Buku besar per periode: akun yang punya saldo dari periode sebelumnya tetap
            // muncul dengan baris SALDO AWAL, sehingga jurnal faktur lama (mis. SMK sejak
            // Juni 2026) tetap terdeteksi walaupun bulan terpilih belum ada transaksi.
            $yearStart = \Carbon\Carbon::parse($periodStart)->startOfYear()->toDateString();
            $nominalTypes = FinanceAccount::profitLossTypes();

            $accountQuery = $this->makeFilteredItemQuery($this->toCumulativeBalanceFilter($filter))
                ->selectRaw('fii.account_code as account_code')
                ->selectRaw("COALESCE(MAX(fa.name), MAX(fii.label), fii.account_code) as account_name")
                ->selectRaw("UPPER(COALESCE(MAX(fa.type), '')) as finance_type")
                ->selectRaw('SUM(CASE WHEN fi.accounting_date >= ? THEN fii.debit ELSE 0 END) as total_debit', [$periodStart])
                ->selectRaw('SUM(CASE WHEN fi.accounting_date >= ? THEN fii.credit ELSE 0 END) as total_credit', [$periodStart])
                ->selectRaw('SUM(CASE WHEN fi.accounting_date < ? THEN fii.debit ELSE 0 END) as opening_debit', [$periodStart])
                ->selectRaw('SUM(CASE WHEN fi.accounting_date < ? THEN fii.credit ELSE 0 END) as opening_credit', [$periodStart])
                ->selectRaw('SUM(CASE WHEN fi.accounting_date >= ? AND fi.accounting_date < ? THEN fii.debit ELSE 0 END) as ytd_opening_debit', [$yearStart, $periodStart])
                ->selectRaw('SUM(CASE WHEN fi.accounting_date >= ? AND fi.accounting_date < ? THEN fii.credit ELSE 0 END) as ytd_opening_credit', [$yearStart, $periodStart])
                ->groupBy('fii.account_code')
                ->havingRaw(
                    'SUM(CASE WHEN fi.accounting_date >= ? THEN 1 ELSE 0 END) > 0'
                    . ' OR ABS(SUM(CASE WHEN fi.accounting_date >= ? AND fi.accounting_date < ? THEN fii.debit - fii.credit ELSE 0 END)) >= 0.005'
                    . " OR (UPPER(COALESCE(MAX(fa.type), '')) NOT IN (" . implode(',', array_fill(0, count($nominalTypes), '?')) . ')'
                    . ' AND ABS(SUM(CASE WHEN fi.accounting_date < ? THEN fii.debit - fii.credit ELSE 0 END)) >= 0.005)',
                    array_merge([$periodStart, $yearStart, $periodStart], $nominalTypes, [$periodStart])
                )
                ->orderBy('fii.account_code');
        } else {
            $accountQuery = $this->makeFilteredItemQuery($filter)
                ->selectRaw('fii.account_code as account_code')
                ->selectRaw("COALESCE(MAX(fa.name), MAX(fii.label), fii.account_code) as account_name")
                ->selectRaw("UPPER(COALESCE(MAX(fa.type), '')) as finance_type")
                ->selectRaw('SUM(fii.debit) as total_debit')
                ->selectRaw('SUM(fii.credit) as total_credit')
                ->groupBy('fii.account_code')
                ->orderBy('fii.account_code');
        }

        $accounts = $paginate
            ? $accountQuery->paginate($filter->perPage, ['*'], 'page', $filter->page)
            : $accountQuery->get();

        $accountRows = $paginate
            ? collect($accounts->items())
            : collect($accounts);

        $accountCodes = $accountRows
            ->map(static fn ($row): string => (string) $row->account_code)
            ->filter()
            ->values()
            ->all();

        $entriesByAccount = collect();
        if (!empty($accountCodes)) {
            $entriesByAccount = $this->makeFilteredItemQuery($filter)
                ->select([
                    'fii.id',
                    'fii.account_code',
                    'fi.accounting_date',
                    'fi.id as invoice_id',
                    'fi.invoice_no',
                    'fi.journal_name',
                    'fi.reference',
                    'fi.entry_type',
                    'fii.label',
                    'fii.partner_name',
                    'fii.analytic_distribution',
                    'fii.debit',
                    'fii.credit',
                    'fii.sort_order',
                ])
                ->selectRaw("COALESCE(fa.name, fii.label, fii.account_code) as account_name")
                ->selectRaw("UPPER(COALESCE(fa.type, '')) as finance_type")
                ->whereIn('fii.account_code', $accountCodes)
                ->orderBy('fii.account_code')
                ->orderBy('fi.accounting_date')
                ->orderBy('fi.invoice_no')
                ->orderBy('fii.sort_order')
                ->orderBy('fii.id')
                ->get()
                ->groupBy('account_code');
        }

        $groups = $accountRows
            ->map(function ($accountRow) use ($entriesByAccount, $periodStart): array {
                $financeType = strtoupper(trim((string) ($accountRow->finance_type ?? '')));
                $normalSide = $this->resolveNormalSide($financeType);
                $runningBalance = 0.0;
                $entryRows = [];

                if ($periodStart !== null) {
                    // Akun nominal (pendapatan/beban) dimulai ulang tiap awal tahun buku.
                    $isNominal = in_array($financeType, FinanceAccount::profitLossTypes(), true);
                    $openingDebit = (float) ($isNominal ? ($accountRow->ytd_opening_debit ?? 0) : ($accountRow->opening_debit ?? 0));
                    $openingCredit = (float) ($isNominal ? ($accountRow->ytd_opening_credit ?? 0) : ($accountRow->opening_credit ?? 0));
                    $openingBalance = $normalSide === 'CREDIT'
                        ? round($openingCredit - $openingDebit, 2)
                        : round($openingDebit - $openingCredit, 2);

                    if ($this->hasMeaningfulAmount($openingBalance)) {
                        $runningBalance = $openingBalance;
                        $entryRows[] = [
                            'entry_id' => null,
                            'accounting_date' => $periodStart,
                            'invoice_id' => null,
                            'invoice_no' => 'SALDO AWAL',
                            'journal_name' => 'Saldo Awal',
                            'reference' => null,
                            'entry_type' => 'OPENING',
                            'label' => 'Saldo jurnal sebelum periode terpilih',
                            'partner_name' => null,
                            'analytic_distribution' => null,
                            'debit' => 0.0,
                            'credit' => 0.0,
                            'running_balance' => $openingBalance,
                            'row_type' => 'OPENING',
                            'is_system_opening' => true,
                        ];
                    }
                }

                foreach ($entriesByAccount->get((string) $accountRow->account_code, collect()) as $entry) {
                    $runningBalance = $normalSide === 'CREDIT'
                        ? round($runningBalance + ((float) $entry->credit - (float) $entry->debit), 2)
                        : round($runningBalance + ((float) $entry->debit - (float) $entry->credit), 2);

                    $entryRows[] = [
                        'accounting_date' => (string) $entry->accounting_date,
                        'invoice_id' => (string) $entry->invoice_id,
                        'invoice_no' => (string) $entry->invoice_no,
                        'journal_name' => (string) $entry->journal_name,
                        'reference' => $entry->reference !== null ? (string) $entry->reference : null,
                        'entry_type' => (string) $entry->entry_type,
                        'label' => (string) $entry->label,
                        'partner_name' => $entry->partner_name !== null ? (string) $entry->partner_name : null,
                        'analytic_distribution' => $entry->analytic_distribution !== null
                            ? (string) $entry->analytic_distribution
                            : null,
                        'debit' => round((float) $entry->debit, 2),
                        'credit' => round((float) $entry->credit, 2),
                        'running_balance' => $runningBalance,
                    ];
                }

                return [
                    'account_code' => (string) $accountRow->account_code,
                    'account_name' => (string) $accountRow->account_name,
                    'finance_type' => $financeType,
                    'normal_side' => $normalSide,
                    'total_debit' => round((float) $accountRow->total_debit, 2),
                    'total_credit' => round((float) $accountRow->total_credit, 2),
                    'closing_balance' => round($runningBalance, 2),
                    'entries' => $entryRows,
                ];
            })
            ->values()
            ->all();

        return [
            'groups' => $groups,
            'accounts' => $accounts,
            'summary' => $this->getGeneralLedgerSummary($filter),
        ];
    }

    /**
     * @return array{account_count:int,entry_count:int,total_debit:float,total_credit:float,balance_gap:float}
     */
    public function getGeneralLedgerSummary(StatementFilterDTO $filter): array
    {
        $baseQuery = $this->makeFilteredItemQuery($filter);

        $accountCount = (int) (clone $baseQuery)
            ->selectRaw('COUNT(DISTINCT fii.account_code) as total_accounts')
            ->value('total_accounts');
        $entryCount = (int) (clone $baseQuery)->count('fii.id');
        $totalDebit = round((float) (clone $baseQuery)->sum('fii.debit'), 2);
        $totalCredit = round((float) (clone $baseQuery)->sum('fii.credit'), 2);

        return [
            'account_count' => $accountCount,
            'entry_count' => $entryCount,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'balance_gap' => round($totalDebit - $totalCredit, 2),
        ];
    }

    /**
     * @return array<int, array{account_code:string,account_name:string,finance_type:string}>
     */
    public function getGeneralLedgerAccountOptions(StatementFilterDTO $filter): array
    {
        // Ikut sertakan akun yang hanya punya saldo awal (jurnal sebelum periode).
        $optionFilter = $this->toCumulativeBalanceFilter($filter);
        $optionFilter->accountCode = null;

        return $this->makeFilteredItemQuery($optionFilter)
            ->selectRaw('fii.account_code as account_code')
            ->selectRaw("COALESCE(MAX(fa.name), MAX(fii.label), fii.account_code) as account_name")
            ->selectRaw("UPPER(COALESCE(MAX(fa.type), '')) as finance_type")
            ->groupBy('fii.account_code')
            ->orderBy('fii.account_code')
            ->get()
            ->map(static fn ($row): array => [
                'account_code' => (string) $row->account_code,
                'account_name' => (string) $row->account_name,
                'finance_type' => (string) $row->finance_type,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array{
     *   balance_sheet: array<string, mixed>,
     *   profit_loss: array<string, mixed>,
     *   general_ledger: array<string, mixed>
     * }
     */
    public function getDashboardSummary(StatementFilterDTO $filter): array
    {
        $balanceSheet = $this->getBalanceSheetReport($filter);
        $profitLoss = $this->getProfitLossReport($filter);
        $journalOverview = $this->getJournalOverview($filter, $balanceSheet['summary']);

        return [
            'balance_sheet' => [
                'summary' => $balanceSheet['summary'],
                'uncategorized_count' => $balanceSheet['uncategorized_count'],
            ],
            'profit_loss' => [
                'totals' => $profitLoss['totals'],
                'income_count' => count($profitLoss['income_rows']),
                'expense_count' => count($profitLoss['expense_rows']),
            ],
            'general_ledger' => $this->getGeneralLedgerSummary($filter),
            'journal_overview' => $journalOverview,
        ];
    }

    /**
     * @param array<string, float|int>|null $balanceSheetSummary
     * @return array{
     *   posted_invoice_count:int,
     *   total_posted_nominal:float,
     *   journal_balance:float,
     *   latest_posted_at:?string
     * }
     */
    public function getJournalOverview(
        StatementFilterDTO $filter,
        ?array $balanceSheetSummary = null
    ): array {
        $invoiceQuery = DB::table('finance_invoices as fi')
            ->where('fi.status', 'POSTED');

        $this->applyInvoicePeriodFilter($invoiceQuery, $filter);

        $latestPostedAt = (clone $invoiceQuery)
            ->orderByDesc('fi.posted_at')
            ->value('fi.posted_at');

        return [
            'posted_invoice_count' => (int) (clone $invoiceQuery)->count('fi.id'),
            'total_posted_nominal' => round((float) (clone $invoiceQuery)->sum('fi.total_debit'), 2),
            'journal_balance' => round((float) (($balanceSheetSummary['asset_side_total'] ?? 0)), 2),
            'latest_posted_at' => $latestPostedAt !== null
                ? (string) $latestPostedAt
                : null,
        ];
    }

    /**
     * @return array{
     *   items:mixed,
     *   summary:array{
     *     entry_count:int,
     *     selected_count:int,
     *     total_debit:float,
     *     total_credit:float,
     *     total_amount:float
     *   },
     *   account:array{code:?string,name:?string}
     * }
     */
    public function getJournalItemsReport(StatementFilterDTO $filter, bool $paginate = true): array
    {
        $itemQuery = $this->makeJournalItemsQuery($filter);

        $items = $paginate
            ? $itemQuery->paginate($filter->perPage, ['*'], 'page', $filter->page)
            : $itemQuery->get();

        $itemRows = $paginate
            ? collect($items->items())
            : collect($items);

        $journalItems = $itemRows
            ->map(function ($item): array {
                $meta = [];
                if (is_string($item->meta) && $item->meta !== '') {
                    $decodedMeta = json_decode($item->meta, true);
                    $meta = is_array($decodedMeta) ? $decodedMeta : [];
                } elseif (is_array($item->meta ?? null)) {
                    $meta = $item->meta;
                }

                $amount = (float) $item->debit > 0
                    ? (float) $item->debit
                    : (float) $item->credit;

                return [
                    'item_id' => (int) $item->id,
                    'accounting_date' => (string) $item->accounting_date,
                    'invoice_id' => (string) $item->invoice_id,
                    'invoice_no' => (string) $item->invoice_no,
                    'journal_name' => (string) $item->journal_name,
                    'reference' => $item->reference !== null ? (string) $item->reference : null,
                    'category_id' => $item->category_id !== null ? (string) $item->category_id : null,
                    'category_name' => $item->category_name !== null ? (string) $item->category_name : null,
                    'entry_type' => (string) $item->entry_type,
                    'account_code' => (string) $item->account_code,
                    'account_name' => (string) $item->account_name,
                    'partner_name' => $item->partner_name !== null ? (string) $item->partner_name : null,
                    'label' => (string) $item->label,
                    'asset_category' => $item->asset_category !== null ? (string) $item->asset_category : null,
                    'analytic_distribution' => $item->analytic_distribution !== null
                        ? (string) $item->analytic_distribution
                        : null,
                    'tax_label' => (string) (data_get($meta, 'tax_name')
                        ?? data_get($meta, 'tax')
                        ?? '-'),
                    'tax_grids' => (string) (data_get($meta, 'tax_grids')
                        ?? data_get($meta, 'tax_grid')
                        ?? '-'),
                    'amount_currency' => round((float) (data_get($meta, 'amount_currency') ?? $amount), 2),
                    'debit' => round((float) $item->debit, 2),
                    'credit' => round((float) $item->credit, 2),
                ];
            })
            ->values()
            ->all();

        $summaryQuery = $this->makeFilteredItemQuery($filter);
        $this->applyJournalItemFilters($summaryQuery, $filter);

        $entryCount = (int) (clone $summaryQuery)->count('fii.id');
        $totalDebit = round((float) (clone $summaryQuery)->sum('fii.debit'), 2);
        $totalCredit = round((float) (clone $summaryQuery)->sum('fii.credit'), 2);
        $totalAmount = round((float) (clone $summaryQuery)
            ->selectRaw('COALESCE(SUM(CASE WHEN fii.debit > 0 THEN fii.debit ELSE fii.credit END), 0) as total_amount')
            ->value('total_amount'), 2);

        $accountName = null;
        if (!empty($filter->accountCode)) {
            $accountName = DB::table('finance_accounts')
                ->where('code', $filter->accountCode)
                ->value('name');
        }

        if ($accountName === null && !empty($journalItems)) {
            $accountName = (string) ($journalItems[0]['account_name'] ?? null);
        }

        return [
            'items' => $paginate
                ? $items->setCollection(collect($journalItems))
                : $journalItems,
            'summary' => [
                'entry_count' => $entryCount,
                'selected_count' => count($filter->selectedIds),
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'total_amount' => $totalAmount,
            ],
            'account' => [
                'code' => $filter->accountCode,
                'name' => $accountName !== null ? (string) $accountName : null,
            ],
        ];
    }

    /**
     * Info bantu untuk halaman laporan: faktur DRAFT yang belum ikut laporan, dan
     * periode jurnal terposting terakhir untuk kategori terpilih bila periode aktif kosong.
     *
     * @return array{draft_count:int,posted_count:int,latest_posted_date:?string}
     */
    public function getJournalAvailabilityHint(StatementFilterDTO $filter): array
    {
        $periodQuery = DB::table('finance_invoices as fi');
        $this->applyInvoicePeriodFilter($periodQuery, $filter);

        $draftCount = (int) (clone $periodQuery)->where('fi.status', 'DRAFT')->count();
        $postedCount = (int) (clone $periodQuery)->where('fi.status', 'POSTED')->count();

        $latestPostedDate = null;
        if ($postedCount === 0) {
            $categoryOnly = new StatementFilterDTO(categoryId: $filter->categoryId);
            $latestQuery = DB::table('finance_invoices as fi')->where('fi.status', 'POSTED');
            $this->applyInvoiceCategoryFilter($latestQuery, $categoryOnly);
            $latest = $latestQuery->max('fi.accounting_date');
            $latestPostedDate = $latest !== null ? (string) $latest : null;
        }

        return [
            'draft_count' => $draftCount,
            'posted_count' => $postedCount,
            'latest_posted_date' => $latestPostedDate,
        ];
    }

    /**
     * Ubah filter periode menjadi "s.d. tanggal akhir periode" untuk perhitungan saldo.
     */
    public function toCumulativeBalanceFilter(StatementFilterDTO $filter): StatementFilterDTO
    {
        $cumulative = clone $filter;

        $endDate = $filter->endDate;
        if (empty($endDate) && !empty($filter->reportDate)) {
            $endDate = $filter->reportDate;
        }
        if (empty($endDate) && $filter->year !== null) {
            $endDate = $filter->month !== null
                ? \Carbon\Carbon::create($filter->year, $filter->month, 1)->endOfMonth()->toDateString()
                : \Carbon\Carbon::create($filter->year, 12, 31)->toDateString();
        }

        if (empty($endDate)) {
            // Periode "Semua": seluruh jurnal sudah ikut terhitung.
            return $cumulative;
        }

        $cumulative->startDate = null;
        $cumulative->endDate = $endDate;
        $cumulative->reportDate = null;

        return $cumulative;
    }

    private function makeFilteredItemQuery(StatementFilterDTO $filter): Builder
    {
        $query = DB::table('finance_invoice_items as fii')
            ->join('finance_invoices as fi', 'fi.id', '=', 'fii.invoice_id')
            ->leftJoin('finance_accounts as fa', 'fa.code', '=', 'fii.account_code')
            ->leftJoin('assets as a', 'a.account_code', '=', 'fii.account_code')
            ->where('fi.status', 'POSTED');

        if ($this->canJoinFinanceCategories()) {
            $query->leftJoin('finance_categories as fc', 'fc.id', '=', 'fi.category_id');
        }

        return $this->applyPeriodFilter($query, $filter);
    }

    private function makeJournalItemsQuery(StatementFilterDTO $filter, bool $withOrdering = true): Builder
    {
        $query = $this->makeFilteredItemQuery($filter)
            ->select([
                'fii.id',
                'fi.accounting_date',
                'fi.id as invoice_id',
                'fi.invoice_no',
                'fi.journal_name',
                'fi.reference',
                'fi.entry_type',
                'fii.account_code',
                'fii.partner_name',
                'fii.label',
                'fii.asset_category',
                'fii.analytic_distribution',
                'fii.debit',
                'fii.credit',
                'fii.meta',
                'fii.sort_order',
            ])
            ->selectRaw("COALESCE(fa.name, fii.label, fii.account_code) as account_name");

        if ($this->hasFinanceInvoiceCategoryColumn()) {
            $query->addSelect('fi.category_id');
        } else {
            $query->selectRaw('NULL as category_id');
        }

        if ($this->canJoinFinanceCategories()) {
            $query->addSelect('fc.name as category_name');
        } else {
            $query->selectRaw('NULL as category_name');
        }

        $this->applyJournalItemFilters($query, $filter);

        if ($withOrdering) {
            $query
                ->orderByDesc('fi.accounting_date')
                ->orderByDesc('fi.invoice_no')
                ->orderBy('fii.sort_order')
                ->orderBy('fii.id');
        }

        return $query;
    }

    private function applyJournalItemFilters(Builder $query, StatementFilterDTO $filter): Builder
    {
        if (!empty($filter->search)) {
            $this->applyJournalSearchFilter($query, $filter->search);
        }

        if (!empty($filter->selectedIds)) {
            $query->whereIn('fii.id', $filter->selectedIds);
        }

        return $query;
    }

    private function applyPeriodFilter(Builder $query, StatementFilterDTO $filter): Builder
    {
        if (!empty($filter->startDate) || !empty($filter->endDate)) {
            if (!empty($filter->startDate)) {
                $query->whereDate('fi.accounting_date', '>=', $filter->startDate);
            }

            if (!empty($filter->endDate)) {
                $query->whereDate('fi.accounting_date', '<=', $filter->endDate);
            }
        } else {
            if (!empty($filter->reportDate)) {
                $query->whereDate('fi.accounting_date', $filter->reportDate);
            }

            if ($filter->year !== null) {
                $query->whereYear('fi.accounting_date', $filter->year);
            }

            if ($filter->month !== null) {
                $query->whereMonth('fi.accounting_date', $filter->month);
            }
        }

        if (!empty($filter->accountCode)) {
            $query->where('fii.account_code', $filter->accountCode);
        }

        $this->applyInvoiceCategoryFilter($query, $filter);

        return $query;
    }

    private function applyInvoicePeriodFilter(Builder $query, StatementFilterDTO $filter): Builder
    {
        if (!empty($filter->startDate) || !empty($filter->endDate)) {
            if (!empty($filter->startDate)) {
                $query->whereDate('fi.accounting_date', '>=', $filter->startDate);
            }

            if (!empty($filter->endDate)) {
                $query->whereDate('fi.accounting_date', '<=', $filter->endDate);
            }
        } else {
            if (!empty($filter->reportDate)) {
                $query->whereDate('fi.accounting_date', $filter->reportDate);
            }

            if ($filter->year !== null) {
                $query->whereYear('fi.accounting_date', $filter->year);
            }

            if ($filter->month !== null) {
                $query->whereMonth('fi.accounting_date', $filter->month);
            }
        }

        $this->applyInvoiceCategoryFilter($query, $filter);

        return $query;
    }

    private function applyInvoiceCategoryFilter(Builder $query, StatementFilterDTO $filter): Builder
    {
        if (empty($filter->categoryId)) {
            return $query;
        }

        if (!$this->hasFinanceInvoiceCategoryColumn()) {
            return $query->whereRaw('1 = 0');
        }

        $categoryIds = app(FinanceCategoryScopeService::class)->idsFor($filter->categoryId);

        return $query->whereIn('fi.category_id', $categoryIds);
    }

    private function canJoinFinanceCategories(): bool
    {
        return $this->hasFinanceInvoiceCategoryColumn()
            && $this->hasTable('finance_categories');
    }

    private function hasFinanceInvoiceCategoryColumn(): bool
    {
        return $this->hasColumn('finance_invoices', 'category_id');
    }

    private function hasTable(string $table): bool
    {
        $cacheKey = 'table:' . $table;

        if (!array_key_exists($cacheKey, $this->schemaCache)) {
            $this->schemaCache[$cacheKey] = Schema::hasTable($table);
        }

        return $this->schemaCache[$cacheKey];
    }

    private function hasColumn(string $table, string $column): bool
    {
        $cacheKey = 'column:' . $table . ':' . $column;

        if (!array_key_exists($cacheKey, $this->schemaCache)) {
            $this->schemaCache[$cacheKey] = Schema::hasColumn($table, $column);
        }

        return $this->schemaCache[$cacheKey];
    }

    private function applyJournalSearchFilter(Builder $query, string $search): Builder
    {
        $keyword = trim($search);
        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $nestedQuery) use ($keyword): void {
            $likeKeyword = '%' . $keyword . '%';

            $nestedQuery
                ->where('fi.invoice_no', 'like', $likeKeyword)
                ->orWhere('fi.journal_name', 'like', $likeKeyword)
                ->orWhere('fi.reference', 'like', $likeKeyword)
                ->orWhere('fii.account_code', 'like', $likeKeyword)
                ->orWhere('fa.name', 'like', $likeKeyword)
                ->orWhere('fii.partner_name', 'like', $likeKeyword)
                ->orWhere('fii.label', 'like', $likeKeyword)
                ->orWhere('fii.analytic_distribution', 'like', $likeKeyword);
        });
    }

    private function resolveBalanceSheetSection(string $financeType, bool $hasAssetRecord): ?string
    {
        $normalizedType = strtoupper(trim($financeType));

        if ($normalizedType === FinanceAccount::TYPE_KAS) {
            return 'kas';
        }

        if ($normalizedType === FinanceAccount::TYPE_PIUTANG) {
            return 'piutang';
        }

        if ($normalizedType === FinanceAccount::TYPE_ASET || $hasAssetRecord) {
            return 'aset';
        }

        if (in_array($normalizedType, FinanceAccount::liabilityTypes(), true)) {
            return 'liabilitas';
        }

        return null;
    }

    private function resolveProfitLossSection(string $financeType): ?string
    {
        $normalizedType = strtoupper(trim($financeType));

        if (in_array($normalizedType, FinanceAccount::incomeTypes(), true)) {
            return 'income';
        }

        if ($normalizedType === FinanceAccount::TYPE_PENGELUARAN) {
            return 'expense';
        }

        return null;
    }

    /**
     * @return array{
     *   statement_label:string,
     *   section_label:string,
     *   summary_key:string,
     *   reason:string
     * }
     */
    private function describeStatementPlacement(string $financeType, bool $hasAssetRecord): array
    {
        $normalizedType = strtoupper(trim($financeType));
        $profitLossSection = $this->resolveProfitLossSection($normalizedType);

        if ($profitLossSection !== null) {
            return [
                'statement_label' => 'Laba Rugi',
                'section_label' => $profitLossSection === 'income' ? 'Pemasukan' : 'Pengeluaran',
                'summary_key' => 'profit_loss_count',
                'reason' => 'Akun ini saat ini sudah dibaca sebagai akun laporan laba rugi.',
            ];
        }

        if ($normalizedType === FinanceAccount::TYPE_EKUITAS) {
            return [
                'statement_label' => 'Di Luar Lembar Saldo & Laba Rugi',
                'section_label' => 'Ekuitas',
                'summary_key' => 'other_count',
                'reason' => 'Tipe akun ekuitas belum dimasukkan ke lembar saldo maupun laba rugi.',
            ];
        }

        if ($normalizedType === '' && $hasAssetRecord) {
            return [
                'statement_label' => 'Lembar Saldo',
                'section_label' => 'Aset',
                'summary_key' => 'other_count',
                'reason' => 'Akun terhubung ke aset, tetapi belum memiliki tipe akun finance yang jelas.',
            ];
        }

        if ($normalizedType === '') {
            return [
                'statement_label' => 'Belum Terpetakan',
                'section_label' => 'Perlu dipilih manual',
                'summary_key' => 'unmapped_count',
                'reason' => 'Akun belum punya tipe finance sehingga belum bisa diarahkan ke lembar saldo atau laba rugi.',
            ];
        }

        return [
            'statement_label' => 'Belum Terpetakan',
            'section_label' => str_replace('_', ' ', $normalizedType),
            'summary_key' => 'unmapped_count',
            'reason' => 'Tipe akun saat ini belum dipakai oleh logika lembar saldo atau laba rugi.',
        ];
    }

    private function resolveNormalSide(string $financeType): string
    {
        if (
            in_array($financeType, FinanceAccount::liabilityTypes(), true)
            || in_array($financeType, FinanceAccount::incomeTypes(), true)
            || $financeType === FinanceAccount::TYPE_EKUITAS
        ) {
            return 'CREDIT';
        }

        return 'DEBIT';
    }

    private function calculateDebitNormalBalance(mixed $debit, mixed $credit): float
    {
        return round((float) $debit - (float) $credit, 2);
    }

    private function calculateCreditNormalBalance(mixed $debit, mixed $credit): float
    {
        return round((float) $credit - (float) $debit, 2);
    }

    private function hasMeaningfulAmount(float $amount): bool
    {
        return abs($amount) >= 0.01;
    }
}
