# Data Integrity & Finance Report

**Audit date:** 2026-12-08  
**Databases:** `soy_ypik_re` (scratch QA), `soy_ypik` (production-like, read-only)

---

## 1. Schema inventory

| Metric | `soy_ypik` | `soy_ypik_re` |
|---|---:|---:|
| Tables | 82 | 82 |
| Columns | — | 996 |
| Foreign-key constraints | 116 | 116 |
| Migration rows | — | 105 |
| Users | 23 | seeded + 3 QA |
| Assets | 263 | 1 QA asset |
| GL entries | 3,445 | QA journal rows |
| Invoices | 802 | — |
| Access logs | 44,005 | — |

All tables use InnoDB.

### 1.1 Missing foreign keys and primary key

- **23 tables have no foreign keys**, including:
  - `assets`
  - `users`
  - `discussion_channels`
  - `otp_verifications`
  - `transaksi_kas_usaha`
- **`computer_components` has no primary key**; it relies on a composite/FK arrangement without a single-column PK.

Impact: orphan rows and inconsistent references are not prevented at the database layer. Application-level checks may mask the problem until a join or report fails. Add FKs/PK in safe, backwards-compatible migrations after backfilling/repairing orphans.

---

## 2. General ledger — **unbalanced imported batch** (R-09)

`finance_general_ledger_entries` in `soy_ypik`:

| Metric | Value |
|---|---:|
| Rows | 3,445 |
| Debit total | 244,518,687,672.00 |
| Credit total | 245,412,169,906.00 |
| Difference (debit − credit) | **-893,482,234.00** |
| Entry types | 3,405 `ENTRY`, 40 `OPENING` |
| Batch | `a289bdc9-af51-4edd-b6ca-5ccce0d7721b` |
| Batch name | `BUKU BESAR 2025 FIX` |
| Source file | `BUKU BESAR 2025 FIX.xlsx` |
| Sheet | `Buku Besar` |
| Imported year | 2025 |
| Imported at | 2026-08-19 21:33:03 |
| Parsed accounts | 98 (`meta`) |
| Zero-value rows | 40 |
| Negative rows | None |

The batch is an `IMPORT` batch. `FinanceGeneralLedgerService::importFromExcel()` parses the workbook and writes the batch/entries inside a transaction, but it does **not** reject a workbook whose debit and credit totals do not match. The report summary computes a `balance_gap`, so the application can display the imbalance, but it does not prevent posting/importing it.

**Impact:** the ledger is not self-balancing. Finance statements, audit comparisons, and reconciliations built on this batch are unreliable. This is a financial-integrity blocker.

**Required action:**

1. Reconcile the source workbook with the finance team; identify the missing/duplicated rows.
2. Add a hard import validation: total debit must equal total credit (within rounding tolerance) before commit.
3. Flag or block unbalanced batches in the UI; require an explicit override with audit trail if a legitimate opening difference exists.
4. Re-run the affected reports after correction.

---

## 3. Other finance tables

| Table | Rows | Observation |
|---|---:|---|
| `finance_journal_entries` | 0 | Empty; journal-item report has no data to exercise. |
| `finance_statement_batches` | 2 | Statement rows exist, but no journal entries. |
| `finance_statement_rows` | 102 | 102 rows across 2 batches. |
| `finance_invoices` | 802 | All `POSTED`; debit = credit = 82,632,299,761.81; balanced. |
| `finance_invoice_items` | 3,294 | — |
| `finance_invoice_notes` | 1,763 | — |
| `finance_periods` | 4 | 2026-02, 2026-03, 2026-05, 2026-06; all `OPEN`. |
| `finance_accounts` | 203 | — |
| `finance_account_logs` | 416 | — |
| `finance_asset_policies` | 3 | — |
| `finance_depreciation_runs` | 8 | — |
| `finance_depreciation_histories` | 3 | — |
| `finance_depreciation_calculation_logs` | 6 | — |
| `finance_reconciliation_snapshots` | 0 | Empty. |
| `finance_report_snapshots` | 0 | Empty. |
| `finance_report_snapshot_items` | 0 | Empty. |
| `finance_report_review_logs` | 0 | Empty. |

### 3.1 Period mismatch — **MEDIUM (R-28)**

The imported GL covers **2025-01-01 through 2025-12-31**, but `finance_periods` only contains **2026** monthly periods. This means the 2025 ledger does not have matching period records for reporting/locking. Either load the 2025 periods or explicitly treat the imported ledger as a standalone 2025 dataset.

### 3.2 Invoices are balanced (positive)

All 802 invoices are `POSTED` and the debit/credit totals match exactly at 82,632,299,761.81. This is a good sign for the invoice subledger, but it does not offset the GL imbalance.

---

## 4. Assets data quality (R-20)

`soy_ypik.assets`:

| Metric | Count |
|---|---:|
| Total assets | 263 |
| Missing/zero purchase price | 198 |
| Missing purchase year | 64 |
| Missing unit | 0 |

**Impact:** depreciation cannot be calculated for 75% of assets without a purchase price, and useful-life/year-based reports are incomplete. The depreciation module is technically present but not data-ready.

**Required action:** clean/import acquisition cost and purchase year, add required-field validation for new assets, and report the count of non-depreciable assets before enabling depreciation.

---

## 5. Role enum and seeder risk (R-06)

`app/Enums/User/UserRole.php` defines 13 roles:

`User`, `Admin`, `IT Support`, `Asset Manager`, `Finance`, `Pembina`, `Blasting`, `QC`, `Sistem Management`, `Admin Koperasi`, `Admin Pelunasan`, `Pengawas Koperasi`, `Anggota Koperasi`.

`database/seeders/UserSeeder.php` calls `syncRoleEnumForMySql()` before inserting users. That method runs:

```sql
ALTER TABLE users
MODIFY COLUMN role ENUM(
  'User','Admin','IT Support','Asset Manager','Finance',
  'Pembina','Blasting','QC','Sistem Management'
) NOT NULL DEFAULT 'User'
```

It drops the four koperasi roles. If this seeder is run against production, koperasi users can be truncated/coerced or the operation can fail. This is a destructive DDL hidden in a seeder.

**Required action:** remove the DDL from the seeder, manage the enum in forward migrations, and add a guard that refuses to run destructive seeders outside local/testing.

---

## 6. Depreciation calculation (R-29)

`DepreciationService::calculateStraightLine()`:

```php
$depreciationPerMonth = round(
    $dto->acquisitionCost / $dto->usefulLifeMonths,
    2
);
```

It does not cap the calculation by accumulated depreciation or residual value. The persistence path caps the monthly amount later, but the pure calculation can return a value that exceeds the remaining depreciable basis if called independently (e.g., previews, tests, future callers).

**Required action:** cap the result at the remaining depreciable amount and add unit tests for fully depreciated / residual-value cases.

---

## 7. QA data and cleanup

QA data was created only in `soy_ypik_re`:

- Users: `admin.koperasi@ypik.local`, `pengawas.koperasi@ypik.local`, `anggota.koperasi@ypik.local` (verified, password `Password-123!`).
- Member AGT-001; loan 6,000,000; simpanan Pokok/Wajib; journal rows; installment.
- Asset `11111111-1111-4111-8111-111111111111` with maintenance log/document rows.
- Active surat ketentuan `SKP-QA-001`.

The temporary QA test file, QA storage files, and caches were removed after the audit. The scratch database still contains the QA rows; it is disposable and isolated from `soy_ypik`.

---

## 8. Data-integrity priorities

1. Reconcile the 2025 GL batch and enforce import balance (R-09).
2. Remove the seeder enum DDL (R-06).
3. Backfill asset purchase price/year for depreciation readiness (R-20).
4. Add missing FKs/PK after orphan repair (R-21).
5. Load/verify 2025 periods or label the imported ledger as standalone (R-28).
6. Cap straight-line depreciation by remaining basis (R-29).
