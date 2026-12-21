@extends('layouts.app')

@section('content')
@php
    $periodType = strtoupper((string) ($filters['period_type'] ?? 'ALL'));
    $reportDate = $filters['report_date'] ?? null;
    $month = $filters['month'] ?? null;
    $year = $filters['year'] ?? null;
    $selectedCategoryId = $filters['category_id'] ?? null;
    $financeCategoryOptions = $financeCategoryOptions ?? collect();
    $selectedCategory = $selectedCategoryId ? $financeCategoryOptions->firstWhere('id', $selectedCategoryId) : null;
    $selectedCategoryLabel = $selectedCategory
        ? ($selectedCategory->name . (($selectedCategory->category_type ?? 'single') === 'group' ? ' (Gabungan)' : ''))
        : 'Semua kategori';
    $perPage = (int) ($filters['per_page'] ?? 10);
    $featureAccess = $featureAccess ?? [];
    $dashboardSummary = $dashboardSummary ?? [];
    $balanceSheetSummary = data_get($dashboardSummary, 'balance_sheet.summary', []);
    $balanceSheetUncategorized = (int) data_get($dashboardSummary, 'balance_sheet.uncategorized_count', 0);
    $profitLossSummary = data_get($dashboardSummary, 'profit_loss.totals', []);
    $generalLedgerSummary = data_get($dashboardSummary, 'general_ledger', []);
    $journalOverview = data_get($dashboardSummary, 'journal_overview', []);
    $journalOverviewLatestPostedAt = data_get($journalOverview, 'latest_posted_at')
        ? \Carbon\Carbon::parse((string) data_get($journalOverview, 'latest_posted_at'))->timezone(config('app.timezone'))->format('d/m/Y H:i:s')
        : '-';
@endphp

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --fd-blue: #2563eb;
        --fd-blue-dark: #1e3a8a;
        --fd-green: #059669;
        --fd-red: #dc2626;
        --fd-amber: #d97706;
        --fd-bg: #f0f4fd;
        --fd-card: #ffffff;
        --fd-text: #0f172a;
        --fd-muted: #64748b;
        --fd-border: rgba(37, 99, 235, 0.10);
        --fd-shadow: 0 10px 32px rgba(15, 23, 42, 0.08), 0 4px 14px rgba(37, 99, 235, 0.06);
        --fd-radius: 18px;
        --fd-radius-sm: 12px;
    }

    body, .content-wrapper { background: var(--fd-bg) !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
    .fd-wrap { color: var(--fd-text); }
    .fd-head { display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; margin-bottom:1.5rem; }
    .fd-head-main { display:flex; align-items:center; gap:.9rem; }
    .fd-head-icon { width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,var(--fd-blue),var(--fd-blue-dark)); color:#fff; box-shadow:var(--fd-shadow); }
    .fd-head h1 { margin:0; font-size:1.45rem; font-weight:800; color:var(--fd-text); }
    .fd-head p { margin:.15rem 0 0; font-size:.82rem; font-weight:500; color:var(--fd-muted); }
    .fd-actions-top { display:flex; gap:.55rem; flex-wrap:wrap; }
    .fd-btn { display:inline-flex; align-items:center; gap:.45rem; padding:.62rem 1rem; border-radius:12px; font-size:.82rem; font-weight:700; text-decoration:none; border:1px solid transparent; transition:.2s ease; }
    .fd-btn:hover { text-decoration:none; transform:translateY(-1px); }
    .fd-btn-primary { background:linear-gradient(135deg,var(--fd-blue),#3b82f6); color:#fff; box-shadow:0 8px 22px rgba(37,99,235,.24); }
    .fd-btn-muted { background:#fff; color:var(--fd-muted); border-color:var(--fd-border); }
    .fd-card, .fd-hero, .fd-feature-card { background:var(--fd-card); border:1px solid var(--fd-border); border-radius:var(--fd-radius); box-shadow:var(--fd-shadow); }
    .fd-card-head { padding:1rem 1.15rem; border-bottom:1px solid var(--fd-border); display:flex; justify-content:space-between; align-items:center; gap:.75rem; flex-wrap:wrap; }
    .fd-card-title { display:flex; align-items:center; gap:.6rem; font-size:.9rem; font-weight:700; }
    .fd-card-icon { width:32px; height:32px; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; background:rgba(37,99,235,.08); color:var(--fd-blue); }
    .fd-card-body { padding:1.1rem 1.15rem; }
    .fd-field { margin-bottom:1rem; }
    .fd-label { display:flex; align-items:center; gap:.35rem; margin-bottom:.4rem; color:var(--fd-muted); font-size:.7rem; font-weight:800; letter-spacing:.06em; text-transform:uppercase; }
    .fd-control { width:100%; border:1.5px solid rgba(148,163,184,.18); border-radius:var(--fd-radius-sm); padding:.65rem .85rem; font-size:.84rem; color:var(--fd-text); background:#fff; }
    .fd-control:focus { outline:none; border-color:rgba(37,99,235,.4); box-shadow:0 0 0 3px rgba(37,99,235,.12); }
    .fd-actions { display:flex; align-items:flex-end; gap:.55rem; margin-bottom:1rem; flex-wrap:wrap; }
    .fd-hero { padding:1.35rem; background:linear-gradient(135deg,#0f2f64 0%,#1e3a8a 55%,#2563eb 100%); color:#fff; min-height:100%; }
    .fd-hero small { display:inline-flex; align-items:center; gap:.35rem; padding:.32rem .7rem; border-radius:999px; background:rgba(255,255,255,.12); font-size:.72rem; font-weight:700; }
    .fd-hero strong { display:block; margin-top:.9rem; font-size:2.5rem; line-height:1; }
    .fd-hero p { margin:.35rem 0 1rem; color:rgba(255,255,255,.82); font-size:.82rem; }
    .fd-hero a { display:inline-flex; align-items:center; gap:.45rem; color:#fff; font-weight:700; text-decoration:none; }
    .fd-feature-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:1rem; margin:1.2rem 0; }
    .fd-feature-card { padding:1.1rem 1.15rem; }
    .fd-feature-top { display:flex; justify-content:space-between; align-items:center; gap:.75rem; margin-bottom:.9rem; }
    .fd-feature-title { display:flex; align-items:center; gap:.6rem; font-size:.9rem; font-weight:800; }
    .fd-feature-icon { width:34px; height:34px; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; background:rgba(37,99,235,.08); color:var(--fd-blue); }
    .fd-badge { display:inline-flex; align-items:center; gap:.35rem; border-radius:999px; padding:.26rem .7rem; font-size:.68rem; font-weight:800; background:rgba(37,99,235,.10); color:var(--fd-blue); }
    .fd-mini-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.7rem; }
    .fd-mini-item { background:#f8fbff; border:1px solid rgba(148,163,184,.12); border-radius:12px; padding:.75rem .8rem; }
    .fd-mini-label { color:var(--fd-muted); font-size:.68rem; font-weight:800; letter-spacing:.06em; text-transform:uppercase; margin-bottom:.25rem; }
    .fd-mini-value { color:var(--fd-text); font-size:.86rem; font-weight:800; line-height:1.35; }
    .fd-mini-value.green { color:var(--fd-green); } .fd-mini-value.red { color:var(--fd-red); } .fd-mini-value.blue { color:var(--fd-blue); }
    .fd-mini-note { margin-top:.85rem; color:var(--fd-muted); font-size:.76rem; font-weight:500; }
    .fd-feature-actions { display:flex; align-items:center; gap:.65rem; flex-wrap:wrap; margin-top:1rem; }
    .fd-feature-btn { display:inline-flex; align-items:center; gap:.45rem; padding:.55rem .95rem; border-radius:10px; font-size:.78rem; font-weight:700; text-decoration:none; border:1px solid transparent; transition:.2s ease; }
    .fd-feature-btn:hover { text-decoration:none; transform:translateY(-1px); }
    .fd-feature-btn.primary { background:linear-gradient(135deg,var(--fd-blue),#3b82f6); color:#fff; box-shadow:0 6px 18px rgba(37,99,235,.2); }
    .fd-feature-btn.muted { background:#fff; color:var(--fd-muted); border-color:var(--fd-border); }
    .fd-table { width:100%; border-collapse:collapse; }
    .fd-table th { background:#f8fbff; color:var(--fd-muted); font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; padding:.75rem 1rem; border-bottom:1px solid var(--fd-border); }
    .fd-table td { padding:.8rem 1rem; font-size:.82rem; color:#334155; border-bottom:1px solid rgba(148,163,184,.12); vertical-align:middle; }
    .fd-table tbody tr:last-child td { border-bottom:none; }
    .fd-table tbody tr:hover td { background:rgba(37,99,235,.03); }
    .fd-amount { font-weight:800; white-space:nowrap; color:var(--fd-blue); }
    .fd-user { display:inline-flex; align-items:center; gap:.55rem; }
    .fd-user-avatar { width:28px; height:28px; border-radius:50%; background:rgba(37,99,235,.10); color:var(--fd-blue); display:inline-flex; align-items:center; justify-content:center; font-size:.72rem; font-weight:800; }
    .fd-empty { padding:2.5rem 1rem; text-align:center; color:var(--fd-muted); }
    .fd-empty i { font-size:2.2rem; margin-bottom:.8rem; color:rgba(37,99,235,.28); }
    .fd-footer { padding:.95rem 1rem; border-top:1px solid var(--fd-border); background:#fafcff; }
    .fd-footer .pagination { margin:0; }
    body.dark-mode,
    body.dark-mode .content-wrapper { background: var(--app-bg) !important; }
    body.dark-mode .fd-wrap,
    body.dark-mode .fd-card,
    body.dark-mode .fd-feature-card,
    body.dark-mode .fd-head,
    body.dark-mode .fd-hero {
        color: var(--app-text) !important;
    }
    body.dark-mode .fd-card,
    body.dark-mode .fd-feature-card,
    body.dark-mode .fd-footer {
        background: var(--app-surface) !important;
        border-color: var(--app-border) !important;
        box-shadow: var(--app-shadow) !important;
    }
    body.dark-mode .fd-card-head,
    body.dark-mode .fd-mini-item,
    body.dark-mode .fd-table th,
    body.dark-mode .fd-footer {
        background: var(--app-surface-soft) !important;
        border-color: var(--app-border) !important;
    }
    body.dark-mode .fd-head h1,
    body.dark-mode .fd-card-title,
    body.dark-mode .fd-feature-title,
    body.dark-mode .fd-mini-value,
    body.dark-mode .fd-empty div[style*='font-weight:700'],
    body.dark-mode .fd-user strong {
        color: var(--app-text) !important;
    }
    body.dark-mode .fd-head p,
    body.dark-mode .fd-label,
    body.dark-mode .fd-mini-label,
    body.dark-mode .fd-mini-note,
    body.dark-mode .fd-table th,
    body.dark-mode .fd-empty,
    body.dark-mode .fd-card-head span[style*='font-size:0.75rem'] {
        color: var(--app-text-muted) !important;
    }
    body.dark-mode .fd-control,
    body.dark-mode .fd-btn-muted,
    body.dark-mode .fd-feature-btn.muted {
        background: var(--app-surface-soft) !important;
        border-color: var(--app-border) !important;
        color: var(--app-text) !important;
    }
    body.dark-mode .fd-control:focus {
        background: var(--app-surface) !important;
        border-color: rgba(96, 165, 250, 0.36) !important;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.14) !important;
    }
    body.dark-mode .fd-control option {
        background: var(--app-surface) !important;
        color: var(--app-text) !important;
    }
    body.dark-mode .fd-table td {
        border-color: var(--app-border) !important;
        color: var(--app-text-soft) !important;
    }
    body.dark-mode .fd-table tbody tr:hover td {
        background: var(--app-row-hover) !important;
    }
    body.dark-mode .fd-hero {
        background: linear-gradient(135deg, #0f172a 0%, #172554 55%, #1d4ed8 100%) !important;
        box-shadow: var(--app-shadow) !important;
        border-color: rgba(96, 165, 250, 0.12) !important;
    }
    body.dark-mode .fd-hero p,
    body.dark-mode .fd-hero small {
        color: rgba(226, 232, 240, 0.86) !important;
    }
    body.dark-mode .fd-feature-btn.muted:hover,
    body.dark-mode .fd-btn-muted:hover {
        background: var(--app-surface) !important;
        color: var(--app-text) !important;
    }
    body.dark-mode .fd-footer .page-link {
        background: var(--app-surface-soft) !important;
        border-color: var(--app-border) !important;
        color: var(--app-text-soft) !important;
    }
    body.dark-mode .fd-footer .page-item.active .page-link {
        background: var(--app-accent) !important;
        border-color: var(--app-accent) !important;
        color: #fff !important;
    }
    @media (max-width: 768px) { .fd-mini-grid { grid-template-columns:1fr; } }
</style>

<div class="fd-wrap">
    <div class="fd-head">
        <div class="fd-head-main">
            <div class="fd-head-icon"><i class="fas fa-chart-pie"></i></div>
            <div>
                <h1>{{ __('app.finance.dashboard_title') }}</h1>
                <p>{{ __('app.finance.dashboard_subtitle') }}</p>
            </div>
        </div>
        <div class="fd-actions-top">
            @permission('finance_report.generate')
<a href="{{ route('finance.report.index') }}" class="fd-btn fd-btn-primary"><i class="fas fa-plus"></i> {{ __('app.finance.input_report') }}</a>
@endpermission
            <a href="{{ route('finance.invoice.index') }}" class="fd-btn fd-btn-muted"><i class="fas fa-file-invoice-dollar"></i> {{ __('app.finance.invoices_journals') }}</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="fd-card">
                <div class="fd-card-head">
                    <div class="fd-card-title"><span class="fd-card-icon"><i class="fas fa-filter"></i></span><span>{{ __('app.finance.period_filter') }}</span></div>
                </div>
                <div class="fd-card-body">
                    <form method="GET" action="{{ route('finance.dashboard') }}">
                        <div class="row">
                            <div class="col-md-2 fd-field">
                                <label class="fd-label" for="dashboard_period_type"><i class="fas fa-layer-group"></i> {{ __('app.finance.period') }}</label>
                                <select name="period_type" id="dashboard_period_type" class="fd-control">
                                    <option value="ALL" {{ $periodType === 'ALL' ? 'selected' : '' }}>{{ __('app.finance.all') }}</option>
                                    <option value="DAILY" {{ $periodType === 'DAILY' ? 'selected' : '' }}>{{ __('app.finance.daily') }}</option>
                                    <option value="MONTHLY" {{ $periodType === 'MONTHLY' ? 'selected' : '' }}>{{ __('app.finance.monthly') }}</option>
                                    <option value="YEARLY" {{ $periodType === 'YEARLY' ? 'selected' : '' }}>{{ __('app.finance.yearly') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3 fd-field">
                                <label class="fd-label" for="dashboard_category_id"><i class="fas fa-tags"></i> Kategori Finance</label>
                                <select name="category_id" id="dashboard_category_id" class="fd-control">
                                    <option value="">Semua kategori</option>
                                    @foreach($financeCategoryOptions as $category)
                                        <option value="{{ $category->id }}" {{ (string) $selectedCategoryId === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}{{ ($category->category_type ?? 'single') === 'group' ? ' (Gabungan)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 fd-field" id="dashboard_report_date_group">
                                <label class="fd-label" for="dashboard_report_date"><i class="fas fa-calendar-day"></i> {{ __('app.finance.date') }}</label>
                                <input type="date" name="report_date" id="dashboard_report_date" class="fd-control" value="{{ $reportDate }}">
                            </div>
                            <div class="col-md-2 fd-field" id="dashboard_month_group">
                                <label class="fd-label" for="dashboard_month"><i class="fas fa-calendar-week"></i> {{ __('app.finance.month') }}</label>
                                <select name="month" id="dashboard_month" class="fd-control">
                                    @for($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ (int) $month === $m ? 'selected' : '' }}>{{ str_pad((string) $m, 2, '0', STR_PAD_LEFT) }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-2 fd-field" id="dashboard_year_group">
                                <label class="fd-label" for="dashboard_year"><i class="fas fa-calendar-alt"></i> {{ __('app.finance.year') }}</label>
                                <input type="number" name="year" id="dashboard_year" class="fd-control" min="1900" max="2100" value="{{ $year }}">
                            </div>
                            <div class="col-md-2 fd-field">
                                <label class="fd-label" for="dashboard_per_page"><i class="fas fa-list-ol"></i> {{ __('app.finance.snapshot') }}</label>
                                <select name="per_page" id="dashboard_per_page" class="fd-control">
                                    @foreach([5, 10, 20, 50] as $size)
                                        <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 fd-actions">
                                <button type="submit" class="fd-btn fd-btn-primary"><i class="fas fa-search"></i> {{ __('app.finance.filter') }}</button>
                                <a href="{{ route('finance.dashboard') }}" class="fd-btn fd-btn-muted"><i class="fas fa-redo"></i> {{ __('app.finance.reset') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="fd-hero">
                <small><i class="fas fa-file-invoice-dollar"></i> {{ __('app.finance.total_posted_invoice_amount') }} | {{ $selectedCategoryLabel }}</small>
                <strong>Rp {{ number_format((float) data_get($journalOverview, 'total_posted_nominal', 0), 2, ',', '.') }}</strong>
                <p>
                    {{ __('app.finance.posted_invoice_summary', [
                        'count' => number_format((int) data_get($journalOverview, 'posted_invoice_count', 0), 0, ',', '.'),
                        'date' => $journalOverviewLatestPostedAt,
                    ]) }}
                </p>
                <a href="{{ route('finance.invoice.index') }}"><i class="fas fa-arrow-right"></i> {{ __('app.finance.open_invoices_journals') }}</a>
            </div>
        </div>
    </div>

    <div class="fd-feature-grid">
        <div class="fd-feature-card">
            <div class="fd-feature-top">
                <div class="fd-feature-title"><span class="fd-feature-icon" style="color:var(--fd-blue);"><i class="fas fa-wallet"></i></span><span>{{ __('app.finance.journal_summary') }}</span></div>
                <span class="fd-badge"><i class="fas fa-book-open"></i> {{ __('app.finance.journal_based') }}</span>
            </div>
            <div class="fd-mini-grid">
                <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.journal_balance') }}</div><div class="fd-mini-value blue">Rp {{ number_format((float) data_get($journalOverview, 'journal_balance', 0), 2, ',', '.') }}</div></div>
                <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.total_nominal') }}</div><div class="fd-mini-value">Rp {{ number_format((float) data_get($journalOverview, 'total_posted_nominal', 0), 2, ',', '.') }}</div></div>
                <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.posted_invoices') }}</div><div class="fd-mini-value">{{ number_format((int) data_get($journalOverview, 'posted_invoice_count', 0), 0, ',', '.') }}</div></div>
                <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.last_updated') }}</div><div class="fd-mini-value" style="font-size:.76rem;">{{ $journalOverviewLatestPostedAt }}</div></div>
            </div>
            <div class="fd-mini-note">{{ __('app.finance.journal_values_note') }}</div>
            <div class="fd-feature-actions">
                <a href="{{ route('finance.invoice.index') }}" class="fd-feature-btn primary">
                    <i class="fas fa-file-invoice-dollar"></i> {{ __('app.finance.open_journal') }}
                </a>
                @if(!empty($featureAccess['general_ledger']))
                    <a href="{{ route('finance.report.general-ledger', $filterQuery) }}" class="fd-feature-btn muted">
                        <i class="fas fa-book-open"></i> {{ __('app.finance.general_ledger') }}
                    </a>
                @endif
            </div>
        </div>

        @if(!empty($featureAccess['balance_sheet']))
            <div class="fd-feature-card">
                <div class="fd-feature-top">
                    <div class="fd-feature-title"><span class="fd-feature-icon" style="color:var(--fd-amber);"><i class="fas fa-balance-scale"></i></span><span>{{ __('app.finance.balance_sheet') }}</span></div>
                    <span class="fd-badge"><i class="fas fa-check-circle"></i> {{ __('app.finance.available') }}</span>
                </div>
                <div class="fd-mini-grid">
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.liabilities') }}</div><div class="fd-mini-value">Rp {{ number_format((float) ($balanceSheetSummary['liabilitas_total'] ?? 0), 2, ',', '.') }}</div></div>
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.receivables') }}</div><div class="fd-mini-value">Rp {{ number_format((float) ($balanceSheetSummary['piutang_total'] ?? 0), 2, ',', '.') }}</div></div>
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.cash') }}</div><div class="fd-mini-value green">Rp {{ number_format((float) ($balanceSheetSummary['kas_total'] ?? 0), 2, ',', '.') }}</div></div>
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.assets') }}</div><div class="fd-mini-value blue">Rp {{ number_format((float) ($balanceSheetSummary['aset_total'] ?? 0), 2, ',', '.') }}</div></div>
                </div>
                <div class="fd-mini-note">
                    {{ __('app.finance.mapped_accounts', ['count' => number_format((int) ($balanceSheetSummary['account_count'] ?? 0), 0, ',', '.')]) }}
                    @if($balanceSheetUncategorized > 0)
                        {{ __('app.finance.uncategorized_balance_sheet', ['count' => number_format($balanceSheetUncategorized, 0, ',', '.')]) }}
                    @endif
                </div>
                <div class="fd-feature-actions">
                    <a href="{{ route('finance.report.balance-sheet', $filterQuery) }}" class="fd-feature-btn primary">
                        <i class="fas fa-eye"></i> {{ __('app.finance.view_detail') }}
                    </a>
                    <a href="{{ route('finance.report.balance-sheet.download', $filterQuery) }}" class="fd-feature-btn muted">
                        <i class="fas fa-file-pdf"></i> {{ __('app.finance.download_pdf') }}
                    </a>
                </div>
            </div>
        @endif

        @if(!empty($featureAccess['profit_loss']))
            <div class="fd-feature-card">
                <div class="fd-feature-top">
                    <div class="fd-feature-title"><span class="fd-feature-icon" style="color:var(--fd-green);"><i class="fas fa-chart-area"></i></span><span>{{ __('app.finance.profit_loss') }}</span></div>
                    <span class="fd-badge"><i class="fas fa-check-circle"></i> {{ __('app.finance.available') }}</span>
                </div>
                <div class="fd-mini-grid">
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.income') }}</div><div class="fd-mini-value green">Rp {{ number_format((float) ($profitLossSummary['income'] ?? 0), 2, ',', '.') }}</div></div>
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.expense') }}</div><div class="fd-mini-value red">Rp {{ number_format((float) ($profitLossSummary['expense'] ?? 0), 2, ',', '.') }}</div></div>
                    <div class="fd-mini-item" style="grid-column: span 2;"><div class="fd-mini-label">{{ __('app.finance.net_profit_loss') }}</div><div class="fd-mini-value {{ (float) ($profitLossSummary['net_result'] ?? 0) >= 0 ? 'green' : 'red' }}">Rp {{ number_format((float) ($profitLossSummary['net_result'] ?? 0), 2, ',', '.') }}</div></div>
                </div>
                <div class="fd-mini-note">{{ __('app.finance.profit_loss_note') }}</div>
                <div class="fd-feature-actions">
                    <a href="{{ route('finance.report.profit-loss', $filterQuery) }}" class="fd-feature-btn primary">
                        <i class="fas fa-eye"></i> {{ __('app.finance.view_detail') }}
                    </a>
                    <a href="{{ route('finance.report.profit-loss.download', $filterQuery) }}" class="fd-feature-btn muted">
                        <i class="fas fa-file-pdf"></i> {{ __('app.finance.download_pdf') }}
                    </a>
                </div>
            </div>
        @endif

        @if(!empty($featureAccess['general_ledger']))
            <div class="fd-feature-card">
                <div class="fd-feature-top">
                    <div class="fd-feature-title"><span class="fd-feature-icon"><i class="fas fa-book-open"></i></span><span>{{ __('app.finance.general_ledger') }}</span></div>
                    <span class="fd-badge"><i class="fas fa-check-circle"></i> {{ __('app.finance.available') }}</span>
                </div>
                <div class="fd-mini-grid">
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.accounts') }}</div><div class="fd-mini-value">{{ number_format((int) ($generalLedgerSummary['account_count'] ?? 0), 0, ',', '.') }}</div></div>
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.journal_rows') }}</div><div class="fd-mini-value">{{ number_format((int) ($generalLedgerSummary['entry_count'] ?? 0), 0, ',', '.') }}</div></div>
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.debit') }}</div><div class="fd-mini-value green">Rp {{ number_format((float) ($generalLedgerSummary['total_debit'] ?? 0), 2, ',', '.') }}</div></div>
                    <div class="fd-mini-item"><div class="fd-mini-label">{{ __('app.finance.credit') }}</div><div class="fd-mini-value red">Rp {{ number_format((float) ($generalLedgerSummary['total_credit'] ?? 0), 2, ',', '.') }}</div></div>
                </div>
                <div class="fd-mini-note">{{ __('app.finance.general_ledger_note') }}</div>
                <div class="fd-feature-actions">
                    <a href="{{ route('finance.report.general-ledger', $filterQuery) }}" class="fd-feature-btn primary">
                        <i class="fas fa-eye"></i> {{ __('app.finance.view_detail') }}
                    </a>
                    <a href="{{ route('finance.report.general-ledger.download', $filterQuery) }}" class="fd-feature-btn muted">
                        <i class="fas fa-file-pdf"></i> {{ __('app.finance.download_pdf') }}
                    </a>
                </div>
            </div>
        @endif
    </div>

    <div class="fd-card">
        <div class="fd-card-head">
            <div class="fd-card-title"><span class="fd-card-icon"><i class="fas fa-history"></i></span><span>{{ __('app.finance.finance_report_snapshots') }}</span></div>
            <div class="fd-actions-top">
                @permission('finance_balance_sheet.read')
                    <a href="{{ route('finance.report.balance-sheet', $filterQuery) }}" class="fd-btn fd-btn-muted"><i class="fas fa-balance-scale"></i> {{ __('app.finance.balance_sheet') }}</a>
                @endpermission
                @permission('finance_profit_loss.read')
                    <a href="{{ route('finance.report.profit-loss', $filterQuery) }}" class="fd-btn fd-btn-muted"><i class="fas fa-chart-area"></i> {{ __('app.finance.profit_loss') }}</a>
                @endpermission
                @permission('finance_general_ledger.read')
                    <a href="{{ route('finance.report.general-ledger', $filterQuery) }}" class="fd-btn fd-btn-muted"><i class="fas fa-book-open"></i> {{ __('app.finance.general_ledger') }}</a>
                @endpermission
            </div>
        </div>

        <div class="table-responsive">
            <table class="fd-table">
                <thead>
                    <tr>
                        <th>{{ __('app.finance.period') }}</th>
                        <th>{{ __('app.finance.type') }}</th>
                        <th>{{ __('app.finance.version') }}</th>
                        <th>{{ __('app.finance.opening_balance') }}</th>
                        <th>{{ __('app.finance.ending_balance') }}</th>
                        <th>{{ __('app.finance.generated_at') }}</th>
                        <th>{{ __('app.finance.generated_by') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        @php
                            $period = $report->period;
                            $rowPeriodType = strtoupper((string) ($period->period_type ?? $report->report_type));
                            if ($rowPeriodType === 'DAILY') {
                                $periodLabel = optional($period?->start_date)->format('d/m/Y') ?? '-';
                            } elseif ($rowPeriodType === 'YEARLY') {
                                $periodLabel = (string) ($period->year ?? '-');
                            } else {
                                $periodLabel = sprintf('%02d/%04d', (int) ($period->month ?? 0), (int) ($period->year ?? 0));
                            }
                        @endphp
                        <tr>
                            <td><strong>{{ $periodLabel }}</strong></td>
                            <td><span class="fd-badge">{{ $rowPeriodType }}</span></td>
                            <td><span class="fd-badge" style="background:rgba(245,158,11,.12);color:var(--fd-amber);">v{{ $report->version_no }}</span></td>
                            <td class="fd-amount">Rp {{ number_format((float) data_get($report->summary, 'opening_balance', 0), 2, ',', '.') }}</td>
                            <td class="fd-amount">Rp {{ number_format((float) data_get($report->summary, 'ending_balance', data_get($report->summary, 'net_result', 0)), 2, ',', '.') }}</td>
                            <td>
                                <div><strong>{{ optional($report->generated_at)->format('d/m/Y') ?? '-' }}</strong></div>
                                <div style="font-size:.74rem;color:var(--fd-muted);">{{ optional($report->generated_at)->format('H:i:s') ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="fd-user">
                                    <span class="fd-user-avatar">{{ strtoupper(substr($report->user?->name ?? '?', 0, 1)) }}</span>
                                    <span>{{ $report->user?->name ?? '-' }}</span>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="fd-empty">
                                    <i class="fas fa-inbox"></i>
                                    <div style="font-weight:700;color:var(--fd-text);margin-bottom:.35rem;">{{ __('app.finance.no_finance_snapshots') }}</div>
                                    <div>{{ __('app.finance.no_finance_snapshots_note') }}</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="fd-footer">{{ $reports->appends(request()->query())->links() }}</div>
    </div>
</div>
@endsection

@section('js')
<script>
    (function () {
        const periodTypeInput = document.getElementById('dashboard_period_type');
        const reportDateGroup = document.getElementById('dashboard_report_date_group');
        const reportDateInput = document.getElementById('dashboard_report_date');
        const monthGroup = document.getElementById('dashboard_month_group');
        const monthInput = document.getElementById('dashboard_month');
        const yearGroup = document.getElementById('dashboard_year_group');
        const yearInput = document.getElementById('dashboard_year');

        if (!periodTypeInput || !reportDateGroup || !monthGroup || !yearGroup) return;

        function syncDashboardFilters() {
            const periodType = periodTypeInput.value;
            const isAll = periodType === 'ALL';
            const isDaily = periodType === 'DAILY';
            const isMonthly = periodType === 'MONTHLY';
            const isYearly = periodType === 'YEARLY';

            reportDateGroup.style.display = isDaily ? '' : 'none';
            monthGroup.style.display = isMonthly ? '' : 'none';
            yearGroup.style.display = (isMonthly || isYearly) ? '' : 'none';

            if (reportDateInput) {
                reportDateInput.disabled = !isDaily;
                if (isAll) reportDateInput.value = '';
            }
            if (monthInput) monthInput.disabled = !isMonthly;
            if (yearInput) {
                yearInput.disabled = !(isMonthly || isYearly);
                if (isAll) yearInput.value = '';
            }
        }

        periodTypeInput.addEventListener('change', syncDashboardFilters);
        syncDashboardFilters();
    })();
</script>
@endsection
