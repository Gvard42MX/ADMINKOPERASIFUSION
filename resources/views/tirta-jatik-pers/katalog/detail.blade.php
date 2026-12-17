@extends('layouts.app')

@section('section_name', 'Tirta Jatik Pers — Detail Buku')

@section('content')

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- PDF.js Library for Protected Canvas Rendering -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        if (!window.pdfjsLib) {
            document.write('<script src="{{ asset('vendor/pdfjs/pdf.min.js') }}"><\/script>');
        }
    </script>
    
<style>


        .tjp-katalog-shell {
            --primary: #09509F;
            --primary-bright: #1D70D0;
            --primary-dim: #05336B;
            --primary-glow: rgba(9, 80, 159, 0.18);
            --primary-tint: #EFF6FF;

            --accent-gold: #FBBC00;
            --accent-gold-dark: #D97706;
            --accent-gold-tint: #FFFBEB;

            --accent-green: #1F9B4A;
            --accent-green-tint: #F0FDF4;

            --accent-red: #E7332A;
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
            display: flex;
            flex-direction: column;
        
}


        .tjp-katalog-shell .tjp-container {
            width: 100%;
            max-width: 1200px;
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
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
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
            border-radius: 14px;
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


        /* Right Nav */
        .tjp-katalog-shell .tjp-navbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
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


        /* Breadcrumb */
        .tjp-katalog-shell .breadcrumb-bar {
            padding: 24px 0 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--text-muted);
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .breadcrumb-bar a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.2s;
        }

        .tjp-katalog-shell .breadcrumb-bar a:hover {
            color: var(--primary-bright);
        }

        .tjp-katalog-shell .breadcrumb-active {
            color: var(--primary);
            font-weight: 600;
            max-width: 320px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }


        /* Main Book Detail Layout */
        .tjp-katalog-shell .detail-wrapper {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 40px;
            margin-bottom: 60px;
            align-items: start;
        }


        /* Left Side: Cover & Actions */
        .tjp-katalog-shell .cover-side {
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: sticky;
            top: 104px;
        }

        .tjp-katalog-shell .book-cover-large {
            width: 100%;
            aspect-ratio: 3/4;
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            box-shadow: 0 16px 36px -10px rgba(9, 80, 159, 0.16), 0 4px 14px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .tjp-katalog-shell .book-cover-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }


        .tjp-katalog-shell .cover-actions-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
        }

        .tjp-katalog-shell .btn-action-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            color: #FFFFFF;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.92rem;
            text-decoration: none;
            transition: all 0.25s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(9, 80, 159, 0.25);
        }

        .tjp-katalog-shell .btn-action-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(9, 80, 159, 0.35);
        }

        .tjp-katalog-shell .btn-action-secondary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 18px;
            background: #F8FAFC;
            color: var(--text-primary);
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.88rem;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .tjp-katalog-shell .btn-action-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #EFF6FF;
            transform: translateY(-1px);
        }

        .tjp-katalog-shell .btn-action-preview {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 13px 20px;
            background: linear-gradient(135deg, #09509F 0%, #0D62C1 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.92rem;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(9, 80, 159, 0.25);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .tjp-katalog-shell .btn-action-preview:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(9, 80, 159, 0.35);
            background: linear-gradient(135deg, #073B77 0%, #09509F 100%);
        }


        .tjp-katalog-shell .btn-action-locked {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 13px 20px;
            background: linear-gradient(135deg, #D97706 0%, #FBBC00 100%);
            color: #1E293B;
            border: none;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.92rem;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(251, 188, 0, 0.3);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .tjp-katalog-shell .btn-action-locked:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(251, 188, 0, 0.45);
            background: linear-gradient(135deg, #B45309 0%, #F59E0B 100%);
            color: #FFFFFF;
        }


        .tjp-katalog-shell .subscription-lock-box {
            background: #FFFBEB;
            border: 1.5px solid #FDE68A;
            border-radius: 16px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            box-shadow: 0 4px 16px rgba(217, 119, 6, 0.08);
            margin-top: 14px;
        }

        .tjp-katalog-shell .lock-box-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tjp-katalog-shell .lock-box-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(251, 188, 0, 0.25);
            color: #B45309;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .tjp-katalog-shell .lock-box-title {
            font-weight: 800;
            color: #92400E;
            font-size: 0.92rem;
        }

        .tjp-katalog-shell .lock-box-desc {
            font-size: 0.84rem;
            color: #78350F;
            line-height: 1.5;
            margin: 0;
        }

        .tjp-katalog-shell .btn-lock-unlock {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 16px;
            background: #D97706;
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 4px;
        }

        .tjp-katalog-shell .btn-lock-unlock:hover {
            background: #B45309;
            transform: translateY(-1px);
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


        /* Modal Pratinjau Naskah (PDF.js Custom Reader) */
        .tjp-katalog-shell .pdf-modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .tjp-katalog-shell .pdf-modal-backdrop.active {
            display: flex;
            opacity: 1;
        }

        .tjp-katalog-shell .pdf-modal-container {
            width: 100%;
            max-width: 1050px;
            height: 92vh;
            background: #0B0F19;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.1);
            transform: scale(0.96);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
            -webkit-user-select: none;
        }

        .tjp-katalog-shell .pdf-modal-backdrop.active .pdf-modal-container {
            transform: scale(1);
        }

        .tjp-katalog-shell .pdf-modal-container:fullscreen, .tjp-katalog-shell .pdf-modal-container:-webkit-full-screen {
            max-width: 100% !important;
            width: 100% !important;
            height: 100% !important;
            border-radius: 0 !important;
        }

        .tjp-katalog-shell .pdf-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 20px;
            background: #151D2F;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            gap: 16px;
            flex-wrap: wrap;
        }

        .tjp-katalog-shell .pdf-header-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .tjp-katalog-shell .pdf-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: rgba(9, 80, 159, 0.4);
            border: 1px solid rgba(59, 130, 246, 0.4);
            border-radius: 8px;
            color: #93C5FD;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .tjp-katalog-shell .pdf-header-title {
            color: #FFFFFF;
            font-size: 0.95rem;
            font-weight: 700;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 280px;
        }

        .tjp-katalog-shell .pdf-toolbar-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .tjp-katalog-shell .btn-pdf-nav {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            color: #E2E8F0;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.85rem;
        }

        .tjp-katalog-shell .btn-pdf-nav:hover:not(:disabled) {
            background: rgba(255, 255, 255, 0.18);
            color: #FFFFFF;
        }

        .tjp-katalog-shell .btn-pdf-nav:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }

        .tjp-katalog-shell .pdf-page-display {
            color: #E2E8F0;
            font-size: 0.84rem;
            font-weight: 600;
            padding: 0 6px;
            min-width: 60px;
            text-align: center;
        }

        .tjp-katalog-shell .pdf-zoom-label {
            color: #94A3B8;
            font-size: 0.78rem;
            font-weight: 600;
            min-width: 42px;
            text-align: center;
        }

        .tjp-katalog-shell .pdf-toolbar-divider {
            width: 1px;
            height: 20px;
            background: rgba(255, 255, 255, 0.14);
            margin: 0 4px;
        }

        .tjp-katalog-shell .btn-pdf-header-tool {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 9px;
            color: #E2E8F0;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tjp-katalog-shell .btn-pdf-header-tool:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
            border-color: rgba(255, 255, 255, 0.3);
        }

        .tjp-katalog-shell .btn-pdf-header-close {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 9px;
            color: #FCA5A5;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tjp-katalog-shell .btn-pdf-header-close:hover {
            background: #EF4444;
            color: #FFFFFF;
            border-color: #EF4444;
        }

        .tjp-katalog-shell .pdf-modal-body {
            flex: 1;
            width: 100%;
            height: 100%;
            position: relative;
            background: #0B0F19;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
        }

        .tjp-katalog-shell .pdf-loading-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            min-height: 400px;
            gap: 14px;
            color: #94A3B8;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .tjp-katalog-shell .pdf-loading-box i {
            font-size: 2.2rem;
            color: #38BDF8;
        }

        .tjp-katalog-shell .pdf-canvas-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 30px 20px;
            box-sizing: border-box;
            min-height: 100%;
            width: 100%;
        }

        .tjp-katalog-shell #pdfCanvas {
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.08);
            background: #FFFFFF;
            border-radius: 4px;
            max-width: 100%;
            display: block;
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
                margin: 0;
            }

            .tjp-katalog-shell .pdf-modal-header {
                flex-direction: column;
                align-items: stretch;
                padding: 10px 14px;
                gap: 10px;
            }

            .tjp-katalog-shell .pdf-toolbar-controls {
                justify-content: center;
                flex-wrap: wrap;
            }

            .tjp-katalog-shell .pdf-modal-container {
                height: 96vh;
                max-width: 100%;
                border-radius: 12px;
            }

            .tjp-katalog-shell .pdf-modal-backdrop {
                padding: 8px;
            }

        
}


        .tjp-katalog-shell .guarantee-card {
            background: #F8FAFC;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .tjp-katalog-shell .guarantee-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--primary-tint);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
            border: 1px solid #BFDBFE;
        }

        .tjp-katalog-shell .guarantee-title {
            font-size: 0.82rem;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 2px;
        }

        .tjp-katalog-shell .guarantee-desc {
            font-size: 0.74rem;
            color: var(--text-secondary);
            line-height: 1.4;
        }


        /* Right Side: Information */
        .tjp-katalog-shell .info-side {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 22px;
            padding: 36px 40px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }


        .tjp-katalog-shell .verified-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            border-radius: 30px;
            color: #166534;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            width: fit-content;
        }

        .tjp-katalog-shell .verified-pill i {
            color: #16A34A;
        }


        .tjp-katalog-shell .detail-header {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .tjp-katalog-shell .detail-sub-title {
            font-size: 0.95rem;
            color: var(--primary);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .tjp-katalog-shell .detail-main-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.85rem, 3.5vw, 2.4rem);
            font-weight: 800;
            color: #0F172A;
            line-height: 1.25;
            letter-spacing: -0.3px;
        }


        /* Meta Grid */
        .tjp-katalog-shell .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .tjp-katalog-shell .meta-card {
            background: #F8FAFC;
            border: 1.5px solid var(--border-color);
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            transition: all 0.2s ease;
        }

        .tjp-katalog-shell .meta-card:hover {
            border-color: var(--primary);
            background: #FFFFFF;
            box-shadow: 0 4px 12px rgba(9, 80, 159, 0.06);
        }

        .tjp-katalog-shell .meta-card.featured {
            background: #EFF6FF;
            border-color: #BFDBFE;
            grid-column: span 1;
        }

        .tjp-katalog-shell .meta-card-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.05rem;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .tjp-katalog-shell .meta-card.featured .meta-card-icon {
            background: #09509F;
            color: #FFFFFF;
            border: none;
        }

        .tjp-katalog-shell .meta-card-content {
            flex: 1;
            min-width: 0;
        }

        .tjp-katalog-shell .meta-card-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            color: #64748B;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .tjp-katalog-shell .meta-card-val {
            font-size: 1rem;
            color: #0F172A;
            font-weight: 700;
            line-height: 1.35;
        }

        .tjp-katalog-shell .meta-card-val.isbn {
            font-family: monospace;
            color: var(--primary);
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: 0.5px;
        }


        /* Detail Section */
        .tjp-katalog-shell .detail-section {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .tjp-katalog-shell .detail-section-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 1.5px solid var(--border-color);
        }

        .tjp-katalog-shell .detail-section-title i {
            color: var(--primary);
        }


        /* Authors List */
        .tjp-katalog-shell .authors-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 14px;
        }

        .tjp-katalog-shell .author-card {
            background: #FFFFFF;
            border: 1.5px solid var(--border-color);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: all 0.2s ease;
        }

        .tjp-katalog-shell .author-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(9, 80, 159, 0.08);
        }

        .tjp-katalog-shell .author-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-bright));
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(9, 80, 159, 0.2);
        }

        .tjp-katalog-shell .author-info {
            flex: 1;
            min-width: 0;
        }

        .tjp-katalog-shell .author-name {
            font-weight: 700;
            color: #0F172A;
            font-size: 0.95rem;
            margin-bottom: 3px;
        }

        .tjp-katalog-shell .author-role-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            background: var(--accent-gold-tint);
            color: var(--accent-gold-dark);
            padding: 2px 8px;
            border-radius: 6px;
        }

        .tjp-katalog-shell .author-bio {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }


        /* Synopsis Box */
        .tjp-katalog-shell .synopsis-box {
            background: #F8FAFC;
            border: 1.5px solid var(--border-color);
            border-left: 5px solid var(--primary);
            border-radius: 14px;
            padding: 22px 24px;
            line-height: 1.85;
            color: #334155;
            font-size: 0.95rem;
            white-space: pre-line;
        }


        /* Related Books */
        .tjp-katalog-shell .related-section {
            margin: 60px 0 20px;
        }

        .tjp-katalog-shell .related-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .tjp-katalog-shell .related-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tjp-katalog-shell .related-title i {
            color: var(--primary);
        }

        .tjp-katalog-shell .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 22px;
        }

        .tjp-katalog-shell .related-book-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .tjp-katalog-shell .related-book-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: 0 10px 24px rgba(9, 80, 159, 0.1);
        }

        .tjp-katalog-shell .related-thumb-container {
            width: 100%;
            aspect-ratio: 3/4;
            border-radius: 10px;
            overflow: hidden;
            background: #F8FAFC;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tjp-katalog-shell .related-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tjp-katalog-shell .related-card-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: #0F172A;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6rem;
        }

        .tjp-katalog-shell .related-card-author {
            font-size: 0.8rem;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tjp-katalog-shell .related-card-isbn {
            margin-top: auto;
            font-family: monospace;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--primary);
            background: var(--primary-tint);
            padding: 4px 10px;
            border-radius: 6px;
            align-self: flex-start;
        }


        /* Toast Notification */
        .tjp-katalog-shell .toast-notification {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            opacity: 0;
            background: #0F172A;
            color: #FFFFFF;
            padding: 12px 24px;
            border-radius: 30px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
            z-index: 999;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 0.88rem;
            pointer-events: none;
        }

        .tjp-katalog-shell .toast-notification.active {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        .tjp-katalog-shell .toast-notification i {
            color: #10B981;
            font-size: 1.05rem;
        }


        /* Generated Cover Styling */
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


        /* Large cover variant for detail view */
        .tjp-katalog-shell .generated-cover.large {
            padding: 38px 30px;
        }

        .tjp-katalog-shell .generated-cover.large .generated-cover-spine {
            width: 18px;
        }

        .tjp-katalog-shell .generated-cover.large .generated-cover-header {
            font-size: 0.88rem;
            letter-spacing: 2px;
            padding-left: 14px;
        }

        .tjp-katalog-shell .generated-cover.large .generated-cover-main {
            padding-left: 14px;
            gap: 20px;
        }

        .tjp-katalog-shell .generated-cover.large .generated-cover-emblem {
            width: 58px;
            height: 58px;
            border-radius: 12px;
            font-size: 1.6rem;
        }

        .tjp-katalog-shell .generated-cover.large .generated-cover-title {
            font-size: 1.65rem;
            line-height: 1.3;
        }

        .tjp-katalog-shell .generated-cover.large .generated-cover-footer {
            font-size: 1.05rem;
            padding-left: 14px;
        }


        /* Modern Professional Footer */
        .tjp-katalog-shell .footer {
            background: #0A1120;
            color: #94A3B8;
            margin-top: 60px;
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


        @media (max-width: 860px) {

            .tjp-katalog-shell .detail-wrapper {
                grid-template-columns: 1fr;
            }

            .tjp-katalog-shell .cover-side {
                max-width: 280px;
                margin: 0 auto;
            }

            .tjp-katalog-shell .info-side {
                padding: 24px;
            }

        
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

    

</style>
<div class="tjp-katalog-shell">


    <!-- Navbar -->
    <nav class="tjp-navbar">
        <div class="tjp-container navbar-inner">
            <a href="{{ route('tirta-jatik-pers.katalog') }}" class="brand-logo">
                <img src="{{ asset('images/logo-tirta-jatik.png') }}" alt="Tirta Jatik Pers" class="brand-logo-img">
            </a>

            <!-- Search Bar Tengah -->
            <div class="tjp-navbar-search-wrap">
                <form action="{{ route('tirta-jatik-pers.katalog') }}#daftar-katalog" method="GET">
                    <div class="search-input-container">
                        <i class="fa-solid fa-magnifying-glass search-leading-icon"></i>
                        <input
                            type="text"
                            name="search"
                            class="tjp-navbar-search-input"
                            placeholder="Cari judul buku, penulis, atau ISBN..."
                            autocomplete="off"
                        >
                        <button type="submit" class="search-submit-btn" title="Cari di Katalog">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="tjp-navbar-right">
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
                        <button type="button" class="btn-nav-subscription cta-sub" onclick="openSubscriptionModal()" title="Lihat Paket Langganan">
                            <i class="fa-solid fa-crown" style="color:var(--accent-gold);"></i>
                            <span>Paket Langganan</span>
                        </button>
                        @endif
                        <a href="{{ route('login') }}" class="btn-nav-outline">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            <span>Masuk</span>
                        </a>
                    @endif

                    <a href="{{ route('tirta-jatik-pers.katalog') }}" class="btn-nav-outline" title="Kembali ke Katalog">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Katalog</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Notifikasi Flash & Status Langganan -->
    @if(session('status'))
        <div class="tjp-container" style="margin-top: 16px;">
            <div style="padding: 14px 20px; background: #ECFDF5; border: 1.5px solid #10B981; border-radius: 14px; color: #065F46; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);">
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
        </div>
    @elseif(isset($pendingLangganan) && $pendingLangganan)
        <div class="tjp-container" style="margin-top: 16px;">
            <div style="padding: 12px 20px; background: #FFFBEB; border: 1.5px solid #F59E0B; border-radius: 14px; color: #92400E; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.08);">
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
        </div>
    @endif
    @if(session('error'))
        <div class="tjp-container" style="margin-top: 16px;">
            <div style="padding: 14px 20px; background: #FEF2F2; border: 1.5px solid #EF4444; border-radius: 14px; color: #991B1B; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 0.9rem;">
                <i class="fa-solid fa-circle-exclamation" style="color: #EF4444; font-size: 1.2rem;"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <div class="tjp-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-bar">
            <a href="{{ route('tirta-jatik-pers.katalog') }}">Beranda</a>
            <i class="fa-solid fa-chevron-right" style="font-size: 0.7rem;"></i>
            <a href="{{ route('tirta-jatik-pers.katalog') }}">Katalog Buku</a>
            <i class="fa-solid fa-chevron-right" style="font-size: 0.7rem;"></i>
            <span class="breadcrumb-active">{{ $buku->judul }}</span>
        </div>

        <!-- Book Detail Main Layout -->
        <div class="detail-wrapper">
            <!-- Left Side: Cover & Actions -->
            <div class="cover-side">
                <div class="book-cover-large">
                    @if($buku->foto_sampul)
                        <img src="{{ asset('storage/' . $buku->foto_sampul) }}" alt="Cover {{ $buku->judul }}">
                    @else
                        <div class="generated-cover large">
                            <div class="generated-cover-spine"></div>
                            <div class="generated-cover-header">TIRTA JATIK PERS</div>
                            <div class="generated-cover-main">
                                <div class="generated-cover-emblem">
                                    <i class="fa-solid fa-book-bookmark"></i>
                                </div>
                                <div class="generated-cover-title">{{ $buku->judul }}</div>
                            </div>
                            <div class="generated-cover-footer">
                                {{ $buku->penuliss->first()->nama ?? 'Penulis Anonim' }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Action Card -->
                <div class="cover-actions-card">
                    @if($buku->file_naskah)
                        @if($hasActiveSubscription)
                            <button type="button" class="btn-action-preview" onclick="openPdfModal()" title="Buka dan baca naskah buku">
                                <i class="fa-solid fa-book-open-reader"></i>
                                <span>Baca Naskah (Langganan Aktif)</span>
                            </button>
                        @elseif($showLangganan ?? true)
                            <button type="button" class="btn-action-locked" onclick="openSubscriptionModal()" title="Naskah terkunci. Berlangganan untuk membuka akses.">
                                <i class="fa-solid fa-lock"></i>
                                <span>Naskah Terkunci (Berlangganan)</span>
                            </button>
                        @endif
                    @endif

                    <button type="button" class="btn-action-primary" id="btnCopyIsbn" onclick="copyIsbn('{{ $buku->isbn }}')">
                        <i class="fa-regular fa-copy" id="copyIcon"></i>
                        <span id="copyText">Salin Nomor ISBN</span>
                    </button>

                    <button type="button" class="btn-action-secondary" onclick="shareBook()">
                        <i class="fa-solid fa-share-nodes"></i>
                        <span>Bagikan Tautan Buku</span>
                    </button>
                </div>

                @if($buku->file_naskah && !$hasActiveSubscription && ($showLangganan ?? true))
                    <!-- Lock Info Box -->
                    <div class="subscription-lock-box">
                        <div class="lock-box-header">
                            <div class="lock-box-icon">
                                <i class="fa-solid fa-crown"></i>
                            </div>
                            <div class="lock-box-title">Khusus Anggota Berlangganan</div>
                        </div>
                        <p class="lock-box-desc">
                            Naskah buku ini terkunci untuk publik. Berlangganan mulai dari 
                            <strong style="color:#B45309;">{{ $pakets->first() ? $pakets->first()->formatted_harga : 'Rp 49.000' }}</strong> 
                            untuk membuka akses membaca ribuan publikasi resmi Tirta Jatik Pers.
                        </p>
                        @if(isset($pendingLangganan) && $pendingLangganan)
                            <div style="background:rgba(245, 158, 11, 0.12); border:1px solid rgba(245, 158, 11, 0.35); border-radius:10px; padding:10px 14px; margin-bottom:12px; font-size:0.82rem; color:#92400E; text-align:left;">
                                <i class="fa-solid fa-clock"></i>
                                @if($pendingLangganan->status === 'menunggu_verifikasi')
                                    <span>Bukti transfer untuk <strong>{{ $pendingLangganan->nama_paket }}</strong> sedang diverifikasi oleh admin.</span>
                                @else
                                    <span>Tagihan paket <strong>{{ $pendingLangganan->nama_paket }}</strong> telah dibuat. Silakan unggah bukti transfer di halaman Pembayaran.</span>
                                @endif
                            </div>
                            <button type="button" class="btn-lock-unlock" onclick="openModalPembayaranLangganan({{ $pendingLangganan->id }}, {{ $pendingLangganan->paket_id ?? 'null' }}, '{{ addslashes($pendingLangganan->nama_paket) }}', 'Rp {{ number_format($pendingLangganan->harga, 0, ',', '.') }}', {{ $pendingLangganan->harga }}, '{{ $pendingLangganan->status }}')" style="background:#09509F; color:#fff; display:flex; align-items:center; justify-content:center; gap:8px;">
                                <i class="fa-solid fa-credit-card"></i>
                                <span>{{ $pendingLangganan->status === 'menunggu_verifikasi' ? 'Lihat Bukti & Status Pembayaran' : 'Bayar & Upload Bukti Sekarang' }}</span>
                            </button>
                        @else
                            <button type="button" class="btn-lock-unlock" onclick="openSubscriptionModal()">
                                <i class="fa-solid fa-key"></i>
                                <span>Buka Akses Berlangganan</span>
                            </button>
                        @endif
                    </div>
                @endif

                <!-- Official Guarantee Card -->
                <div class="guarantee-card">
                    <div class="guarantee-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <div class="guarantee-title">Standar ISBN Resmi</div>
                        <div class="guarantee-desc">Buku terindeks resmi pada Perpustakaan Nasional Republik Indonesia (Perpusnas RI).</div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Full Information -->
            <div class="info-side">
                <!-- Verified Status Pill -->
                <div class="verified-pill">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>TERDAFTAR RESMI & BER-ISBN PERPUSNAS RI</span>
                </div>

                <!-- Title & Subtitle Header -->
                <div class="detail-header">
                    @if($buku->sub_judul)
                        <div class="detail-sub-title">
                            <i class="fa-solid fa-bookmark"></i>
                            <span>{{ $buku->sub_judul }}</span>
                        </div>
                    @endif
                    <h1 class="detail-main-title">{{ $buku->judul }}</h1>
                </div>

                <!-- Modern 4-Card Metadata Grid -->
                <div class="meta-grid">
                    <div class="meta-card featured">
                        <div class="meta-card-icon">
                            <i class="fa-solid fa-barcode"></i>
                        </div>
                        <div class="meta-card-content">
                            <div class="meta-card-label">Nomor ISBN Resmi</div>
                            <div class="meta-card-val isbn">{{ $buku->isbn ?? '978-623-XXX-XXX' }}</div>
                        </div>
                    </div>

                    <div class="meta-card">
                        <div class="meta-card-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div class="meta-card-content">
                            <div class="meta-card-label">Penerbit Terdaftar</div>
                            <div class="meta-card-val">Penerbit Tirta Jatik Pers</div>
                        </div>
                    </div>

                    <div class="meta-card">
                        <div class="meta-card-icon">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <div class="meta-card-content">
                            <div class="meta-card-label">Tanggal Publikasi</div>
                            <div class="meta-card-val">{{ $buku->updated_at ? $buku->updated_at->translatedFormat('d F Y') : '-' }}</div>
                        </div>
                    </div>

                    <div class="meta-card">
                        <div class="meta-card-icon">
                            <i class="fa-solid fa-book-bookmark"></i>
                        </div>
                        <div class="meta-card-content">
                            <div class="meta-card-label">Format Distribusi</div>
                            <div class="meta-card-val">Buku Cetak & Digital (PDF)</div>
                        </div>
                    </div>
                </div>

                <!-- Authors & Contributors Section -->
                <div class="detail-section">
                    <h3 class="detail-section-title">
                        <i class="fa-solid fa-feather-pointed"></i>
                        <span>Penulis & Tim Kontributor</span>
                    </h3>
                    <div class="authors-list">
                        @forelse($buku->penuliss as $p)
                            <div class="author-card">
                                <div class="author-avatar">{{ strtoupper(substr($p->nama, 0, 1)) }}</div>
                                <div class="author-info">
                                    <div class="author-name">{{ $p->nama }}</div>
                                    <span class="author-role-badge">
                                        {{ ($p->urutan == 1 || empty($p->urutan)) ? 'Penulis Utama' : 'Penulis ke-' . $p->urutan }}
                                    </span>
                                    @if($p->biodata)
                                        <div class="author-bio">{{ $p->biodata }}</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="author-card">
                                <div class="author-avatar">P</div>
                                <div class="author-info">
                                    <div class="author-name">Penulis Anonim</div>
                                    <span class="author-role-badge">Kontributor</span>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Synopsis Section -->
                <div class="detail-section">
                    <h3 class="detail-section-title">
                        <i class="fa-solid fa-book-open-reader"></i>
                        <span>Sinopsis & Ringkasan Buku</span>
                    </h3>
                    <div class="synopsis-box">
                        @if(!empty(trim($buku->sinopsis)))
                            {{ $buku->sinopsis }}
                        @else
                            <span style="color: var(--text-muted); font-style: italic;">
                                Belum ada sinopsis deskriptif yang dilampirkan untuk karya buku ini.
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Books Section -->
        @if($bukuTerkait->count() > 0)
            <section class="related-section">
                <div class="related-header">
                    <h3 class="related-title">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Koleksi Buku Terbit Terkait</span>
                    </h3>
                    <a href="{{ route('tirta-jatik-pers.katalog') }}" class="btn-nav-outline" style="font-size: 0.82rem; padding: 6px 14px;">
                        <span>Lihat Semua Katalog</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="related-grid">
                    @foreach($bukuTerkait as $rel)
                        @php
                            $relPenulis = ($rel->penuliss && is_iterable($rel->penuliss)) ? $rel->penuliss->first() : null;
                        @endphp
                        <a href="{{ route('tirta-jatik-pers.katalog.show', $rel->id) }}" class="related-book-card">
                            <div class="related-thumb-container">
                                @if($rel->foto_sampul)
                                    <img src="{{ asset('storage/' . $rel->foto_sampul) }}" alt="{{ $rel->judul }}" class="related-thumb-img" loading="lazy">
                                @else
                                    <div class="generated-cover" style="padding: 16px 14px;">
                                        <div class="generated-cover-spine" style="width: 10px;"></div>
                                        <div class="generated-cover-header" style="font-size: 0.58rem; padding-left: 6px;">TIRTA JATIK PERS</div>
                                        <div class="generated-cover-main" style="padding-left: 6px; gap: 8px;">
                                            <div class="generated-cover-emblem" style="width: 28px; height: 28px; border-radius: 6px; font-size: 0.85rem;">
                                                <i class="fa-solid fa-book-bookmark"></i>
                                            </div>
                                            <div class="generated-cover-title" style="font-size: 0.78rem; -webkit-line-clamp: 2;">{{ $rel->judul }}</div>
                                        </div>
                                        <div class="generated-cover-footer" style="font-size: 0.65rem; padding-left: 6px;">
                                            {{ $relPenulis ? $relPenulis->nama : 'Penulis Anonim' }}
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="related-card-title" title="{{ $rel->judul }}">
                                {{ $rel->judul }}
                            </div>

                            <div class="related-card-author">
                                <i class="fa-solid fa-feather-pointed" style="color: var(--accent-gold-dark); font-size: 0.75rem;"></i>
                                <span>{{ $relPenulis ? $relPenulis->nama : 'Penulis Anonim' }}</span>
                            </div>

                            <div class="related-card-isbn">
                                ISBN: {{ $rel->isbn ?: '-' }}
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <!-- Floating Toast Notification -->
    <div id="toastNotification" class="toast-notification">
        <i class="fa-solid fa-circle-check"></i>
        <span id="toastMessage">Nomor ISBN berhasil disalin ke clipboard!</span>
    </div>
    </div>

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
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}#alur-isbn"><i class="fa-solid fa-angle-right"></i> Alur Penerbitan ISBN</a></li>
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
                        <li><a href="{{ route('tirta-jatik-pers.katalog') }}#alur-isbn"><i class="fa-solid fa-angle-right"></i> Syarat & Ketentuan ISBN</a></li>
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
                    <a href="{{ route('tirta-jatik-pers.katalog') }}#daftar-katalog">Katalog ISBN</a>
                    <a href="{{ route('tirta-jatik-pers.katalog') }}#alur-isbn">Standar Legalitas</a>
                    <button type="button" class="btn-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                        <i class="fa-solid fa-arrow-up"></i>
                        <span>Ke Atas</span>
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function showToast(message) {
            const toast = document.getElementById('toastNotification');
            const msgEl = document.getElementById('toastMessage');
            if (!toast || !msgEl) return;
            
            msgEl.textContent = message;
            toast.classList.add('active');
            setTimeout(() => {
                toast.classList.remove('active');
            }, 3000);
        }

        function copyIsbn(isbn) {
            if (!isbn || isbn.trim() === '') {
                showToast('Nomor ISBN belum tersedia.');
                return;
            }

            const cleanIsbn = isbn.replace('ISBN:', '').trim();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(cleanIsbn).then(() => {
                    const btn = document.getElementById('btnCopyIsbn');
                    const copyIcon = document.getElementById('copyIcon');
                    const copyText = document.getElementById('copyText');
                    
                    if (copyIcon && copyText) {
                        copyIcon.className = 'fa-solid fa-check';
                        copyText.textContent = 'ISBN Berhasil Disalin!';
                        setTimeout(() => {
                            copyIcon.className = 'fa-regular fa-copy';
                            copyText.textContent = 'Salin Nomor ISBN';
                        }, 2500);
                    }
                    showToast('Nomor ISBN (' + cleanIsbn + ') berhasil disalin ke clipboard!');
                }).catch(() => {
                    fallbackCopyText(cleanIsbn);
                });
            } else {
                fallbackCopyText(cleanIsbn);
            }
        }

        function fallbackCopyText(text) {
            const tempInput = document.createElement('input');
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            showToast('Nomor ISBN (' + text + ') berhasil disalin!');
        }

        function shareBook() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ addslashes($buku->judul) }}',
                    text: 'Lihat buku ber-ISBN "{{ addslashes($buku->judul) }}" terbitan Tirta Jatik Pers:',
                    url: window.location.href
                }).catch(() => {});
            } else {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(window.location.href).then(() => {
                        showToast('Tautan halaman buku berhasil disalin ke clipboard!');
                    });
                } else {
                    fallbackCopyText(window.location.href);
                }
            }
        }

        // ==========================================
        // FITUR POPUP MODAL PRATINJAU PDF.JS (PROTECTED CANVAS READER)
        // ==========================================
        const pdfFileUrl = "{{ \Illuminate\Support\Facades\Storage::url($buku->file_naskah) }}";
        let pdfDoc = null;
        let pageNum = 1;
        let pageRendering = false;
        let pageNumPending = null;
        let scale = 1.25;
        let isPdfLoaded = false;

        function renderPage(num) {
            pageRendering = true;
            pdfDoc.getPage(num).then(function(page) {
                const canvas = document.getElementById('pdfCanvas');
                const ctx = canvas.getContext('2d');
                const viewport = page.getViewport({ scale: scale });

                const outputScale = window.devicePixelRatio || 1;
                canvas.width = Math.floor(viewport.width * outputScale);
                canvas.height = Math.floor(viewport.height * outputScale);
                canvas.style.width = Math.floor(viewport.width) + "px";
                canvas.style.height = Math.floor(viewport.height) + "px";

                const transform = outputScale !== 1 
                    ? [outputScale, 0, 0, outputScale, 0, 0] 
                    : null;

                const renderContext = {
                    canvasContext: ctx,
                    transform: transform,
                    viewport: viewport
                };
                const renderTask = page.render(renderContext);

                renderTask.promise.then(function() {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });

            const pageNumEl = document.getElementById('pageNum');
            const prevBtn = document.getElementById('prevPageBtn');
            const nextBtn = document.getElementById('nextPageBtn');
            if (pageNumEl) pageNumEl.textContent = num;
            if (prevBtn) prevBtn.disabled = (num <= 1);
            if (nextBtn) nextBtn.disabled = (num >= pdfDoc.numPages);
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        function onPrevPage() {
            if (!pdfDoc || pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        }

        function onNextPage() {
            if (!pdfDoc || pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        }

        function zoomIn() {
            if (scale >= 3.0) return;
            scale += 0.25;
            document.getElementById('zoomLevel').textContent = Math.round((scale / 1.25) * 100) + '%';
            if (pdfDoc) queueRenderPage(pageNum);
        }

        function zoomOut() {
            if (scale <= 0.6) return;
            scale -= 0.25;
            document.getElementById('zoomLevel').textContent = Math.round((scale / 1.25) * 100) + '%';
            if (pdfDoc) queueRenderPage(pageNum);
        }

        function openPdfModal() {
            const modal = document.getElementById('pdfPreviewModal');
            if (!modal) return;

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';

            if (!isPdfLoaded) {
                document.getElementById('pdfLoadingState').style.display = 'flex';
                document.getElementById('pdfCanvasContainer').style.display = 'none';

                if (window.pdfjsLib) {
                    window.pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('vendor/pdfjs/pdf.worker.min.js') }}";
                    window.pdfjsLib.getDocument(pdfFileUrl).promise.then(function(pdfDoc_) {
                        pdfDoc = pdfDoc_;
                        document.getElementById('pageCount').textContent = pdfDoc.numPages;
                        isPdfLoaded = true;
                        document.getElementById('pdfLoadingState').style.display = 'none';
                        document.getElementById('pdfCanvasContainer').style.display = 'flex';
                        renderPage(pageNum);
                    }).catch(function(err) {
                        console.error('Gagal memuat PDF:', err);
                        document.getElementById('pdfLoadingState').innerHTML = `
                            <i class="fa-solid fa-triangle-exclamation" style="font-size: 2.2rem; color: #EF4444; margin-bottom: 10px;"></i>
                            <span style="color: #F87171;">Gagal memuat pratinjau berkas naskah.</span>
                        `;
                    });
                }
            }
        }

        function closePdfModal() {
            if (document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement) {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }

            const modal = document.getElementById('pdfPreviewModal');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        function handleBackdropClick(e) {
            if (e.target.id === 'pdfPreviewModal') {
                closePdfModal();
            }
        }

        function togglePdfFullscreen() {
            const container = document.getElementById('pdfModalContainer');
            const icon = document.querySelector('#btnPdfFullscreen i');
            const text = document.getElementById('fullscreenText');

            if (!document.fullscreenElement && !document.webkitFullscreenElement) {
                if (container.requestFullscreen) {
                    container.requestFullscreen();
                } else if (container.webkitRequestFullscreen) {
                    container.webkitRequestFullscreen();
                } else if (container.msRequestFullscreen) {
                    container.msRequestFullscreen();
                }
                if (icon) icon.className = 'fa-solid fa-compress';
                if (text) text.textContent = 'Keluar Layar Penuh';
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
                if (icon) icon.className = 'fa-solid fa-expand';
                if (text) text.textContent = 'Layar Penuh';
            }
        }

        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('pdfPreviewModal');
            if (!modal || !modal.classList.contains('active')) return;

            if (e.key === 'Escape' || e.keyCode === 27) {
                if (!document.fullscreenElement && !document.webkitFullscreenElement) {
                    closePdfModal();
                }
            } else if (e.key === 'ArrowLeft' || e.keyCode === 37) {
                onPrevPage();
            } else if (e.key === 'ArrowRight' || e.keyCode === 39) {
                onNextPage();
            }
        });

        document.addEventListener('fullscreenchange', handleFullscreenChange);
        document.addEventListener('webkitfullscreenchange', handleFullscreenChange);

        function handleFullscreenChange() {
            const icon = document.querySelector('#btnPdfFullscreen i');
            const text = document.getElementById('fullscreenText');
            if (!document.fullscreenElement && !document.webkitFullscreenElement) {
                if (icon) icon.className = 'fa-solid fa-expand';
                if (text) text.textContent = 'Layar Penuh';
            } else {
                if (icon) icon.className = 'fa-solid fa-compress';
                if (text) text.textContent = 'Keluar Layar Penuh';
            }
        }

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
        // FITUR MODAL LANGGANAN PEMBACA & PEMBAYARAN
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

    <!-- Modal Pratinjau Naskah (PDF.js Custom Protected Reader) -->
    @if($buku->file_naskah && $hasActiveSubscription)
    <div id="pdfPreviewModal" class="pdf-modal-backdrop" onclick="handleBackdropClick(event)">
        <div id="pdfModalContainer" class="pdf-modal-container" oncontextmenu="return false;">
            <!-- Modal Header -->
            <div class="pdf-modal-header">
                <div class="pdf-header-info">
                    <div class="pdf-header-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Mode Baca Aman</span>
                    </div>
                    <h3 class="pdf-header-title" title="{{ $buku->judul }}">{{ $buku->judul }}</h3>
                </div>

                <!-- Custom Reader Controls -->
                <div class="pdf-toolbar-controls">
                    <button type="button" class="btn-pdf-nav" id="prevPageBtn" onclick="onPrevPage()" title="Halaman Sebelumnya (Panah Kiri)">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="pdf-page-display">
                        <span id="pageNum">1</span> / <span id="pageCount">...</span>
                    </div>
                    <button type="button" class="btn-pdf-nav" id="nextPageBtn" onclick="onNextPage()" title="Halaman Berikutnya (Panah Kanan)">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>

                    <div class="pdf-toolbar-divider"></div>

                    <button type="button" class="btn-pdf-nav" onclick="zoomOut()" title="Perkecil (-)">
                        <i class="fa-solid fa-magnifying-glass-minus"></i>
                    </button>
                    <span class="pdf-zoom-label" id="zoomLevel">100%</span>
                    <button type="button" class="btn-pdf-nav" onclick="zoomIn()" title="Perbesar (+)">
                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                    </button>

                    <div class="pdf-toolbar-divider"></div>

                    <button type="button" class="btn-pdf-header-tool" id="btnPdfFullscreen" onclick="togglePdfFullscreen()" title="Layar Penuh (F11 / Esc)">
                        <i class="fa-solid fa-expand"></i>
                        <span id="fullscreenText">Layar Penuh</span>
                    </button>

                    <button type="button" class="btn-pdf-header-close" onclick="closePdfModal()" title="Tutup Pratinjau (Esc)">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Body (Canvas Rendering) -->
            <div class="pdf-modal-body" id="pdfCanvasWrapper">
                <div id="pdfLoadingState" class="pdf-loading-box">
                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                    <span>Memuat pratinjau naskah...</span>
                </div>
                <div id="pdfCanvasContainer" class="pdf-canvas-container" style="display: none;">
                    <canvas id="pdfCanvas"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Pilihan Paket Langganan -->
    <div id="modalBerlangganan" class="sub-modal-backdrop" onclick="handleSubBackdropClick(event)">
        <div class="sub-modal-container">
            <button type="button" class="sub-modal-close" onclick="closeSubscriptionModal()">&times;</button>

            <div class="sub-header-center">
                <div class="sub-badge">
                    <i class="fa-solid fa-crown" style="color: #FBBC00;"></i>
                    <span>Akses Keanggotaan Tirta Jatik Pers</span>
                </div>
                <h2 class="sub-header-title">Buka Akses Naskah Lengkap</h2>
                <p class="sub-header-subtitle">
                    Pilih paket langganan untuk membaca naskah <strong>"{{ $buku->judul }}"</strong> dan seluruh katalog buku resmi ber-ISBN tanpa batas.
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
                                {{ $pkt->deskripsi ?: 'Akses penuh ke seluruh naskah dan buku terbit ber-ISBN.' }}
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

    <!-- Modal Pembayaran Paket Langganan (Form Pembayaran & Upload Bukti) -->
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
                            <div style="font-size:0.825rem; color:#64748B;">Aktifkan paket langganan untuk membaca ribuan naskah dan buku terbit ber-ISBN tanpa batasan.</div>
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
