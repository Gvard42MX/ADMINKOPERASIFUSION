@extends('layouts.app')

@section('content')
{{-- Developer note: this UI calculates straight-line depreciation and now
     posts the result into finance depreciation history plus journal entries.
     The useful-life input is still derived from the selected period range. --}}
@php
    $nowWib = now(config('app.timezone'));
    $financeCategoryOptions = $financeCategoryOptions ?? collect();
    $assetCategoryOptions = $assetCategoryOptions ?? collect(\App\Enums\Asset\AssetCategory::cases());
    $selectedFinanceCategoryId = old('category_id', $filters['category_id'] ?? request('category_id'));
    $selectedAssetCategory = old('asset_category', $filters['asset_category'] ?? request('asset_category'));
@endphp

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ── Design Tokens — Blue palette (matches Finance Dashboard & sidebar) ── */
    :root {
        --p1:        #3B82F6;
        --p2:        #2563EB;
        --p3:        #1D4ED8;
        --grad:      linear-gradient(135deg, #3B82F6 0%, #2563EB 55%, #1D4ED8 100%);
        --grad-hero: linear-gradient(135deg, #1E3A5F 0%, #1E40AF 55%, #2563EB 100%);
        --surface:   #FFFFFF;
        --surface-alt: #F8FAFF;
        --border:    #DBEAFE;
        --text:      #1E293B;
        --muted:     #64748B;
        --success:   #22C55E;
        --s-bg:      #F0FDF4;
        --s-b:       #BBF7D0;
        --warn:      #F59E0B;
        --w-bg:      #FFFBEB;
        --w-b:       #FDE68A;
        --danger:    #EF4444;
        --d-bg:      #FFF1F2;
        --d-b:       #FECDD3;
        --shadow:    0 4px 24px rgba(37,99,235,.09);
        --shadow-lg: 0 8px 32px rgba(37,99,235,.16);
        --radius:    18px;
        --radius-sm: 11px;
        --font:      'Plus Jakarta Sans', 'Nunito', 'Segoe UI', sans-serif;
    }

    .ad, .ad * {
        font-family: var(--font) !important;
        box-sizing: border-box;
    }

    /* Font Awesome protection */
    .ad .fas, .ad .far, .ad .fab {
        font-family: 'Font Awesome 5 Free' !important;
        font-style: normal !important;
        -webkit-font-smoothing: antialiased;
        display: inline-block;
        line-height: 1;
        vertical-align: middle;
    }

    /* ── Card ── */
    .ad-card {
        background: var(--surface);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        border: 1.5px solid var(--border);
        overflow: hidden;
        margin-bottom: 24px;
        transition: box-shadow .2s, transform .2s;
    }
    .ad-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-2px); }

    /* ── Card header ── */
    .ad-card-header {
        background: var(--grad);
        padding: 15px 22px;
        display: flex; align-items: center;
        justify-content: space-between; gap: 12px;
    }
    .ad-card-header-left { display: flex; align-items: center; gap: 12px; }
    .ad-card-header .hicon {
        width: 30px; height: 30px;
        background: rgba(255,255,255,.18);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .ad-card-header .hicon .fas { font-size: .88rem !important; color: #fff !important; }
    .ad-card-header h3 { margin: 0; font-size: 1rem; font-weight: 700; color: #fff; }

    /* Result card header — dark gradient */
    .ad-card-header-result { background: var(--grad-hero); }

    /* ── Card body ── */
    .ad-card-body { padding: 22px; }
    .ad-card-body-p0 { padding: 0; }

    /* ── Card footer ── */
    .ad-card-footer {
        padding: 14px 22px;
        background: var(--surface-alt);
        border-top: 1.5px solid var(--border);
    }

    /* ── Form groups ── */
    .ad-form-group { margin-bottom: 18px; }
    .ad-form-group label {
        display: flex; align-items: center; gap: 6px;
        font-size: .74rem; font-weight: 700;
        color: var(--muted); text-transform: uppercase;
        letter-spacing: .04em; margin-bottom: 6px;
    }
    .ad-form-group label .fas {
        font-size: .78rem !important;
        color: var(--p1) !important;
        width: 14px; text-align: center;
    }

    .ad-input, .ad-select {
        width: 100%;
        background: var(--surface-alt);
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        font-size: .9rem; color: var(--text);
        font-family: var(--font) !important;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        height: auto; appearance: auto;
    }
    .ad-input:focus, .ad-select:focus {
        border-color: var(--p1);
        box-shadow: 0 0 0 3px rgba(59,130,246,.14);
        background: #fff;
    }
    .ad-input[readonly] {
        background: #EFF6FF;
        color: var(--text);
        cursor: not-allowed;
    }
    .ad-input[type="number"] { -moz-appearance: textfield; }
    .ad-input[type="number"]::-webkit-outer-spin-button,
    .ad-input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; }

    /* Input group (Rp prefix) */
    .ad-input-group { display: flex; align-items: stretch; }
    .ad-input-group .ad-prefix {
        background: #EFF6FF;
        border: 1.5px solid var(--border);
        border-right: none;
        border-radius: var(--radius-sm) 0 0 var(--radius-sm);
        padding: 10px 14px;
        color: var(--p1); font-weight: 700; font-size: .9rem;
        display: flex; align-items: center;
        white-space: nowrap;
    }
    .ad-input-group .ad-input {
        border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
    }

    .ad-hint {
        font-size: .77rem; color: var(--muted);
        margin-top: 5px; display: flex; align-items: center; gap: 5px;
    }
    .ad-hint .fas { font-size: .72rem !important; color: var(--muted) !important; }

    /* ── Submit button ── */
    .ad-btn-submit {
        width: 100%;
        display: flex; align-items: center; justify-content: center; gap: 9px;
        padding: 12px 20px;
        background: var(--grad);
        color: #fff !important;
        border: none; border-radius: var(--radius-sm);
        font-size: .95rem; font-weight: 700;
        cursor: pointer;
        transition: transform .15s, box-shadow .15s;
        font-family: var(--font) !important;
    }
    .ad-btn-submit:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(37,99,235,.30); }
    .ad-btn-submit .fas { font-size: .92rem !important; color: #fff !important; }
    .ad-btn-submit:disabled { opacity: .65; pointer-events: none; }

    /* ── Result DL ── */
    .ad-result-list { margin: 0; }
    .ad-result-row {
        display: flex; align-items: center;
        padding: 11px 0;
        border-bottom: 1px dashed var(--border);
    }
    .ad-result-row:last-child { border-bottom: none; }
    .ad-result-label {
        flex: 0 0 52%;
        font-size: .84rem; font-weight: 600; color: var(--muted);
        display: flex; align-items: center; gap: 7px;
    }
    .ad-result-label .fas { font-size: .78rem !important; color: var(--p1) !important; width: 15px; text-align: center; }
    .ad-result-value {
        flex: 1;
        font-size: .9rem; font-weight: 700; color: var(--text);
        text-align: right;
    }

    /* pill chips inside result */
    .ad-chip {
        display: inline-flex; align-items: center;
        background: var(--grad);
        color: #fff !important;
        padding: 3px 13px; border-radius: 20px;
        font-size: .78rem; font-weight: 700;
    }

    /* ── Alerts ── */
    .ad-alert {
        border-radius: var(--radius-sm);
        padding: 12px 16px;
        font-size: .88rem; font-weight: 600;
        margin-bottom: 16px;
        display: flex; align-items: center; gap: 8px;
    }
    .ad-alert .fas { font-size: .88rem !important; }
    .ad-alert.d-none { display: none !important; }
    .ad-alert-success { background: var(--s-bg); color: #15803D; border: 1.5px solid var(--s-b); }
    .ad-alert-success .fas { color: #15803D !important; }
    .ad-alert-danger  { background: var(--d-bg); color: #BE123C; border: 1.5px solid var(--d-b); }
    .ad-alert-danger .fas  { color: #BE123C !important; }
    .ad-alert-warning { background: var(--w-bg); color: #92400E; border: 1.5px solid var(--w-b); }
    .ad-alert-warning .fas { color: #92400E !important; }

    /* ── Table ── */
    .ad-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .ad-table thead th {
        font-size: .71rem; font-weight: 800;
        text-transform: uppercase; letter-spacing: .05em;
        color: var(--muted); padding: 12px 16px;
        background: var(--surface-alt);
        border-bottom: 2px solid var(--border);
        white-space: nowrap;
    }
    .ad-table thead th .fas, .ad-table thead th .far {
        font-size: .72rem !important; color: var(--p1) !important;
        margin-right: 4px; opacity: .85;
    }
    .ad-table tbody tr { transition: background .15s; }
    .ad-table tbody tr:hover { background: #F0F6FF; }
    .ad-table tbody td {
        padding: 13px 16px; vertical-align: middle;
        border-bottom: 1px solid var(--border);
        font-size: .88rem; color: var(--text);
    }
    .ad-table tbody tr:last-child td { border-bottom: none; }

    .ad-badge {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--grad); color: #fff;
        padding: 3px 11px; border-radius: 20px;
        font-size: .73rem; font-weight: 700;
    }

    .ad-action-group {
        display: inline-flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .ad-action-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 9px;
        padding: 4px 8px;
        font-size: .72rem;
        font-weight: 700;
        text-decoration: none;
    }
    .ad-action-link:hover {
        text-decoration: none;
        color: #1e3a8a;
        background: #dbeafe;
    }

    .ad-asset-code { font-weight: 700; color: var(--text); }
    .ad-asset-sub  { font-size: .76rem; color: var(--muted); margin-top: 1px; }

    /* ── Empty state ── */
    .ad-empty { text-align: center; padding: 52px 24px; }
    .ad-empty .ei { font-size: 2.8rem; color: #BFDBFE; margin-bottom: 12px; display: block; }
    .ad-empty .ei .fas { font-size: 2.8rem !important; color: #BFDBFE !important; }
    .ad-empty p { color: var(--muted); font-size: .92rem; margin: 0; }

    /* ── Loading spinner ── */
    .btn-loading { position: relative; pointer-events: none; opacity: .7; }
    .btn-loading::after {
        content: '';
        position: absolute; width: 18px; height: 18px;
        top: 50%; left: 50%;
        margin: -9px 0 0 -9px;
        border: 2px solid #fff; border-top-color: transparent;
        border-radius: 50%;
        animation: adSpin .6s linear infinite;
    }
    @keyframes adSpin { to { transform: rotate(360deg); } }

    @media (max-width: 768px) {
        .ad-card-body { padding: 16px; }
        .ad-card-header { flex-direction: column; align-items: flex-start; }
    }
    body.dark-mode .ad {
        color: var(--app-text) !important;
    }

    body.dark-mode .ad-card {
        background: var(--app-surface) !important;
        border-color: var(--app-border) !important;
        box-shadow: var(--app-shadow) !important;
    }

    body.dark-mode .ad-card-footer,
    body.dark-mode .ad-table thead th {
        background: var(--app-surface-soft) !important;
        border-color: var(--app-border) !important;
    }

    body.dark-mode .ad-form-group label,
    body.dark-mode .ad-hint,
    body.dark-mode .ad-result-label,
    body.dark-mode .ad-asset-sub,
    body.dark-mode .ad-empty p {
        color: var(--app-text-muted) !important;
    }

    body.dark-mode .ad-input,
    body.dark-mode .ad-select {
        background: var(--app-surface-soft) !important;
        border-color: var(--app-border) !important;
        color: var(--app-text) !important;
    }

    body.dark-mode .ad-input:focus,
    body.dark-mode .ad-select:focus {
        background: var(--app-surface) !important;
        border-color: rgba(96, 165, 250, 0.36) !important;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.14) !important;
    }

    body.dark-mode .ad-input[readonly] {
        background: rgba(96, 165, 250, 0.08) !important;
        color: var(--app-text) !important;
    }

    body.dark-mode .ad-select option {
        background: var(--app-surface) !important;
        color: var(--app-text) !important;
    }

    body.dark-mode .ad-input-group .ad-prefix {
        background: var(--app-surface) !important;
        border-color: var(--app-border) !important;
        color: #93c5fd !important;
    }

    body.dark-mode .ad-result-row,
    body.dark-mode .ad-table tbody td {
        border-color: var(--app-border) !important;
        color: var(--app-text-soft) !important;
    }

    body.dark-mode .ad-result-value,
    body.dark-mode .ad-asset-code {
        color: var(--app-text) !important;
    }

    body.dark-mode .ad-table tbody tr:hover {
        background: var(--app-row-hover) !important;
    }

    body.dark-mode .ad-action-link {
        background: var(--app-surface-soft) !important;
        border-color: var(--app-border) !important;
        color: #93c5fd !important;
    }

    body.dark-mode .ad-action-link:hover {
        background: rgba(96, 165, 250, 0.12) !important;
        color: #dbeafe !important;
    }
</style>

<div class="ad">

    {{-- ── Brand Header ── --}}
    <div style="display:flex; align-items:center; gap:14px; margin-bottom:24px;">
        <div style="
            width:52px; height:52px;
            background: var(--grad);
            border-radius:14px;
            display:flex; align-items:center; justify-content:center;
            box-shadow: 0 4px 16px rgba(37,99,235,.28);
            flex-shrink:0;
        ">
            <i class="fas fa-calculator" style="font-size:1.35rem; color:#fff;"></i>
        </div>
        <div>
            <h1 style="font-size:1.3rem; font-weight:800; color:var(--text); margin:0 0 2px; line-height:1.2;">
                {{ __('app.finance.asset_depreciation') }}
            </h1>
            <p style="font-size:.8rem; color:var(--muted); font-weight:500; margin:0;">
                {{ __('app.finance.asset_depreciation_desc') }}
            </p>
        </div>
    </div>

    {{-- ══ Row 1 : Form + Result ══ --}}
    <div class="row">

        {{-- ── Form Kalkulasi ── --}}
        <div class="col-lg-6 col-md-12">
            <div class="ad-card">
                <div class="ad-card-header">
                    <div class="ad-card-header-left">
                        <span class="hicon"><i class="fas fa-calculator"></i></span>
                        <h3>{{ __('app.finance.straight_line_depreciation') }}</h3>
                    </div>
                </div>

                @permission('finance_depreciation.calculate')
<form id="depreciation-form" action="{{ route('finance.depreciation.calc') }}" method="POST">
                    @csrf
                    <div class="ad-card-body">

                        {{-- Kategori Finance --}}
                        <div class="ad-form-group">
                            <label for="category_id">
                                <i class="fas fa-tags"></i> {{ __('app.finance.finance_category') }}
                            </label>
                            <select id="category_id" name="category_id" class="ad-select" required>
                                <option value="">{{ __('app.finance.choose_finance_category') }}</option>
                                @foreach($financeCategoryOptions as $category)
                                    <option value="{{ $category->id }}" @selected($selectedFinanceCategoryId === $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="ad-hint">
                                <i class="fas fa-filter"></i>
                                {{ __('app.finance.depreciation_finance_category_hint') }}
                            </div>
                        </div>

                        {{-- Kategori Aset --}}
                        <div class="ad-form-group">
                            <label for="asset_category">
                                <i class="fas fa-layer-group"></i> {{ __('app.finance.asset_category_filter') }}
                            </label>
                            <select id="asset_category" name="asset_category" class="ad-select">
                                <option value="">{{ __('app.finance.all_asset_categories') }}</option>
                                @foreach($assetCategoryOptions as $assetCategory)
                                    <option value="{{ $assetCategory->value }}" @selected($selectedAssetCategory === $assetCategory->value)>
                                        {{ $assetCategory->label() }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="ad-hint">
                                <i class="fas fa-database"></i>
                                {{ __('app.finance.depreciation_asset_category_hint') }}
                            </div>
                        </div>

                        {{-- Asset --}}
                        <div class="ad-form-group">
                            <label for="asset_id">
                                <i class="fas fa-cube"></i> {{ __('app.finance.asset') }}
                            </label>
                            <select id="asset_id" name="asset_id" class="ad-select" required>
                                <option value="">{{ __('app.finance.select_asset_from_database') }}</option>
                                @foreach(($assets ?? collect()) as $asset)
                                    <option
                                        value="{{ $asset->id }}"
                                        data-asset-label="{{ $asset->display_label }}"
                                        data-asset-category="{{ $asset->category?->value }}"
                                        data-purchase-price="{{ $asset->purchase_price !== null ? number_format((float) $asset->purchase_price, 2, '.', '') : '' }}"
                                    >
                                        {{ $asset->display_label }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="ad-hint" id="asset_count_hint" data-template="{{ __('app.finance.total_assets_available', ['count' => '__COUNT__']) }}">
                                <i class="fas fa-database"></i>
                                {{ __('app.finance.total_assets_available', ['count' => ($assets ?? collect())->count()]) }}
                            </div>
                        </div>

                        {{-- Nilai Perolehan --}}
                        <div class="ad-form-group">
                            <label for="acquisition_cost">
                                <i class="fas fa-money-bill-wave"></i> {{ __('app.finance.acquisition_cost') }}
                            </label>
                            <div class="ad-input-group">
                                <span class="ad-prefix">Rp</span>
                                <input
                                    type="number" id="acquisition_cost" name="acquisition_cost"
                                    class="ad-input" min="0" step="0.01"
                                >
                            </div>
                            <div class="ad-hint" id="acquisition_cost_hint">
                                <i class="fas fa-magic"></i>
                                {{ __('app.finance.acquisition_cost_help') }}
                            </div>
                        </div>

                        {{-- Periode Manfaat --}}
                        <div class="form-row" style="gap:0 12px;">
                            <div class="ad-form-group col-md-6" style="padding:0;">
                                <label for="period_start">
                                    <i class="fas fa-calendar-alt"></i> {{ __('app.finance.period_from') }}
                                </label>
                                <input
                                    type="month" id="period_start" name="period_start"
                                    class="ad-input"
                                    value="{{ $nowWib->format('Y-m') }}" required
                                >
                            </div>
                            <div class="ad-form-group col-md-6" style="padding:0;">
                                <label for="period_end">
                                    <i class="fas fa-calendar-check"></i> {{ __('app.finance.period_to') }}
                                </label>
                                <input
                                    type="month" id="period_end" name="period_end"
                                    class="ad-input"
                                    value="{{ $nowWib->format('Y-m') }}" required
                                >
                            </div>
                        </div>

                        {{-- Umur Manfaat --}}
                        <div class="ad-form-group">
                            <label for="useful_life_months">
                                <i class="fas fa-clock"></i> {{ __('app.finance.useful_life_months') }}
                            </label>
                            <input
                                type="number" id="useful_life_months" name="useful_life_months"
                                class="ad-input" min="1" readonly required
                            >
                            <div class="ad-hint">
                                <i class="fas fa-magic"></i>
                                {{ __('app.finance.auto_useful_life_help') }}
                            </div>
                        </div>

                    </div>

                    <div class="ad-card-footer">
                        <button type="submit" class="ad-btn-submit" id="submit-btn">
                            <i class="fas fa-calculator"></i>
                            <span>{{ __('app.finance.calculate_depreciation') }}</span>
                        </button>
                    </div>
                </form>
@endpermission
            </div>
        </div>

        {{-- ── Hasil Perhitungan ── --}}
        <div class="col-lg-6 col-md-12">
            <div class="ad-card">
                <div class="ad-card-header ad-card-header-result">
                    <div class="ad-card-header-left">
                        <span class="hicon"><i class="fas fa-chart-line"></i></span>
                        <h3>{{ __('app.finance.calculation_result') }}</h3>
                    </div>
                </div>
                <div class="ad-card-body">

                    {{-- Alert --}}
                    <div id="depreciation-alert" class="ad-alert d-none" role="alert"></div>

                    {{-- Result list --}}
                    <div class="ad-result-list">

                        <div class="ad-result-row">
                            <div class="ad-result-label">
                                <i class="fas fa-cube"></i> {{ __('app.finance.asset') }}
                            </div>
                            <div class="ad-result-value" id="result-asset-label">
                                <span class="ad-chip">-</span>
                            </div>
                        </div>

                        <div class="ad-result-row">
                            <div class="ad-result-label">
                                <i class="fas fa-money-bill-wave"></i> {{ __('app.finance.acquisition_cost') }}
                            </div>
                            <div class="ad-result-value" id="result-acquisition-cost">-</div>
                        </div>

                        <div class="ad-result-row">
                            <div class="ad-result-label">
                                <i class="fas fa-hourglass-half"></i> {{ __('app.finance.useful_life') }}
                            </div>
                            <div class="ad-result-value" id="result-useful-life">
                                <span class="ad-chip">-</span>
                            </div>
                        </div>

                        <div class="ad-result-row">
                            <div class="ad-result-label">
                                <i class="fas fa-divide"></i> {{ __('app.finance.monthly_depreciation') }}
                            </div>
                            <div class="ad-result-value" id="result-depreciation-per-month">-</div>
                        </div>

                        <div class="ad-result-row">
                            <div class="ad-result-label">
                                <i class="fas fa-calendar-alt"></i> {{ __('app.finance.benefit_period') }}
                            </div>
                            <div class="ad-result-value" id="result-period">
                                <span class="ad-chip">-</span>
                            </div>
                        </div>

                        <div class="ad-result-row">
                            <div class="ad-result-label">
                                <i class="far fa-clock"></i> {{ __('app.finance.calculated_at_wib') }}
                            </div>
                            <div class="ad-result-value" id="result-calculated-at" style="font-size:.84rem;">-</div>
                        </div>

                        <div class="ad-result-row">
                            <div class="ad-result-label">
                                <i class="fas fa-book"></i> {{ __('app.finance.depreciation_journal') }}
                            </div>
                            <div class="ad-result-value" id="result-journal-reference" style="font-size:.84rem;">-</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ══ Row 2 : Log Table ══ --}}
    <div class="row">
        <div class="col-12">
            <div class="ad-card">
                <div class="ad-card-header">
                    <div class="ad-card-header-left">
                        <span class="hicon"><i class="fas fa-history"></i></span>
                        <h3>{{ __('app.finance.depreciation_calculation_log') }}</h3>
                    </div>
                </div>

                <div class="ad-card-body">
                    <form method="GET" action="{{ route('finance.depreciation.index') }}">
                        <div class="form-row" style="gap:0 12px; align-items:flex-end;">
                            <div class="ad-form-group col-md-4" style="padding:0; margin-bottom:0;">
                                <label for="filter_asset_category">
                                    <i class="fas fa-layer-group"></i> {{ __('app.finance.asset_category_filter') }}
                                </label>
                                <select id="filter_asset_category" name="asset_category" class="ad-select">
                                    <option value="">{{ __('app.finance.all_asset_categories') }}</option>
                                    @foreach($assetCategoryOptions as $assetCategory)
                                        <option value="{{ $assetCategory->value }}" @selected($selectedAssetCategory === $assetCategory->value)>
                                            {{ $assetCategory->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ad-form-group col-md-4" style="padding:0; margin-bottom:0;">
                                <label for="filter_category_id">
                                    <i class="fas fa-tags"></i> {{ __('app.finance.filter_finance_category') }}
                                </label>
                                <select id="filter_category_id" name="category_id" class="ad-select">
                                    <option value="">{{ __('app.finance.all_finance_categories') }}</option>
                                    @foreach($financeCategoryOptions as $category)
                                        <option value="{{ $category->id }}" @selected($selectedFinanceCategoryId === $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ad-form-group" style="padding:0; margin-bottom:0;">
                                <button type="submit" class="ad-action-link" style="height:42px; padding:0 14px;">
                                    <i class="fas fa-search"></i> {{ __('app.finance.filter') }}
                                </button>
                            </div>
                            <div class="ad-form-group" style="padding:0; margin-bottom:0;">
                                <a href="{{ route('finance.depreciation.index') }}" class="ad-action-link" style="height:42px; padding:0 14px;">
                                    <i class="fas fa-undo"></i> {{ __('app.finance.reset') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="ad-card-body-p0" style="overflow-x:auto;">
                    <table class="ad-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i>#</th>
                                <th><i class="far fa-clock"></i>{{ __('app.finance.calculated_at_wib') }}</th>
                                <th><i class="fas fa-cube"></i>{{ __('app.finance.asset') }}</th>
                                <th><i class="fas fa-tags"></i>{{ __('app.finance.finance_category') }}</th>
                                <th><i class="fas fa-calendar-alt"></i>{{ __('app.finance.period') }}</th>
                                <th><i class="fas fa-money-bill-wave"></i>{{ __('app.finance.acquisition_cost') }}</th>
                                <th><i class="fas fa-hourglass-half"></i>{{ __('app.finance.useful_life_short') }}</th>
                                <th><i class="fas fa-divide"></i>{{ __('app.finance.monthly_depreciation') }}</th>
                                <th><i class="far fa-user"></i>{{ __('app.finance.calculated_by') }}</th>
                                <th><i class="fas fa-link"></i>{{ __('app.finance.action') }}</th>
                            </tr>
                        </thead>
                        <tbody id="depreciation-log-body">
                            @forelse(($logs ?? collect()) as $index => $log)
                                <tr>
                                    <td>
                                        <span class="ad-badge">{{ $index + 1 }}</span>
                                    </td>
                                    <td style="font-size:.84rem;">
                                        {{ $log->calculated_at?->timezone(config('app.timezone'))->format('d/m/Y H:i:s') ?? '-' }}
                                    </td>
                                    <td>
                                        <div class="ad-asset-code">{{ $log->asset_display_code ?? '-' }}</div>
                                        <div class="ad-asset-sub">{{ $log->asset_display_meta ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <span class="ad-badge">{{ $log->finance_category_name ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="ad-badge">{{ $log->period_display_label ?? '-' }}</span>
                                    </td>
                                    <td style="font-weight:700; color:var(--p2);">
                                        Rp {{ number_format((float) $log->acquisition_cost, 2, ',', '.') }}
                                    </td>
                                    <td style="font-weight:600; text-align:center;">
                                        {{ (int) $log->useful_life_months }}
                                    </td>
                                    <td style="font-weight:700; color:#16A34A;">
                                        Rp {{ number_format((float) $log->depreciation_per_month, 2, ',', '.') }}
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:7px;">
                                            <span style="width:26px;height:26px;background:#EFF6FF;border-radius:50%;border:1.5px solid #BFDBFE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                <i class="fas fa-user" style="font-size:.68rem !important; color:var(--p1) !important;"></i>
                                            </span>
                                            <span style="font-weight:600; font-size:.87rem;">{{ $log->calculator?->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="ad-action-group">
                                            <a class="ad-action-link" href="{{ route('finance.depreciation.logs.show', ['log' => $log->id]) }}">
                                                <i class="fas fa-eye"></i> {{ __('app.finance.detail') }}
                                            </a>
                                            <a class="ad-action-link" href="{{ route('finance.depreciation.logs.download', ['log' => $log->id]) }}">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr id="depreciation-log-empty-row">
                                    <td colspan="10">
                                        <div class="ad-empty">
                                            <span class="ei"><i class="fas fa-calculator"></i></span>
                                            <p>{{ __('app.finance.no_depreciation_logs') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /ad --}}
@endsection

@section('js')
<script>
    (function () {
        const form      = document.getElementById('depreciation-form');
        const submitBtn = document.getElementById('submit-btn');
        const alertBox  = document.getElementById('depreciation-alert');
        const logBody   = document.getElementById('depreciation-log-body');
        const assetSelect = document.getElementById('asset_id');
        const assetCategorySelect = document.getElementById('asset_category');
        const assetCountHint = document.getElementById('asset_count_hint');
        const acquisitionCostInput = document.getElementById('acquisition_cost');
        const acquisitionCostHint = document.getElementById('acquisition_cost_hint');
        const periodStartInput = document.getElementById('period_start');
        const periodEndInput = document.getElementById('period_end');
        const usefulLifeInput = document.getElementById('useful_life_months');
        const assetPlaceholderOption = assetSelect
            ? assetSelect.querySelector('option[value=""]')?.cloneNode(true)
            : null;
        const allAssetOptions = assetSelect
            ? Array.from(assetSelect.querySelectorAll('option[value]:not([value=""])')).map(option => option.cloneNode(true))
            : [];
        const assetCountTemplate = assetCountHint
            ? assetCountHint.getAttribute('data-template')
            : '';
        const logShowUrlTemplate = @json(route('finance.depreciation.logs.show', ['log' => '__LOG_ID__']));
        const logDownloadUrlTemplate = @json(route('finance.depreciation.logs.download', ['log' => '__LOG_ID__']));
        const depreciationText = {
            dateRangeSeparator: @json(__('app.finance.date_range_separator')),
            invalidPeriod: @json(__('app.finance.period_to_invalid')),
            acquisitionFromAsset: @json(__('app.finance.acquisition_from_asset_help')),
            assetPriceMissing: @json(__('app.finance.asset_price_missing_help')),
            failed: @json(__('app.finance.depreciation_calc_failed')),
            success: @json(__('app.finance.depreciation_calc_success')),
            logNotSaved: @json(__('app.finance.depreciation_log_not_saved')),
            requestError: @json(__('app.finance.request_error')),
        };

        /* ── alert helper ── */
        function setAlert(type, message) {
            const iconMap = { success: 'fa-check-circle', danger: 'fa-times-circle', warning: 'fa-exclamation-triangle' };
            alertBox.className = 'ad-alert ad-alert-' + type;
            alertBox.innerHTML = `<i class="fas ${iconMap[type] || ''}"></i> ${message}`;
            if (type === 'success') setTimeout(() => alertBox.classList.add('d-none'), 5000);
        }

        function formatNumber(value) {
            const n = Number(value);
            if (Number.isNaN(n)) return '-';
            return n.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function escapeHtml(v) {
            return String(v == null ? '' : v)
                .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
                .replace(/"/g,'&quot;').replace(/'/g,'&#039;');
        }

        function updateAssetCountHint(count) {
            if (!assetCountHint || !assetCountTemplate) return;

            assetCountHint.innerHTML = `
                <i class="fas fa-database"></i>
                ${escapeHtml(assetCountTemplate.replace('__COUNT__', String(count)))}
            `;
        }

        function rebuildAssetOptionsByCategory() {
            if (!assetSelect || !assetPlaceholderOption) return;

            const selectedCategory = assetCategorySelect ? assetCategorySelect.value : '';
            const currentValue = assetSelect.value;
            const matchingOptions = allAssetOptions.filter(option => {
                return !selectedCategory || option.getAttribute('data-asset-category') === selectedCategory;
            });

            assetSelect.replaceChildren(
                assetPlaceholderOption.cloneNode(true),
                ...matchingOptions.map(option => option.cloneNode(true))
            );

            if (matchingOptions.some(option => option.value === currentValue)) {
                assetSelect.value = currentValue;
            } else {
                assetSelect.value = '';
            }

            updateAssetCountHint(matchingOptions.length);
            syncAcquisitionCostFromAsset();
        }

        function parsePeriodValue(value) {
            if (!value || !/^\d{4}-\d{2}$/.test(value)) return null;

            const [year, month] = value.split('-').map(Number);
            if (!year || !month) return null;

            return { year, month };
        }

        function calculateUsefulLifeMonths(startValue, endValue) {
            const start = parsePeriodValue(startValue);
            const end = parsePeriodValue(endValue);

            if (!start || !end) return null;

            const span = ((end.year - start.year) * 12) + (end.month - start.month) + 1;
            return span >= 1 ? span : null;
        }

        function formatPeriodValue(value) {
            const parsed = parsePeriodValue(value);
            if (!parsed) return '-';

            return String(parsed.month).padStart(2, '0') + '/' + parsed.year;
        }

        function formatPeriodRange(startValue, endValue) {
            const startLabel = formatPeriodValue(startValue);
            const endLabel = formatPeriodValue(endValue);

            if (startLabel === '-' || endLabel === '-') {
                return '-';
            }

            return `${startLabel}${depreciationText.dateRangeSeparator}${endLabel}`;
        }

        function syncUsefulLifeMonths() {
            const months = calculateUsefulLifeMonths(
                periodStartInput.value,
                periodEndInput.value
            );

            if (months === null && periodStartInput.value && periodEndInput.value) {
                usefulLifeInput.value = '';
                periodEndInput.setCustomValidity(depreciationText.invalidPeriod);
                return;
            }

            periodEndInput.setCustomValidity('');
            usefulLifeInput.value = months === null ? '' : months;
        }

        function syncAcquisitionCostFromAsset() {
            const selectedAsset = assetSelect.selectedOptions.length
                ? assetSelect.selectedOptions[0]
                : null;
            const purchasePrice = selectedAsset
                ? selectedAsset.getAttribute('data-purchase-price')
                : '';

            if (purchasePrice) {
                acquisitionCostInput.value = purchasePrice;
                acquisitionCostHint.innerHTML = `
                    <i class="fas fa-magic"></i>
                    ${escapeHtml(depreciationText.acquisitionFromAsset)}
                `;
                return;
            }

            acquisitionCostInput.value = '';
            acquisitionCostHint.innerHTML = `
                <i class="fas fa-pen"></i>
                ${escapeHtml(depreciationText.assetPriceMissing)}
            `;
        }

        function renumberLogRows() {
            if (!logBody) return;
            Array.from(logBody.querySelectorAll('tr'))
                .filter(r => r.id !== 'depreciation-log-empty-row')
                .forEach((row, i) => {
                    const b = row.querySelector('td:first-child .ad-badge');
                    if (b) b.textContent = String(i + 1);
                });
        }

        function prependLogRow(log) {
            if (!logBody || !log) return;
            const empty = document.getElementById('depreciation-log-empty-row');
            if (empty) empty.remove();

            const logId = String(log.id || '');
            const detailUrl = logShowUrlTemplate.replace('__LOG_ID__', encodeURIComponent(logId));
            const downloadUrl = logDownloadUrlTemplate.replace('__LOG_ID__', encodeURIComponent(logId));

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><span class="ad-badge">1</span></td>
                <td style="font-size:.84rem;">${escapeHtml(log.calculated_at_label || '-')}</td>
                <td>
                    <div class="ad-asset-code">${escapeHtml(log.asset_account_code || '-')}</div>
                    <div class="ad-asset-sub">${escapeHtml(log.asset_display_meta || '-')}</div>
                </td>
                <td><span class="ad-badge">${escapeHtml(log.finance_category_name || '-')}</span></td>
                <td><span class="ad-badge">${escapeHtml(log.period_label || '-')}</span></td>
                <td style="font-weight:700;color:var(--p2);">Rp ${formatNumber(log.acquisition_cost)}</td>
                <td style="font-weight:600;text-align:center;">${escapeHtml(log.useful_life_months != null ? log.useful_life_months : '-')}</td>
                <td style="font-weight:700;color:#16A34A;">Rp ${formatNumber(log.depreciation_per_month)}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:7px;">
                        <span style="width:26px;height:26px;background:#EFF6FF;border-radius:50%;border:1.5px solid #BFDBFE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-user" style="font-size:.68rem !important;color:var(--p1) !important;"></i>
                        </span>
                        <span style="font-weight:600;font-size:.87rem;">${escapeHtml(log.calculated_by_name || '-')}</span>
                    </div>
                </td>
                <td>
                    <span class="ad-action-group">
                        <a class="ad-action-link" href="${escapeHtml(detailUrl)}">
                            <i class="fas fa-eye"></i> {{ __('app.finance.detail') }}
                        </a>
                        <a class="ad-action-link" href="${escapeHtml(downloadUrl)}">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                    </span>
                </td>
            `;
            logBody.prepend(row);
            renumberLogRows();
        }

        /* ── Form submit ── */
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            alertBox.classList.add('d-none');
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;

            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                });

                const payload = await resp.json();

                if (!resp.ok) {
                    const err = payload.errors
                        ? Object.values(payload.errors)[0][0]
                        : (payload.message || depreciationText.failed);
                    setAlert('danger', err);
                    return;
                }

                const data = payload.data || {};
                const selectedAsset = assetSelect.selectedOptions.length
                    ? assetSelect.selectedOptions[0]
                    : null;
                const selectedAssetLabel = selectedAsset
                    ? selectedAsset.getAttribute('data-asset-label')
                    : '-';

                document.getElementById('result-asset-label').innerHTML =
                    `<span class="ad-chip">${escapeHtml(data.asset_label || selectedAssetLabel || '-')}</span>`;
                document.getElementById('result-acquisition-cost').textContent =
                    'Rp ' + formatNumber(data.acquisition_cost);
                document.getElementById('result-useful-life').innerHTML =
                    `<span class="ad-chip">${data.useful_life_months != null ? data.useful_life_months : '-'}</span>`;
                document.getElementById('result-depreciation-per-month').textContent =
                    'Rp ' + formatNumber(data.depreciation_per_month);

                document.getElementById('result-period').innerHTML =
                    `<span class="ad-chip">${escapeHtml(data.period_label || formatPeriodRange(periodStartInput.value, periodEndInput.value))}</span>`;
                document.getElementById('result-calculated-at').textContent =
                    data.calculated_at || '-';
                document.getElementById('result-journal-reference').textContent =
                    data.journal_invoice_no
                        ? `${data.journal_invoice_no} | ${data.journal_reference || '-'}`
                        : '-';

                if (data.log_saved && data.log) {
                    prependLogRow(data.log);
                    setAlert('success', payload.message || depreciationText.success);
                } else {
                    setAlert('warning', payload.message || depreciationText.logNotSaved);
                }

            } catch (err) {
                setAlert('danger', depreciationText.requestError);
                console.error(err);
            } finally {
                submitBtn.classList.remove('btn-loading');
                submitBtn.disabled = false;
            }
        });

        /* ── Input validation ── */
        acquisitionCostInput.addEventListener('input', function () {
            if (this.value < 0) this.value = 0;
        });

        if (assetCategorySelect) {
            assetCategorySelect.addEventListener('change', rebuildAssetOptionsByCategory);
        }
        assetSelect.addEventListener('change', syncAcquisitionCostFromAsset);
        periodStartInput.addEventListener('input', syncUsefulLifeMonths);
        periodEndInput.addEventListener('input', syncUsefulLifeMonths);
        rebuildAssetOptionsByCategory();
        syncAcquisitionCostFromAsset();
        syncUsefulLifeMonths();
    })();
</script>
@endsection
