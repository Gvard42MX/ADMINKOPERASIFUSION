@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Halaman Utama')

@section('content')

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
<style>


        .tjp-katalog-shell {
            /* Palette Asli Logo Tirta Jatik Pers */
            --primary: #09509F;           /* Royal Blue */
            --primary-bright: #1D70D0;
            --primary-dim: #05336B;
            --primary-glow: rgba(9, 80, 159, 0.18);
            --primary-tint: #EFF6FF;

            --accent-gold: #FBBC00;       /* Jatik Gold / Yellow */
            --accent-gold-dark: #D97706;
            --accent-gold-tint: #FFFBEB;

            --accent-green: #1F9B4A;      /* Emerald Green */
            --accent-green-tint: #F0FDF4;

            --accent-red: #E7332A;        /* Coral Red */
            --accent-red-tint: #FEF2F2;

            /* Full Clean White Theme */
            --bg-body: #FFFFFF;
            --bg-surface: #FFFFFF;
            --bg-card: #FFFFFF;
            --bg-card-hover: #F8FAFC;
            --border-color: #E2E8F0;
            --border-light: #F1F5F9;

            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #94A3B8;
        }

.tjp-katalog-shell {

            background: #FFFFFF;
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.6;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        
}


        /* Container */
        .tjp-katalog-shell .tjp-container {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }


        /* Navbar */
        .tjp-katalog-shell .tjp-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            transition: all 0.3s;
        }

        .tjp-katalog-shell .tjp-navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 76px;
            gap: 20px;
        }

        .tjp-katalog-shell .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        
        
        
        

        /* Search Bar & Live Dropdown */
        .tjp-katalog-shell .tjp-navbar-search-wrap {
            flex: 1;
            max-width: 440px;
            min-width: 200px;
            position: relative;
        }

        .tjp-katalog-shell .search-input-container {
            display: flex;
            align-items: center;
            position: relative;
            width: 100%;
            background: #F8FAFC;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            padding: 3px 4px 3px 12px;
            transition: all 0.25s ease;
        }

        .tjp-katalog-shell .search-input-container:focus-within {
            background: #FFFFFF;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        .tjp-katalog-shell .search-leading-icon {
            color: var(--text-muted);
            font-size: 0.9rem;
            pointer-events: none;
            flex-shrink: 0;
            transition: color 0.2s;
            margin-right: 8px;
        }

        .tjp-katalog-shell .search-input-container:focus-within .search-leading-icon {
            color: var(--primary);
        }

        .tjp-katalog-shell .tjp-navbar-search-input {
            flex: 1;
            background: transparent;
            border: none;
            padding: 8px 4px;
            color: var(--text-primary);
            font-size: 0.875rem;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-width: 0;
        }

        .tjp-katalog-shell .tjp-navbar-search-input::placeholder {
            color: var(--text-muted);
        }

        .tjp-katalog-shell .search-clear-btn {
            background: #E2E8F0;
            border: none;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 0.72rem;
            cursor: pointer;
            margin-right: 6px;
            text-decoration: none;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .tjp-katalog-shell .search-clear-btn:hover {
            background: #CBD5E1;
            color: var(--text-primary);
        }

        .tjp-katalog-shell .search-submit-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            border: none;
            color: #FFFFFF;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .tjp-katalog-shell .search-submit-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(9, 80, 159, 0.3);
        }


        /* Live Search Dropdown */
        .tjp-katalog-shell .search-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 16px 36px -4px rgba(15, 23, 42, 0.16);
            z-index: 150;
            overflow: hidden;
            animation: searchFadeIn 0.2s ease-out;
        }

        @keyframes searchFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .tjp-katalog-shell .search-dropdown-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 16px;
            background: #F8FAFC;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tjp-katalog-shell .dropdown-header-title {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
        }

        .tjp-katalog-shell .dropdown-header-count {
            background: var(--primary-tint);
            color: var(--primary);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.7rem;
        }

        .tjp-katalog-shell .search-dropdown-body {
            max-height: 340px;
            overflow-y: auto;
        }

        .tjp-katalog-shell .search-dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            text-decoration: none;
            color: var(--text-primary);
            transition: background 0.15s;
            border-bottom: 1px solid var(--border-light);
            cursor: pointer;
        }

        .tjp-katalog-shell .search-dropdown-item:last-child {
            border-bottom: none;
        }

        .tjp-katalog-shell .search-dropdown-item:hover {
            background: #F1F5F9;
        }

        .tjp-katalog-shell .search-item-thumb {
            width: 36px;
            height: 48px;
            border-radius: 6px;
            overflow: hidden;
            background: #E2E8F0;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tjp-katalog-shell .search-item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tjp-katalog-shell .search-item-thumb-default {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-dim), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 0.75rem;
        }

        .tjp-katalog-shell .search-item-info {
            flex: 1;
            min-width: 0;
        }

        .tjp-katalog-shell .search-item-title {
            font-family: 'Outfit', sans-serif;
            font-size: 0.875rem;
            font-weight: 700;
            color: #0F172A;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .tjp-katalog-shell .search-item-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 3px;
        }

        .tjp-katalog-shell .search-item-isbn {
            display: inline-block;
            font-family: monospace;
            background: var(--accent-gold-tint);
            color: var(--accent-gold-dark);
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .tjp-katalog-shell .search-dropdown-empty {
            padding: 24px 16px;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .tjp-katalog-shell .search-dropdown-loading {
            padding: 20px;
            text-align: center;
            color: var(--primary);
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .tjp-katalog-shell .search-dropdown-footer {
            padding: 10px 16px;
            background: #F8FAFC;
            border-top: 1px solid var(--border-color);
            text-align: center;
        }

        .tjp-katalog-shell .search-dropdown-footer a {
            color: var(--primary);
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s;
        }

        .tjp-katalog-shell .search-dropdown-footer a:hover {
            color: var(--primary-bright);
            text-decoration: underline;
        }


        /* Right Nav */
        .tjp-katalog-shell .tjp-navbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .tjp-katalog-shell .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        
        
        .tjp-katalog-shell .nav-divider {
            width: 1px;
            height: 22px;
            background: #E2E8F0;
            flex-shrink: 0;
        }


        .tjp-katalog-shell .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .tjp-katalog-shell .btn-nav-outline {
            text-decoration: none;
            color: #334155;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            padding: 7px 13px;
            border-radius: 10px;
            font-size: 0.825rem;
            font-weight: 600;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }

        .tjp-katalog-shell .btn-nav-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-tint);
        }

        .tjp-katalog-shell .btn-nav-primary {
            text-decoration: none;
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            color: #ffffff;
            padding: 7px 16px;
            border-radius: 10px;
            font-size: 0.825rem;
            font-weight: 700;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 3px 10px rgba(9, 80, 159, 0.2);
            white-space: nowrap;
            cursor: pointer;
        }

        .tjp-katalog-shell .btn-nav-primary:hover {
            background: linear-gradient(135deg, var(--primary-dim), var(--primary));
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(9, 80, 159, 0.3);
            color: #ffffff;
        }


        .tjp-katalog-shell .btn-nav-subscription {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 10px;
            font-size: 0.825rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
            border: 1.5px solid transparent;
        }

        .tjp-katalog-shell .btn-nav-subscription.active-sub {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
            border-color: #F59E0B;
            color: #92400E;
            box-shadow: 0 2px 6px rgba(245, 158, 11, 0.15);
        }

        .tjp-katalog-shell .btn-nav-subscription.active-sub:hover {
            background: #FDE68A;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
        }

        .tjp-katalog-shell .btn-nav-subscription.pending-sub {
            background: #FFFBEB;
            border-color: #F59E0B;
            color: #92400E;
        }

        .tjp-katalog-shell .btn-nav-subscription.pending-sub:hover {
            background: #FEF3C7;
            transform: translateY(-1px);
        }

        .tjp-katalog-shell .btn-nav-subscription.cta-sub {
            background: #EFF6FF;
            border-color: #BFDBFE;
            color: #09509F;
        }

        .tjp-katalog-shell .btn-nav-subscription.cta-sub:hover {
            background: #DBEAFE;
            color: #073B75;
            transform: translateY(-1px);
        }


        /* Profile Dropdown Navbar */
        .tjp-katalog-shell .nav-profile-wrapper {
            position: relative;
        }

        .tjp-katalog-shell .nav-profile-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px 5px 6px;
            background: #FFFFFF;
            border: 1.5px solid #E2E8F0;
            border-radius: 22px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            font-family: inherit;
        }

        .tjp-katalog-shell .nav-profile-trigger:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
        }

        .tjp-katalog-shell .nav-profile-trigger.active {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-glow);
            background: #FFFFFF;
        }

        .tjp-katalog-shell .nav-profile-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            color: #FFFFFF;
            font-weight: 800;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(9, 80, 159, 0.25);
            flex-shrink: 0;
        }

        .tjp-katalog-shell .nav-profile-info {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tjp-katalog-shell .nav-profile-name {
            font-size: 0.84rem;
            font-weight: 700;
            color: #0F172A;
            max-width: 115px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .tjp-katalog-shell .nav-profile-vip-pill {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            border: 1px solid #FDE68A;
            color: #92400E;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 10px;
        }

        .tjp-katalog-shell .nav-profile-vip-pill i {
            color: #D97706;
            font-size: 0.65rem;
        }

        .tjp-katalog-shell .nav-profile-chevron {
            font-size: 0.65rem;
            color: #94A3B8;
            transition: transform 0.25s ease, color 0.2s;
        }

        .tjp-katalog-shell .nav-profile-trigger.active .nav-profile-chevron {
            transform: rotate(180deg);
            color: var(--primary);
        }


        /* Dropdown Panel */
        .tjp-katalog-shell .nav-profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 290px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            box-shadow: 0 20px 45px -8px rgba(15, 23, 42, 0.16), 0 0 1px rgba(0, 0, 0, 0.08);
            display: none;
            flex-direction: column;
            z-index: 1000;
            overflow: hidden;
            transform-origin: top right;
            animation: navProfileFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes navProfileFadeIn {
            from { opacity: 0; transform: scale(0.96) translateY(-6px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .tjp-katalog-shell .nav-profile-dropdown.show {
            display: flex;
        }


        /* User Header inside Dropdown */
        .tjp-katalog-shell .dropdown-user-card {
            padding: 14px 16px;
            background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tjp-katalog-shell .dropdown-user-avatar-lg {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            color: #FFFFFF;
            font-size: 1.15rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(9, 80, 159, 0.25);
            flex-shrink: 0;
        }

        .tjp-katalog-shell .dropdown-user-meta {
            min-width: 0;
            flex: 1;
        }

        .tjp-katalog-shell .dropdown-user-name {
            font-family: 'Outfit', sans-serif;
            font-size: 0.92rem;
            font-weight: 800;
            color: #0F172A;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.25;
        }

        .tjp-katalog-shell .dropdown-user-status {
            margin-top: 4px;
        }

        .tjp-katalog-shell .dropdown-badge-vip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #FEF3C7;
            border: 1px solid #FDE68A;
            color: #92400E;
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.2px;
        }

        .tjp-katalog-shell .dropdown-badge-vip i {
            color: #D97706;
        }

        .tjp-katalog-shell .dropdown-badge-pending {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #FFFBEB;
            border: 1px solid #FCD34D;
            color: #B45309;
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .tjp-katalog-shell .dropdown-badge-pending i {
            color: #D97706;
        }

        .tjp-katalog-shell .dropdown-badge-regular {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            color: #475569;
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
        }


        .tjp-katalog-shell .dropdown-section-title {
            padding: 10px 16px 4px;
            font-size: 0.68rem;
            font-weight: 800;
            color: #94A3B8;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .tjp-katalog-shell .dropdown-menu-item {
            padding: 9px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #1E293B;
            transition: all 0.15s ease;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            box-sizing: border-box;
        }

        .tjp-katalog-shell .dropdown-menu-item:hover {
            background: #F8FAFC;
        }

        .tjp-katalog-shell .dropdown-item-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.88rem;
            flex-shrink: 0;
            transition: transform 0.15s;
        }

        .tjp-katalog-shell .dropdown-menu-item:hover .dropdown-item-icon {
            transform: scale(1.06);
        }

        .tjp-katalog-shell .dropdown-item-icon.gold {
            background: #FFFBEB;
            color: #D97706;
            border: 1px solid #FDE68A;
        }

        .tjp-katalog-shell .dropdown-item-icon.amber {
            background: #FFFBEB;
            color: #B45309;
            border: 1px solid #FCD34D;
        }

        .tjp-katalog-shell .dropdown-item-icon.blue {
            background: #EFF6FF;
            color: #09509F;
            border: 1px solid #BFDBFE;
        }

        .tjp-katalog-shell .dropdown-item-icon.slate {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .tjp-katalog-shell .dropdown-item-icon.royal {
            background: #EFF6FF;
            color: #1D70D0;
            border: 1px solid #BFDBFE;
        }

        .tjp-katalog-shell .dropdown-item-icon.red {
            background: #FEF2F2;
            color: #EF4444;
            border: 1px solid #FECACA;
        }

        .tjp-katalog-shell .dropdown-item-content {
            flex: 1;
            min-width: 0;
        }

        .tjp-katalog-shell .dropdown-item-title {
            font-size: 0.835rem;
            font-weight: 700;
            color: #1E293B;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            line-height: 1.25;
        }

        .tjp-katalog-shell .dropdown-item-sub {
            font-size: 0.72rem;
            color: #64748B;
            display: block;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .tjp-katalog-shell .dropdown-tag-active {
            font-size: 0.65rem;
            font-weight: 800;
            color: #92400E;
            background: #FEF3C7;
            padding: 1px 6px;
            border-radius: 6px;
            border: 1px solid #FDE68A;
        }

        .tjp-katalog-shell .dropdown-tag-pending {
            font-size: 0.65rem;
            font-weight: 800;
            color: #B45309;
            background: #FFFBEB;
            padding: 1px 6px;
            border-radius: 6px;
            border: 1px solid #FCD34D;
        }

        .tjp-katalog-shell .dropdown-divider {
            height: 1px;
            background: #F1F5F9;
            margin: 6px 0;
        }

        .tjp-katalog-shell .dropdown-menu-item.logout {
            color: #EF4444;
            padding-bottom: 12px;
        }

        .tjp-katalog-shell .dropdown-menu-item.logout:hover {
            background: #FEF2F2;
        }

        .tjp-katalog-shell .dropdown-menu-item.logout .dropdown-item-title {
            color: #EF4444;
        }


        /* Modal Pilihan Paket Langganan */
        .tjp-katalog-shell .sub-modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(8px);
            z-index: 99998;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .tjp-katalog-shell .sub-modal-backdrop.active {
            display: flex;
            opacity: 1;
        }

        .tjp-katalog-shell .sub-modal-container {
            width: 100%;
            max-width: 920px;
            max-height: 90vh;
            background: #FFFFFF;
            border-radius: 24px;
            overflow-y: auto;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4);
            transform: scale(0.96);
            transition: transform 0.25s ease;
            position: relative;
            padding: 36px 32px;
        }

        .tjp-katalog-shell .sub-modal-backdrop.active .sub-modal-container {
            transform: scale(1);
        }

        .tjp-katalog-shell .sub-modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #F1F5F9;
            border: none;
            color: #64748B;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .sub-modal-close:hover {
            background: #E2E8F0;
            color: #0F172A;
        }

        .tjp-katalog-shell .sub-header-center {
            text-align: center;
            max-width: 580px;
            margin: 0 auto 32px;
        }

        .tjp-katalog-shell .sub-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #EFF6FF;
            color: #1D70D0;
            border: 1px solid #BFDBFE;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
        }

        .tjp-katalog-shell .sub-header-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .tjp-katalog-shell .sub-header-subtitle {
            font-size: 0.92rem;
            color: #64748B;
            line-height: 1.5;
        }

        .tjp-katalog-shell .sub-plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .tjp-katalog-shell .sub-plan-box {
            border: 2px solid #E2E8F0;
            border-radius: 18px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #FFFFFF;
            transition: all 0.25s ease;
            position: relative;
        }

        .tjp-katalog-shell .sub-plan-box:hover {
            border-color: #1D70D0;
            box-shadow: 0 10px 28px rgba(29, 112, 208, 0.12);
            transform: translateY(-3px);
        }

        .tjp-katalog-shell .sub-plan-box.popular {
            border-color: #09509F;
            background: #F8FAFC;
        }

        .tjp-katalog-shell .sub-popular-tag {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: #09509F;
            color: #FFFFFF;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 3px 12px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .tjp-katalog-shell .sub-plan-name {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 6px;
        }

        .tjp-katalog-shell .sub-plan-duration {
            display: inline-block;
            font-size: 0.75rem;
            color: #64748B;
            background: #F1F5F9;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .tjp-katalog-shell .sub-plan-price {
            font-family: 'Outfit', sans-serif;
            font-size: 1.95rem;
            font-weight: 800;
            color: #09509F;
            margin-bottom: 12px;
            line-height: 1;
        }

        .tjp-katalog-shell .sub-plan-desc {
            font-size: 0.84rem;
            color: #64748B;
            line-height: 1.5;
            margin-bottom: 16px;
            min-height: 40px;
        }

        .tjp-katalog-shell .sub-plan-features {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            border-top: 1px solid #E2E8F0;
            padding-top: 14px;
        }

        .tjp-katalog-shell .sub-plan-features li {
            font-size: 0.82rem;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tjp-katalog-shell .sub-plan-features li i {
            color: #10B981;
            font-size: 0.85rem;
        }

        .tjp-katalog-shell .btn-plan-choose {
            width: 100%;
            padding: 12px 18px;
            border-radius: 12px;
            border: none;
            background: #09509F;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .tjp-katalog-shell .btn-plan-choose:hover {
            background: #073B77;
            transform: translateY(-1px);
        }

        .tjp-katalog-shell .btn-plan-choose-outline {
            background: #EFF6FF;
            color: #1D70D0;
            border: 1.5px solid #BFDBFE;
        }

        .tjp-katalog-shell .btn-plan-choose-outline:hover {
            background: #DBEAFE;
            color: #09509F;
        }


        /* ─── Modal Pembayaran Paket Langganan (Tema Selaras Halaman Utama) ─── */
        .tjp-katalog-shell .pay-modal-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            width: 100vw; height: 100vh;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .tjp-katalog-shell .pay-modal-backdrop.active {
            display: flex;
            opacity: 1;
        }

        .tjp-katalog-shell .pay-modal-container {
            width: 100%;
            max-width: 580px;
            max-height: 92vh;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 24px;
            overflow-y: auto;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.25);
            transform: scale(0.96);
            transition: transform 0.25s ease;
            position: relative;
            padding: 30px 26px;
            color: #0F172A;
        }

        .tjp-katalog-shell .pay-modal-backdrop.active .pay-modal-container {
            transform: scale(1);
        }

        .tjp-katalog-shell .pay-modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748B;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .pay-modal-close:hover {
            background: #FEE2E2;
            color: #EF4444;
            border-color: #FECACA;
        }

        .tjp-katalog-shell .pay-modal-header {
            margin-bottom: 20px;
            padding-right: 40px;
        }

        .tjp-katalog-shell .pay-modal-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.35rem;
            font-weight: 800;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 4px;
        }

        .tjp-katalog-shell .pay-modal-subtitle {
            font-size: 0.85rem;
            color: #64748B;
        }

        .tjp-katalog-shell .pay-section-label {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #09509F;
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
        }

        .tjp-katalog-shell .pay-info-box {
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 16px;
            padding: 16px 18px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 20px;
            margin-bottom: 20px;
        }

        .tjp-katalog-shell .pay-info-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .tjp-katalog-shell .pay-info-key {
            font-size: 0.7rem;
            color: #64748B;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tjp-katalog-shell .pay-info-val-sub {
            font-size: 0.95rem;
            color: #09509F;
            font-weight: 800;
        }

        .tjp-katalog-shell .pay-info-val-price {
            font-family: 'Outfit', sans-serif;
            font-size: 1.35rem;
            color: #D97706;
            font-weight: 800;
        }

        .tjp-katalog-shell .pay-info-val-plan {
            font-size: 0.95rem;
            color: #0F172A;
            font-weight: 700;
        }

        .tjp-katalog-shell .pay-rek-box {
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            border: 1.5px solid #FDE68A;
            border-left: 4px solid #FBBC00;
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 22px;
        }

        .tjp-katalog-shell .pay-rek-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .tjp-katalog-shell .pay-rek-key {
            font-size: 0.825rem;
            color: #92400E;
            font-weight: 600;
        }

        .tjp-katalog-shell .pay-rek-val {
            font-size: 0.9rem;
            color: #1E293B;
            font-weight: 700;
        }

        .tjp-katalog-shell .pay-rek-val.big {
            font-family: 'Outfit', sans-serif;
            font-size: 1.18rem;
            color: #09509F;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tjp-katalog-shell .btn-copy-rek {
            background: rgba(251, 188, 0, 0.25);
            border: 1px solid rgba(217, 119, 6, 0.3);
            border-radius: 6px;
            color: #92400E;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s;
            padding: 3px 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .tjp-katalog-shell .btn-copy-rek:hover {
            background: #FDE68A;
            color: #78350F;
        }

        .tjp-katalog-shell .pay-form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        .tjp-katalog-shell .pay-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .tjp-katalog-shell .pay-form-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #1E293B;
        }

        .tjp-katalog-shell .pay-form-label span.req {
            color: #E11D48;
            margin-left: 2px;
        }

        .tjp-katalog-shell .pay-form-control {
            width: 100%;
            padding: 11px 14px;
            background: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            border-radius: 12px;
            font-size: 0.875rem;
            color: #0F172A;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
            box-sizing: border-box;
        }

        .tjp-katalog-shell .pay-form-control::placeholder {
            color: #94A3B8;
        }

        .tjp-katalog-shell .pay-form-control:focus {
            border-color: #09509F;
            box-shadow: 0 0 0 3px rgba(9, 80, 159, 0.15);
        }

        .tjp-katalog-shell .pay-form-control option {
            background: #FFFFFF;
            color: #0F172A;
        }

        .tjp-katalog-shell .pay-upload-area {
            border: 2px dashed #CBD5E1;
            border-radius: 14px;
            padding: 22px 18px;
            text-align: center;
            cursor: pointer;
            background: #F8FAFC;
            transition: all 0.2s;
            position: relative;
        }

        .tjp-katalog-shell .pay-upload-area:hover {
            border-color: #09509F;
            background: #EFF6FF;
        }

        .tjp-katalog-shell .pay-upload-icon {
            font-size: 2rem;
            color: #09509F;
            margin-bottom: 6px;
        }

        .tjp-katalog-shell .pay-upload-text {
            font-size: 0.875rem;
            color: #0F172A;
            font-weight: 700;
        }

        .tjp-katalog-shell .pay-upload-hint {
            font-size: 0.75rem;
            color: #64748B;
            margin-top: 2px;
        }

        .tjp-katalog-shell .pay-file-preview {
            display: none;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            background: #EFF6FF;
            border: 1.5px solid #BFDBFE;
            border-radius: 12px;
            margin-top: 8px;
        }

        .tjp-katalog-shell .pay-file-preview-icon {
            width: 38px; height: 38px;
            border-radius: 8px;
            background: #DBEAFE;
            display: flex; align-items: center; justify-content: center;
            color: #09509F; font-size: 1.15rem; flex-shrink: 0;
        }

        .tjp-katalog-shell .pay-file-name { font-size: 0.85rem; font-weight: 700; color: #0F172A; }

        .tjp-katalog-shell .pay-file-size { font-size: 0.75rem; color: #64748B; }

        .tjp-katalog-shell .btn-pay-remove {
            margin-left: auto;
            width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 7px; border: none;
            background: transparent; color: #94A3B8; cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .btn-pay-remove:hover { color: #E11D48; background: #FEE2E2; }

        .tjp-katalog-shell .btn-pay-submit {
            width: 100%;
            padding: 13px 18px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #09509F 0%, #1D70D0 100%);
            color: #FFFFFF;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(9, 80, 159, 0.25);
            margin-top: 10px;
        }

        .tjp-katalog-shell .btn-pay-submit:hover {
            background: linear-gradient(135deg, #073B77 0%, #09509F 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(9, 80, 159, 0.35);
        }

        .tjp-katalog-shell .btn-pay-cancel {
            flex: 1;
            padding: 12px;
            background: #F1F5F9;
            border: 1.5px solid #E2E8F0;
            border-radius: 12px;
            color: #475569;
            font-weight: 700;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .btn-pay-cancel:hover {
            background: #E2E8F0;
            color: #0F172A;
        }

        .tjp-katalog-shell .pay-status-alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.825rem;
            line-height: 1.4;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .tjp-katalog-shell .pay-status-alert.alert-blue {
            background: #EFF6FF;
            border: 1.5px solid #BFDBFE;
            color: #1E40AF;
        }

        .tjp-katalog-shell .pay-status-alert.alert-red {
            background: #FEF2F2;
            border: 1.5px solid #FECACA;
            color: #991B1B;
        }


        /* ─── Modal History / Riwayat Langganan ─── */
        .tjp-katalog-shell .hist-modal-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            width: 100vw; height: 100vh;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .tjp-katalog-shell .hist-modal-backdrop.active {
            display: flex;
            opacity: 1;
        }

        .tjp-katalog-shell .hist-modal-container {
            width: 100%;
            max-width: 940px;
            max-height: 90vh;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 24px;
            overflow-y: auto;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.25);
            transform: scale(0.96);
            transition: transform 0.25s ease;
            position: relative;
            padding: 32px 28px;
            color: #0F172A;
        }

        .tjp-katalog-shell .hist-modal-backdrop.active .hist-modal-container {
            transform: scale(1);
        }

        .tjp-katalog-shell .hist-modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748B;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .hist-modal-close:hover {
            background: #FEE2E2;
            color: #EF4444;
            border-color: #FECACA;
        }

        .tjp-katalog-shell .hist-header {
            margin-bottom: 22px;
            padding-right: 40px;
        }

        .tjp-katalog-shell .hist-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 4px;
        }

        .tjp-katalog-shell .hist-subtitle {
            font-size: 0.875rem;
            color: #64748B;
        }

        .tjp-katalog-shell .hist-summary-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .hist-summary-card.active-sub {
            background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%);
            border: 1.5px solid #86EFAC;
        }

        .tjp-katalog-shell .hist-summary-card.pending-sub {
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            border: 1.5px solid #FDE68A;
        }

        .tjp-katalog-shell .hist-summary-card.empty-sub {
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
        }

        .tjp-katalog-shell .hist-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1.5px solid #E2E8F0;
            border-radius: 16px;
            background: #FFFFFF;
        }

        .tjp-katalog-shell .hist-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            text-align: left;
        }

        .tjp-katalog-shell .hist-table th {
            background: #F8FAFC;
            color: #64748B;
            font-weight: 700;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 12px 16px;
            border-bottom: 1.5px solid #E2E8F0;
            white-space: nowrap;
        }

        .tjp-katalog-shell .hist-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #F1F5F9;
            color: #334155;
            vertical-align: middle;
        }

        .tjp-katalog-shell .hist-table tr:last-child td {
            border-bottom: none;
        }

        .tjp-katalog-shell .hist-table tr:hover td {
            background: #F8FAFC;
        }

        .tjp-katalog-shell .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .tjp-katalog-shell .badge-status.aktif {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #86EFAC;
        }

        .tjp-katalog-shell .badge-status.menunggu_verifikasi {
            background: #EFF6FF;
            color: #1E40AF;
            border: 1px solid #BFDBFE;
        }

        .tjp-katalog-shell .badge-status.menunggu_pembayaran {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }

        .tjp-katalog-shell .badge-status.ditolak {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .tjp-katalog-shell .badge-status.kadaluarsa {
            background: #F1F5F9;
            color: #64748B;
            border: 1px solid #E2E8F0;
        }

        .tjp-katalog-shell .btn-hist-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.775rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
            white-space: nowrap;
        }

        .tjp-katalog-shell .btn-hist-action.btn-pay {
            background: linear-gradient(135deg, #09509F, #1D70D0);
            color: #FFFFFF;
        }

        .tjp-katalog-shell .btn-hist-action.btn-pay:hover {
            background: linear-gradient(135deg, #073B77, #09509F);
        }

        .tjp-katalog-shell .btn-hist-action.btn-view-proof {
            background: #EFF6FF;
            color: #1D70D0;
            border: 1px solid #BFDBFE;
        }

        .tjp-katalog-shell .btn-hist-action.btn-view-proof:hover {
            background: #DBEAFE;
            color: #09509F;
        }


        
        /* Banner Carousel Slider */
        .tjp-katalog-shell .banner-carousel-section {
            padding: 24px 0 32px;
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
        }

        .tjp-katalog-shell .carousel-container {
            position: relative;
            width: 100%;
            height: 420px;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
            background: #0B1727;
        }

        .tjp-katalog-shell .carousel-slides {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .tjp-katalog-shell .carousel-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.7s ease-in-out, visibility 0.7s ease-in-out;
            display: flex;
            align-items: center;
        }

        .tjp-katalog-shell .carousel-slide.active {
            opacity: 1;
            visibility: visible;
            z-index: 2;
        }

        .tjp-katalog-shell .slide-image-wrapper {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .tjp-katalog-shell .slide-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tjp-katalog-shell .slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(7, 18, 36, 0.92) 0%, rgba(9, 30, 60, 0.75) 55%, rgba(0, 0, 0, 0.25) 100%);
        }

        .tjp-katalog-shell .slide-content {
            position: relative;
            z-index: 3;
            max-width: 660px;
            padding: 48px;
            color: #FFFFFF;
        }

        .tjp-katalog-shell .slide-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(251, 188, 0, 0.18);
            border: 1px solid rgba(251, 188, 0, 0.5);
            color: #FDE68A;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 18px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tjp-katalog-shell .slide-badge i {
            color: var(--accent-gold);
        }

        .tjp-katalog-shell .slide-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.85rem, 3.2vw, 2.75rem);
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
            margin-bottom: 14px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .tjp-katalog-shell .slide-desc {
            font-size: 1rem;
            color: #E2E8F0;
            line-height: 1.6;
            margin-bottom: 24px;
            max-width: 540px;
            text-shadow: 0 1px 4px rgba(0,0,0,0.4);
        }

        .tjp-katalog-shell .slide-actions {
            display: flex;
            gap: 12px;
        }

        .tjp-katalog-shell .btn-slide-action {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--accent-gold), #F59E0B);
            color: #0F172A;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 0.925rem;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
            transition: all 0.25s;
        }

        .tjp-katalog-shell .btn-slide-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(251, 188, 0, 0.35);
        }


        /* Carousel Navigation Buttons */
        .tjp-katalog-shell .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #FFFFFF;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .carousel-btn:hover {
            background: #FFFFFF;
            color: var(--primary);
            box-shadow: 0 4px 14px rgba(0,0,0,0.25);
        }

        .tjp-katalog-shell .carousel-btn.prev { left: 20px; }

        .tjp-katalog-shell .carousel-btn.next { right: 20px; }


        /* Carousel Dots */
        .tjp-katalog-shell .carousel-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            gap: 8px;
            align-items: center;
            background: rgba(0, 0, 0, 0.35);
            padding: 6px 14px;
            border-radius: 20px;
            backdrop-filter: blur(8px);
        }

        .tjp-katalog-shell .carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            border: none;
            cursor: pointer;
            transition: all 0.25s;
            padding: 0;
        }

        .tjp-katalog-shell .carousel-dot.active {
            width: 26px;
            border-radius: 10px;
            background: var(--accent-gold);
        }


        @media (max-width: 768px) {

            .tjp-katalog-shell .carousel-container {
                height: 380px;
            }

            .tjp-katalog-shell .slide-content {
                padding: 24px;
            }

            .tjp-katalog-shell .slide-title {
                font-size: 1.5rem;
            }

            .tjp-katalog-shell .carousel-btn {
                display: none;
            }

        
}


        /* Hero Section (Modern Split Layout) */
        .tjp-katalog-shell .hero-section {
            position: relative;
            padding: 48px 0 40px;
            background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
            border-bottom: 1px solid var(--border-color);
        }

        .tjp-katalog-shell .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 40px;
            align-items: center;
        }

        .tjp-katalog-shell .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: var(--primary-tint);
            border: 1px solid #BFDBFE;
            border-radius: 30px;
            color: var(--primary);
            font-size: 0.825rem;
            font-weight: 700;
            margin-bottom: 18px;
            letter-spacing: 0.3px;
        }

        .tjp-katalog-shell .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2.1rem, 3.8vw, 3.1rem);
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.6px;
            line-height: 1.18;
            margin-bottom: 16px;
        }

        .tjp-katalog-shell .hero-title span {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-gold-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .tjp-katalog-shell .hero-desc {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.65;
            margin-bottom: 28px;
            max-width: 580px;
        }

        .tjp-katalog-shell .hero-cta-group {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }

        .tjp-katalog-shell .btn-hero-main {
            text-decoration: none;
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 0.925rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(9, 80, 159, 0.25);
            transition: all 0.25s;
        }

        .tjp-katalog-shell .btn-hero-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(9, 80, 159, 0.35);
        }

        .tjp-katalog-shell .btn-hero-outline {
            text-decoration: none;
            background: #FFFFFF;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            padding: 12px 22px;
            border-radius: 12px;
            font-size: 0.925rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .btn-hero-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-tint);
        }


        /* Stat Pills */
        .tjp-katalog-shell .hero-stats {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .stat-pill {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            padding: 10px 18px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .tjp-katalog-shell .stat-pill-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .tjp-katalog-shell .stat-pill-icon.blue { background: var(--primary-tint); color: var(--primary); }

        .tjp-katalog-shell .stat-pill-icon.gold { background: var(--accent-gold-tint); color: var(--accent-gold-dark); }

        .tjp-katalog-shell .stat-pill-icon.green { background: var(--accent-green-tint); color: var(--accent-green); }


        .tjp-katalog-shell .stat-pill-num {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.1;
            font-family: 'Outfit', sans-serif;
        }

        .tjp-katalog-shell .stat-pill-label {
            font-size: 0.72rem;
            color: var(--text-muted);
            font-weight: 600;
        }


        /* Hero Right: Showcase Card */
        .tjp-katalog-shell .hero-showcase {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .tjp-katalog-shell .showcase-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 12px 36px rgba(15, 23, 42, 0.08);
            position: relative;
            overflow: hidden;
        }

        .tjp-katalog-shell .showcase-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent-gold), var(--accent-green), var(--accent-red));
        }

        .tjp-katalog-shell .showcase-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .tjp-katalog-shell .showcase-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--accent-gold-dark);
            background: var(--accent-gold-tint);
            padding: 4px 10px;
            border-radius: 20px;
        }

        .tjp-katalog-shell .showcase-body {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .tjp-katalog-shell .showcase-cover {
            width: 100px;
            height: 135px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            flex-shrink: 0;
            background: var(--bg-body);
        }

        .tjp-katalog-shell .showcase-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tjp-katalog-shell .showcase-info h4 {
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            color: #0F172A;
            line-height: 1.35;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tjp-katalog-shell .showcase-info p {
            font-size: 0.78rem;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .tjp-katalog-shell .showcase-isbn {
            display: inline-block;
            font-family: monospace;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--primary);
            background: var(--primary-tint);
            padding: 2px 8px;
            border-radius: 6px;
        }


        /* Catalog Main Content */
        .tjp-katalog-shell main.tjp-container {
            padding-top: 36px;
            padding-bottom: 60px;
        }


        /* Catalog Header & Controls */
        .tjp-katalog-shell .catalog-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .catalog-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .catalog-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Outfit', sans-serif;
        }

        .tjp-katalog-shell .catalog-title i {
            color: var(--primary);
        }

        .tjp-katalog-shell .catalog-count-badge {
            font-size: 0.8rem;
            padding: 4px 10px;
            background: var(--primary-tint);
            color: var(--primary);
            border-radius: 20px;
            font-weight: 700;
        }

        .tjp-katalog-shell .catalog-reset-search {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent-red);
            text-decoration: none;
            font-size: 0.825rem;
            font-weight: 600;
            padding: 4px 10px;
            background: var(--accent-red-tint);
            border-radius: 8px;
            border: 1px solid #FECACA;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .catalog-reset-search:hover {
            background: #FEE2E2;
        }


        /* Toolbar Actions */
        .tjp-katalog-shell .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tjp-katalog-shell .sort-select-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .tjp-katalog-shell .sort-select {
            appearance: none;
            -webkit-appearance: none;
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 8px 34px 8px 14px;
            color: var(--text-primary);
            font-size: 0.85rem;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .sort-select:focus {
            border-color: var(--primary);
        }

        .tjp-katalog-shell .sort-icon {
            position: absolute;
            right: 12px;
            color: var(--text-muted);
            pointer-events: none;
            font-size: 0.75rem;
        }


        /* Books Grid View */
        .tjp-katalog-shell .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 26px;
            margin-bottom: 48px;
        }


        /* Book Card */
        .tjp-katalog-shell .book-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .tjp-katalog-shell .book-card:hover {
            transform: translateY(-6px);
            border-color: var(--primary);
            box-shadow: 0 14px 30px rgba(9, 80, 159, 0.1);
        }


        /* Book Cover Container */
        .tjp-katalog-shell .book-cover-container {
            width: 100%;
            aspect-ratio: 3/4;
            background: #F8FAFC;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
        }

        .tjp-katalog-shell .book-cover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .tjp-katalog-shell .book-card:hover .book-cover-img {
            transform: scale(1.04);
        }


        /* Fallback Cover (Royal Blue Hardcover) */
        .tjp-katalog-shell .generated-cover {
            width: 100%;
            height: 100%;
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(145deg, #05336B 0%, #09509F 55%, #0A4588 100%);
            position: relative;
            overflow: hidden;
            color: #FFFFFF;
            box-sizing: border-box;
            text-align: left;
        }

        .tjp-katalog-shell .generated-cover::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #FBBC00;
        }

        .tjp-katalog-shell .generated-cover-spine {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 14px;
            background: rgba(0, 0, 0, 0.28);
            border-right: 1px solid rgba(255, 255, 255, 0.12);
        }

        .tjp-katalog-shell .generated-cover-header {
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #FBBC00;
            font-weight: 800;
            padding-left: 10px;
        }

        .tjp-katalog-shell .generated-cover-main {
            padding-left: 10px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .tjp-katalog-shell .generated-cover-emblem {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 1.25rem;
        }

        .tjp-katalog-shell .generated-cover-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.15rem;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tjp-katalog-shell .generated-cover-footer {
            font-size: 0.85rem;
            color: #E2E8F0;
            font-weight: 600;
            padding-left: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }


        /* Card Content */
        .tjp-katalog-shell .book-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
        }

        .tjp-katalog-shell .book-badge-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .tjp-katalog-shell .book-badge-isbn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--primary-tint);
            border: 1px solid #BFDBFE;
            color: var(--primary);
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 0.72rem;
            font-family: monospace;
            font-weight: 700;
        }

        .tjp-katalog-shell .book-badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: var(--accent-green);
            font-size: 0.75rem;
            font-weight: 700;
        }

        .tjp-katalog-shell .book-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0F172A;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.7rem;
        }

        .tjp-katalog-shell .book-authors {
            font-size: 0.825rem;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .tjp-katalog-shell .book-authors i {
            color: var(--accent-gold-dark);
            font-size: 0.75rem;
        }

        .tjp-katalog-shell .book-synopsis-preview {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-top: 2px;
        }


        /* Card Actions */
        .tjp-katalog-shell .book-card-footer {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
        }

        .tjp-katalog-shell .btn-book-detail {
            width: 100%;
            text-decoration: none;
            background: #F8FAFC;
            border: 1.5px solid var(--border-color);
            color: var(--primary);
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .tjp-katalog-shell .btn-book-detail:hover {
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 4px 14px rgba(9, 80, 159, 0.25);
            transform: translateY(-1px);
        }

        .tjp-katalog-shell .btn-book-detail i {
            transition: transform 0.2s;
        }

        .tjp-katalog-shell .btn-book-detail:hover i {
            transform: translateX(4px);
        }


        /* Empty State */
        .tjp-katalog-shell .empty-catalog {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 60px 24px;
            text-align: center;
            margin-bottom: 48px;
        }

        .tjp-katalog-shell .empty-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--primary-tint);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 20px;
        }


        /* Alur Penerbitan (Full White Width) */
        .tjp-katalog-shell .process-section {
            width: 100%;
            padding: 72px 0;
            background: #FFFFFF;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .tjp-katalog-shell .section-header {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 44px;
        }

        .tjp-katalog-shell .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            background: var(--primary-tint);
            color: var(--primary);
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tjp-katalog-shell .section-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.85rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .tjp-katalog-shell .section-desc {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .tjp-katalog-shell .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
        }

        .tjp-katalog-shell .step-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 28px 24px;
            position: relative;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
        }

        .tjp-katalog-shell .step-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(9, 80, 159, 0.08);
            border-color: var(--primary);
        }

        .tjp-katalog-shell .step-num {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.25rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .tjp-katalog-shell .step-num.blue { background: var(--primary-tint); color: var(--primary); }

        .tjp-katalog-shell .step-num.gold { background: var(--accent-gold-tint); color: var(--accent-gold-dark); }

        .tjp-katalog-shell .step-num.green { background: var(--accent-green-tint); color: var(--accent-green); }

        .tjp-katalog-shell .step-num.red { background: var(--accent-red-tint); color: var(--accent-red); }


        .tjp-katalog-shell .step-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 8px;
        }

        .tjp-katalog-shell .step-desc {
            font-size: 0.85rem;
            color: var(--text-secondary);
            line-height: 1.55;
        }


        /* CTA Section */
        .tjp-katalog-shell .cta-outer-section {
            width: 100%;
            background: #FFFFFF;
            padding: 30px 0 60px;
        }

        .tjp-katalog-shell .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, #1E70D9 100%);
            border-radius: 20px;
            padding: 44px 36px;
            margin: 0;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            flex-wrap: wrap;
            box-shadow: 0 14px 34px rgba(9, 80, 159, 0.2);
        }

        .tjp-katalog-shell .cta-content {
            max-width: 600px;
        }

        .tjp-katalog-shell .cta-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.7rem;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .tjp-katalog-shell .cta-desc {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .tjp-katalog-shell .cta-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .btn-cta-gold {
            text-decoration: none;
            background: var(--accent-gold);
            color: #0F172A;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
            transition: all 0.2s;
        }

        .tjp-katalog-shell .btn-cta-gold:hover {
            background: #F59E0B;
            transform: translateY(-1px);
        }

        .tjp-katalog-shell .btn-cta-ghost {
            text-decoration: none;
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .btn-cta-ghost:hover {
            background: rgba(255, 255, 255, 0.22);
        }


        /* Modern Professional Footer */
        .tjp-katalog-shell .footer {
            background: #0A1120;
            color: #94A3B8;
            margin-top: auto;
            position: relative;
            font-size: 0.875rem;
            border-top: 1px solid #1E293B;
        }

        .tjp-katalog-shell .footer-accent-line {
            height: 4px;
            width: 100%;
            background: linear-gradient(90deg, #09509F 0%, #1D70D0 25%, #FBBC00 50%, #1F9B4A 75%, #E7332A 100%);
        }

        .tjp-katalog-shell .footer-top {
            padding: 60px 0 44px;
        }

        .tjp-katalog-shell .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
        }

        .tjp-katalog-shell .footer-brand-col {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .tjp-katalog-shell .footer-logo-badge {
            display: inline-flex;
            align-items: center;
            background: #FFFFFF;
            padding: 8px 16px;
            border-radius: 12px;
            width: fit-content;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        }

        .tjp-katalog-shell .footer-logo-img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .tjp-katalog-shell .footer-desc {
            color: #94A3B8;
            font-size: 0.88rem;
            line-height: 1.65;
            max-width: 380px;
        }

        .tjp-katalog-shell .footer-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 4px;
        }

        .tjp-katalog-shell .footer-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #E2E8F0;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .tjp-katalog-shell .footer-pill i {
            color: var(--accent-gold);
        }

        .tjp-katalog-shell .footer-col h4 {
            font-family: 'Outfit', sans-serif;
            color: #FFFFFF;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .tjp-katalog-shell .footer-col h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 32px;
            height: 3px;
            background: var(--primary-bright);
            border-radius: 2px;
        }

        .tjp-katalog-shell .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 0;
            margin: 0;
        }

        .tjp-katalog-shell .footer-col ul li a {
            color: #94A3B8;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
        }

        .tjp-katalog-shell .footer-col ul li a i {
            font-size: 0.68rem;
            color: var(--primary-bright);
            transition: transform 0.2s, color 0.2s;
        }

        .tjp-katalog-shell .footer-col ul li a:hover {
            color: #FFFFFF;
            transform: translateX(4px);
        }

        .tjp-katalog-shell .footer-col ul li a:hover i {
            color: var(--accent-gold);
        }

        .tjp-katalog-shell .footer-contact-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 0;
            margin: 0;
        }

        .tjp-katalog-shell .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: #94A3B8;
            font-size: 0.86rem;
            line-height: 1.5;
        }

        .tjp-katalog-shell .footer-contact-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(9, 80, 159, 0.25);
            color: #60A5FA;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
            border: 1px solid rgba(96, 165, 250, 0.25);
        }

        .tjp-katalog-shell .footer-bottom {
            background: #060B15;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 22px 0;
        }

        .tjp-katalog-shell .footer-bottom-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 0.825rem;
        }

        .tjp-katalog-shell .footer-bottom-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .footer-bottom-links a {
            color: #94A3B8;
            text-decoration: none;
            transition: color 0.2s;
        }

        .tjp-katalog-shell .footer-bottom-links a:hover {
            color: #FFFFFF;
        }

        .tjp-katalog-shell .btn-back-to-top {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
            padding: 6px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .tjp-katalog-shell .btn-back-to-top:hover {
            background: var(--primary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }


        @media (max-width: 992px) {

            .tjp-katalog-shell .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 32px;
            }

        
}

        @media (max-width: 640px) {

            .tjp-katalog-shell .footer-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .tjp-katalog-shell .footer-bottom-inner {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

        
}


        /* Responsive */
        @media (max-width: 1080px) {

            .tjp-katalog-shell .nav-links, .tjp-katalog-shell .nav-divider {
                display: none !important;
            }

            .tjp-katalog-shell .hero-grid {
                grid-template-columns: 1fr;
            }

            .tjp-katalog-shell .hero-showcase {
                display: none;
            }

        
}

        @media (max-width: 768px) {

            .tjp-katalog-shell .tjp-navbar-inner {
                height: auto;
                padding: 12px 0;
                flex-wrap: wrap;
                gap: 12px;
            }

            .tjp-katalog-shell .tjp-navbar-search-wrap {
                order: 3;
                width: 100%;
                max-width: 100%;
            }

        
}

    

</style>
<div class="tjp-katalog-shell">


    <!-- Navigation Bar -->
    <nav class="tjp-navbar">
        <div class="tjp-container navbar-inner">
            <!-- Brand -->
            <a href="{{ route('tirta-jatik-pers.katalog') }}" class="brand-logo">
                <img src="{{ asset('images/logo-tirta-jatik.png') }}" alt="Tirta Jatik Pers" class="brand-logo-img">
            </a>

            <!-- Search Bar Tengah (Live Search & Aksi Cepat) -->
            <div class="tjp-navbar-search-wrap">
                <form action="{{ route('tirta-jatik-pers.katalog') }}#daftar-katalog" method="GET" id="navbarSearchForm" onsubmit="onSearchFormSubmit(event)">
                    <div class="search-input-container">
                        <i class="fa-solid fa-magnifying-glass search-leading-icon"></i>
                        <input
                            type="text"
                            name="search"
                            id="navbarSearchInput"
                            class="tjp-navbar-search-input"
                            placeholder="Cari judul buku atau penulis..."
                            value="{{ $search }}"
                            autocomplete="off"
                            oninput="handleSearchInput(this.value)"
                            onfocus="handleSearchFocus()"
                        >
                        @if($search)
                            <a href="{{ route('tirta-jatik-pers.katalog') }}#daftar-katalog" class="search-clear-btn" title="Hapus kata kunci pencarian">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif
                        <button type="submit" class="search-submit-btn" title="Cari di Katalog">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                    @if($sort)
                        <input type="hidden" name="sort" value="{{ $sort }}">
                    @endif

                    <!-- Live Search Suggestions Dropdown -->
                    <div class="search-dropdown-menu" id="searchDropdownMenu" style="display: none;">
                        <div class="search-dropdown-header">
                            <span class="dropdown-header-title"><i class="fa-solid fa-bolt"></i> Saran Buku Terbit</span>
                            <span class="dropdown-header-count" id="searchDropdownCount">0</span>
                        </div>
                        <div class="search-dropdown-body" id="searchDropdownBody">
                            <!-- Diisi otomatis oleh JavaScript -->
                        </div>
                        <div class="search-dropdown-footer" id="searchDropdownFooter">
                            <a href="#" id="searchViewAllLink" onclick="submitSearchDirectly(event)">
                                <span>Lihat semua hasil di katalog</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Bagian Kanan -->
            <div class="tjp-navbar-right">
                <ul class="nav-links">
                    <li><a href="#alur-isbn" class="nav-link">Alur Penerbitan</a></li>
                    <li><a href="#tentang-penerbit" class="nav-link">Tentang Penerbit</a></li>
                </ul>

                <div class="nav-divider"></div>

                <div class="nav-actions">
                    @if(auth()->id())
                        @php
                            $userRole = session('user_role', 'penulis');
                            $dashboardRoute = route('tirta-jatik-pers.dashboard');
                            $profileRoute = route('dashboard.index');
                            if ($userRole === 'admin') {
                                $dashboardRoute = route('tirta-jatik-pers.dashboard');
                                $profileRoute = route('admin.profile');
                            } elseif ($userRole === 'superadmin') {
                                $dashboardRoute = route('tirta-jatik-pers.dashboard');
                                $profileRoute = route('superadmin.profile');
                            }
                            $userInitial = strtoupper(substr(session('user_name', 'U'), 0, 1));
                        @endphp

                        <!-- Tombol Dashboard Cepat -->
                        <a href="{{ $dashboardRoute }}" class="btn-nav-primary" title="Buka Dashboard {{ ucfirst($userRole) }}">
                            <i class="fa-solid fa-gauge-high"></i>
                            <span>Dashboard</span>
                        </a>

                        <!-- Dropdown Profil & Langganan Pengguna -->
                        <div class="nav-profile-wrapper" id="navProfileWrapper">
                            <button type="button" class="nav-profile-trigger" id="navProfileTrigger" aria-expanded="false" onclick="toggleNavProfileDropdown(event)" title="Buka Menu Profil & Langganan">
                                <div class="nav-profile-avatar">{{ $userInitial }}</div>
                                <div class="nav-profile-info">
                                    <span class="nav-profile-name">{{ session('user_name', 'Pengguna') }}</span>
                                    @if($hasActiveSubscription)
                                        <span class="nav-profile-vip-pill"><i class="fa-solid fa-crown"></i> VIP</span>
                                    @endif
                                </div>
                                <i class="fa-solid fa-chevron-down nav-profile-chevron" id="navProfileChevron"></i>
                            </button>

                            <div class="nav-profile-dropdown" id="navProfileDropdown">
                                <!-- Card Info Pengguna -->
                                <div class="dropdown-user-card">
                                    <div class="dropdown-user-avatar-lg">{{ $userInitial }}</div>
                                    <div class="dropdown-user-meta">
                                        <div class="dropdown-user-name">{{ session('user_name', 'Pengguna') }}</div>
                                        <div class="dropdown-user-status">
                                            @if($hasActiveSubscription)
                                                <span class="dropdown-badge-vip"><i class="fa-solid fa-crown"></i> Langganan Aktif</span>
                                            @elseif(isset($pendingLangganan) && $pendingLangganan)
                                                <span class="dropdown-badge-pending"><i class="fa-solid fa-clock"></i> Verifikasi Tertunda</span>
                                            @else
                                                <span class="dropdown-badge-regular"><i class="fa-solid fa-user-check"></i> {{ ucfirst($userRole) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($showLangganan ?? true)
                                <!-- Bagian 1: Status & Riwayat Langganan -->
                                <div class="dropdown-section-title">STATUS & RIWAYAT LANGGANAN</div>

                                @if($hasActiveSubscription)
                                    <button type="button" onclick="closeNavProfile(); openSubscriptionModal();" class="dropdown-menu-item" title="Lihat Status & Paket Langganan">
                                        <div class="dropdown-item-icon gold"><i class="fa-solid fa-crown"></i></div>
                                        <div class="dropdown-item-content">
                                            <div class="dropdown-item-title">
                                                <span>Langganan Aktif</span>
                                                <span class="dropdown-tag-active">VIP</span>
                                            </div>
                                            <span class="dropdown-item-sub">Akses membaca naskah aktif</span>
                                        </div>
                                    </button>
                                @elseif(isset($pendingLangganan) && $pendingLangganan)
                                    <button type="button" onclick="closeNavProfile(); openModalPembayaranLangganan({{ $pendingLangganan->id }}, {{ $pendingLangganan->paket_id ?? 'null' }}, '{{ addslashes($pendingLangganan->nama_paket) }}', 'Rp {{ number_format($pendingLangganan->harga, 0, ',', '.') }}', {{ $pendingLangganan->harga }}, '{{ $pendingLangganan->status }}');" class="dropdown-menu-item" title="Selesaikan Pembayaran">
                                        <div class="dropdown-item-icon amber"><i class="fa-solid fa-receipt"></i></div>
                                        <div class="dropdown-item-content">
                                            <div class="dropdown-item-title">
                                                <span>{{ $pendingLangganan->status === 'menunggu_verifikasi' ? 'Verifikasi Langganan' : 'Bayar Tagihan' }}</span>
                                                <span class="dropdown-tag-pending">MENUNGGU</span>
                                            </div>
                                            <span class="dropdown-item-sub">Cek tagihan & bukti transfer</span>
                                        </div>
                                    </button>
                                @else
                                    <button type="button" onclick="closeNavProfile(); openSubscriptionModal();" class="dropdown-menu-item" title="Pilih Paket Langganan Pembaca">
                                        <div class="dropdown-item-icon gold"><i class="fa-solid fa-crown"></i></div>
                                        <div class="dropdown-item-content">
                                            <div class="dropdown-item-title">Paket Langganan</div>
                                            <span class="dropdown-item-sub">Buka akses baca ribuan naskah</span>
                                        </div>
                                    </button>
                                @endif

                                <button type="button" onclick="closeNavProfile(); openModalRiwayatLangganan();" class="dropdown-menu-item" title="Lihat Riwayat Langganan Saya">
                                    <div class="dropdown-item-icon blue"><i class="fa-solid fa-clock-rotate-left"></i></div>
                                    <div class="dropdown-item-content">
                                        <div class="dropdown-item-title">Riwayat Saya</div>
                                        <span class="dropdown-item-sub">Histori transaksi & pembayaran</span>
                                    </div>
                                </button>

                                <div class="dropdown-divider"></div>
                                @endif

                                <!-- Bagian 2: Pengaturan Akun & Dashboard -->
                                <div class="dropdown-section-title">PENGATURAN AKUN</div>

                                <a href="{{ $profileRoute }}" class="dropdown-menu-item" title="Buka Profil Saya">
                                    <div class="dropdown-item-icon slate"><i class="fa-regular fa-user"></i></div>
                                    <div class="dropdown-item-content">
                                        <div class="dropdown-item-title">Profil Saya</div>
                                        <span class="dropdown-item-sub">Ubah profil & sandi akun</span>
                                    </div>
                                </a>

                                <a href="{{ $dashboardRoute }}" class="dropdown-menu-item" title="Buka Dashboard">
                                    <div class="dropdown-item-icon royal"><i class="fa-solid fa-gauge-high"></i></div>
                                    <div class="dropdown-item-content">
                                        <div class="dropdown-item-title">Dashboard {{ ucfirst($userRole) }}</div>
                                        <span class="dropdown-item-sub">Panel pengajuan & naskah</span>
                                    </div>
                                </a>

                                <div class="dropdown-divider"></div>

                                <!-- Bagian 3: Keluar -->
                                <a href="{{ route('logout') }}" class="dropdown-menu-item logout" title="Keluar dari akun">
                                    <div class="dropdown-item-icon red"><i class="fa-solid fa-arrow-right-from-bracket"></i></div>
                                    <div class="dropdown-item-content">
                                        <div class="dropdown-item-title">Keluar</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @else
                        @if($showLangganan ?? true)
                        <button type="button" class="btn-nav-subscription cta-sub" onclick="openSubscriptionModal()" title="Lihat Paket Langganan Pembaca">
                            <i class="fa-solid fa-crown" style="color:var(--accent-gold);"></i>
                            <span>Paket Langganan</span>
                        </button>
                        @endif
                        <a href="{{ route('login') }}" class="btn-nav-outline">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            <span>Masuk</span>
                        </a>
                        <a href="{{ route('tirta-jatik-pers.katalog') }}" class="btn-nav-primary">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Daftar Penulis</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Notifikasi Flash & Status Langganan -->
    @if(session('status'))
        <div style="max-width: 1200px; margin: 16px auto 0; padding: 14px 20px; background: #ECFDF5; border: 1.5px solid #10B981; border-radius: 14px; color: #065F46; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);">
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 0.9rem;">
                <i class="fa-solid fa-circle-check" style="color: #10B981; font-size: 1.2rem;"></i>
                <span>{{ session('status') }}</span>
            </div>
            @if(isset($pendingLangganan) && $pendingLangganan)
                <button type="button" onclick="openModalPembayaranLangganan({{ $pendingLangganan->id }}, {{ $pendingLangganan->paket_id ?? 'null' }}, '{{ addslashes($pendingLangganan->nama_paket) }}', 'Rp {{ number_format($pendingLangganan->harga, 0, ',', '.') }}', {{ $pendingLangganan->harga }}, '{{ $pendingLangganan->status }}')" style="background: #10B981; color: #fff; border: none; padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; cursor: pointer;">
                    Rincian Pembayaran
                </button>
            @endif
        </div>
    @elseif(isset($pendingLangganan) && $pendingLangganan)
        <div style="max-width: 1200px; margin: 16px auto 0; padding: 12px 20px; background: #FFFBEB; border: 1.5px solid #F59E0B; border-radius: 14px; color: #92400E; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.08);">
            <div style="display: flex; align-items: center; gap: 10px; font-size: 0.875rem;">
                <i class="fa-solid fa-crown" style="color: #F59E0B; font-size: 1.1rem;"></i>
                <span>
                    @if($pendingLangganan->status === 'menunggu_verifikasi')
                        Bukti transfer <strong>{{ $pendingLangganan->nama_paket }}</strong> sedang diverifikasi admin.
                    @else
                        Tagihan paket <strong>{{ $pendingLangganan->nama_paket }}</strong> menunggu konfirmasi pembayaran.
                    @endif
                </span>
            </div>
            <button type="button" onclick="openModalPembayaranLangganan({{ $pendingLangganan->id }}, {{ $pendingLangganan->paket_id ?? 'null' }}, '{{ addslashes($pendingLangganan->nama_paket) }}', 'Rp {{ number_format($pendingLangganan->harga, 0, ',', '.') }}', {{ $pendingLangganan->harga }}, '{{ $pendingLangganan->status }}')" style="background: #F59E0B; color: #fff; border: none; padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; cursor: pointer; white-space: nowrap;">
                Lihat Tagihan & Bukti
            </button>
        </div>
    @endif
    @if(session('error'))
        <div style="max-width: 1200px; margin: 16px auto 0; padding: 14px 20px; background: #FEF2F2; border: 1.5px solid #EF4444; border-radius: 14px; color: #991B1B; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 0.9rem;">
            <i class="fa-solid fa-circle-exclamation" style="color: #EF4444; font-size: 1.2rem;"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Hero Banner Carousel Slider (Gonta-Ganti Otomatis & Bisa Diatur Admin) -->
    <header class="banner-carousel-section">
        <div class="tjp-container">
            <div class="carousel-container" id="bannerCarousel" onmouseenter="pauseBannerAutoSlide()" onmouseleave="startBannerAutoSlide()">
                <div class="carousel-slides" id="carouselSlides">
                    @forelse($banners as $index => $b)
                        <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}">
                            <div class="slide-image-wrapper">
                                <img src="{{ asset($b->gambar) }}" alt="{{ $b->judul }}" class="slide-img">
                                <div class="slide-overlay"></div>
                            </div>
                            <div class="slide-content">
                                <div class="slide-badge">
                                    <i class="fa-solid fa-certificate"></i> Penerbit Tirta Jatik Pers
                                </div>
                                @if($b->judul)
                                    <h2 class="slide-title">{{ $b->judul }}</h2>
                                @else
                                    <h2 class="slide-title">Katalog Publikasi & Buku Terbit Resmi</h2>
                                @endif

                                @if($b->sub_judul)
                                    <p class="slide-desc">{{ $b->sub_judul }}</p>
                                @else
                                    <p class="slide-desc">Penerbit Tirta Jatik Pers berkomitmen menghadirkan buku-buku referensi, edukasi, dan karya tulis pilihan dengan standar penyuntingan profesional.</p>
                                @endif

                                <div class="slide-actions">
                                    <a href="{{ $b->link_url ?: '#daftar-katalog' }}" class="btn-slide-action">
                                        <span>{{ $b->tombol_teks ?: 'Jelajahi Buku' }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="carousel-slide active" data-slide="0">
                            <div class="slide-image-wrapper">
                                <img src="{{ asset('images/banners/banner-1.jpg') }}" alt="Tirta Jatik Pers" class="slide-img">
                                <div class="slide-overlay"></div>
                            </div>
                            <div class="slide-content">
                                <div class="slide-badge">
                                    <i class="fa-solid fa-certificate"></i> Portal Resmi Tirta Jatik Pers
                                </div>
                                <h2 class="slide-title">Jelajahi Karya Ilmiah &<br>Buku Terbit Pilihan</h2>
                                <p class="slide-desc">Katalog publikasi terverifikasi oleh Penerbit Tirta Jatik Pers yang terdaftar resmi pada Perpustakaan Nasional Republik Indonesia (Perpusnas RI).</p>
                                <div class="slide-actions">
                                    <a href="#daftar-katalog" class="btn-slide-action">
                                        <span>Jelajahi Koleksi Buku</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if($banners->count() > 1)
                    <!-- Navigation Arrows -->
                    <button type="button" class="carousel-btn prev" onclick="prevBannerSlide()" aria-label="Slide Sebelumnya">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="carousel-btn next" onclick="nextBannerSlide()" aria-label="Slide Selanjutnya">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>

                    <!-- Indicators (Dots) -->
                    <div class="carousel-dots" id="carouselDots">
                        @foreach($banners as $index => $b)
                            <button type="button" class="carousel-dot {{ $index === 0 ? 'active' : '' }}" onclick="goToBannerSlide({{ $index }})" aria-label="Ke Slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </header>

    <main class="tjp-container" id="daftar-katalog">
        <!-- Section Header: Title, Count, Reset & Controls -->
        <div class="catalog-header">
            <div class="catalog-header-left">
                <div class="catalog-title">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Daftar Buku Terbit</span>
                    <span class="catalog-count-badge">{{ $naskahs->total() }} Koleksi</span>
                </div>
                @if($search)
                    <a href="{{ route('tirta-jatik-pers.katalog') }}" class="catalog-reset-search">
                        <i class="fa-solid fa-rotate-left"></i> Reset Pencarian: "{{ $search }}"
                    </a>
                @endif
            </div>

            <div class="toolbar-actions">
                <div class="sort-select-wrapper">
                    <select id="sortSelect" class="sort-select" onchange="applySort(this.value)">
                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Judul (A - Z)</option>
                        <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Judul (Z - A)</option>
                    </select>
                    <i class="fa-solid fa-chevron-down sort-icon"></i>
                </div>
            </div>
        </div>

        @if($naskahs->count() > 0)
            <!-- 1. GRID VIEW -->
            <div class="books-grid" id="catalogGridView">
                @foreach($naskahs as $item)
                    @php
                        $authorsList = $item->penuliss ?? $item->penulis;
                        $penulisUtama = ($authorsList && is_iterable($authorsList)) ? $authorsList->first() : null;
                        $penulisSemua = ($authorsList && method_exists($authorsList, 'pluck')) ? $authorsList->pluck('nama')->join(', ') : ($penulisUtama->nama ?? '');
                    @endphp
                    <div class="book-card">
                        <!-- Cover Frame (Klik menuju halaman buku) -->
                        <a href="{{ route('tirta-jatik-pers.katalog.show', $item->id) }}" class="book-cover-container" title="Buka Halaman {{ $item->judul }}">
                            @if($item->foto_sampul)
                                <img 
                                    src="{{ asset('storage/' . $item->foto_sampul) }}" 
                                    alt="Sampul Buku {{ $item->judul }}" 
                                    class="book-cover-img"
                                    loading="lazy"
                                >
                            @else
                                <div class="generated-cover">
                                    <div class="generated-cover-spine"></div>
                                    <div class="generated-cover-header">TIRTA JATIK PERS</div>
                                    <div class="generated-cover-main">
                                        <div class="generated-cover-emblem">
                                            <i class="fa-solid fa-book-bookmark"></i>
                                        </div>
                                        <div class="generated-cover-title">{{ $item->judul }}</div>
                                    </div>
                                    <div class="generated-cover-footer">
                                        {{ $penulisUtama ? $penulisUtama->nama : 'Penulis Anonim' }}
                                    </div>
                                </div>
                            @endif
                        </a>

                        <!-- Info -->
                        <div class="book-info">
                            <div class="book-badge-row">
                                <span class="book-badge-isbn" title="Nomor ISBN Resmi">
                                    <i class="fa-solid fa-barcode"></i>
                                    {{ $item->isbn ? $item->isbn : '978-623-xxxx-xx-x' }}
                                </span>
                                <span class="book-badge-verified">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Resmi
                                </span>
                            </div>

                            <a href="{{ route('tirta-jatik-pers.katalog.show', $item->id) }}" style="text-decoration: none; color: inherit;">
                                <h3 class="book-title" title="{{ $item->judul }}">
                                    {{ $item->judul }}
                                </h3>
                            </a>

                            <div class="book-authors" title="{{ $penulisSemua }}">
                                <i class="fa-solid fa-feather-pointed"></i>
                                <span>{{ $penulisSemua ?: 'Penulis Tidak Terdaftar' }}</span>
                            </div>

                            @if($item->sinopsis)
                                <p class="book-synopsis-preview">
                                    {{ Str::limit(strip_tags($item->sinopsis), 110) }}
                                </p>
                            @endif
                        </div>

                        <!-- Card Footer Action -->
                        <div class="book-card-footer">
                            <a 
                                href="{{ route('tirta-jatik-pers.katalog.show', $item->id) }}" 
                                class="btn-book-detail"
                            >
                                <span>Lihat Halaman Buku</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="margin-top: 24px; display: flex; justify-content: center;">
                {{ $naskahs->withQueryString()->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-catalog">
                <div class="empty-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.35rem; color: #0F172A; margin-bottom: 8px;">
                    Tidak Ada Buku Ditemukan
                </h3>
                <p style="color: var(--text-secondary); max-width: 480px; margin: 0 auto 20px; font-size: 0.9rem;">
                    @if($search)
                        Tidak ada buku yang cocok dengan kata kunci "<strong>{{ $search }}</strong>".
                    @else
                        Saat ini belum ada koleksi buku yang diterbitkan pada portal ini.
                    @endif
                </p>
                @if($search)
                    <a href="{{ route('tirta-jatik-pers.katalog') }}" class="btn-nav-primary">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Reset Pencarian</span>
                    </a>
                @endif
            </div>
        @endif
    </main>

    <!-- Alur Penerbitan Section (Full Width Pure White) -->
    <section class="process-section" id="alur-isbn">
        <div class="tjp-container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fa-solid fa-diagram-project"></i>
                    <span>Standar Legalitas Penerbitan</span>
                </div>
                <h2 class="section-title">
                    Alur Penerbitan Buku
                </h2>
                <p class="section-desc">
                    Proses terstruktur dan transparan dalam mendaftarkan karya ilmiah hingga resmi terbit di Tirta Jatik Pers.
                </p>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num blue">1</div>
                    <h3 class="step-title">Daftar Akun Penulis</h3>
                    <p class="step-desc">Penulis membuat akun di sistem Tirta Jatik Pers dan melengkapi profil kepenulisan.</p>
                </div>
                <div class="step-card">
                    <div class="step-num gold">2</div>
                    <h3 class="step-title">Pengajuan Naskah</h3>
                    <p class="step-desc">Upload draf naskah, sinopsis, data penulis, dan desain sampul untuk diperiksa oleh tim redaksi.</p>
                </div>
                <div class="step-card">
                    <div class="step-num green">3</div>
                    <h3 class="step-title">Review & Verifikasi</h3>
                    <p class="step-desc">Editor meninjau format kelayakan naskah dan memproses pengajuan penerbitan resmi.</p>
                </div>
                <div class="step-card">
                    <div class="step-num red">4</div>
                    <h3 class="step-title">Terbit & Terpublikasi</h3>
                    <p class="step-desc">Naskah resmi diterbitkan dan dipublikasikan pada katalog publik Tirta Jatik Pers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section (Full Width Background with Inner Container) -->
    <section class="cta-outer-section">
        <div class="tjp-container">
            <div class="cta-section" id="tentang-penerbit">
                <div class="cta-content">
                    <h2 class="cta-title">Siap Menerbitkan Karya Buku Anda?</h2>
                    <p class="cta-desc">
                        Bergabunglah bersama komunitas penulis Penerbit Tirta Jatik Pers. Kami membantu karya Anda memiliki legalitas standar internasional.
                    </p>
                </div>
                <div class="cta-buttons">
                    <a href="{{ route('tirta-jatik-pers.katalog') }}" class="btn-cta-gold">
                        <i class="fa-solid fa-feather-pointed"></i>
                        <span>Daftar Penulis Sekarang</span>
                    </a>
                    <a href="{{ route('login') }}" class="btn-cta-ghost">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Masuk ke Akun</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Professional Footer -->
    <footer class="footer">
        <div class="footer-accent-line"></div>
        <div class="footer-top">
            <div class="tjp-container footer-grid">
                <!-- Column 1: Brand & Profile -->
                <div class="footer-brand-col">
                    <div class="footer-logo-badge">
                        <img src="{{ asset('images/logo-tirta-jatik.png') }}" alt="Tirta Jatik Pers" class="footer-logo-img">
                    </div>
                    <p class="footer-desc">
                        Penerbit Tirta Jatik Pers berkomitmen menghadirkan buku-buku referensi, edukasi, dan karya tulis pilihan dengan standar penyuntingan profesional.
                    </p>
                </div>

                <!-- Column 2: Navigasi Katalog -->
                <div class="footer-col">
                    <h4>Katalog & Publikasi</h4>
                    <ul>
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}#daftar-katalog"><i class="fa-solid fa-angle-right"></i> Daftar Buku Terbit</a></li>
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}?sort=newest#daftar-katalog"><i class="fa-solid fa-angle-right"></i> Rilisan Terbaru</a></li>
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}#alur-isbn"><i class="fa-solid fa-angle-right"></i> Alur Penerbitan</a></li>
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}#tentang-penerbit"><i class="fa-solid fa-angle-right"></i> Tentang Penerbit</a></li>
                    </ul>
                </div>

                <!-- Column 3: Layanan Penulis -->
                <div class="footer-col">
                    <h4>Layanan Penulis</h4>
                    <ul>
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}"><i class="fa-solid fa-angle-right"></i> Daftar Akun Penulis</a></li>
                        <li><a href="{{ route('login') }}"><i class="fa-solid fa-angle-right"></i> Masuk ke Portal</a></li>
                        <li><a href="{{ route('login') }}"><i class="fa-solid fa-angle-right"></i> Pengajuan Naskah Buku</a></li>
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}#alur-isbn"><i class="fa-solid fa-angle-right"></i> Syarat & Ketentuan</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Sub-footer / Copyright -->
        <div class="footer-bottom">
            <div class="tjp-container footer-bottom-inner">
                <div>
                    &copy; {{ date('Y') }} <strong>Penerbit Tirta Jatik Pers</strong>. Hak Cipta Dilindungi Undang-Undang.
                </div>
                <div class="footer-bottom-links">
                    <a href="{{ route('tirta-jatik-pers.katalog') }}#daftar-katalog">Katalog Buku</a>
                    <a href="{{ route('tirta-jatik-pers.katalog') }}#alur-isbn">Standar Legalitas</a>
                    <button type="button" class="btn-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                        <i class="fa-solid fa-arrow-up"></i>
                        <span>Ke Atas</span>
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function applySort(sortVal) {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sortVal);
            const navInput = document.getElementById('navbarSearchInput');
            if (navInput && navInput.value.trim()) {
                url.searchParams.set('search', navInput.value.trim());
            }
            window.location.href = url.toString();
        }

        // Live Search Bar Logic
        let searchDebounceTimer = null;

        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>"']/g, function(m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
            });
        }

        function handleSearchFocus() {
            const navInput = document.getElementById('navbarSearchInput');
            if (navInput && navInput.value.trim().length >= 2) {
                handleSearchInput(navInput.value);
            }
        }

        function handleSearchInput(val) {
            clearTimeout(searchDebounceTimer);
            const query = val.trim();
            const dropdown = document.getElementById('searchDropdownMenu');
            const body = document.getElementById('searchDropdownBody');
            const countBadge = document.getElementById('searchDropdownCount');
            const viewAllLink = document.getElementById('searchViewAllLink');

            if (query.length < 2) {
                if (dropdown) dropdown.style.display = 'none';
                return;
            }

            if (dropdown) dropdown.style.display = 'block';
            if (body) {
                body.innerHTML = `
                    <div class="search-dropdown-loading">
                        <i class="fa-solid fa-circle-notch fa-spin"></i>
                        <span>Mencari di katalog buku...</span>
                    </div>
                `;
            }

            searchDebounceTimer = setTimeout(() => {
                fetch(`/tirta-jatik-pers/katalog-live-search?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (!dropdown || dropdown.style.display === 'none') return;
                        
                        if (!data.results || data.results.length === 0) {
                            if (countBadge) countBadge.textContent = '0';
                            body.innerHTML = `
                                <div class="search-dropdown-empty">
                                    <i class="fa-solid fa-book-open" style="font-size: 1.5rem; margin-bottom: 8px; opacity: 0.5;"></i>
                                    <div>Tidak ditemukan buku dengan kata kunci "<strong>${escapeHtml(query)}</strong>"</div>
                                </div>
                            `;
                            if (viewAllLink) viewAllLink.style.display = 'none';
                        } else {
                            if (countBadge) countBadge.textContent = `${data.count} ditemukan`;
                            let html = '';
                            data.results.forEach(book => {
                                const coverHtml = book.cover_url 
                                    ? `<img src="${book.cover_url}" alt="${escapeHtml(book.judul)}">`
                                    : `<div class="search-item-thumb-default"><i class="fa-solid fa-book"></i></div>`;
                                
                                html += `
                                    <a href="${book.detail_url}" class="search-dropdown-item">
                                        <div class="search-item-thumb">
                                            ${coverHtml}
                                        </div>
                                        <div class="search-item-info">
                                            <div class="search-item-title">${escapeHtml(book.judul)}</div>
                                            <div class="search-item-meta">
                                                <span><i class="fa-solid fa-feather" style="color:var(--accent-gold-dark);"></i> ${escapeHtml(book.penulis)}</span>
                                                <span class="search-item-isbn">${escapeHtml(book.isbn)}</span>
                                            </div>
                                        </div>
                                        <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem; color: var(--text-muted); margin-left: auto;"></i>
                                    </a>
                                `;
                            });
                            body.innerHTML = html;
                            if (viewAllLink) {
                                viewAllLink.style.display = 'inline-flex';
                                viewAllLink.href = `/katalog?search=${encodeURIComponent(query)}#daftar-katalog`;
                                viewAllLink.innerHTML = `<span>Lihat semua hasil untuk "${escapeHtml(query)}"</span> <i class="fa-solid fa-arrow-right"></i>`;
                            }
                        }
                    })
                    .catch(err => {
                        if (body) {
                            body.innerHTML = `<div class="search-dropdown-empty" style="color:var(--accent-red);">Gagal memuat hasil pencarian.</div>`;
                        }
                    });
            }, 220);
        }

        function submitSearchDirectly(e) {
            if (e) e.preventDefault();
            const navForm = document.getElementById('navbarSearchForm');
            if (navForm) {
                navForm.action = '{{ route('tirta-jatik-pers.katalog') }}#daftar-katalog';
                navForm.submit();
            }
        }

        function onSearchFormSubmit(e) {
            const dropdown = document.getElementById('searchDropdownMenu');
            if (dropdown) dropdown.style.display = 'none';
        }

        // Close dropdown when clicking outside or pressing Escape
        document.addEventListener('click', function(e) {
            const wrap = document.querySelector('.navbar-search-wrap');
            const dropdown = document.getElementById('searchDropdownMenu');
            if (dropdown && wrap && !wrap.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            // Smooth scroll to catalog section if search query exists
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('search') && urlParams.get('search').trim() !== '') {
                const target = document.getElementById('daftar-katalog');
                if (target) {
                    setTimeout(() => {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 200);
                }
            }
        });

        // ==========================================
        // PROFILE DROPDOWN NAVBAR
        // ==========================================
        function toggleNavProfileDropdown(e) {
            if (e) {
                e.stopPropagation();
                e.preventDefault();
            }
            const trigger = document.getElementById('navProfileTrigger');
            const dropdown = document.getElementById('navProfileDropdown');
            if (!dropdown || !trigger) return;

            const isOpen = dropdown.classList.contains('show');
            if (isOpen) {
                closeNavProfile();
            } else {
                dropdown.classList.add('show');
                trigger.classList.add('active');
                trigger.setAttribute('aria-expanded', 'true');
            }
        }

        function closeNavProfile() {
            const trigger = document.getElementById('navProfileTrigger');
            const dropdown = document.getElementById('navProfileDropdown');
            if (dropdown) dropdown.classList.remove('show');
            if (trigger) {
                trigger.classList.remove('active');
                trigger.setAttribute('aria-expanded', 'false');
            }
        }

        document.addEventListener('click', function(event) {
            const wrapper = document.getElementById('navProfileWrapper');
            if (wrapper && !wrapper.contains(event.target)) {
                closeNavProfile();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeNavProfile();
            }
        });

        // ==========================================
        // FITUR MODAL LANGGANAN PEMBACA (NAVBAR & KATALOG)
        // ==========================================
        function openSubscriptionModal() {
            const modal = document.getElementById('modalBerlangganan');
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeSubscriptionModal() {
            const modal = document.getElementById('modalBerlangganan');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        function handleSubBackdropClick(e) {
            if (e.target.id === 'modalBerlangganan') {
                closeSubscriptionModal();
            }
        }

        function pilihPaketDanBayar(paketId, namaPaket, hargaFormatted, rawHarga) {
            closeSubscriptionModal();
            openModalPembayaranLangganan(null, paketId, namaPaket, hargaFormatted, rawHarga);
        }

        function openModalPembayaranLangganan(subId, paketId, namaPaket, hargaFormatted, rawHarga, status, buktiUrl) {
            const modal = document.getElementById('modalPembayaranLangganan');
            if (!modal) return;

            const idLabel = subId ? ('#SUB-' + String(subId).padStart(5, '0')) : '#SUB-BARU';
            document.getElementById('payModalSubId').textContent = idLabel;
            document.getElementById('payModalTotal').textContent = hargaFormatted || 'Rp 49.000';
            document.getElementById('payModalPaket').textContent = namaPaket || 'Paket Langganan';

            document.getElementById('payInputPaketId').value = paketId || '';
            document.getElementById('payInputLanggananId').value = subId || '';

            // Reset inputs
            document.getElementById('payBankPengirim').value = '';
            document.getElementById('payTanggal').value = new Date().toISOString().split('T')[0];
            document.getElementById('payNoRek').value = '';
            document.getElementById('payNamaRek').value = '';
            document.getElementById('payCatatan').value = '';
            removePayFile();

            // Status alert inside modal
            const alertBox = document.getElementById('payModalAlertStatus');
            if (status === 'menunggu_verifikasi') {
                alertBox.style.display = 'block';
                alertBox.className = 'pay-status-alert alert-blue';
                alertBox.innerHTML = '<i class="fa-solid fa-clock"></i> <div><strong>Menunggu Verifikasi Admin:</strong> Bukti transfer Anda telah dikirim dan sedang dalam proses verifikasi aktivasi akun. Anda dapat mengunggah bukti baru jika diperlukan.</div>';
            } else if (status === 'ditolak') {
                alertBox.style.display = 'block';
                alertBox.className = 'pay-status-alert alert-red';
                alertBox.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> <div><strong>Pembayaran Ditolak:</strong> Bukti transfer sebelumnya ditolak oleh admin. Silakan unggah struk transfer yang valid.</div>';
            } else {
                alertBox.style.display = 'none';
            }

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModalPembayaranLangganan() {
            const modal = document.getElementById('modalPembayaranLangganan');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        function handlePayBackdropClick(e) {
            if (e.target.id === 'modalPembayaranLangganan') {
                closeModalPembayaranLangganan();
            }
        }

        function handlePayFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;
            document.getElementById('payUploadPlaceholder').style.display = 'none';

            document.getElementById('payPreviewName').textContent = file.name;
            const kb = (file.size / 1024).toFixed(1);
            const mb = (file.size / (1024*1024)).toFixed(2);
            document.getElementById('payPreviewSize').textContent = file.size > 1024*1024 ? `${mb} MB` : `${kb} KB`;

            document.getElementById('payFilePreview').style.display = 'flex';
        }

        function removePayFile() {
            document.getElementById('payBuktiFile').value = '';
            document.getElementById('payFilePreview').style.display = 'none';
            document.getElementById('payUploadPlaceholder').style.display = 'block';
        }

        function openModalRiwayatLangganan() {
            @if(!auth()->id())
                window.location.href = "{{ route('login') }}";
                return;
            @endif
            const modal = document.getElementById('modalRiwayatLangganan');
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModalRiwayatLangganan() {
            const modal = document.getElementById('modalRiwayatLangganan');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        function handleHistBackdropClick(e) {
            if (e.target.id === 'modalRiwayatLangganan') {
                closeModalRiwayatLangganan();
            }
        }

        @if(request()->query('open_history'))
            window.addEventListener('DOMContentLoaded', function() {
                openModalRiwayatLangganan();
            });
        @endif

        @if(session('open_sub_id') || (isset($pendingLangganan) && $pendingLangganan && request()->query('bayar')))
            window.addEventListener('DOMContentLoaded', function() {
                @if(isset($pendingLangganan) && $pendingLangganan)
                    openModalPembayaranLangganan(
                        {{ $pendingLangganan->id }},
                        {{ $pendingLangganan->paket_id ?? 'null' }},
                        '{{ addslashes($pendingLangganan->nama_paket) }}',
                        'Rp {{ number_format($pendingLangganan->harga, 0, ',', '.') }}',
                        {{ $pendingLangganan->harga }},
                        '{{ $pendingLangganan->status }}',
                        '{{ $pendingLangganan->bukti_pembayaran }}'
                    );
                @endif
            });
        @endif
    </script>

    <!-- Modal Pilihan Paket Langganan -->
    <div id="modalBerlangganan" class="sub-modal-backdrop" onclick="handleSubBackdropClick(event)">
        <div class="sub-modal-container">
            <button type="button" class="sub-modal-close" onclick="closeSubscriptionModal()">&times;</button>

            <div class="sub-header-center">
                <div class="sub-badge">
                    <i class="fa-solid fa-crown" style="color: #FBBC00;"></i>
                    <span>Akses Keanggotaan Tirta Jatik Pers</span>
                </div>
                <h2 class="sub-header-title">Paket Langganan Pembaca Naskah</h2>
                <p class="sub-header-subtitle">
                    Pilih paket langganan untuk menikmati akses penuh membaca ribuan naskah dan buku terbit tanpa batasan.
                </p>
            </div>

            <div class="sub-plans-grid">
                @forelse($pakets as $index => $pkt)
                    <div class="sub-plan-box {{ $index === 1 ? 'popular' : '' }}">
                        @if($index === 1)
                            <div class="sub-popular-tag">Paling Populer</div>
                        @endif

                        <div>
                            <div class="sub-plan-name">{{ $pkt->nama }}</div>
                            <span class="sub-plan-duration">Masa Aktif: {{ $pkt->durasi_hari }} Hari</span>
                            <div class="sub-plan-price">
                                {{ $pkt->formatted_harga }}
                            </div>
                            <div class="sub-plan-desc">
                                {{ $pkt->deskripsi ?: 'Akses penuh ke seluruh naskah dan buku terbit.' }}
                            </div>

                            @if($pkt->fitur)
                                <ul class="sub-plan-features">
                                    @foreach(explode(',', $pkt->fitur) as $ft)
                                        <li>
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>{{ trim($ft) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div>
                            @if(auth()->id())
                                <button type="button" class="btn-plan-choose {{ $index === 1 ? '' : 'btn-plan-choose-outline' }}"
                                    onclick="pilihPaketDanBayar({{ $pkt->id }}, '{{ addslashes($pkt->nama) }}', '{{ $pkt->formatted_harga }}', {{ $pkt->harga }})">
                                    <span>Berlangganan Sekarang</span>
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="btn-plan-choose {{ $index === 1 ? '' : 'btn-plan-choose-outline' }}">
                                    <span>Masuk untuk Berlangganan</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748B;">
                        Belum ada paket langganan aktif. Silakan hubungi administrator.
                    </div>
                @endforelse
            </div>

            <div style="text-align: center; font-size: 0.8rem; color: #94A3B8; border-top: 1px solid #F1F5F9; padding-top: 16px; display: flex; align-items: center; justify-content: center; gap: 14px; flex-wrap: wrap;">
                <span><i class="fa-solid fa-shield-check" style="color: #10B981;"></i> Transaksi aman & terenkripsi</span>
                @if(auth()->id())
                    <span style="color: #CBD5E1;">•</span>
                    <button type="button" onclick="closeSubscriptionModal(); openModalRiwayatLangganan();" style="background: none; border: none; color: #09509F; font-size: 0.825rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-clock-rotate-left"></i> Lihat History Langganan Saya
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran Paket Langganan (Form Pembayaran & Upload Bukti di Halaman Utama) -->
    <div id="modalPembayaranLangganan" class="pay-modal-backdrop" onclick="handlePayBackdropClick(event)">
        <div class="pay-modal-container">
            <button type="button" class="pay-modal-close" onclick="closeModalPembayaranLangganan()" title="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <!-- Modal Header -->
            <div class="pay-modal-header">
                <div class="pay-modal-title">
                    <i class="fa-solid fa-crown" style="color: #FBBC00;"></i>
                    <span>Pembayaran Paket Langganan</span>
                </div>
                <div class="pay-modal-subtitle">Transfer dan unggah bukti untuk verifikasi aktivasi akun</div>
            </div>

            <div id="payModalAlertStatus" style="display:none; margin-bottom:16px;"></div>

            <!-- Info Paket & Biaya -->
            <div>
                <div class="pay-section-label"><i class="fa-solid fa-receipt"></i> INFORMASI PAKET & BIAYA</div>
                <div class="pay-info-box">
                    <div class="pay-info-item">
                        <span class="pay-info-key">ID TAGIHAN</span>
                        <span class="pay-info-val-sub" id="payModalSubId">#SUB-BARU</span>
                    </div>
                    <div class="pay-info-item">
                        <span class="pay-info-key">TOTAL TAGIHAN</span>
                        <span class="pay-info-val-price" id="payModalTotal">Rp 49.000</span>
                    </div>
                    <div class="pay-info-item" style="grid-column: span 2;">
                        <span class="pay-info-key">PAKET LANGGANAN</span>
                        <span class="pay-info-val-plan" id="payModalPaket">Paket Bulanan</span>
                    </div>
                </div>
            </div>

            <!-- Rekening Tujuan -->
            <div class="pay-rek-box">
                <div class="pay-section-label" style="margin-bottom:4px;"><i class="fa-solid fa-building-columns" style="color:#FBBC00;"></i> REKENING TUJUAN PEMBAYARAN RESMI</div>
                <div class="pay-rek-row">
                    <span class="pay-rek-key">Bank Tujuan</span>
                    <span class="pay-rek-val">Bank Central Asia (BCA)</span>
                </div>
                <div class="pay-rek-row">
                    <span class="pay-rek-key">No. Rekening</span>
                    <span class="pay-rek-val big">
                        1234 5678 90
                        <button type="button" class="btn-copy-rek" onclick="navigator.clipboard.writeText('1234567890'); alert('Nomor rekening BCA 1234567890 berhasil disalin!');" title="Salin Rekening">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                    </span>
                </div>
                <div class="pay-rek-row">
                    <span class="pay-rek-key">Atas Nama</span>
                    <span class="pay-rek-val">YPIK PAM JAYA (Tirta Jatik Pers)</span>
                </div>
            </div>

            <!-- Form Data Transfer Pengirim -->
            <form action="{{ route('tirta-jatik-pers.katalog') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="paket_id" id="payInputPaketId">
                <input type="hidden" name="langganan_id" id="payInputLanggananId">

                <div class="pay-section-label"><i class="fa-solid fa-money-bill-transfer"></i> DATA TRANSFER PENGIRIM</div>

                <div class="pay-form-row">
                    <div class="pay-form-group">
                        <label class="pay-form-label">Bank / E-Wallet Pengirim <span class="req">*</span></label>
                        <select class="pay-form-control" name="bank_pengirim" id="payBankPengirim" required>
                            <option value="">-- Pilih Bank / E-Wallet --</option>
                            <option value="BCA">BCA</option>
                            <option value="Mandiri">Mandiri</option>
                            <option value="BNI">BNI</option>
                            <option value="BRI">BRI</option>
                            <option value="BSI">BSI</option>
                            <option value="CIMB Niaga">CIMB Niaga</option>
                            <option value="Dana / GoPay / OVO / ShopeePay">Dana / GoPay / OVO / ShopeePay</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="pay-form-group">
                        <label class="pay-form-label">Tanggal Transfer <span class="req">*</span></label>
                        <input type="date" class="pay-form-control" name="tanggal_transfer" id="payTanggal" required>
                    </div>
                </div>

                <div class="pay-form-row">
                    <div class="pay-form-group">
                        <label class="pay-form-label">No. Rekening / No. HP Pengirim <span class="req">*</span></label>
                        <input type="text" class="pay-form-control" name="no_rekening" id="payNoRek" placeholder="Contoh: 081234567890 / No Rek" required>
                    </div>
                    <div class="pay-form-group">
                        <label class="pay-form-label">Nama Pemilik Rekening <span class="req">*</span></label>
                        <input type="text" class="pay-form-control" name="nama_pengirim" id="payNamaRek" placeholder="Sesuai nama rekening transfer" required>
                    </div>
                </div>

                <!-- Unggah Bukti Transfer -->
                <div class="pay-form-group">
                    <label class="pay-form-label">Unggah Bukti Transfer / Struk <span class="req">*</span></label>
                    <div class="pay-upload-area" id="payUploadArea" onclick="document.getElementById('payBuktiFile').click()">
                        <input type="file" name="bukti_pembayaran" id="payBuktiFile" accept="image/*,.pdf" style="display:none;" onchange="handlePayFileChange(event)" required>
                        <div id="payUploadPlaceholder">
                            <div class="pay-upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <div class="pay-upload-text">Klik atau seret struk transfer ke sini</div>
                            <div class="pay-upload-hint">Format JPG, PNG, atau PDF • Maks. 5 MB</div>
                        </div>
                    </div>
                    <div class="pay-file-preview" id="payFilePreview">
                        <div class="pay-file-preview-icon"><i class="fa-solid fa-file-image"></i></div>
                        <div style="flex:1;">
                            <div class="pay-file-name" id="payPreviewName">—</div>
                            <div class="pay-file-size" id="payPreviewSize">—</div>
                        </div>
                        <button type="button" class="btn-pay-remove" onclick="removePayFile()" title="Hapus file"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>

                <div class="pay-form-group">
                    <label class="pay-form-label">Catatan Tambahan (Opsional)</label>
                    <textarea class="pay-form-control" name="catatan" id="payCatatan" rows="2" placeholder="Tuliskan keterangan jika ada..." style="resize:none;"></textarea>
                </div>

                <div style="display:flex; gap:12px; margin-top:16px;">
                    <button type="button" class="btn-pay-cancel" onclick="closeModalPembayaranLangganan(); openSubscriptionModal();">
                        <i class="fa-solid fa-arrow-left"></i> Pilih Paket Lain
                    </button>
                    <button type="submit" class="btn-pay-submit" style="flex:2; margin-top:0;">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Bukti Pembayaran
                    </button>
                </div>

                @if(auth()->id())
                    <div style="text-align: center; margin-top: 14px;">
                        <button type="button" onclick="closeModalPembayaranLangganan(); openModalRiwayatLangganan();" style="background: none; border: none; color: #09509F; font-size: 0.8rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-clock-rotate-left"></i> Lihat Riwayat & History Langganan Saya
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Modal History / Riwayat Langganan -->
    <div id="modalRiwayatLangganan" class="hist-modal-backdrop" onclick="handleHistBackdropClick(event)">
        <div class="hist-modal-container">
            <button type="button" class="hist-modal-close" onclick="closeModalRiwayatLangganan()" title="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <!-- Header -->
            <div class="hist-header">
                <div class="hist-title">
                    <i class="fa-solid fa-clock-rotate-left" style="color: #09509F;"></i>
                    <span>History & Status Langganan</span>
                </div>
                <div class="hist-subtitle">
                    Pantau status keanggotaan aktif, riwayat transaksi paket baca naskah, dan tagihan transfer Anda
                </div>
            </div>

            <!-- Card Status Keanggotaan Saat Ini -->
            @if(isset($aktifLangganan) && $aktifLangganan)
                <div class="hist-summary-card active-sub">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:46px; height:46px; border-radius:12px; background:#DCFCE7; color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:1.35rem; flex-shrink:0;">
                            <i class="fa-solid fa-crown"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.6px; font-weight:800; color:#15803D;">KEANGGOTAAN AKTIF</div>
                            <div style="font-size:1.15rem; font-weight:800; color:#0F172A;">{{ $aktifLangganan->nama_paket }}</div>
                            <div style="font-size:0.825rem; color:#475569;">
                                Periode: <strong>{{ $aktifLangganan->mulai_pada ? $aktifLangganan->mulai_pada->format('d M Y') : '-' }}</strong> s/d <strong>{{ $aktifLangganan->berakhir_pada ? $aktifLangganan->berakhir_pada->format('d M Y') : '-' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px;">
                        @php
                            $sisaHari = $aktifLangganan->berakhir_pada ? max(0, (int) now()->diffInDays($aktifLangganan->berakhir_pada, false)) : 0;
                        @endphp
                        <span class="badge-status aktif" style="font-size:0.85rem; padding:6px 14px;">
                            <i class="fa-solid fa-circle-check"></i> Sisa {{ $sisaHari }} Hari
                        </span>
                        <button type="button" class="btn-hist-action btn-pay" onclick="closeModalRiwayatLangganan(); openSubscriptionModal();">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Perpanjang Paket
                        </button>
                    </div>
                </div>
            @elseif(isset($pendingLangganan) && $pendingLangganan)
                <div class="hist-summary-card pending-sub">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:46px; height:46px; border-radius:12px; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:1.35rem; flex-shrink:0;">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.6px; font-weight:800; color:#92400E;">
                                {{ $pendingLangganan->status === 'menunggu_verifikasi' ? 'SEDANG DIVERIFIKASI ADMIN' : 'MENUNGGU PEMBAYARAN' }}
                            </div>
                            <div style="font-size:1.15rem; font-weight:800; color:#0F172A;">
                                {{ $pendingLangganan->nama_paket }} • Rp {{ number_format($pendingLangganan->harga, 0, ',', '.') }}
                            </div>
                            <div style="font-size:0.825rem; color:#78350F;">
                                {{ $pendingLangganan->status === 'menunggu_verifikasi' ? 'Bukti transfer struk Anda telah dikirim dan sedang dalam antrean verifikasi aktivasi.' : 'Silakan lakukan transfer bank dan unggah bukti struk.' }}
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-hist-action btn-pay" onclick="closeModalRiwayatLangganan(); openModalPembayaranLangganan({{ $pendingLangganan->id }}, {{ $pendingLangganan->paket_id ?? 'null' }}, '{{ addslashes($pendingLangganan->nama_paket) }}', 'Rp {{ number_format($pendingLangganan->harga, 0, ',', '.') }}', {{ $pendingLangganan->harga }}, '{{ $pendingLangganan->status }}', '{{ $pendingLangganan->bukti_pembayaran }}');">
                        <i class="fa-solid fa-receipt"></i> Rincian & Bukti
                    </button>
                </div>
            @else
                <div class="hist-summary-card empty-sub">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:46px; height:46px; border-radius:12px; background:#F1F5F9; color:#64748B; display:flex; align-items:center; justify-content:center; font-size:1.35rem; flex-shrink:0;">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.6px; font-weight:800; color:#64748B;">STATUS KEANGGOTAAN</div>
                            <div style="font-size:1.1rem; font-weight:800; color:#0F172A;">Belum Memiliki Paket Aktif</div>
                            <div style="font-size:0.825rem; color:#64748B;">Aktifkan paket langganan untuk membaca ribuan naskah dan buku terbit tanpa batasan.</div>
                        </div>
                    </div>
                    <button type="button" class="btn-hist-action btn-pay" onclick="closeModalRiwayatLangganan(); openSubscriptionModal();">
                        <i class="fa-solid fa-crown"></i> Pilih Paket
                    </button>
                </div>
            @endif

            <!-- Tabel Riwayat Transaksi -->
            <div style="margin-top: 18px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <div style="font-size:0.75rem; font-weight:800; color:#09509F; text-transform:uppercase; letter-spacing:0.8px;">
                        <i class="fa-solid fa-list-check"></i> RIWAYAT SEMUA TRANSAKSI
                    </div>
                    <span style="font-size:0.78rem; color:#64748B; font-weight:600;">
                        Total: {{ isset($riwayatLangganan) ? count($riwayatLangganan) : 0 }} transaksi
                    </span>
                </div>

                <div class="hist-table-wrap">
                    <table class="hist-table">
                        <thead>
                            <tr>
                                <th>ID Tagihan</th>
                                <th>Paket</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Periode Aktif</th>
                                <th>Bukti Struk</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatLangganan ?? [] as $sub)
                                <tr>
                                    <td>
                                        <div style="font-weight:800; color:#09509F;">#SUB-{{ str_pad($sub->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        <div style="font-size:0.75rem; color:#94A3B8;">
                                            {{ $sub->created_at ? $sub->created_at->format('d M Y, H:i') : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight:700; color:#0F172A;">{{ $sub->nama_paket }}</div>
                                        <div style="font-size:0.75rem; color:#64748B;">{{ $sub->metode_pembayaran ?: 'Transfer Bank' }}</div>
                                    </td>
                                    <td>
                                        <div style="font-family:'Outfit', sans-serif; font-weight:800; color:#D97706; font-size:0.95rem;">
                                            Rp {{ number_format($sub->harga, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($sub->status === 'aktif')
                                            @if($sub->berakhir_pada && $sub->berakhir_pada->isPast())
                                                <span class="badge-status kadaluarsa">
                                                    <i class="fa-solid fa-calendar-xmark"></i> Kadaluarsa
                                                </span>
                                            @else
                                                <span class="badge-status aktif">
                                                    <i class="fa-solid fa-circle-check"></i> Aktif
                                                </span>
                                            @endif
                                        @elseif($sub->status === 'menunggu_verifikasi')
                                            <span class="badge-status menunggu_verifikasi">
                                                <i class="fa-solid fa-clock"></i> Verifikasi
                                            </span>
                                        @elseif($sub->status === 'ditolak')
                                            <span class="badge-status ditolak">
                                                <i class="fa-solid fa-circle-xmark"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="badge-status menunggu_pembayaran">
                                                <i class="fa-solid fa-hourglass-half"></i> Belum Bayar
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($sub->mulai_pada && $sub->berakhir_pada)
                                            <div style="font-weight:600; color:#334155; font-size:0.825rem;">{{ $sub->mulai_pada->format('d M Y') }}</div>
                                            <div style="font-size:0.75rem; color:#64748B;">s/d {{ $sub->berakhir_pada->format('d M Y') }}</div>
                                        @else
                                            <span style="color:#94A3B8; font-size:0.8rem;">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($sub->bukti_pembayaran)
                                            <a href="{{ asset('storage/' . $sub->bukti_pembayaran) }}" target="_blank" class="btn-hist-action btn-view-proof" title="Buka Struk Transfer">
                                                <i class="fa-solid fa-receipt"></i> Lihat Struk
                                            </a>
                                        @else
                                            <span style="color:#94A3B8; font-size:0.8rem;">Belum ada</span>
                                        @endif
                                    </td>
                                    <td style="text-align:center;">
                                        @if(in_array($sub->status, ['menunggu_pembayaran', 'ditolak', 'menunggu_verifikasi']))
                                            <button type="button" class="btn-hist-action btn-pay" onclick="closeModalRiwayatLangganan(); openModalPembayaranLangganan({{ $sub->id }}, {{ $sub->paket_id ?? 'null' }}, '{{ addslashes($sub->nama_paket) }}', 'Rp {{ number_format($sub->harga, 0, ',', '.') }}', {{ $sub->harga }}, '{{ $sub->status }}', '{{ $sub->bukti_pembayaran }}');">
                                                {{ $sub->status === 'menunggu_verifikasi' ? 'Cek Rincian' : 'Bayar / Upload' }}
                                            </button>
                                        @elseif($sub->status === 'aktif')
                                            <button type="button" class="btn-hist-action btn-view-proof" onclick="closeModalRiwayatLangganan(); openSubscriptionModal();">
                                                Perpanjang
                                            </button>
                                        @else
                                            <button type="button" class="btn-hist-action btn-pay" onclick="closeModalRiwayatLangganan(); openSubscriptionModal();">
                                                Pilih Lagi
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align:center; padding:38px 20px; color:#64748B;">
                                        <div style="font-size:2.2rem; color:#CBD5E1; margin-bottom:10px;"><i class="fa-regular fa-folder-open"></i></div>
                                        <div style="font-weight:700; color:#334155; font-size:0.95rem; margin-bottom:4px;">Belum Ada Riwayat Langganan</div>
                                        <p style="font-size:0.825rem; color:#94A3B8; margin-bottom:16px;">Anda belum memiliki riwayat transaksi atau tagihan paket langganan.</p>
                                        <button type="button" class="btn-hist-action btn-pay" onclick="closeModalRiwayatLangganan(); openSubscriptionModal();">
                                            <i class="fa-solid fa-crown"></i> Pilih Paket Langganan Sekarang
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="margin-top:22px; display:flex; justify-content:flex-end;">
                <button type="button" class="btn-pay-cancel" onclick="closeModalRiwayatLangganan()" style="max-width:140px;">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
