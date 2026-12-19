<?php

namespace Tests\Feature;

use App\DTOs\Finance\StatementFilterDTO;
use App\Enums\User\UserRole;
use App\Models\User;
use App\Services\Finance\FinanceImportedStatementService;
use App\Services\Finance\FinancialStatementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Regresi untuk laporan Lembar Saldo, Laba Rugi, dan Buku Besar:
 * - halaman tetap bisa dibuka (query batch impor tanpa GROUP BY batches.* yang ditolak MariaDB),
 * - data kategori SMK sejak Juni 2026 tidak "hilang" saat periode yang dipilih lebih baru,
 * - Buku Besar membaca jurnal faktur terposting dan membawa SALDO AWAL.
 */
class FinanceStatementSmkRegressionTest extends TestCase
{
    use RefreshDatabase;

    private string $smkId;

    private string $otherId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->smkId = (string) Str::uuid();
        $this->otherId = (string) Str::uuid();

        DB::table('finance_categories')->insert([
            ['id' => $this->smkId, 'name' => 'SMK (uji regresi)', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['id' => $this->otherId, 'name' => 'Kategori lain (uji regresi)', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('finance_accounts')->insert([
            $this->account('T100.02.020', 'BSI - PENERIMAAN SMK', 'KAS', 1),
            $this->account('T800.01.020', 'UANG PENDAFTARAN SMK', 'PENGHASILAN_LAINNYA', 8),
        ]);

        // SMK: satu-satunya faktur terposting di Juni 2026.
        $this->postedInvoice($this->smkId, '2026-06-17', 'JMAS/2026/06/T001', 185000000);
        // Kategori lain punya faktur lebih baru (Desember 2026).
        $this->postedInvoice($this->otherId, '2026-12-01', 'JMAS/2026/12/T001', 5000000);

        DB::table('finance_statement_batches')->insert([
            'id' => (string) Str::uuid(),
            'statement_type' => 'BALANCE_SHEET',
            'batch_name' => 'LEMBAR SALDO TEST',
            'source_type' => 'IMPORT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_batch_options_query_has_no_group_by_and_returns_counts(): void
    {
        DB::enableQueryLog();
        $options = app(FinanceImportedStatementService::class)->getBatchOptions('BALANCE_SHEET');
        $sql = collect(DB::getQueryLog())->pluck('query')->implode("\n");

        $this->assertCount(1, $options);
        $this->assertSame(0, $options->first()['row_count'] ?? null);
        $this->assertStringNotContainsStringIgnoringCase('group by', $sql);
    }

    public function test_balance_sheet_and_profit_loss_pages_are_accessible(): void
    {
        $user = User::factory()->create(['role' => UserRole::FINANCE->value]);

        $this->actingAs($user)->get(route('finance.report.balance-sheet'))->assertOk();
        $this->actingAs($user)->get(route('finance.report.profit-loss'))->assertOk();
        $this->actingAs($user)->get(route('finance.report.general-ledger'))->assertOk();
    }

    public function test_default_period_follows_selected_category(): void
    {
        $user = User::factory()->create(['role' => UserRole::FINANCE->value]);

        $this->actingAs($user)
            ->get(route('finance.report.general-ledger', ['category_id' => $this->smkId]))
            ->assertOk()
            ->assertSee('JMAS/2026/06/T001');
    }

    public function test_balance_sheet_is_cumulative_up_to_period_end(): void
    {
        $filter = new StatementFilterDTO(
            periodType: 'MONTHLY',
            startDate: '2026-12-01',
            endDate: '2026-12-31',
            categoryId: $this->smkId,
        );

        $report = app(FinancialStatementService::class)->getBalanceSheetReport($filter);

        $this->assertEquals(185000000.0, $report['summary']['kas_total']);
    }

    public function test_general_ledger_carries_opening_balance_from_earlier_invoices(): void
    {
        $filter = new StatementFilterDTO(
            periodType: 'MONTHLY',
            startDate: '2026-12-01',
            endDate: '2026-12-31',
            categoryId: $this->smkId,
            perPage: 50,
        );

        $report = app(FinancialStatementService::class)->getGeneralLedgerReport($filter, false);
        $kas = collect($report['groups'])->firstWhere('account_code', 'T100.02.020');

        $this->assertNotNull($kas, 'Akun kas SMK harus tetap muncul di buku besar Desember.');
        $this->assertSame('SALDO AWAL', $kas['entries'][0]['invoice_no']);
        $this->assertEquals(185000000.0, $kas['closing_balance']);

        // Akun pendapatan tetap ikut karena masih dalam tahun buku yang sama.
        $income = collect($report['groups'])->firstWhere('account_code', 'T800.01.020');
        $this->assertNotNull($income);
        $this->assertEquals(185000000.0, $income['closing_balance']);
    }

    private function account(string $code, string $name, string $type, int $classNo): array
    {
        return [
            'id' => (string) Str::uuid(),
            'code' => $code,
            'name' => $name,
            'type' => $type,
            'class_no' => $classNo,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    private function postedInvoice(string $categoryId, string $date, string $number, float $amount): void
    {
        $invoiceId = (string) Str::uuid();

        DB::table('finance_invoices')->insert([
            'id' => $invoiceId,
            'category_id' => $categoryId,
            'invoice_no' => $number,
            'accounting_date' => $date,
            'entry_type' => 'INCOME',
            'journal_name' => 'J.TEST-Masuk',
            'status' => 'POSTED',
            'total_debit' => $amount,
            'total_credit' => $amount,
            'posted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('finance_invoice_items')->insert([
            [
                'invoice_id' => $invoiceId,
                'account_code' => 'T100.02.020',
                'label' => 'Penerimaan',
                'debit' => $amount,
                'credit' => 0,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'invoice_id' => $invoiceId,
                'account_code' => 'T800.01.020',
                'label' => 'Pendaftaran',
                'debit' => 0,
                'credit' => $amount,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
