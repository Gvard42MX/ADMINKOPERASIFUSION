@extends('layouts.app')

@section('content')
@include('shared.modal')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@300;400;500&display=swap');

    :root {
        --blue-primary: #1a56db;
        --blue-dark: #1e3a8a;
        --blue-deeper: #0f2460;
        --blue-mid: #2563eb;
        --blue-light: #3b82f6;
        --blue-glow: rgba(37, 99, 235, 0.25);
        --accent-cyan: #06b6d4;
        --accent-green: #10b981;
        --accent-red: #ef4444;
        --accent-amber: #f59e0b;
        --surface-bg: #f0f4fd;
        --surface-card: #ffffff;
        --surface-dark: #0f172a;
        --text-primary: #0f172a;
        --text-secondary: #475569;
        --text-muted: #94a3b8;
        --border-light: rgba(37, 99, 235, 0.12);
        --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.08), 0 1px 2px rgba(15, 23, 42, 0.06);
        --shadow-md: 0 4px 16px rgba(15, 23, 42, 0.10), 0 2px 8px rgba(37, 99, 235, 0.08);
        --shadow-lg: 0 10px 40px rgba(15, 23, 42, 0.14), 0 4px 16px rgba(37, 99, 235, 0.12);
        --shadow-glow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        --radius-sm: 10px;
        --radius-md: 14px;
        --radius-lg: 20px;
        --radius-xl: 28px;
    }

    body, .content-wrapper {
        background: var(--surface-bg) !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    /* ─── Page Header ─────────────────────────── */
    .dash-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.75rem;
        padding: 0;
        animation: slideDown 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    .dash-page-header-main {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .dash-page-header .header-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-sm);
        background: linear-gradient(135deg, var(--blue-primary), var(--blue-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        box-shadow: var(--shadow-md);
        flex-shrink: 0;
    }
    .dash-page-header .header-text h1 {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .dash-page-header .header-text p {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin: 0;
        font-weight: 500;
    }
    /* ─── Welcome Card ────────────────────────── */
    .welcome-card {
        background: linear-gradient(135deg, var(--blue-deeper) 0%, var(--blue-dark) 50%, var(--blue-primary) 100%);
        border-radius: var(--radius-lg);
        padding: 1.6rem 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        color: white;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        animation: fadeUp 0.55s ease both;
    }
    .welcome-card::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .welcome-card::after {
        content: '';
        position: absolute;
        bottom: -60px; left: 30%;
        width: 250px; height: 250px;
        background: rgba(255,255,255,0.04);
        border-radius: 50%;
    }
    .welcome-card h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin: 0 0 0.25rem;
        position: relative;
        z-index: 1;
    }
    .welcome-card p {
        font-size: 0.8rem;
        opacity: 0.75;
        margin: 0;
        position: relative;
        z-index: 1;
    }
    .welcome-card .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 999px;
        padding: 0.3rem 0.8rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: rgba(255,255,255,0.9);
        margin-bottom: 0.75rem;
        width: fit-content;
        backdrop-filter: blur(6px);
        position: relative;
        z-index: 1;
    }
    .welcome-card .welcome-badge i {
        color: #fbbf24;
        font-size: 0.7rem;
    }

    /* ─── Saldo Widget ────────────────────────── */
    .saldo-card {
        background: var(--surface-card);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        animation: fadeUp 0.6s ease both;
        text-decoration: none !important;
        transition: all 0.3s ease;
    }
    .saldo-card:hover {
        box-shadow: var(--shadow-lg), var(--shadow-glow);
        transform: translateY(-2px);
    }
    .saldo-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--blue-primary), var(--accent-cyan));
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    }
    .saldo-label {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 0.5rem;
    }
    .saldo-label .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--accent-green);
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.3); }
    }
    .saldo-value {
        font-size: 1.7rem;
        font-weight: 400;
        color: var(--text-primary);
        letter-spacing: -0.01em;
        font-family: 'Plus Jakarta Sans', sans-serif;
        line-height: 1.1;
        margin-bottom: 0.4rem;
    }
    .saldo-meta {
        font-size: 0.72rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .saldo-footer {
        margin-top: 1rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--border-light);
    }
    .saldo-footer a {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--blue-primary);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        transition: gap 0.2s;
    }
    .saldo-footer a:hover { gap: 0.6rem; }
    .saldo-icon {
        width: 42px;
        height: 42px;
        border-radius: var(--radius-sm);
        background: linear-gradient(135deg, rgba(37,99,235,0.12), rgba(6,182,212,0.12));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--blue-primary);
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
    }

    /* ─── Chart Cards ─────────────────────────── */
    .dash-chart-card {
        background: var(--surface-card);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        overflow: hidden;
        margin-bottom: 1.25rem;
        transition: all 0.3s ease;
        cursor: pointer;
        animation: fadeUp 0.7s ease both;
        position: relative;
    }
    .dash-chart-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-3px);
    }
    .dash-chart-card .chart-card-header {
        padding: 0.9rem 1.1rem 0.6rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .dash-chart-card .chart-card-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
    }
    .dash-chart-card .chart-card-title .title-icon {
        width: 26px;
        height: 26px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        flex-shrink: 0;
    }
    .dash-chart-card .chart-card-body {
        padding: 0.5rem 0.75rem 0.5rem;
    }
    .dash-chart-card .chart-card-footer {
        padding: 0.5rem 1.1rem;
        font-size: 0.72rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 0.3rem;
        background: rgba(0,0,0,0.015);
        border-top: 1px solid rgba(0,0,0,0.04);
    }
    .dash-chart-card canvas {
        width: 100% !important;
        height: 88px !important;
        display: block;
    }

    /* Grafik pengganti kotak angka dibuat lebih tinggi agar terbaca. */
    .dash-chart-card canvas.chart-tall {
        height: 220px !important;
    }

    /* Card accent bar */
    .accent-income::before   { background: linear-gradient(90deg, var(--blue-primary), var(--accent-cyan)); }
    .accent-expense::before  { background: linear-gradient(90deg, var(--accent-red), var(--accent-amber)); }
    .accent-wa::before       { background: linear-gradient(90deg, var(--accent-green), #34d399); }
    .accent-email::before    { background: linear-gradient(90deg, var(--accent-cyan), #818cf8); }
    .dash-chart-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    }

    /* Title icon colors */
    .icon-income  { background: rgba(37,99,235,0.12); color: var(--blue-primary); }
    .icon-expense { background: rgba(239,68,68,0.12); color: var(--accent-red); }
    .icon-wa      { background: rgba(16,185,129,0.12); color: var(--accent-green); }
    .icon-email   { background: rgba(6,182,212,0.12); color: var(--accent-cyan); }

    /* ─── Stats Badge ─────────────────────────── */
    .open-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        background: rgba(37,99,235,0.08);
        color: var(--blue-primary);
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.2rem 0.5rem;
        border-radius: 999px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        transition: background 0.2s;
    }
    .dash-chart-card:hover .open-badge {
        background: rgba(37,99,235,0.15);
    }

    /* ─── Section Labels ──────────────────────── */
    .section-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--text-muted);
        margin: 1.5rem 0 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border-light);
    }

    /* ─── Animations ──────────────────────────── */
    .maintenance-hub-card {
        padding: 0;
    }
    .maintenance-hub-grid {
        display: grid;
        grid-template-columns: minmax(320px, 1.1fr) minmax(320px, 1fr);
        min-height: 100%;
    }
    .maintenance-hub-hero {
        position: relative;
        padding: 1.55rem;
        border-right: 1px solid var(--border-light);
        background:
            radial-gradient(circle at top left, rgba(59,130,246,0.18), transparent 40%),
            linear-gradient(180deg, rgba(37,99,235,0.05), transparent 65%);
        overflow: hidden;
    }
    .maintenance-hub-hero::after {
        content: '';
        position: absolute;
        right: -24px;
        bottom: -36px;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: rgba(37,99,235,0.06);
    }
    .maintenance-hub-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        background: rgba(37,99,235,0.10);
        color: var(--blue-primary);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 1rem;
    }
    .maintenance-hub-kicker .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--accent-green);
        box-shadow: 0 0 0 5px rgba(16,185,129,0.12);
    }
    .maintenance-hub-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.2;
        margin: 0 0 0.55rem;
        letter-spacing: -0.02em;
    }
    .maintenance-hub-description {
        font-size: 0.88rem;
        color: var(--text-secondary);
        line-height: 1.8;
        max-width: 540px;
        margin-bottom: 1.25rem;
        position: relative;
        z-index: 1;
    }
    .maintenance-hub-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
        margin-bottom: 1.15rem;
        position: relative;
        z-index: 1;
    }
    .maintenance-hub-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-width: 180px;
        padding: 0.82rem 1.2rem;
        border-radius: 16px;
        font-size: 0.86rem;
        font-weight: 700;
        border: 1px solid transparent;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        text-decoration: none !important;
    }
    .maintenance-hub-btn:hover {
        transform: translateY(-1px);
    }
    .maintenance-hub-btn-primary {
        color: #fff;
        background: linear-gradient(135deg, var(--blue-primary), var(--blue-light));
        box-shadow: 0 12px 24px rgba(37,99,235,0.22);
    }
    .maintenance-hub-btn-primary:hover {
        color: #fff;
        box-shadow: 0 16px 28px rgba(37,99,235,0.28);
    }
    .maintenance-hub-btn-secondary {
        color: #dbeafe;
        background: linear-gradient(135deg, rgba(15,23,42,0.72), rgba(37,99,235,0.16));
        border-color: rgba(125,211,252,0.16);
        box-shadow: 0 10px 22px rgba(2,6,23,0.18);
    }
    .maintenance-hub-btn-secondary:hover {
        color: #ffffff;
        border-color: rgba(125,211,252,0.28);
        background: linear-gradient(135deg, rgba(15,23,42,0.82), rgba(59,130,246,0.24));
    }
    .maintenance-hub-master {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.6rem;
        padding: 0.78rem 0.95rem;
        border-radius: 16px;
        background: rgba(15,23,42,0.035);
        border: 1px solid rgba(37,99,235,0.10);
        position: relative;
        z-index: 1;
    }
    .maintenance-hub-master-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        background: rgba(16,185,129,0.12);
        color: #059669;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .maintenance-hub-master-email {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--text-primary);
        word-break: break-word;
    }
    .maintenance-hub-panel {
        padding: 1.55rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .maintenance-hub-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }
    .maintenance-hub-stat {
        border: 1px solid rgba(96,165,250,0.14);
        border-radius: 18px;
        padding: 1rem 1.05rem;
        background:
            radial-gradient(circle at top right, rgba(59,130,246,0.12), transparent 35%),
            linear-gradient(135deg, rgba(13,26,60,0.92), rgba(16,38,82,0.94));
        box-shadow: inset 0 1px 0 rgba(191,219,254,0.06), 0 10px 24px rgba(2,6,23,0.12);
    }
    .maintenance-hub-stat-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #93c5fd;
        margin-bottom: 0.6rem;
    }
    .maintenance-hub-stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: #f8fbff;
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    .maintenance-hub-stat-meta {
        font-size: 0.77rem;
        color: rgba(191,219,254,0.74);
        line-height: 1.7;
    }
    .maintenance-hub-preview-card {
        flex: 1;
        border: 1px solid rgba(96,165,250,0.14);
        border-radius: 20px;
        padding: 1.1rem;
        background:
            radial-gradient(circle at top right, rgba(6,182,212,0.14), transparent 30%),
            linear-gradient(135deg, rgba(11,28,67,0.94), rgba(16,36,81,0.96));
        box-shadow: inset 0 1px 0 rgba(191,219,254,0.05), 0 14px 30px rgba(2,6,23,0.12);
    }
    .maintenance-hub-preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.8rem;
        margin-bottom: 0.85rem;
    }
    .maintenance-hub-preview-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #f8fbff;
        margin: 0;
    }
    .maintenance-hub-count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.38rem 0.8rem;
        border-radius: 999px;
        background: rgba(14,165,233,0.16);
        border: 1px solid rgba(125,211,252,0.12);
        color: #7dd3fc;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .maintenance-hub-preview-body {
        min-height: 90px;
        display: flex;
        flex-wrap: wrap;
        align-content: flex-start;
        gap: 0.7rem;
    }
    .maintenance-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.72rem 0.9rem;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(30,64,175,0.22), rgba(14,165,233,0.14));
        border: 1px solid rgba(147,197,253,0.12);
        color: #e0f2fe;
        max-width: 100%;
        box-shadow: inset 0 1px 0 rgba(191,219,254,0.06);
    }
    .maintenance-chip i {
        color: #7dd3fc;
        font-size: 0.78rem;
    }
    .maintenance-chip span {
        font-size: 0.8rem;
        font-weight: 600;
        line-height: 1.5;
        word-break: break-word;
    }
    .maintenance-hub-empty {
        width: 100%;
        min-height: 92px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 16px;
        border: 1px dashed rgba(96,165,250,0.24);
        background: radial-gradient(circle at top, rgba(56,189,248,0.10), transparent 44%), rgba(8,19,47,0.55);
        color: rgba(191,219,254,0.78);
        font-size: 0.82rem;
        line-height: 1.7;
        padding: 1rem;
    }
    .maintenance-hub-note {
        margin-top: 0.9rem;
        font-size: 0.78rem;
        color: rgba(191,219,254,0.72);
        line-height: 1.7;
    }
    .maintenance-modal-dialog .modal-content {
        background: linear-gradient(180deg, rgba(5,16,43,0.98), rgba(8,23,61,0.98));
        border: 1px solid rgba(96,165,250,0.18);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 30px 90px rgba(2,6,23,0.55), 0 0 0 1px rgba(96,165,250,0.08);
    }
    .maintenance-modal-header {
        background:
            radial-gradient(circle at top left, rgba(59,130,246,0.22), transparent 28%),
            linear-gradient(135deg, #0b1f4d 0%, #123c8f 52%, #0f7ae5 100%);
        border-bottom: 1px solid rgba(147,197,253,0.16);
        padding: 1.05rem 1.4rem;
    }
    .maintenance-modal-header .modal-title {
        color: #eff6ff;
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    .maintenance-modal-header .close {
        color: #dbeafe;
        opacity: 0.85;
        text-shadow: none;
    }
    .maintenance-modal-header .close:hover {
        opacity: 1;
        color: #ffffff;
    }
    .maintenance-modal-footer {
        background: rgba(8,18,44,0.94);
        border-top: 1px solid rgba(147,197,253,0.12);
        padding: 0.9rem 1.4rem;
    }
    .maintenance-modal-footer .btn-secondary {
        background: rgba(30,41,59,0.96);
        border-color: rgba(148,163,184,0.22);
        color: #e2e8f0;
        border-radius: 12px;
        padding: 0.5rem 1rem;
    }
    .maintenance-modal-shell {
        background:
            radial-gradient(circle at top right, rgba(14,165,233,0.10), transparent 30%),
            radial-gradient(circle at bottom left, rgba(59,130,246,0.12), transparent 34%),
            linear-gradient(180deg, #081a44 0%, #0b204f 56%, #0a1b3d 100%);
        color: #dbeafe;
    }
    .maintenance-modal-hero {
        position: relative;
        padding: 1.45rem 1.45rem 1.25rem;
        border-bottom: 1px solid rgba(147,197,253,0.12);
        background:
            radial-gradient(circle at top right, rgba(125,211,252,0.18), transparent 26%),
            radial-gradient(circle at left, rgba(96,165,250,0.14), transparent 32%);
    }
    .maintenance-modal-hero::after {
        content: '';
        position: absolute;
        right: -50px;
        bottom: -60px;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: rgba(56,189,248,0.08);
        filter: blur(4px);
    }
    .maintenance-modal-hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.38rem 0.78rem;
        border-radius: 999px;
        background: rgba(37,99,235,0.22);
        border: 1px solid rgba(147,197,253,0.14);
        color: #93c5fd;
        font-size: 0.71rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.85rem;
        backdrop-filter: blur(10px);
    }
    .maintenance-modal-hero-title {
        font-size: 1.28rem;
        font-weight: 800;
        color: #f8fbff;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
        position: relative;
        z-index: 1;
    }
    .maintenance-modal-hero-text {
        font-size: 0.88rem;
        color: rgba(219,234,254,0.82);
        line-height: 1.82;
        margin: 0;
        max-width: 720px;
        position: relative;
        z-index: 1;
    }
    .maintenance-modal-hero-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 1rem;
        position: relative;
        z-index: 1;
    }
    .maintenance-soft-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.46rem 0.88rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        border: 1px solid transparent;
        backdrop-filter: blur(10px);
    }
    .maintenance-soft-badge.master {
        background: rgba(16,185,129,0.16);
        border-color: rgba(74,222,128,0.18);
        color: #86efac;
    }
    .maintenance-soft-badge.count {
        background: rgba(14,165,233,0.16);
        border-color: rgba(125,211,252,0.18);
        color: #7dd3fc;
    }
    .maintenance-modal-content {
        padding: 1.35rem;
    }
    .maintenance-modal-grid {
        display: grid;
        grid-template-columns: minmax(290px, 360px) minmax(0, 1fr);
        gap: 1rem;
    }
    .maintenance-modal-panel {
        border: 1px solid rgba(96,165,250,0.14);
        border-radius: 22px;
        background:
            linear-gradient(180deg, rgba(17,37,84,0.92), rgba(9,24,57,0.92));
        box-shadow: inset 0 1px 0 rgba(191,219,254,0.06), 0 16px 36px rgba(2,6,23,0.16);
        padding: 1.2rem;
    }
    .maintenance-modal-panel-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: #f8fbff;
        margin-bottom: 0.25rem;
    }
    .maintenance-modal-panel-text {
        font-size: 0.82rem;
        color: rgba(191,219,254,0.76);
        line-height: 1.75;
        margin-bottom: 1rem;
    }
    .maintenance-modal-master-box {
        border-radius: 18px;
        border: 1px solid rgba(45,212,191,0.18);
        background: linear-gradient(135deg, rgba(13,148,136,0.20), rgba(20,184,166,0.10));
        padding: 0.95rem 1rem;
        margin-bottom: 1rem;
        box-shadow: inset 0 1px 0 rgba(204,251,241,0.08);
    }
    .maintenance-modal-master-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #5eead4;
        margin-bottom: 0.35rem;
    }
    .maintenance-modal-master-email {
        font-size: 0.94rem;
        font-weight: 700;
        color: #f8fafc;
        word-break: break-word;
        margin-bottom: 0.3rem;
    }
    .maintenance-modal-master-note {
        font-size: 0.77rem;
        color: rgba(204,251,241,0.82);
        line-height: 1.65;
    }
    .maintenance-modal-shell label {
        color: #e2e8f0;
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .maintenance-modal-shell .form-control {
        height: auto;
        border-radius: 16px;
        padding: 0.88rem 1rem;
        background: rgba(5,15,38,0.82);
        border: 1px solid rgba(96,165,250,0.14);
        color: #f8fbff;
        box-shadow: inset 0 1px 0 rgba(191,219,254,0.04);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }
    .maintenance-modal-shell .form-control::placeholder {
        color: rgba(191,219,254,0.42);
    }
    .maintenance-modal-shell .form-control:focus {
        background: rgba(7,18,43,0.96);
        color: #ffffff;
        border-color: rgba(96,165,250,0.44);
        box-shadow: 0 0 0 0.2rem rgba(37,99,235,0.18);
    }
    .maintenance-modal-list {
        max-height: 430px;
        overflow: auto;
        padding-right: 0.1rem;
    }
    .maintenance-modal-list::-webkit-scrollbar {
        width: 8px;
    }
    .maintenance-modal-list::-webkit-scrollbar-track {
        background: rgba(15,23,42,0.28);
        border-radius: 999px;
    }
    .maintenance-modal-list::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, rgba(59,130,246,0.9), rgba(14,165,233,0.9));
        border-radius: 999px;
    }
    .maintenance-modal-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1rem;
        border-radius: 18px;
        border: 1px solid rgba(96,165,250,0.12);
        background:
            linear-gradient(135deg, rgba(20,41,87,0.94), rgba(11,27,66,0.96));
        box-shadow: inset 0 1px 0 rgba(191,219,254,0.04);
    }
    .maintenance-modal-item + .maintenance-modal-item {
        margin-top: 0.75rem;
    }
    .maintenance-modal-item-name {
        font-size: 0.92rem;
        font-weight: 700;
        color: #f8fbff;
        margin-bottom: 0.22rem;
    }
    .maintenance-modal-item-email {
        font-size: 0.82rem;
        color: rgba(191,219,254,0.82);
        line-height: 1.7;
        word-break: break-word;
        margin-bottom: 0.55rem;
    }
    .maintenance-modal-item .btn-outline-danger {
        border-color: rgba(248,113,113,0.18);
        background: rgba(127,29,29,0.18);
        color: #fca5a5;
        box-shadow: none;
    }
    .maintenance-modal-item .btn-outline-danger:hover {
        background: rgba(220,38,38,0.18);
        border-color: rgba(252,165,165,0.28);
        color: #fee2e2;
    }
    .maintenance-modal-item .maintenance-chip {
        background: rgba(37,99,235,0.18);
        border-color: rgba(147,197,253,0.12);
        color: #dbeafe;
        box-shadow: none;
    }
    .maintenance-modal-item .maintenance-chip i {
        color: #7dd3fc;
    }
    .maintenance-modal-empty {
        min-height: 250px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1.35rem;
        border-radius: 20px;
        border: 1px dashed rgba(96,165,250,0.24);
        color: rgba(191,219,254,0.82);
        background:
            radial-gradient(circle at top, rgba(56,189,248,0.12), transparent 35%),
            rgba(8,19,47,0.78);
    }
    .maintenance-modal-empty i {
        font-size: 2rem;
        color: #60a5fa;
        margin-bottom: 0.75rem;
    }
    @media (max-width: 1199.98px) {
        .maintenance-hub-grid,
        .maintenance-modal-grid {
            grid-template-columns: 1fr;
        }
        .maintenance-hub-hero {
            border-right: 0;
            border-bottom: 1px solid var(--border-light);
        }
    }
    @media (max-width: 767.98px) {
        .maintenance-hub-hero,
        .maintenance-hub-panel,
        .maintenance-modal-content,
        .maintenance-modal-hero {
            padding: 1.1rem;
        }
        .maintenance-hub-actions {
            flex-direction: column;
        }
        .maintenance-hub-btn {
            width: 100%;
            min-width: 100%;
        }
        .maintenance-hub-stats {
            grid-template-columns: 1fr;
        }
        .maintenance-hub-title {
            font-size: 1.15rem;
        }
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .anim-delay-1 { animation-delay: 0.08s; }
    .anim-delay-2 { animation-delay: 0.14s; }
    .anim-delay-3 { animation-delay: 0.20s; }
    .anim-delay-4 { animation-delay: 0.26s; }
    .anim-delay-5 { animation-delay: 0.32s; }
</style>

{{-- Page Header --}}
<div class="dash-page-header">
    <div class="dash-page-header-main">
        <div class="header-icon"><i class="fas fa-tachometer-alt"></i></div>
        <div class="header-text">
            <h1>{{ __('app.dashboard.title') }}</h1>
            <p>{{ __('app.dashboard.subtitle') }}</p>
        </div>
    </div>
</div>

{{-- Top Row: Saldo + Welcome --}}
<div class="row">
    @if($showFinanceWidgets)
        <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
            <div class="saldo-card">
                <div>
                    <div class="saldo-icon"><i class="fas fa-wallet"></i></div>
                    <div class="saldo-label">
                        <span class="dot"></span>
                        {{ __('app.dashboard.finance_balance') }}
                    </div>
                    <div class="saldo-value" id="dashboard-saldo-value">
                        Rp {{ number_format((float) ($saldo ?? 0), 2, ',', '.') }}
                    </div>
                    <div class="saldo-meta">
                        <i class="fas fa-clock" style="font-size:0.65rem;"></i>
                        {{ __('app.dashboard.updated_at') }}:&nbsp;<strong><span id="dashboard-saldo-updated">{{ $saldoUpdatedAt ?? '-' }}</span></strong>
                    </div>
                </div>
                <div class="saldo-footer">
                    <a href="{{ route('finance.report.snapshots', ['period_type' => 'ALL']) }}">
                        <i class="fas fa-chart-bar"></i>
                        {{ __('app.dashboard.view_snapshot') }}
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-8 col-md-6 col-sm-12 mb-3">
    @else
        <div class="col-12 mb-3">
    @endif
            <div class="welcome-card">
                <div>
                    <div class="welcome-badge">
                        <i class="fas fa-circle" style="font-size:0.45rem;color:#4ade80;"></i>
                        {{ __('app.dashboard.welcome_badge') }}
                    </div>
                    <h3>{{ __('app.dashboard.welcome_title') }}</h3>
                    <p>{{ __('app.dashboard.welcome_desc') }}</p>
                </div>
                <div style="display:flex; gap:.6rem; margin-top:1rem; position:relative; z-index:1;">
                    <div style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);border-radius:10px;padding:.55rem .9rem;flex:1;backdrop-filter:blur(6px);">
                        <div style="font-size:.65rem;opacity:.7;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.15rem;">{{ __('app.dashboard.active_modules') }}</div>
                        <div style="font-size:1.1rem;font-weight:800;">{{ ($showFinanceWidgets ? 1 : 0) + (($showKoperasiWidgets ?? false) ? 1 : 0) + 4 }}</div>
                    </div>
                    <div style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);border-radius:10px;padding:.55rem .9rem;flex:1;backdrop-filter:blur(6px);">
                        <div style="font-size:.65rem;opacity:.7;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.15rem;">{{ __('app.dashboard.refresh_data') }}</div>
                        <div style="font-size:1.1rem;font-weight:800;">{{ __('app.dashboard.refresh_interval') }}</div>
                    </div>
                    <div style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);border-radius:10px;padding:.55rem .9rem;flex:1;backdrop-filter:blur(6px);">
                        <div style="font-size:.65rem;opacity:.7;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.15rem;">{{ __('app.dashboard.status') }}</div>
                        <div style="font-size:1.1rem;font-weight:800;color:#4ade80;">{{ __('app.dashboard.online') }}</div>
                    </div>
                </div>
            </div>
        </div>
</div>

@if($isSuperAdmin)
    <div class="section-label">
        <i class="fas fa-user-shield" style="color:var(--blue-primary);font-size:.7rem;"></i>
        {{ __('app.dashboard.superadmin_tools') }}
    </div>

    <div class="row">
        <div class="col-12 mb-3">
            <div class="saldo-card maintenance-hub-card" id="maintenance-recipient-summary-card">
                <div class="maintenance-hub-grid">
                    <div class="maintenance-hub-hero">
                        <div class="maintenance-hub-kicker">
                            <span class="dot"></span>
                            {{ __('app.dashboard.superadmin_maintenance') }}
                        </div>

                        <div class="saldo-icon mb-3"><i class="fas fa-envelope-open-text"></i></div>
                        <h3 class="maintenance-hub-title">{{ __('app.dashboard.maintenance_distribution') }}</h3>
                        <div class="maintenance-hub-description">
                            {{ __('app.dashboard.maintenance_distribution_desc') }}
                        </div>

                        <div class="maintenance-hub-actions">
                            <button
                                type="button"
                                id="open-maintenance-recipient-add"
                                class="maintenance-hub-btn maintenance-hub-btn-primary"
                            >
                                <i class="fas fa-plus"></i>
                                {{ __('app.dashboard.add_email') }}
                            </button>
                            <button
                                type="button"
                                id="open-maintenance-recipient-manager"
                                class="maintenance-hub-btn maintenance-hub-btn-secondary"
                            >
                                <i class="fas fa-sliders-h"></i>
                                {{ __('app.dashboard.manage_list') }}
                            </button>
                        </div>

                        <div class="maintenance-hub-master">
                            <span class="maintenance-hub-master-badge">
                                <i class="fas fa-lock"></i>
                                {{ __('app.dashboard.master_active') }}
                            </span>
                            <span class="maintenance-hub-master-email" id="maintenance-recipient-master-email">
                                {{ data_get($maintenanceNotificationRecipients, 'master') }}
                            </span>
                        </div>
                    </div>

                    <div class="maintenance-hub-panel">
                        <div class="maintenance-hub-stats">
                            <div class="maintenance-hub-stat">
                                <div class="maintenance-hub-stat-label">{{ __('app.dashboard.total_destinations') }}</div>
                                <div class="maintenance-hub-stat-value" id="maintenance-recipient-total">
                                    {{ data_get($maintenanceNotificationRecipients, 'totalCount', 1) }}
                                </div>
                                <div class="maintenance-hub-stat-meta" id="maintenance-recipient-summary-text">
                                    {{ __('app.dashboard.additional_email_saved', ['count' => data_get($maintenanceNotificationRecipients, 'additionalCount', 0)]) }}
                                </div>
                            </div>

                            <div class="maintenance-hub-stat">
                                <div class="maintenance-hub-stat-label">{{ __('app.dashboard.master_email') }}</div>
                                <div class="maintenance-hub-stat-value" style="font-size:1rem; line-height:1.45; word-break:break-word;">
                                    {{ __('app.dashboard.locked') }}
                                </div>
                                <div class="maintenance-hub-stat-meta">
                                    {{ __('app.dashboard.master_email_note') }}
                                </div>
                            </div>
                        </div>

                        <div class="maintenance-hub-preview-card">
                            <div class="maintenance-hub-preview-header">
                                <h4 class="maintenance-hub-preview-title">{{ __('app.dashboard.active_additional_email') }}</h4>
                                <span class="maintenance-hub-count-badge" id="maintenance-recipient-count-badge">
                                    {{ __('app.dashboard.email_count', ['count' => data_get($maintenanceNotificationRecipients, 'additionalCount', 0)]) }}
                                </span>
                            </div>

                            <div class="maintenance-hub-preview-body" id="maintenance-recipient-preview">
                                @forelse((array) data_get($maintenanceNotificationRecipients, 'stored', []) as $recipient)
                                    <div class="maintenance-chip">
                                        <i class="fas fa-envelope"></i>
                                        <span>{{ data_get($recipient, 'label', data_get($recipient, 'email', '-')) }}</span>
                                    </div>
                                @empty
                                    <div class="maintenance-hub-empty">
                                        {!! __('app.dashboard.no_additional_email', ['button' => '<strong class="ml-1 mr-1">' . e(__('app.dashboard.add_email')) . '</strong>']) !!}
                                    </div>
                                @endforelse
                            </div>

                            <div class="maintenance-hub-note">
                                {!! __('app.dashboard.maintenance_hub_note', [
                                    'add' => '<strong>' . e(__('app.dashboard.add_email')) . '</strong>',
                                    'manage' => '<strong>' . e(__('app.dashboard.manage_list')) . '</strong>',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="section-label">
    <i class="fas fa-box" style="color:var(--blue-primary);font-size:.7rem;"></i>
    {{ __('app.dashboard.asset_stats') }}
</div>

<div class="small text-muted mb-2">Grafik dan angka diperbarui otomatis. Terakhir: <span id="dashboard-live-time">{{ now('Asia/Jakarta')->format('H:i:s') }}</span> WIB</div>
<div class="row">
        <div class="col-lg-6 col-sm-12 mb-3">
            <div class="dash-chart-card accent-income">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-box"></i></span>
                        Aset per Unit
                    </h3>
                    <span class="open-badge">Live</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-asset-unit" class="chart-tall"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    Klik batang untuk melihat asetnya
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-12 mb-3">
            <div class="dash-chart-card accent-income">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-tools"></i></span>
                        Service Aset (6 bulan)
                    </h3>
                    <span class="open-badge">Live</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-maintenance" class="chart-tall"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    Semua laporan service dan yang sudah disetujui
                </div>
            </div>
        </div>
</div>

@if($showKoperasiWidgets ?? false)
    <div class="section-label" id="dashboard-koperasi">
        <i class="fas fa-handshake" style="color:var(--blue-primary);font-size:.7rem;"></i>
        Unit Bisnis Koperasi
    </div>
    <div class="row">
        <div class="col-12 mb-3">
            <div class="dash-chart-card accent-income dashboard-chart-card" data-href="{{ data_get($koperasiChart, 'url') }}">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-exchange-alt"></i></span>
                        Arus Dana Koperasi (6 bulan)
                    </h3>
                    <span class="open-badge"><i class="fas fa-external-link-alt" style="font-size:.6rem;"></i> Dashboard Koperasi</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-koperasi" class="chart-tall"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    Masuk = setoran simpanan · Keluar = penarikan simpanan + pinjaman disalurkan
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 col-sm-12 mb-3">
            <div class="dash-chart-card accent-income dashboard-chart-card" data-href="{{ route('koperasi.pinjaman.index') }}">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-piggy-bank"></i></span>
                        Simpanan dan Pinjaman
                    </h3>
                    <span class="open-badge">Live</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-koperasi-posisi" class="chart-tall"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    Simpanan dan pinjaman yang sedang berjalan
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-12 mb-3">
            <div class="dash-chart-card accent-income dashboard-chart-card" data-href="{{ route('koperasi.anggota.index') }}">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-users"></i></span>
                        Anggota dan Umum
                    </h3>
                    <span class="open-badge">Live</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-koperasi-anggota" class="chart-tall"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    Status verifikasi di data anggota
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-12 mb-3">
            <div class="dash-chart-card accent-income dashboard-chart-card" data-href="{{ route('koperasi.kas-usaha.index') }}">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-cash-register"></i></span>
                        Kas Usaha
                    </h3>
                    <span class="open-badge">Live</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-koperasi-kas" class="chart-tall"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    Uang masuk, keluar, dan saldo
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-12 mb-3">
            <div class="dash-chart-card accent-income dashboard-chart-card" data-href="{{ route('koperasi.verifikasi.index') }}">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-inbox"></i></span>
                        Menunggu Diproses
                    </h3>
                    <span class="open-badge">Live</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-koperasi-menunggu" class="chart-tall"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    Pengajuan pinjaman dan berkas verifikasi
                </div>
            </div>
        </div>
    </div>
@endif

@if($showFinanceWidgets)
    <div class="section-label"><i class="fas fa-chart-line" style="color:var(--blue-primary);font-size:.7rem;"></i> {{ __('app.dashboard.finance_chart') }}</div>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="dash-chart-card accent-income dashboard-chart-card anim-delay-1" data-href="{{ data_get($incomeChart, 'url') }}">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-income"><i class="fas fa-arrow-up"></i></span>
                        {{ __('app.dashboard.income') }}
                    </h3>
                    <span class="open-badge"><i class="fas fa-external-link-alt" style="font-size:.6rem;"></i> {{ __('app.dashboard.open') }}</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-income"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    {{ __('app.dashboard.open_report') }}
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="dash-chart-card accent-expense dashboard-chart-card anim-delay-2" data-href="{{ data_get($expenseChart, 'url') }}">
                <div class="chart-card-header">
                    <h3 class="chart-card-title">
                        <span class="title-icon icon-expense"><i class="fas fa-arrow-down"></i></span>
                        {{ __('app.dashboard.expense') }}
                    </h3>
                    <span class="open-badge"><i class="fas fa-external-link-alt" style="font-size:.6rem;"></i> {{ __('app.dashboard.open') }}</span>
                </div>
                <div class="chart-card-body">
                    <canvas id="chart-expense"></canvas>
                </div>
                <div class="chart-card-footer">
                    <i class="fas fa-info-circle" style="font-size:.7rem;"></i>
                    {{ __('app.dashboard.open_report') }}
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@section('js')
<script src="{{ asset('vendor/adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script>
    (function () {
        const isSuperAdmin = @json((bool) ($isSuperAdmin ?? false));
        const showFinanceWidgets = @json((bool) ($showFinanceWidgets ?? false));
        const chartDataEndpoint = @json(route('dashboard.chart-data'));
        const maintenanceRecipientRoutes = isSuperAdmin ? {
            index: @json(route('dashboard.maintenance-notification-recipients.index')),
            store: @json(route('dashboard.maintenance-notification-recipients.store')),
            master: @json(route('dashboard.maintenance-notification-recipients.master')),
            destroy: @json(route('dashboard.maintenance-notification-recipients.destroy', ['recipient' => '__RECIPIENT__']))
        } : null;
        const refreshIntervalMs = 15000;
        let isRefreshing = false;
        let maintenanceNotificationRecipients = @json($maintenanceNotificationRecipients ?? null);
        const appLocale = @json(app()->getLocale());
        const numberLocale = appLocale === 'en' ? 'en-US' : 'id-ID';
        const dashboardText = {
            additionalEmailSaved: @json(__('app.dashboard.additional_email_saved')),
            emailCount: @json(__('app.dashboard.email_count')),
            noAdditionalEmail: @json(__('app.dashboard.no_additional_email', ['button' => '<strong class="ml-1 mr-1">' . e(__('app.dashboard.add_email')) . '</strong>'])),
            noName: @json(__('app.dashboard.no_name')),
            noAdditionalEmailTitle: @json(__('app.dashboard.no_additional_email_title')),
            noAdditionalEmailModalNote: @json(__('app.dashboard.no_additional_email_modal_note', ['button' => '<strong>+ ' . e(__('app.dashboard.add_email')) . '</strong>'])),
            emailMaintenance: @json(__('app.dashboard.email_maintenance')),
            manageMaintenanceRecipients: @json(__('app.dashboard.manage_maintenance_recipients')),
            maintenanceModalDesc: @json(__('app.dashboard.maintenance_modal_desc')),
            masterEmailActive: @json(__('app.dashboard.master_email_active')),
            additionalEmailBadge: @json(__('app.dashboard.additional_email_badge')),
            quickAddMode: @json(__('app.dashboard.quick_add_mode')),
            manageListMode: @json(__('app.dashboard.manage_list_mode')),
            addNewEmail: @json(__('app.dashboard.add_new_email')),
            addNewEmailDesc: @json(__('app.dashboard.add_new_email_desc')),
            masterEmail: @json(__('app.dashboard.master_email')),
            masterEmailAutoNote: @json(__('app.dashboard.master_email_auto_note')),
            nameOrNote: @json(__('app.dashboard.name_or_note')),
            nameOrNotePlaceholder: @json(__('app.dashboard.name_or_note_placeholder')),
            recipientEmail: @json(__('app.dashboard.recipient_email')),
            addEmail: @json(__('app.dashboard.add_email')),
            additionalEmailList: @json(__('app.dashboard.additional_email_list')),
            additionalEmailListDesc: @json(__('app.dashboard.additional_email_list_desc')),
            activeEmailCount: @json(__('app.dashboard.active_email_count')),
            addMaintenanceEmailModalTitle: @json(__('app.dashboard.add_maintenance_email_modal_title')),
            manageMaintenanceEmailModalTitle: @json(__('app.dashboard.manage_maintenance_email_modal_title')),
            maintenanceEmailLoadWarning: @json(__('app.dashboard.maintenance_email_load_warning')),
            maintenanceEmailAdded: @json(__('app.dashboard.maintenance_email_added')),
            maintenanceEmailDeleted: @json(__('app.dashboard.maintenance_email_deleted')),
            deleteMaintenanceEmailConfirm: @json(__('app.dashboard.delete_maintenance_email_confirm')),
            thisEmail: @json(__('app.dashboard.this_email')),
            chartIncome: @json(__('app.dashboard.chart_income')),
            chartExpense: @json(__('app.dashboard.chart_expense')),
            chartDepreciation: @json(__('app.dashboard.chart_depreciation')),
            chartWa: @json(__('app.dashboard.chart_wa')),
            chartEmail: @json(__('app.dashboard.chart_email')),
        };

        function translateTemplate(template, replacements = {}) {
            return Object.entries(replacements).reduce((text, [key, value]) => {
                return text.replaceAll(`:${key}`, String(value));
            }, String(template || ''));
        }

        const numberFormatter = new Intl.NumberFormat(numberLocale, {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
        const currencyFormatter = new Intl.NumberFormat(numberLocale, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        const themePalettes = {
            light: {
                grid: 'rgba(60, 60, 60, 0.06)',
                tick: '#94a3b8',
                legend: '#64748b'
            },
            dark: {
                grid: 'rgba(148, 163, 184, 0.14)',
                tick: '#94a3b8',
                legend: '#cbd5e1'
            }
        };

        const saldoValueElement = document.getElementById('dashboard-saldo-value');
        const saldoUpdatedElement = document.getElementById('dashboard-saldo-updated');
        const maintenanceRecipientTotalElement = document.getElementById('maintenance-recipient-total');
        const maintenanceRecipientSummaryElement = document.getElementById('maintenance-recipient-summary-text');
        const maintenanceRecipientMasterElement = document.getElementById('maintenance-recipient-master-email');
        const maintenanceRecipientCountBadgeElement = document.getElementById('maintenance-recipient-count-badge');
        const maintenanceRecipientPreviewElement = document.getElementById('maintenance-recipient-preview');

        function formatCurrency(value) {
            const number = Number(value);
            return 'Rp ' + currencyFormatter.format(Number.isNaN(number) ? 0 : number);
        }

        const incomeCanvas = document.getElementById('chart-income');
        const expenseCanvas = document.getElementById('chart-expense');
        let incomeChart = null;
        let expenseChart = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildMaintenanceRecipientChip(label) {
            return `
                <div class="maintenance-chip">
                    <i class="fas fa-envelope"></i>
                    <span>${escapeHtml(label || '')}</span>
                </div>
            `;
        }

        function buildMaintenanceRecipientEmptyState(message) {
            return `
                <div class="maintenance-hub-empty">
                    ${message}
                </div>
            `;
        }

        function updateMaintenanceRecipientSummary(payload) {
            if (!isSuperAdmin || !payload || typeof payload !== 'object') {
                return;
            }

            maintenanceNotificationRecipients = payload;

            if (maintenanceRecipientTotalElement) {
                maintenanceRecipientTotalElement.textContent = String(payload.totalCount ?? 1);
            }

            if (maintenanceRecipientSummaryElement) {
                maintenanceRecipientSummaryElement.textContent = translateTemplate(dashboardText.additionalEmailSaved, {
                    count: payload.additionalCount ?? 0
                });
            }

            if (maintenanceRecipientMasterElement) {
                maintenanceRecipientMasterElement.textContent = payload.master || '-';
            }

            if (maintenanceRecipientCountBadgeElement) {
                maintenanceRecipientCountBadgeElement.textContent = translateTemplate(dashboardText.emailCount, {
                    count: payload.additionalCount ?? 0
                });
            }

            if (maintenanceRecipientPreviewElement) {
                const storedRecipients = Array.isArray(payload.stored) ? payload.stored : [];

                maintenanceRecipientPreviewElement.innerHTML = storedRecipients.length > 0
                    ? storedRecipients.map((recipient) => buildMaintenanceRecipientChip(recipient.label || recipient.email || '')).join('')
                    : buildMaintenanceRecipientEmptyState(dashboardText.noAdditionalEmail);
            }
        }

        function buildMaintenanceRecipientManagerBody(mode = 'manage') {
            const config = maintenanceNotificationRecipients && typeof maintenanceNotificationRecipients === 'object'
                ? maintenanceNotificationRecipients
                : {
                    master: '',
                    stored: [],
                    additionalCount: 0,
                    totalCount: 0
                };

            const storedRecipients = Array.isArray(config.stored) ? config.stored : [];
            const storedRecipientsHtml = storedRecipients.length > 0
                ? storedRecipients.map((recipient) => `
                    <div class="maintenance-modal-item">
                        <div>
                            <div class="maintenance-modal-item-name">${escapeHtml(recipient.name || dashboardText.noName)}</div>
                            <div class="maintenance-modal-item-email">${escapeHtml(recipient.email || '')}</div>
                            ${buildMaintenanceRecipientChip(recipient.label || recipient.email || '')}
                        </div>
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger delete-maintenance-recipient-button"
                            data-id="${escapeHtml(recipient.id || '')}"
                            data-label="${escapeHtml(recipient.label || recipient.email || '')}"
                            style="border-radius:12px; min-width:44px;"
                        >
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `).join('')
                : `
                    <div class="maintenance-modal-empty">
                        <i class="fas fa-envelope-open-text"></i>
                        <div class="font-weight-bold mb-2">${dashboardText.noAdditionalEmailTitle}</div>
                        <div style="max-width:320px; line-height:1.7;">
                            ${dashboardText.noAdditionalEmailModalNote}
                        </div>
                    </div>
                `;

            return `
                <div class="maintenance-modal-shell">
                    <div class="maintenance-modal-hero">
                        <div>
                            <div class="maintenance-modal-hero-kicker">
                                <i class="fas fa-paper-plane"></i>
                                ${dashboardText.emailMaintenance}
                            </div>
                            <div class="maintenance-modal-hero-title">
                                ${dashboardText.manageMaintenanceRecipients}
                            </div>
                            <p class="maintenance-modal-hero-text">
                                ${dashboardText.maintenanceModalDesc}
                            </p>
                            <div class="maintenance-modal-hero-badges">
                                <span class="maintenance-soft-badge master">
                                    <i class="fas fa-lock"></i>${dashboardText.masterEmailActive}
                                </span>
                                <span class="maintenance-soft-badge count">
                                    <i class="fas fa-users"></i>${escapeHtml(translateTemplate(dashboardText.additionalEmailBadge, { count: config.additionalCount ?? 0 }))}
                                </span>
                                <span class="maintenance-soft-badge count">
                                    <i class="fas fa-window-restore"></i>${mode === 'add' ? dashboardText.quickAddMode : dashboardText.manageListMode}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="maintenance-modal-content">
                        <div class="maintenance-modal-grid">
                            <div class="maintenance-modal-panel">
                                <div class="maintenance-modal-panel-title">${dashboardText.addNewEmail}</div>
                                <div class="maintenance-modal-panel-text">
                                    ${dashboardText.addNewEmailDesc}
                                </div>

                                <div class="maintenance-modal-master-box">
                                    <div class="maintenance-modal-master-label">${dashboardText.masterEmail}</div>
                                    <div class="maintenance-modal-master-email">${escapeHtml(config.master || '-')}</div>
                                    <div class="maintenance-modal-master-note">${dashboardText.masterEmailAutoNote}</div>
                                    <form id="maintenance-master-form" class="d-flex mt-2" style="gap:.5rem;">
                                        <input type="email" name="email" class="form-control" value="${escapeHtml(config.master || '')}" aria-label="${dashboardText.masterEmail}" required>
                                        <button type="submit" class="btn btn-primary text-nowrap">Ganti email</button>
                                    </form>
                                </div>

                                <form id="maintenance-recipient-form">
                                    <div class="form-group">
                                        <label for="maintenance-recipient-name">${dashboardText.nameOrNote}</label>
                                        <input type="text" id="maintenance-recipient-name" name="name" class="form-control" placeholder="${dashboardText.nameOrNotePlaceholder}">
                                    </div>
                                    <div class="form-group">
                                        <label for="maintenance-recipient-email">${dashboardText.recipientEmail}</label>
                                        <input type="email" id="maintenance-recipient-email" name="email" class="form-control" placeholder="nama@email.com" required>
                                    </div>
                                    <button type="submit" class="maintenance-hub-btn maintenance-hub-btn-primary w-100" style="min-width:100%;">
                                        <i class="fas fa-plus"></i>
                                        ${dashboardText.addEmail}
                                    </button>
                                </form>
                            </div>

                            <div class="maintenance-modal-panel">
                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap:.75rem;">
                                    <div>
                                        <div class="maintenance-modal-panel-title mb-1">${dashboardText.additionalEmailList}</div>
                                        <div class="maintenance-modal-panel-text mb-0">
                                            ${dashboardText.additionalEmailListDesc}
                                        </div>
                                    </div>
                                    <span class="maintenance-soft-badge count">
                                        <i class="fas fa-envelope"></i>${escapeHtml(translateTemplate(dashboardText.activeEmailCount, { count: config.additionalCount ?? 0 }))}
                                    </span>
                                </div>

                                <div class="maintenance-modal-list">
                                    ${storedRecipientsHtml}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        async function loadMaintenanceRecipientConfig() {
            if (!isSuperAdmin || !maintenanceRecipientRoutes) {
                return maintenanceNotificationRecipients;
            }

            const response = await Http.get(maintenanceRecipientRoutes.index);
            const payload = response?.data ?? null;

            if (payload) {
                updateMaintenanceRecipientSummary(payload);
            }

            return payload;
        }

        function showMaintenanceRecipientManager(mode = 'manage') {
            modal.show(
                mode === 'add' ? dashboardText.addMaintenanceEmailModalTitle : dashboardText.manageMaintenanceEmailModalTitle,
                buildMaintenanceRecipientManagerBody(mode),
                '',
                {
                    dialogClass: 'modal-xl modal-dialog-scrollable maintenance-modal-dialog',
                    contentClass: 'modal-content maintenance-modal-dialog-content',
                    headerClass: 'modal-header maintenance-modal-header',
                    bodyClass: 'modal-body p-0 maintenance-modal-body',
                    footerClass: 'modal-footer maintenance-modal-footer'
                }
            );

            if (mode === 'add') {
                setTimeout(() => {
                    const emailInput = document.getElementById('maintenance-recipient-email');
                    if (emailInput) {
                        emailInput.focus();
                    }
                }, 150);
            }
        }

        function isDarkTheme() {
            if (window.ThemeManager) {
                return window.ThemeManager.isDark();
            }

            return document.body.classList.contains('dark-mode');
        }

        function getActiveThemePalette() {
            return isDarkTheme() ? themePalettes.dark : themePalettes.light;
        }

        function createGridLines(color) {
            return {
                display: true,
                color: color
            };
        }

        function createScales(options = {}) {
            const palette = getActiveThemePalette();
            const useCurrencyAxis = Boolean(options.currency);
            const yAxisTicks = {
                beginAtZero: true,
                maxTicksLimit: 3,
                fontColor: palette.tick,
                fontSize: 10
            };

            if (useCurrencyAxis) {
                yAxisTicks.callback = (value) => 'Rp ' + numberFormatter.format(value);
            }

            return {
                xAxes: [{
                    gridLines: createGridLines(palette.grid),
                    ticks: {
                        maxTicksLimit: 4,
                        fontColor: palette.tick,
                        fontSize: 10
                    }
                }],
                yAxes: [{
                    ticks: yAxisTicks,
                    gridLines: createGridLines(palette.grid)
                }]
            };
        }

        function createLegend(display) {
            const palette = getActiveThemePalette();

            return {
                display: display,
                labels: {
                    boxWidth: 9,
                    fontSize: 10,
                    fontColor: palette.legend
                }
            };
        }

        if (showFinanceWidgets && incomeCanvas) {
            incomeChart = new Chart(incomeCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json(data_get($incomeChart, 'labels', [])),
                    datasets: [{
                        label: dashboardText.chartIncome,
                        data: @json(data_get($incomeChart, 'values', [])),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 2.5,
                        pointBackgroundColor: '#2563eb',
                        borderWidth: 2.5
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    legend: createLegend(false),
                    scales: createScales({ currency: true })
                }
            });
        }

        if (showFinanceWidgets && expenseCanvas) {
            expenseChart = new Chart(expenseCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json(data_get($expenseChart, 'labels', [])),
                    datasets: [
                        {
                            label: dashboardText.chartExpense,
                            data: @json(data_get($expenseChart, 'expenseValues', [])),
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: false, tension: 0.4, pointRadius: 2.5, borderWidth: 2.5,
                            pointBackgroundColor: '#ef4444'
                        },
                        {
                            label: dashboardText.chartDepreciation,
                            data: @json(data_get($expenseChart, 'depreciationValues', [])),
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, 0.1)',
                            fill: false, tension: 0.4, pointRadius: 2.5, borderWidth: 2.5,
                            pointBackgroundColor: '#f59e0b'
                        }
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    legend: createLegend(true),
                    scales: createScales({ currency: true })
                }
            });
        }

        const showKoperasiWidgets = @json((bool) ($showKoperasiWidgets ?? false));
        const koperasiCanvas = document.getElementById('chart-koperasi');
        let koperasiChart = null;

        if (showKoperasiWidgets && koperasiCanvas) {
            koperasiChart = new Chart(koperasiCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json(data_get($koperasiChart ?? [], 'labels', [])),
                    datasets: [
                        {
                            label: 'Uang Masuk',
                            data: @json(data_get($koperasiChart ?? [], 'pemasukan', [])),
                            borderColor: '#16a34a', backgroundColor: 'rgba(22, 163, 74, 0.1)',
                            fill: false, tension: 0.4, pointRadius: 2.5, borderWidth: 2.5, pointBackgroundColor: '#16a34a'
                        },
                        {
                            label: 'Uang Keluar',
                            data: @json(data_get($koperasiChart ?? [], 'pengeluaran', [])),
                            borderColor: '#ef4444', backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: false, tension: 0.4, pointRadius: 2.5, borderWidth: 2.5, pointBackgroundColor: '#ef4444'
                        },
                        {
                            label: 'Saldo Berjalan',
                            data: @json(data_get($koperasiChart ?? [], 'saldo', [])),
                            borderColor: '#2563eb', backgroundColor: 'rgba(37, 99, 235, 0.08)',
                            fill: true, tension: 0.4, pointRadius: 2.5, borderWidth: 2, pointBackgroundColor: '#2563eb'
                        }
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    legend: createLegend(true),
                    scales: createScales({ currency: true })
                }
            });
        }

        function applyKoperasiData(payload) {
            if (!showKoperasiWidgets || !payload) return;
            if (koperasiChart && payload.koperasiChart) {
                koperasiChart.data.labels = payload.koperasiChart.labels || [];
                koperasiChart.data.datasets[0].data = payload.koperasiChart.pemasukan || [];
                koperasiChart.data.datasets[1].data = payload.koperasiChart.pengeluaran || [];
                koperasiChart.data.datasets[2].data = payload.koperasiChart.saldo || [];
                koperasiChart.update();
            }
        }

        function refreshChartTheme() {
            if (memberChart) {
                memberChart.options.legend = createLegend(true);
                memberChart.update();
            }
            [[assetChart, false, false], [maintenanceChart, false, true], [positionChart, true, false], [cashChart, true, false], [waitingChart, false, false]].forEach(([chart, currency, legend]) => {
                if (!chart) return;
                chart.options = Object.assign(chart.options, barOptions(currency, legend));
                chart.update();
            });
            if (incomeChart) {
                incomeChart.options.legend = createLegend(false);
                incomeChart.options.scales = createScales({ currency: true });
                incomeChart.update();
            }

            if (expenseChart) {
                expenseChart.options.legend = createLegend(true);
                expenseChart.options.scales = createScales({ currency: true });
                expenseChart.update();
            }
            if (koperasiChart) {
                koperasiChart.options.legend = createLegend(true);
                koperasiChart.options.scales = createScales({ currency: true });
                koperasiChart.update();
            }
        }

        const barOptions = (currency, legend) => {
            const scales = createScales({ currency: currency });
            scales.xAxes[0].ticks.autoSkip = false;
            delete scales.xAxes[0].ticks.maxTicksLimit;
            scales.yAxes[0].ticks.beginAtZero = true;
            scales.yAxes[0].ticks.precision = 0;

            return { maintainAspectRatio: false, responsive: true, legend: createLegend(legend), scales: scales, layout: { padding: { top: 18 } } };
        };

        // Menuliskan angka di atas tiap batang supaya nilainya terbaca tanpa diarahkan kursor.
        const valueLabels = (currency) => ({
            afterDatasetsDraw: (chart) => {
                const ctx = chart.ctx;
                ctx.save();
                ctx.font = '600 11px sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'bottom';
                ctx.fillStyle = getActiveThemePalette().tick;
                chart.data.datasets.forEach((dataset, datasetIndex) => {
                    chart.getDatasetMeta(datasetIndex).data.forEach((bar, index) => {
                        const value = Number(dataset.data[index] || 0);
                        ctx.fillText((currency ? 'Rp ' : '') + numberFormatter.format(value), bar._model.x, bar._model.y - 3);
                    });
                });
                ctx.restore();
            }
        });

        function makeBarChart(id, labels, datasets, currency) {
            const canvas = document.getElementById(id);
            if (!canvas) return null;

            return new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: { labels: labels, datasets: datasets },
                options: barOptions(currency, datasets.length > 1),
                plugins: [valueLabels(currency)]
            });
        }

        const koperasiPosition = (summary) => [
            'simpanan_pokok', 'simpanan_wajib', 'simpanan_sukarela', 'pinjaman_berjalan_sisa', 'pinjaman_menunggak_sisa'
        ].map((key) => Number((summary || {})[key] || 0));

        const assetChart = makeBarChart('chart-asset-unit', @json($assetChart['labels']), [
            { label: 'Aset', data: @json($assetChart['values']), backgroundColor: '#2563eb' }
        ], false);

        const maintenanceChart = makeBarChart('chart-maintenance', @json($maintenanceChart['labels']), [
            { label: 'Semua laporan', data: @json($maintenanceChart['total']), backgroundColor: '#2563eb' },
            { label: 'Disetujui', data: @json($maintenanceChart['approved']), backgroundColor: '#16a34a' }
        ], false);

        const positionChart = makeBarChart('chart-koperasi-posisi',
            ['Pokok', 'Wajib', 'Sukarela', 'Piutang berjalan', 'Menunggak'], [
                { label: 'Rupiah', data: koperasiPosition(@json($koperasiSummary ?? [])), backgroundColor: ['#2563eb', '#0ea5e9', '#14b8a6', '#f59e0b', '#ef4444'] }
            ], true);

        // Klik batang unit membuka daftar aset unit tersebut.
        if (assetChart) {
            assetChart.options.onClick = (event) => {
                const bar = assetChart.getElementAtEvent(event)[0];
                if (bar) {
                    window.location.href = @json(route('asset-management.index')) + '?unit=' + encodeURIComponent(assetChart.data.labels[bar._index]);
                }
            };
        }

        const cashValues = (summary) => ['kas_usaha_masuk', 'kas_usaha_keluar', 'kas_usaha_saldo'].map((key) => Number((summary || {})[key] || 0));
        const waitingValues = (summary) => ['pengajuan_menunggu', 'verifikasi_menunggu'].map((key) => Number((summary || {})[key] || 0));
        const memberValues = (summary) => ['jumlah_terverifikasi', 'jumlah_umum'].map((key) => Number((summary || {})[key] || 0));
        const memberLabels = (values) => ['Anggota (' + values[0] + ')', 'Umum (' + values[1] + ')'];

        const cashChart = makeBarChart('chart-koperasi-kas', ['Masuk', 'Keluar', 'Saldo'], [
            { label: 'Rupiah', data: cashValues(@json($koperasiSummary ?? [])), backgroundColor: ['#16a34a', '#ef4444', '#2563eb'] }
        ], true);

        const waitingChart = makeBarChart('chart-koperasi-menunggu', ['Pengajuan pinjaman', 'Berkas verifikasi'], [
            { label: 'Jumlah', data: waitingValues(@json($koperasiSummary ?? [])), backgroundColor: ['#f59e0b', '#0ea5e9'] }
        ], false);

        let memberChart = null;
        const memberCanvas = document.getElementById('chart-koperasi-anggota');
        if (memberCanvas) {
            const values = memberValues(@json($koperasiSummary ?? []));
            memberChart = new Chart(memberCanvas.getContext('2d'), {
                type: 'doughnut',
                data: { labels: memberLabels(values), datasets: [{ data: values, backgroundColor: ['#16a34a', '#f59e0b'], borderWidth: 0 }] },
                options: { maintainAspectRatio: false, responsive: true, legend: createLegend(true) }
            });
        }

        function applyLiveCharts(payload) {
            if (assetChart && payload.assetChart) {
                assetChart.data.labels = payload.assetChart.labels;
                assetChart.data.datasets[0].data = payload.assetChart.values;
                assetChart.update();
            }

            if (maintenanceChart && payload.maintenanceChart) {
                maintenanceChart.data.labels = payload.maintenanceChart.labels;
                maintenanceChart.data.datasets[0].data = payload.maintenanceChart.total;
                maintenanceChart.data.datasets[1].data = payload.maintenanceChart.approved;
                maintenanceChart.update();
            }

            if (payload.koperasiSummary) {
                [[positionChart, koperasiPosition], [cashChart, cashValues], [waitingChart, waitingValues], [memberChart, memberValues]].forEach(([chart, values]) => {
                    if (!chart) return;
                    chart.data.datasets[0].data = values(payload.koperasiSummary);
                    if (chart === memberChart) chart.data.labels = memberLabels(chart.data.datasets[0].data);
                    chart.update();
                });
            }

            const time = document.getElementById('dashboard-live-time');
            if (time) {
                time.textContent = new Date().toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false }).replace(/\./g, ':');
            }
        }

        function applyDashboardData(payload) {
            if (!payload || typeof payload !== 'object') return;

            if (showFinanceWidgets && saldoValueElement) {
                saldoValueElement.textContent = formatCurrency(payload.saldo ?? 0);
            }
            if (showFinanceWidgets && saldoUpdatedElement) {
                saldoUpdatedElement.textContent = payload.saldoUpdatedAt || '-';
            }

            if (incomeChart && payload.incomeChart) {
                incomeChart.data.labels = payload.incomeChart.labels || [];
                incomeChart.data.datasets[0].data = payload.incomeChart.values || [];
                incomeChart.update();
            }

            if (expenseChart && payload.expenseChart) {
                expenseChart.data.labels = payload.expenseChart.labels || [];
                expenseChart.data.datasets[0].data = payload.expenseChart.expenseValues || [];
                expenseChart.data.datasets[1].data = payload.expenseChart.depreciationValues || [];
                expenseChart.update();
            }

            if (isSuperAdmin && payload.maintenanceNotificationRecipients) {
                updateMaintenanceRecipientSummary(payload.maintenanceNotificationRecipients);
            }
            applyKoperasiData(payload);
            applyLiveCharts(payload);
        }

        async function refreshDashboardData() {
            if (isRefreshing) return;
            isRefreshing = true;
            try {
                const response = await fetch(chartDataEndpoint, {
                    method: 'GET',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) return;
                const payload = await response.json();
                applyDashboardData(payload);
            } catch (error) {
                // Ignore intermittent network failure and try again in next interval.
            } finally {
                isRefreshing = false;
            }
        }

        document.querySelectorAll('.dashboard-chart-card').forEach((card) => {
            card.addEventListener('click', () => {
                const targetUrl = card.getAttribute('data-href');
                if (targetUrl) window.location.href = targetUrl;
            });
        });

        if (isSuperAdmin) {
            updateMaintenanceRecipientSummary(maintenanceNotificationRecipients);

            $(document).on('click', '#open-maintenance-recipient-add, #open-maintenance-recipient-manager', async function (event) {
                event.preventDefault();
                const mode = event.currentTarget.id === 'open-maintenance-recipient-add' ? 'add' : 'manage';
                showMaintenanceRecipientManager(mode);
                Loading.show();

                try {
                    const latestPayload = await loadMaintenanceRecipientConfig();
                    if (latestPayload) {
                        showMaintenanceRecipientManager(mode);
                    }
                } catch (error) {
                    Notification.warning(dashboardText.maintenanceEmailLoadWarning);
                } finally {
                    Loading.hide();
                }
            });

            $(document).on('submit', '#maintenance-master-form', async function (event) {
                event.preventDefault();

                const form = event.currentTarget;
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                Loading.show();

                try {
                    const response = await Http.post(maintenanceRecipientRoutes.master, new FormData(form));

                    updateMaintenanceRecipientSummary(response?.data ?? null);
                    showMaintenanceRecipientManager('manage');
                    Notification.success(response?.message);
                } catch (error) {
                    Notification.error(error);
                } finally {
                    Loading.hide();
                }
            });

            $(document).on('submit', '#maintenance-recipient-form', async function (event) {
                event.preventDefault();

                const form = event.currentTarget;
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                Loading.show();

                try {
                    const response = await Http.post(
                        maintenanceRecipientRoutes.store,
                        new FormData(form)
                    );

                    updateMaintenanceRecipientSummary(response?.data ?? null);
                    showMaintenanceRecipientManager('add');
                    Notification.success(response?.message || dashboardText.maintenanceEmailAdded);
                } catch (error) {
                    Notification.error(error);
                } finally {
                    Loading.hide();
                }
            });

            $(document).on('click', '.delete-maintenance-recipient-button', async function () {
                const recipientId = $(this).data('id');
                const recipientLabel = $(this).data('label') || dashboardText.thisEmail;

                const confirmation = await Notification.confirmation(
                    translateTemplate(dashboardText.deleteMaintenanceEmailConfirm, { email: recipientLabel })
                );
                if (!confirmation.isConfirmed) {
                    return;
                }

                Loading.show();

                try {
                    const response = await Http.delete(
                        maintenanceRecipientRoutes.destroy.replace('__RECIPIENT__', recipientId)
                    );

                    updateMaintenanceRecipientSummary(response?.data ?? null);
                    showMaintenanceRecipientManager('manage');
                    Notification.success(response?.message || dashboardText.maintenanceEmailDeleted);
                } catch (error) {
                    Notification.error(error);
                } finally {
                    Loading.hide();
                }
            });
        }

        window.addEventListener('app:theme-change', refreshChartTheme);

        setInterval(refreshDashboardData, refreshIntervalMs);
    })();
</script>
@endsection
