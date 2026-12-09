<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Suku Cadang Motor 2-Tak Orisinal | 2TAK-ORI</title>

    <!-- Google Fonts: Plus Jakarta Sans & Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy-950: #070d1e;
            --navy-900: #0b132b;
            --navy-800: #1c2541;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --slate-900: #0f172a;
            
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --primary-light: #e0f2fe;
            --primary-border: #bae6fd;
            
            --accent-amber: #d97706;
            --accent-amber-light: #fef3c7;
            --accent-emerald: #10b981;
            --accent-emerald-light: #d1fae5;
            --accent-rose: #f43f5e;
            --accent-rose-light: #ffe4e6;
            
            --card-radius: 16px;
            --transition-smooth: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--slate-50);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ANNOUNCEMENT TOPBAR */
        .announcement-bar {
            background-color: var(--navy-950);
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .announcement-bar a {
            color: #38bdf8;
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .announcement-bar a:hover {
            color: #ffffff;
        }

        /* STICKY MAIN NAVBAR */
        .marketplace-nav {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--slate-200);
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 4px 20px -5px rgba(11, 19, 43, 0.05);
            transition: var(--transition-smooth);
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--navy-950);
        }

        .brand-logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--navy-900) 0%, var(--primary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }

        .brand-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 21px;
            letter-spacing: -0.5px;
            line-height: 1.1;
            color: var(--navy-950);
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--primary);
        }

        .nav-link-custom {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--slate-700);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 14px;
            border-radius: 10px;
            transition: var(--transition-smooth);
        }

        .nav-link-custom:hover {
            color: var(--primary);
            background: var(--slate-100);
        }

        .nav-link-custom.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        .cart-indicator-btn {
            position: relative;
            background: var(--navy-900);
            color: #ffffff !important;
            padding: 8px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            transition: var(--transition-smooth);
            box-shadow: 0 4px 14px rgba(11, 19, 43, 0.15);
        }

        .cart-indicator-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.3);
        }

        .cart-badge-pill {
            background: var(--accent-rose);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            line-height: 1;
        }

        .user-dropdown-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            padding: 6px 14px 6px 8px;
            border-radius: 30px;
            cursor: pointer;
            transition: var(--transition-smooth);
        }

        .user-dropdown-btn:hover {
            background: var(--slate-200);
        }

        .user-avatar-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            font-weight: 700;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* HERO CATALOG SECTION - CLEAN AUTOMOTIVE MARKETPLACE */
        .catalog-hero {
            background: #0f172a;
            background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 20px 20px;
            color: #ffffff;
            padding: 40px 0 36px;
            position: relative;
            border-bottom: 1px solid #1e293b;
        }

        .hero-badge-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(2, 132, 199, 0.15);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: #7dd3fc;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero-main-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 32px;
            line-height: 1.25;
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }

        .hero-main-title span {
            color: #38bdf8;
        }

        .hero-lead-text {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.6;
            max-width: 680px;
            margin-bottom: 20px;
        }

        /* HERO SEARCH BOX */
        .search-container-box {
            position: relative;
            max-width: 760px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 12px;
            padding: 5px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
            display: flex;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: var(--transition-smooth);
        }

        .search-container-box:focus-within {
            box-shadow: 0 10px 28px rgba(2, 132, 199, 0.3);
            border-color: #38bdf8;
        }

        .search-icon-wrap {
            padding: 0 14px;
            color: var(--slate-400);
            font-size: 17px;
            display: flex;
            align-items: center;
        }

        .search-input-field {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14.5px;
            font-weight: 500;
            color: var(--slate-900);
            padding: 8px 4px;
        }

        .search-input-field::placeholder {
            color: var(--slate-400);
            font-weight: 400;
        }

        .search-clear-btn {
            background: transparent;
            border: none;
            color: var(--slate-400);
            padding: 0 12px;
            font-size: 14px;
            cursor: pointer;
            display: none;
        }

        .search-clear-btn:hover {
            color: var(--slate-700);
        }

        .search-shortcut-badge {
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            color: var(--slate-500);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            margin-right: 8px;
            display: none;
        }

        @media (min-width: 768px) {
            .search-shortcut-badge {
                display: inline-block;
            }
        }

        /* QUICK FILTER CHIPS IN HERO */
        .quick-chips-wrapper {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 16px;
        }

        .quick-chip-label {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
            margin-right: 2px;
        }

        .quick-chip-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #f1f5f9;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 11px;
            border-radius: 20px;
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .quick-chip-btn:hover,
        .quick-chip-btn.active {
            background: #ffffff;
            color: #0f172a;
            border-color: #ffffff;
            font-weight: 700;
        }

        /* TRUST BAR / HIGHLIGHTS */
        .trust-ribbon {
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            padding: 16px 0;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .trust-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--primary-light);
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .trust-title {
            font-weight: 700;
            font-size: 13px;
            color: var(--navy-950);
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .trust-desc {
            font-size: 11.5px;
            color: var(--slate-500);
            line-height: 1.2;
        }

        /* FILTER & CONTROL TOOLBAR */
        .catalog-toolbar {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 14px 18px;
            margin-top: 20px;
            margin-bottom: 22px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
        }

        .category-tab-btn {
            background: var(--slate-100);
            border: 1px solid transparent;
            color: var(--slate-700);
            font-weight: 600;
            font-size: 12.5px;
            padding: 5px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition-smooth);
            white-space: nowrap;
        }

        .category-tab-btn:hover {
            background: var(--slate-200);
            color: var(--navy-950);
        }

        .category-tab-btn.active {
            background: var(--navy-900);
            color: #ffffff;
        }

        .price-filter-btn {
            background: var(--slate-100);
            border: 1px solid var(--slate-200);
            color: var(--slate-700);
            font-size: 11.5px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition-smooth);
        }

        .price-filter-btn:hover {
            background: var(--slate-200);
            color: var(--navy-950);
        }

        .price-filter-btn.active {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }

        #toggleReadyOnly {
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            transition: var(--transition-smooth);
        }

        #toggleReadyOnly.active {
            background: #10b981;
            color: #ffffff;
            border-color: #10b981;
        }

        .sort-select-custom {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-700);
            border-color: var(--slate-200);
            border-radius: 6px;
            padding: 5px 10px;
        }

        .sort-select-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }

        /* PRODUCT CARD - CLEAN E-COMMERCE */
        .product-card-wrapper {
            transition: var(--transition-smooth);
        }

        .product-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.1);
            border-color: #0284c7;
        }

        /* PRODUCT IMAGE CONTAINER */
        .product-image-box {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            overflow: hidden;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image-main {
            position: relative;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            padding: 12px;
            image-rendering: -webkit-optimize-contrast;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image-main {
            transform: scale(1.06);
        }

        .product-image-fallback {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            color: var(--slate-400);
            text-align: center;
            padding: 20px;
        }

        .fallback-icon-wrap {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 8px;
            border: 1px solid #e2e8f0;
        }

        .fallback-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--slate-700);
            margin-bottom: 2px;
        }

        .fallback-subtitle {
            font-size: 10px;
            color: var(--slate-400);
        }

        /* BADGES ON IMAGE */
        .badge-part-code {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(4px);
            color: #ffffff;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            z-index: 4;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            transition: var(--transition-smooth);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .badge-part-code:hover {
            background: #0284c7;
        }

        .badge-stock-pill {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            z-index: 4;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .badge-stock-ready {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .badge-stock-low {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .badge-stock-empty {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .btn-zoom-photo {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #cbd5e1;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            z-index: 4;
            transition: var(--transition-smooth);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .btn-zoom-photo:hover {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
            transform: scale(1.08);
        }

        /* QUICK PREVIEW HOVER ACTION */
        .quick-view-overlay-btn {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%) translateY(15px);
            background: rgba(15, 23, 42, 0.92);
            color: #ffffff;
            border: none;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 8px;
            opacity: 0;
            pointer-events: none;
            transition: var(--transition-smooth);
            z-index: 5;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .product-card:hover .quick-view-overlay-btn {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        .quick-view-overlay-btn:hover {
            background: #0284c7;
        }

        /* CARD CONTENT BODY */
        .product-content-body {
            padding: 14px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .store-badge-line {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-500);
            margin-bottom: 6px;
        }

        .store-badge-line .store-name {
            color: var(--slate-700);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 140px;
        }

        .badge-rating-pill {
            font-size: 11px;
            font-weight: 700;
            color: var(--slate-600);
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .product-item-title {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--navy-950);
            line-height: 1.35;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 39px;
            transition: color 0.2s ease;
        }

        .product-card:hover .product-item-title {
            color: var(--primary-dark);
        }

        .product-desc-snippet {
            font-size: 11.5px;
            color: var(--slate-500);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 10px;
        }

        /* SPECS MICRO TAGS */
        .specs-pills-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
            margin-bottom: 12px;
        }

        .spec-micro-tag {
            background: var(--slate-100);
            color: var(--slate-600);
            font-size: 10.5px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        /* PRICE ROW */
        .price-section-box {
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
            margin-bottom: 12px;
        }

        .price-label-text {
            font-size: 10px;
            font-weight: 600;
            color: var(--slate-400);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .product-main-price {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 18px;
            color: #0f172a;
            letter-spacing: -0.3px;
            line-height: 1.1;
        }

        .product-main-price .currency-tag {
            font-size: 12.5px;
            color: var(--primary);
            font-weight: 700;
            margin-right: 2px;
        }

        .badge-stock-count {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
        }

        /* ACTION BUTTONS */
        .card-actions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px;
        }

        .btn-card-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 12px;
            padding: 8px 6px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: var(--transition-smooth);
            width: 100%;
            text-decoration: none;
        }

        .btn-card-action:active {
            transform: scale(0.97);
        }

        .btn-add-cart-outline {
            background: #f0f9ff;
            border: 1.5px solid #0284c7;
            color: #0284c7;
        }

        .btn-add-cart-outline:hover {
            background: #0284c7;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }

        .btn-buy-instant {
            background: var(--navy-900);
            color: #ffffff;
        }

        .btn-buy-instant:hover {
            background: #0284c7;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
        }

        .btn-view-mode {
            color: var(--slate-600);
            border: none;
            background: transparent;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 14px;
            line-height: 1;
        }

        .btn-view-mode.active, .btn-view-mode:hover {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .btn-disabled-state {
            background: var(--slate-200);
            color: var(--slate-400);
            border: none;
            cursor: not-allowed;
        }

        /* EMPTY STATE */
        .empty-catalog-state {
            background: #ffffff;
            border: 1.5px dashed var(--slate-300);
            border-radius: 20px;
            padding: 60px 24px;
            text-align: center;
            margin: 40px auto;
            max-width: 580px;
        }

        .empty-icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--slate-100);
            color: var(--slate-400);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 20px;
        }

        /* FLOATING TOAST NOTIFICATION */
        .custom-toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 1090;
        }

        .satisfying-toast {
            background: #ffffff;
            border-left: 4px solid var(--accent-emerald);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 320px;
            max-width: 420px;
            animation: slideInToast 0.35s ease forwards;
        }

        @keyframes slideInToast {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* FLOATING CART BUTTON (MOBILE & COMPACT) */
        .floating-cart-pill {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            background: var(--navy-900);
            color: #ffffff !important;
            padding: 12px 22px;
            border-radius: 30px;
            box-shadow: 0 8px 24px rgba(11, 19, 43, 0.35);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            transition: var(--transition-smooth);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .floating-cart-pill:hover {
            background: var(--primary);
            transform: scale(1.05);
            box-shadow: 0 12px 30px rgba(2, 132, 199, 0.45);
        }

        /* QUICK VIEW MODAL */
        .modal-content-custom {
            border-radius: 20px;
            border: none;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        }

        .modal-header-custom {
            background: var(--slate-50);
            border-bottom: 1px solid var(--slate-200);
            padding: 16px 24px;
        }

        .modal-body-custom {
            padding: 24px;
        }

        .modal-img-preview {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 12px;
            background: #f1f5f9;
        }

        /* FOOTER */
        .catalog-footer {
            background: #ffffff;
            border-top: 1px solid var(--slate-200);
            padding: 40px 0 24px;
            margin-top: 60px;
            color: var(--slate-600);
            font-size: 13.5px;
        }

        @media (max-width: 768px) {
            .hero-main-title {
                font-size: 28px;
            }
            .catalog-hero {
                padding: 32px 0 28px;
            }
        }

        /* QUICK BUY MODAL PAYMENT STYLING */
        .tiktok-modal-pay-item {
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
            border-radius: 12px;
        }
        .tiktok-modal-pay-item:hover {
            background: #f8fafc;
        }
        .tiktok-modal-pay-item.active {
            border-color: #0284c7 !important;
            background: #f0f9ff;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.10);
        }
        .modal-radio-dot-outer {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: border-color 0.2s ease;
        }
        .tiktok-modal-pay-item.active .modal-radio-dot-outer {
            border-color: #0284c7;
        }
        .modal-radio-dot-inner {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0284c7;
            display: none;
        }
        .tiktok-modal-pay-item.active .modal-radio-dot-inner {
            display: block;
        }

        /* MOBILE BOTTOM SHEET DRAWER */
        @media (max-width: 576px) {
            #quickViewModal .modal-dialog {
                margin: 0;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                max-width: 100%;
            }
            #quickViewModal .modal-content {
                border-radius: 20px 20px 0 0 !important;
                max-height: 85vh;
                overflow-y: auto;
            }
        }
    </style>
</head>
<body>

    <!-- TOP ANNOUNCEMENT BAR -->
    <div class="announcement-bar d-none d-md-block">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary" style="font-size: 10px;">OEM 2-TAK</span>
                <span>Pusat Suku Cadang Orisinal: Yamaha RX-King, Kawasaki Ninja 150 RR, Suzuki Satria 120, F1ZR & Honda NSR</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-shield-check text-success me-1"></i> 100% Terverifikasi Admin</span>
                <span>•</span>
                <span><i class="bi bi-truck text-info me-1"></i> Pengiriman Seluruh Indonesia</span>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="marketplace-nav py-2">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- BRAND -->
            <a href="{{ route('pembeli.katalog') }}" class="brand-logo">
                <div class="brand-logo-icon">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <div>
                    <div class="brand-title">2TAK-ORI</div>
                    <div class="brand-subtitle">KATALOG PEMBELI</div>
                </div>
            </a>

            <!-- CENTER NAV LINKS (DESKTOP) -->
            <div class="d-none d-lg-flex align-items-center gap-2">
                <a href="{{ route('pembeli.katalog') }}" class="nav-link-custom active">
                    <i class="bi bi-grid-fill"></i> Katalog Part
                </a>
                <a href="{{ route('pembeli.order') }}" class="nav-link-custom">
                    <i class="bi bi-receipt-cutoff"></i> Pesanan Saya
                </a>
                <a href="{{ url('/pembeli') }}" class="nav-link-custom">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </div>

            <!-- RIGHT ACTION: CART & USER PROFILE -->
            <div class="d-flex align-items-center gap-3">
                @php
                    $cartCount = array_sum(session('cart', []));
                @endphp
                <a href="{{ route('pembeli.cart') }}" class="cart-indicator-btn" title="Lihat Keranjang Belanja">
                    <i class="bi bi-cart3 fs-6"></i>
                    <span>Keranjang</span>
                    <span class="cart-badge-pill" id="nav-cart-count">{{ $cartCount }}</span>
                </a>

                <!-- USER PILL & LOGOUT -->
                <div class="dropdown">
                    <button class="user-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar-circle">
                            {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                        </div>
                        <span class="d-none d-sm-inline fw-bold text-dark small">{{ auth()->user()->name ?? 'Pembeli' }}</span>
                        <i class="bi bi-chevron-down text-muted" style="font-size: 11px;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-2" style="border-radius: 12px; min-width: 200px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-bold text-dark small">{{ auth()->user()->name ?? 'Pembeli' }}</div>
                            <div class="text-muted" style="font-size: 11.5px;">{{ auth()->user()->email ?? 'pembeli@test.com' }}</div>
                            <span class="badge bg-light text-primary border border-primary-subtle mt-1" style="font-size: 10px;">Role: Pembeli</span>
                        </li>
                        <li>
                            <a class="dropdown-item rounded py-2 small" href="{{ route('pembeli.order') }}">
                                <i class="bi bi-box-seam me-2 text-primary"></i> Riwayat Pesanan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded py-2 small" href="{{ route('pembeli.cart') }}">
                                <i class="bi bi-cart3 me-2 text-primary"></i> Keranjang Belanja
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded py-2 small" href="{{ url('/pembeli') }}">
                                <i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard Utama
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger rounded py-2 small">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- COMPACT MOBILE NAV BAR -->
        <div class="d-flex d-lg-none border-top bg-light py-2">
            <div class="container d-flex align-items-center gap-2 overflow-x-auto">
                <a href="{{ route('pembeli.katalog') }}" class="nav-link-custom active py-1 px-2" style="font-size: 12.5px;">
                    <i class="bi bi-grid-fill"></i> Katalog
                </a>
                <a href="{{ route('pembeli.order') }}" class="nav-link-custom py-1 px-2" style="font-size: 12.5px;">
                    <i class="bi bi-receipt-cutoff"></i> Pesanan Saya
                </a>
                <a href="{{ url('/pembeli') }}" class="nav-link-custom py-1 px-2" style="font-size: 12.5px;">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <!-- TOAST NOTIFICATION CONTAINER -->
    <div class="custom-toast-container">
        @if(session('success'))
            <div class="satisfying-toast" id="sessionToast">
                <div class="bg-success text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-check-lg fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold text-dark small">Berhasil!</div>
                    <div class="text-muted small">{{ session('success') }}</div>
                </div>
                <a href="{{ route('pembeli.cart') }}" class="btn btn-sm btn-outline-primary fw-bold" style="font-size: 12px;">
                    Lihat Cart
                </a>
                <button type="button" class="btn-close ms-2" onclick="document.getElementById('sessionToast').remove()"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="satisfying-toast" style="border-left-color: var(--accent-rose);" id="sessionErrorToast">
                <div class="bg-danger text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-exclamation-triangle fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold text-dark small">Perhatian</div>
                    <div class="text-muted small">{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close ms-2" onclick="document.getElementById('sessionErrorToast').remove()"></button>
            </div>
        @endif
        @if(isset($errors) && $errors->any())
            <div class="satisfying-toast" style="border-left-color: var(--accent-rose);" id="validationErrorToast">
                <div class="bg-danger text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-exclamation-circle fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold text-dark small">Lengkapi Data Pengiriman</div>
                    <div class="text-muted small">{{ $errors->first() }}</div>
                </div>
                <button type="button" class="btn-close ms-2" onclick="document.getElementById('validationErrorToast').remove()"></button>
            </div>
        @endif
    </div>

    <!-- HERO SECTION WITH LIVE INSTANT SEARCH -->
    <section class="catalog-hero">
        <div class="container position-relative" style="z-index: 2;">
            <div class="hero-badge-tag">
                <i class="bi bi-patch-check-fill"></i> Bursa Resmi Suku Cadang Motor 2-Tak
            </div>
            
            <h1 class="hero-main-title">
                Pusat Suku Cadang & Aksesori <span>Motor 2-Tak</span>
            </h1>
            
            <p class="hero-lead-text">
                Temukan komponen orisinal & aftermarket terpercaya untuk Yamaha RX-King, Kawasaki Ninja 150, Suzuki Satria 120, F1ZR, hingga Honda NSR. Presisi, bergaransi, dan siap kirim ke seluruh Indonesia.
            </p>

            <!-- SEARCH BOX -->
            <div class="search-container-box">
                <div class="search-icon-wrap">
                    <i class="bi bi-search"></i>
                </div>
                <input 
                    type="text" 
                    id="catalogSearchInput" 
                    class="search-input-field" 
                    placeholder="Cari nama part, kode OEM, atau nama toko bengkel (contoh: Blok Y-1, Karbu PWK, Membran...)"
                    autocomplete="off"
                >
                <span class="search-shortcut-badge">Tekan / untuk cari</span>
                <button type="button" id="clearSearchBtn" class="search-clear-btn">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>

            <!-- MOTOR MODEL QUICK CHIPS -->
            <div class="quick-chips-wrapper">
                <span class="quick-chip-label">Pilihan Cepat:</span>
                <button type="button" class="quick-chip-btn active" data-filter="all">Semua Part</button>
                <button type="button" class="quick-chip-btn" data-filter="rx king">Yamaha RX-King</button>
                <button type="button" class="quick-chip-btn" data-filter="ninja">Kawasaki Ninja 150</button>
                <button type="button" class="quick-chip-btn" data-filter="satria">Suzuki Satria 120</button>
                <button type="button" class="quick-chip-btn" data-filter="f1zr">Yamaha F1ZR</button>
                <button type="button" class="quick-chip-btn" data-filter="blok">Blok Silinder</button>
                <button type="button" class="quick-chip-btn" data-filter="knalpot">Knalpot</button>
                <button type="button" class="quick-chip-btn" data-filter="karburator">Karburator & Membran</button>
            </div>
        </div>
    </section>

    <!-- TRUST METRICS RIBBON -->
    <div class="trust-ribbon">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon-box">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <div>
                            <div class="trust-title">100% Terverifikasi</div>
                            <div class="trust-desc">Dikurasi ketat oleh admin & bengkel</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon-box">
                            <i class="bi bi-upc-scan"></i>
                        </div>
                        <div>
                            <div class="trust-title">Kode OEM Presisi</div>
                            <div class="trust-desc">Cocokkan part number katalog resmi</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon-box">
                            <i class="bi bi-box2-heart-fill"></i>
                        </div>
                        <div>
                            <div class="trust-title">Stok Real-Time</div>
                            <div class="trust-desc">Sinkron dengan stok gudang toko</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="trust-item">
                        <div class="trust-icon-box">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div>
                            <div class="trust-title">Pengiriman Cepat</div>
                            <div class="trust-desc">Bisa COD atau transfer langsung</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN PRODUCT CATALOG AREA -->
    <div class="container py-4">

        <!-- FILTER & SORT TOOLBAR -->
        <div class="catalog-toolbar">
            <div class="row g-3 align-items-center mb-3">
                <!-- CATEGORY TABS -->
                <div class="col-12 col-xl-7">
                    <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1" id="categoryTabs">
                        <button class="category-tab-btn active" data-category="all">Semua Part</button>
                        <button class="category-tab-btn" data-category="blok">Blok &amp; Mesin</button>
                        <button class="category-tab-btn" data-category="knalpot">Knalpot &amp; Silencer</button>
                        <button class="category-tab-btn" data-category="membran">Membran &amp; Karbu</button>
                        <button class="category-tab-btn" data-category="piston">Piston &amp; Kit</button>
                        <button class="category-tab-btn" data-category="pengapian">Pengapian</button>
                        <button class="category-tab-btn" data-category="aksesoris">Lampu &amp; Kaki-Kaki</button>
                    </div>
                </div>

                <!-- CONTROLS: SORT, VIEW MODE & COUNT -->
                <div class="col-12 col-xl-5">
                    <div class="d-flex align-items-center justify-content-xl-end gap-3 flex-wrap">
                        <!-- VIEW DENSITY BUTTONS (DESKTOP) -->
                        <div class="d-none d-md-flex align-items-center gap-1 bg-light p-1 rounded-2 border">
                            <button type="button" class="btn btn-sm btn-view-mode active" id="btnGrid4" onclick="changeGridDensity('grid-4')" title="Tampilan 4 Kolom (Kompak Modern)">
                                <i class="bi bi-grid-3x3-gap-fill"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-view-mode" id="btnGrid3" onclick="changeGridDensity('grid-3')" title="Tampilan 3 Kolom (Lebar Nyaman)">
                                <i class="bi bi-grid-fill"></i>
                            </button>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small fw-semibold">Urutkan:</span>
                            <select id="sortSelect" class="form-select form-select-sm sort-select-custom">
                                <option value="default">Terbaru Ditambahkan</option>
                                <option value="price-asc">Harga: Termurah &rarr; Termahal</option>
                                <option value="price-desc">Harga: Termahal &rarr; Termurah</option>
                                <option value="name-asc">Nama Part (A - Z)</option>
                                <option value="stock-desc">Stok Terbanyak</option>
                            </select>
                        </div>
                        <div class="text-muted small fw-bold">
                            <span id="displayedCount">{{ $produks->count() }}</span> Part
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECONDARY ROW: PRICE TIERS & READY STOCK FILTER -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="text-muted small fw-semibold"><i class="bi bi-funnel me-1"></i>Rentang Harga:</span>
                    <button type="button" class="price-filter-btn active" data-price="all" onclick="setPriceFilter('all', this)">Semua</button>
                    <button type="button" class="price-filter-btn" data-price="under-100k" onclick="setPriceFilter('under-100k', this)">&lt; 100rb</button>
                    <button type="button" class="price-filter-btn" data-price="100k-500k" onclick="setPriceFilter('100k-500k', this)">100rb - 500rb</button>
                    <button type="button" class="price-filter-btn" data-price="above-500k" onclick="setPriceFilter('above-500k', this)">&gt; 500rb</button>
                </div>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-semibold px-3" id="toggleReadyOnly" onclick="toggleReadyStockFilter()">
                        <i class="bi bi-check-circle me-1 text-success"></i> Hanya Stok Ready
                    </button>
                </div>
            </div>
        </div>

        <!-- PRODUCT GRID -->
        <div class="row g-4" id="productGrid">
            @forelse($produks as $p)
                @php
                    $isLowStock = ($p->stok <= 3 && $p->stok > 0);
                    $isOutOfStock = ($p->stok <= 0);
                    $oem = $p->kode_oem ?? '-';
                    $storeName = $p->toko->nama_toko ?? 'Toko Bengkel 2Tak';
                    $cleanDesc = strip_tags($p->deskripsi ?? 'Suku cadang orisinal kualitas presisi untuk restorasi motor 2-tak.');
                @endphp
                <div 
                    class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 product-card-wrapper"
                    data-id="{{ $p->id }}"
                    data-name="{{ strtolower($p->nama_part) }}"
                    data-oem="{{ strtolower($oem) }}"
                    data-toko="{{ strtolower($storeName) }}"
                    data-desc="{{ strtolower($cleanDesc) }}"
                    data-price="{{ (float)$p->harga }}"
                    data-stock="{{ (int)$p->stok }}"
                    data-created="{{ $p->created_at ? $p->created_at->timestamp : 0 }}"
                >
                    <div class="product-card">
                        
                        <!-- PRODUCT IMAGE CONTAINER -->
                        <div class="product-image-box" onclick="triggerQuickView({{ $p->id }})">
                            <!-- OEM BADGE (CLICK TO COPY) -->
                            <div class="badge-part-code" onclick="event.stopPropagation(); copyOem('{{ $oem }}')" title="Klik untuk salin Kode OEM">
                                <i class="bi bi-upc-scan me-1"></i> #{{ $oem }}
                            </div>

                            <!-- STOCK BADGE -->
                            @if($isOutOfStock)
                                <div class="badge-stock-pill badge-stock-empty">
                                    <i class="bi bi-x-circle-fill"></i> Habis
                                </div>
                            @elseif($isLowStock)
                                <div class="badge-stock-pill badge-stock-low">
                                    <i class="bi bi-fire"></i> Sisa {{ $p->stok }}
                                </div>
                            @else
                                <div class="badge-stock-pill badge-stock-ready">
                                    <i class="bi bi-check-circle-fill"></i> Ready ({{ $p->stok }})
                                </div>
                            @endif

                            <!-- ZOOM PHOTO BUTTON -->
                            @if($p->gambar)
                                <button type="button" class="btn-zoom-photo" onclick="event.stopPropagation(); openHdPhotoModal({{ $p->id }})" title="Perbesar & Inspeksi Foto">
                                    <i class="bi bi-zoom-in"></i>
                                </button>
                            @endif

                            <!-- IMAGE OR FALLBACK -->
                            @if($p->gambar)
                                <img src="{{ $p->thumb_url }}" 
                                     alt="{{ $p->nama_part }}" 
                                     class="product-image-main" 
                                     loading="lazy" 
                                     decoding="async">
                            @else
                                <div class="product-image-fallback">
                                    <div class="fallback-icon-wrap">
                                        <i class="bi bi-gear-wide-connected"></i>
                                    </div>
                                    <span class="fallback-title">2TAK-ORI GENUINE</span>
                                    <span class="fallback-subtitle">Foto Part Segera Hadir</span>
                                </div>
                            @endif

                            <!-- QUICK VIEW HOVER BUTTON -->
                            <button type="button" class="quick-view-overlay-btn" onclick="event.stopPropagation(); triggerQuickView({{ $p->id }})">
                                <i class="bi bi-eye-fill me-1"></i> Lihat Detail & Beli
                            </button>
                        </div>

                        <!-- PRODUCT CONTENT BODY -->
                        <div class="product-content-body">
                            <!-- STORE BADGE -->
                            @php
                                $soldQty = (int) ($soldCounts[$p->id] ?? 0);
                            @endphp
                            <div class="store-badge-line">
                                <i class="bi bi-shop text-primary"></i>
                                <span class="store-name" title="{{ $storeName }}">{{ $storeName }}</span>
                                <i class="bi bi-patch-check-fill text-primary" title="Toko Bengkel Terverifikasi"></i>
                                @if($soldQty > 0)
                                    <span class="badge-rating-pill ms-auto text-success" title="Total unit terjual">
                                        <i class="bi bi-bag-check-fill"></i> Terjual {{ $soldQty }}
                                    </span>
                                @endif
                            </div>

                            <!-- PRODUCT TITLE -->
                            <h2 class="product-item-title" title="{{ $p->nama_part }}">
                                {{ $p->nama_part }}
                            </h2>

                            <!-- SHORT DESCRIPTION -->
                            <p class="product-desc-snippet" title="{{ $cleanDesc }}">
                                {{ $cleanDesc }}
                            </p>

                            <!-- SPECS MICRO PILLS -->
                            <div class="specs-pills-row">
                                <span class="spec-micro-tag">
                                    <i class="bi bi-shield-check text-success"></i> {{ \Illuminate\Support\Str::limit($p->kondisi_part ?: 'Original OEM', 24) }}
                                </span>
                                @if(!empty($p->tahun_produksi))
                                    <span class="spec-micro-tag">
                                        <i class="bi bi-calendar2-check text-primary"></i> {{ $p->tahun_produksi }}
                                    </span>
                                @endif
                                <span class="spec-micro-tag">
                                    <i class="bi bi-cash-stack text-info"></i> Bisa COD
                                </span>
                            </div>

                            <!-- PRICE SECTION -->
                            <div class="price-section-box">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <div class="price-label-text">Harga Resmi Toko</div>
                                        <div class="product-main-price">
                                            <span class="currency-tag">Rp</span> {{ number_format($p->harga, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge-stock-count" title="Stok fisik tersedia di gudang bengkel">
                                            <i class="bi bi-box-seam me-1"></i> {{ $p->stok }} pcs
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- ACTION BUTTONS: ADD TO CART & BUY NOW -->
                            <div class="card-actions-grid">
                                @if(!$isOutOfStock)
                                    <!-- ADD TO CART FORM -->
                                    <form method="POST" action="{{ route('pembeli.addCart', $p->id) }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn-card-action btn-add-cart-outline" title="Tambahkan ke Keranjang">
                                            <i class="bi bi-cart-plus"></i> + Cart
                                        </button>
                                    </form>

                                    <!-- BUY NOW BUTTON (OPENS QUICK VIEW TO CHOOSE PAYMENT) -->
                                    <button type="button" class="btn-card-action btn-buy-instant" onclick="triggerQuickView({{ $p->id }})" title="Beli Langsung (Pilih COD / Transfer)">
                                        <i class="bi bi-bag-check-fill"></i> Beli
                                    </button>
                                @else
                                    <button type="button" class="btn-card-action btn-disabled-state w-100" style="grid-column: span 2;" disabled>
                                        <i class="bi bi-slash-circle"></i> Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <!-- SERVER EMPTY STATE -->
                <div class="col-12">
                    <div class="empty-catalog-state">
                        <div class="empty-icon-wrap">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Katalog Sedang Diperbarui</h4>
                        <p class="text-muted small mb-4">
                            Saat ini belum ada produk suku cadang yang aktif diverifikasi. Silakan cek kembali nanti atau hubungi penjual mitra.
                        </p>
                        <a href="{{ url('/pembeli') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- CLIENT FILTER EMPTY STATE (HIDDEN BY DEFAULT) -->
        <div id="noResultsState" class="empty-catalog-state d-none">
            <div class="empty-icon-wrap text-primary">
                <i class="bi bi-search"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Suku Cadang Tidak Ditemukan</h4>
            <p class="text-muted small mb-4">
                Tidak ada produk yang cocok dengan kata kunci atau filter yang Anda pilih. Coba gunakan istilah umum seperti "RX King", "Ninja", atau "Blok".
            </p>
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="resetAllFilters()">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Semua Filter
            </button>
        </div>

    </div>

    <!-- DEDICATED HD PHOTO INSPECTOR & ZOOM MODAL -->
    <div class="modal fade" id="hdPhotoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; background: #0b132b; color: #ffffff;">
                <div class="modal-header border-0 py-3 px-4" style="background: rgba(255, 255, 255, 0.04); border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary text-white px-2 py-1" style="font-size: 11px;">
                            <i class="bi bi-camera-fill me-1"></i> FOTO DETAIL
                        </span>
                        <span class="text-white fw-bold small text-truncate" style="max-width: 320px;" id="hdModalTitle">Foto Suku Cadang</span>
                        <span class="badge bg-secondary-subtle text-light border border-secondary font-monospace ms-2" id="hdModalOem">-</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <!-- ZOOM CONTROLS -->
                        <div class="btn-group btn-group-sm me-2">
                            <button type="button" class="btn btn-outline-light py-1 px-2" onclick="adjustHdZoom(-0.25)" title="Perkecil Zoom"><i class="bi bi-zoom-out"></i></button>
                            <button type="button" class="btn btn-outline-light py-1 px-2 font-monospace" id="hdZoomLevelLabel" onclick="resetHdZoom()" title="Reset Zoom">100%</button>
                            <button type="button" class="btn btn-outline-light py-1 px-2" onclick="adjustHdZoom(0.25)" title="Perbesar Zoom"><i class="bi bi-zoom-in"></i></button>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body p-0 position-relative" style="background: #070d1e; min-height: 480px; max-height: 75vh; overflow: hidden; display: flex; align-items: center; justify-content: center; cursor: zoom-in;" id="hdImageStage" onclick="toggleHdMagnify(event)">
                    <img id="hdModalImage" 
                         src="" 
                         alt="Foto Part" 
                         style="max-width: 90%; max-height: 70vh; object-fit: contain; transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1); filter: drop-shadow(0 15px 35px rgba(0,0,0,0.6)); image-rendering: -webkit-optimize-contrast; user-select: none;">
                    
                    <div class="position-absolute bottom-0 start-0 m-3 d-none d-sm-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background: rgba(0,0,0,0.65); backdrop-filter: blur(8px); font-size: 11.5px; color: #94a3b8; pointer-events: none;">
                        <i class="bi bi-info-circle text-info"></i> Klik foto atau gunakan tombol zoom untuk memeriksa nomor part & detail fisik.
                    </div>
                </div>
                <div class="modal-footer border-0 py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: rgba(255, 255, 255, 0.04); border-top: 1px solid rgba(255, 255, 255, 0.08) !important;">
                    <div class="d-flex align-items-center gap-3">
                        <div>
                            <div class="text-secondary small" style="font-size: 11px;">Harga Resmi:</div>
                            <div class="text-white fw-bold font-monospace fs-5" id="hdModalPrice">Rp 0</div>
                        </div>
                        <div class="vr bg-secondary opacity-50 d-none d-sm-block" style="height: 30px;"></div>
                        <div class="d-none d-sm-block">
                            <div class="text-secondary small" style="font-size: 11px;">Toko Penjual:</div>
                            <div class="text-white fw-semibold small" id="hdModalStore">Toko Mitra 2TAK-ORI</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-light rounded-pill px-3 py-2 fw-bold" onclick="triggerQuickViewFromHd()">
                            <i class="bi bi-lightning-fill text-warning me-1"></i> Beli Cepat
                        </button>
                        <form id="hdModalCartForm" method="POST" action="" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold">
                                <i class="bi bi-cart-plus-fill me-1"></i> + Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK BUY MODAL -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-content-custom" style="border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.15);">
                <!-- HEADER TOKO 2TAK-ORI -->
                <div class="modal-header py-3 px-4" style="background: #ffffff; border-bottom: 1px solid #f1f5f9;">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: #e0f2fe; color: #0284c7; font-size: 15px;">
                            <i class="bi bi-shop"></i>
                        </div>
                        <div>
                            <span class="fw-bold text-dark small" id="modalStoreName">Toko Mitra 2TAK-ORI</span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill ms-1" style="font-size: 9.5px;">Toko Terverifikasi</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4" style="background: #fafafa;">
                    <div class="row g-3">
                        <!-- LEFT: PRODUCT SUMMARY & QUANTITY STEPPER -->
                        <div class="col-12 col-md-5">
                            <div class="bg-white p-3 rounded-3 border">
                                <div class="position-relative overflow-hidden rounded-3 text-center mb-3 p-3 bg-light border" style="height: 230px;">
                                    <img id="modalImg" src="" alt="Detail Produk" style="width: 100%; height: 100%; object-fit: contain; position: relative; z-index: 2; image-rendering: -webkit-optimize-contrast;">
                                    <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 m-2 px-2 py-1 shadow-sm" style="font-size: 11px; z-index: 3; opacity: 0.9; border-radius: 6px;" onclick="openHdPhotoModal(window.currentModalProduct ? window.currentModalProduct.id : null)" title="Perbesar & Inspeksi Foto">
                                        <i class="bi bi-arrows-fullscreen me-1"></i> Perbesar Foto
                                    </button>
                                </div>
                                
                                <div class="mt-3">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge bg-light text-secondary border font-monospace" id="modalOemBadge" style="font-size: 10px;">OEM</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" id="modalStockStatus" style="font-size: 10px;">
                                            <i class="bi bi-check-circle-fill me-1"></i> Stok Siap
                                        </span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1" id="modalTitle" style="font-size: 15px;">Nama Part</h5>
                                    <p class="text-muted small mb-2" id="modalDesc" style="font-size: 12px; line-height: 1.35; max-height: 52px; overflow-y: auto;">Deskripsi suku cadang orisinal.</p>
                                    <div class="text-primary fw-bold font-monospace fs-4 mb-2" id="modalPrice">Rp 0</div>
                                </div>

                                <!-- DETAIL KODE OEM PART -->
                                <div class="p-2 px-3 rounded-2 bg-light border d-flex align-items-center justify-content-between mb-2">
                                    <span class="small text-muted" style="font-size: 11px;"><i class="bi bi-upc-scan me-1"></i> Nomor Part (OEM):</span>
                                    <span class="fw-bold font-monospace text-dark small" id="modalOemText">-</span>
                                </div>

                                <!-- DETAIL TAHUN / KODE PRODUKSI VERIFIKASI -->
                                <div class="p-2 px-3 rounded-2 bg-light border d-flex align-items-center justify-content-between mb-2" id="modalRowTahun">
                                    <span class="small text-muted" style="font-size: 11px;"><i class="bi bi-calendar2-check me-1"></i> Tahun & Kode Produksi:</span>
                                    <span class="fw-bold font-monospace text-primary small" id="modalTahunText">-</span>
                                </div>

                                <!-- STEPPER KUANTITAS TIKTOK SHOP -->
                                <div class="p-2 px-3 rounded-2 bg-light border d-flex align-items-center justify-content-between mb-2">
                                    <span class="small fw-bold text-dark">Kuantitas:</span>
                                    <div class="d-flex align-items-center gap-1">
                                        <button type="button" class="btn btn-sm btn-light border fw-bold px-2 py-0" style="height: 28px;" onclick="changeModalQty(-1)">-</button>
                                        <input type="number" id="modalQtyInput" value="1" min="1" class="form-control form-control-sm text-center fw-bold font-monospace p-0" style="width: 44px; height: 28px;" readonly>
                                        <button type="button" class="btn btn-sm btn-light border fw-bold px-2 py-0" style="height: 28px;" onclick="changeModalQty(1)">+</button>
                                    </div>
                                </div>

                                <div class="text-muted" style="font-size: 11px;">
                                    <i class="bi bi-shield-check text-success me-1"></i> Jaminan suku cadang orisinal & pengiriman terjamin.
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT: METODE PEMBAYARAN & ALAMAT PENGIRIMAN -->
                        <div class="col-12 col-md-7">
                            <div class="bg-white p-3 rounded-3 border mb-3">
                                <label class="small fw-bold text-dark mb-2 d-flex align-items-center justify-content-between">
                                    <span>Pilih Metode Pembayaran:</span>
                                    <span class="badge bg-light text-secondary border" style="font-size: 9.5px;">Transfer &amp; COD</span>
                                </label>

                                <!-- OPSI 1: COD DENGAN DP 40% -->
                                <div class="p-2 px-3 rounded-3 border mb-2 cursor-pointer tiktok-modal-pay-item active" id="modalPayCodDp" onclick="selectModalPayment('cod_dp')">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-shield-check text-primary fs-5"></i>
                                            <div>
                                                <div class="fw-bold text-dark small">COD (Bayar di Tempat dengan DP 40%)</div>
                                                <div class="text-muted" style="font-size: 11px;">DP 40% transfer bank, sisa 60% ke kurir.</div>
                                            </div>
                                        </div>
                                        <div class="modal-radio-dot-outer">
                                            <div class="modal-radio-dot-inner"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- OPSI 2: TRANSFER BANK LUNAS -->
                                <div class="p-2 px-3 rounded-3 border mb-2 cursor-pointer tiktok-modal-pay-item" id="modalPayTransfer" onclick="selectModalPayment('transfer')">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-bank text-primary fs-5"></i>
                                            <div>
                                                <div class="fw-bold text-dark small">Transfer Bank (Bayar Terlebih Dahulu)</div>
                                                <div class="text-muted" style="font-size: 11px;">Transfer lunas 100% via BCA/Mandiri/BRI.</div>
                                            </div>
                                        </div>
                                        <div class="modal-radio-dot-outer">
                                            <div class="modal-radio-dot-inner"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- OPSI 3: COD TUNAI DI TEMPAT -->
                                <div class="p-2 px-3 rounded-3 border mb-2 cursor-pointer tiktok-modal-pay-item" id="modalPayCodMurni" onclick="selectModalPayment('cod')">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-wallet2 text-secondary fs-5"></i>
                                            <div>
                                                <div class="fw-bold text-dark small">COD Tunai di Tempat (Tanpa DP)</div>
                                                <div class="text-muted" style="font-size: 11px;">Bayar tunai penuh 100% langsung saat kurir tiba.</div>
                                            </div>
                                        </div>
                                        <div class="modal-radio-dot-outer">
                                            <div class="modal-radio-dot-inner"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PILIHAN BANK REKENING DI MODAL -->
                                <div id="modalBankSection" class="p-2 rounded-2 bg-light border mt-2">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="small fw-bold text-dark" style="font-size: 11px;">Pilih Bank Rekening:</span>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary btn-sm py-0 active" id="modalChipBCA" onclick="selectModalBank('BCA')">BCA</button>
                                            <button type="button" class="btn btn-outline-primary btn-sm py-0" id="modalChipMANDIRI" onclick="selectModalBank('MANDIRI')">MANDIRI</button>
                                            <button type="button" class="btn btn-outline-primary btn-sm py-0" id="modalChipBRI" onclick="selectModalBank('BRI')">BRI</button>
                                        </div>
                                    </div>
                                    <div class="bg-white p-2 rounded border d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="text-muted" style="font-size: 10px;" id="modalBankNameLabel">Bank Central Asia (BCA)</div>
                                            <div class="fw-bold font-monospace text-dark small" id="modalBankNumLabel">8820-1928-334</div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-light border py-0 px-2 small" onclick="copyModalRekening()" style="font-size: 10.5px;">
                                            <i class="bi bi-copy me-1"></i> <span id="modalCopyBtnText">Salin</span>
                                        </button>
                                    </div>
                                    <div class="mt-2 pt-2 border-top">
                                        <label class="small fw-semibold text-dark d-flex justify-content-between mb-1" style="font-size: 11px;" for="modalBuktiFileInput">
                                            <span><i class="bi bi-receipt me-1 text-primary"></i> Foto Bukti Transfer DP / Bayar (Opsional)</span>
                                            <span class="text-muted">Maks 5 MB</span>
                                        </label>
                                        <input type="file" name="bukti_transfer" id="modalBuktiFileInput" form="modalBuyForm"
                                            class="form-control form-control-sm"
                                            accept="image/jpeg,image/png,image/webp"
                                            onchange="previewModalBukti(this)">
                                        <input type="text" name="catatan_pembayaran" id="modalCatatanBayarInput" form="modalBuyForm"
                                            class="form-control form-control-sm mt-1"
                                            placeholder="Nama pengirim transfer (opsional)">
                                        <div id="modalBuktiPreviewWrap" class="mt-2 p-2 rounded border bg-white text-center d-none">
                                            <img id="modalBuktiPreviewImg" src="" alt="Preview Bukti" style="max-height: 120px; max-width: 100%; border-radius: 6px; object-fit: contain;">
                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                <span class="small text-success fw-semibold" style="font-size: 10.5px;">Bukti siap dikirim</span>
                                                <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none" style="font-size: 10.5px;" onclick="clearModalBukti()">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ALAMAT PENGIRIMAN TERPERINCI DI MODAL -->
                                @php
                                    $addr = $lastAddress ?? null;
                                @endphp
                                <div class="mt-3 pt-2 border-top">
                                    <label class="small fw-bold text-dark mb-2 d-flex align-items-center justify-content-between" style="font-size: 12px;">
                                        <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> Alamat Lengkap Pengiriman</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 9.5px;">Wajib Diisi</span>
                                    </label>
                                    <div id="modalBuyAlert" class="alert alert-danger py-2 px-3 small d-none mb-2" role="alert"></div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-12 col-sm-6">
                                            <input type="text" id="modalNamaPenerimaInput" class="form-control form-control-sm"
                                                value="{{ old('nama_penerima', $addr->nama_penerima ?? auth()->user()->name) }}"
                                                placeholder="Nama Penerima *" required>
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <input type="tel" id="modalNoHpInput" class="form-control form-control-sm"
                                                value="{{ old('no_hp', $addr->no_hp ?? '') }}"
                                                placeholder="No. HP / WhatsApp *" required>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <input type="text" id="modalProvinsiInput" class="form-control form-control-sm"
                                                value="{{ old('provinsi', $addr->provinsi ?? '') }}"
                                                placeholder="Provinsi *" required>
                                        </div>
                                        <div class="col-6">
                                            <input type="text" id="modalKotaInput" class="form-control form-control-sm"
                                                value="{{ old('kota', $addr->kota ?? '') }}"
                                                placeholder="Kota / Kabupaten *" required>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-5">
                                            <input type="text" id="modalKecamatanInput" class="form-control form-control-sm"
                                                value="{{ old('kecamatan', $addr->kecamatan ?? '') }}"
                                                placeholder="Kecamatan *" required>
                                        </div>
                                        <div class="col-4">
                                            <input type="text" id="modalKelurahanInput" class="form-control form-control-sm"
                                                value="{{ old('kelurahan', $addr->kelurahan ?? '') }}"
                                                placeholder="Kelurahan/Desa">
                                        </div>
                                        <div class="col-3">
                                            <input type="text" id="modalKodePosInput" class="form-control form-control-sm"
                                                value="{{ old('kode_pos', $addr->kode_pos ?? '') }}"
                                                placeholder="Kode Pos">
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <textarea id="modalAlamatLengkapInput" rows="2" class="form-control form-control-sm"
                                            placeholder="Jalan, No. Rumah, RT/RW, Blok/Gang * (Contoh: Jl. Merdeka No. 10, RT 02/RW 04)" required>{{ old('alamat_lengkap', $addr->alamat_lengkap ?? '') }}</textarea>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-12 col-sm-6">
                                            <input type="text" id="modalPatokanInput" class="form-control form-control-sm"
                                                value="{{ old('patokan', $addr->patokan ?? '') }}"
                                                placeholder="Patokan (misal: Depan Masjid)">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <input type="text" id="modalCatatanInput" class="form-control form-control-sm"
                                                value="{{ old('catatan', '') }}"
                                                placeholder="Catatan kurir (opsional)">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- RINGKASAN TAGIHAN REAL-TIME -->
                            <div class="p-3 bg-white rounded-3 border">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Total Belanja (<span id="modalQtyDisplay">1</span> part):</span>
                                    <span class="text-dark fw-bold font-monospace" id="modalTotalRawDisplay">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between small mb-1" id="modalRowDp">
                                    <span class="text-primary fw-bold">Transfer DP 40% (Sekarang):</span>
                                    <span class="badge bg-primary text-white font-monospace fs-6" id="modalDpDisplay">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between small text-muted border-top pt-1" id="modalRowSisa">
                                    <span>Sisa Bayar Tunai ke Kurir:</span>
                                    <span class="text-dark fw-bold font-monospace" id="modalSisaDisplay">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FOOTER MODAL -->
                <div class="modal-footer p-3 bg-white border-top d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted" style="font-size: 11px;">Total Tagihan:</div>
                        <div class="text-primary fw-bold fs-5 font-monospace" id="modalFooterTotal">Rp 0</div>
                    </div>
                    <div class="d-flex gap-2">
                        <form id="modalCartForm" method="POST" action="" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary fw-bold px-3 py-2" style="border-radius: 8px;">
                                <i class="bi bi-cart-plus me-1"></i> + Keranjang
                            </button>
                        </form>
                        <form id="modalBuyForm" method="POST" action="" enctype="multipart/form-data" class="m-0" onsubmit="return syncModalBuyForm()">
                            @csrf
                            <input type="hidden" name="metode_pembayaran" id="modalMetodeInput" value="cod_dp">
                            <input type="hidden" name="bank_tujuan" id="modalBankInput" value="BCA">
                            <input type="hidden" name="nama_penerima" id="modalFormNamaPenerima" value="">
                            <input type="hidden" name="no_hp" id="modalFormNoHp" value="">
                            <input type="hidden" name="provinsi" id="modalFormProvinsi" value="">
                            <input type="hidden" name="kota" id="modalFormKota" value="">
                            <input type="hidden" name="kecamatan" id="modalFormKecamatan" value="">
                            <input type="hidden" name="kelurahan" id="modalFormKelurahan" value="">
                            <input type="hidden" name="kode_pos" id="modalFormKodePos" value="">
                            <input type="hidden" name="alamat_lengkap" id="modalFormAlamatLengkap" value="">
                            <input type="hidden" name="patokan" id="modalFormPatokan" value="">
                            <input type="hidden" name="catatan" id="modalFormCatatan" value="">
                            <input type="hidden" name="qty" id="modalFormQty" value="1">
                            <button type="submit" class="btn btn-primary fw-bold px-4 py-2" id="modalBuyBtn" style="background: #0284c7; border: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);">
                                <i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FLOATING CART BUTTON (ALWAYS ACCESSIBLE) -->
    <a href="{{ route('pembeli.cart') }}" class="floating-cart-pill" id="floatingCartBtn">
        <i class="bi bi-cart3 fs-5"></i>
        <span>Keranjang Belanja</span>
        <span class="badge bg-danger rounded-pill" id="float-cart-count">{{ $cartCount }}</span>
    </a>

    <!-- FOOTER -->
    <footer class="catalog-footer">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="brand-logo-icon" style="width: 32px; height: 32px; font-size: 16px;">
                            <i class="bi bi-gear-wide-connected"></i>
                        </div>
                        <span class="fw-bold text-dark">2TAK-ORI</span>
                        <span class="text-muted small">| Marketplace Suku Cadang Orisinal 2-Tak</span>
                    </div>
                    <p class="text-muted small mb-0">
                        Platform e-commerce suku cadang terkurasi untuk penggemar dan bengkel restorasi motor 2-tak di Indonesia.
                    </p>
                </div>
                <div class="col-12 col-md-6 text-md-end">
                    <div class="d-flex justify-content-md-end gap-3 small fw-semibold">
                        <a href="{{ route('pembeli.katalog') }}" class="text-decoration-none text-muted">Katalog</a>
                        <a href="{{ route('pembeli.cart') }}" class="text-decoration-none text-muted">Keranjang</a>
                        <a href="{{ route('pembeli.order') }}" class="text-decoration-none text-muted">Pesanan</a>
                        <a href="{{ url('/pembeli') }}" class="text-decoration-none text-muted">Dashboard</a>
                    </div>
                    <div class="text-muted small mt-2">
                        &copy; {{ date('Y') }} 2TAK-ORI. Hak Cipta Dilindungi.
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- INTERACTIVE CATALOG ENGINE (NO PAGE RELOAD FILTERING & COPY UTILITIES) -->
    <script>
        // DATA STRUCTURE FOR QUICK VIEW
        const catalogProducts = {
            @foreach($produks as $p)
                {{ $p->id }}: {
                    id: {{ $p->id }},
                    title: @json($p->nama_part),
                    oem: @json($p->kode_oem ?? '-'),
                    store: @json($p->toko->nama_toko ?? 'Toko Bengkel 2Tak'),
                    price: 'Rp {{ number_format($p->harga, 0, ',', '.') }}',
                    rawPrice: {{ (float)$p->harga }},
                    stock: {{ (int)$p->stok }},
                    tahun: @json($p->tahun_produksi ?: 'Terverifikasi Asli'),
                    kondisi: @json($p->kondisi_part ?: 'Original OEM'),
                    desc: @json($p->deskripsi ?? 'Suku cadang orisinal kualitas presisi untuk motor 2-tak.'),
                    image: '{{ $p->hd_url ?? '' }}',
                    cartRoute: '{{ route('pembeli.addCart', $p->id) }}',
                    buyRoute: '{{ route('pembeli.buyNow', $p->id) }}'
                },
            @endforeach
        };

        // DOM ELEMENTS
        const searchInput = document.getElementById('catalogSearchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');
        const productGrid = document.getElementById('productGrid');
        const productCards = Array.from(document.querySelectorAll('.product-card-wrapper'));
        const displayedCountEl = document.getElementById('displayedCount');
        const noResultsState = document.getElementById('noResultsState');
        const sortSelect = document.getElementById('sortSelect');
        const quickChips = document.querySelectorAll('.quick-chip-btn');
        const categoryTabs = document.querySelectorAll('.category-tab-btn');

        let activeFilterKeyword = '';
        let activeCategoryKeyword = 'all';
        let activePriceFilter = 'all';
        let onlyReadyStock = false;

        const CATEGORY_SYNONYMS = {
            blok: ['blok', 'block', 'silinder', 'head', 'boring', 'mesin', 'kruk'],
            knalpot: ['knalpot', 'silencer', 'chamber', 'boban', 'kolong', 'leher'],
            membran: ['membran', 'karbu', 'karburator', 'pwk', 'intake', 'reed'],
            piston: ['piston', 'seher', 'ring piston', 'pen piston'],
            pengapian: ['pengapian', 'cdi', 'koil', 'coil', 'spul', 'magnet', 'kiprok'],
            aksesoris: ['lampu', 'biled', 'shock', 'shok', 'sok', 'velg', 'kaliper', 'rem', 'spion', 'bodi'],
        };

        const CHIP_SYNONYMS = {
            karburator: ['karbu', 'karburator', 'membran', 'pwk', 'reed'],
        };

        function matchesAnyKeyword(haystack, keywords) {
            return keywords.some(kw => haystack.includes(kw));
        }

        // FILTER FUNCTION
        function applyFilters() {
            const query = (searchInput.value || '').trim().toLowerCase();
            let visibleCount = 0;

            productCards.forEach(card => {
                const name = card.dataset.name || '';
                const oem = card.dataset.oem || '';
                const toko = card.dataset.toko || '';
                const desc = card.dataset.desc || '';
                const price = parseFloat(card.dataset.price) || 0;
                const stock = parseInt(card.dataset.stock) || 0;
                const haystack = `${name} ${oem} ${toko} ${desc}`;

                const matchesQuery = !query || haystack.includes(query);

                const chipKeys = CHIP_SYNONYMS[activeFilterKeyword] || [activeFilterKeyword];
                const matchesChip = !activeFilterKeyword || activeFilterKeyword === 'all' || matchesAnyKeyword(haystack, chipKeys);

                const catKeys = CATEGORY_SYNONYMS[activeCategoryKeyword] || [activeCategoryKeyword];
                const matchesCategory = !activeCategoryKeyword || activeCategoryKeyword === 'all' || matchesAnyKeyword(`${name} ${desc}`, catKeys);

                let matchesPrice = true;
                if (activePriceFilter === 'under-100k') {
                    matchesPrice = price < 100000;
                } else if (activePriceFilter === '100k-500k') {
                    matchesPrice = price >= 100000 && price <= 500000;
                } else if (activePriceFilter === 'above-500k') {
                    matchesPrice = price > 500000;
                }

                const matchesStock = !onlyReadyStock || stock > 0;

                if (matchesQuery && matchesChip && matchesCategory && matchesPrice && matchesStock) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            displayedCountEl.innerText = visibleCount;

            if (visibleCount === 0 && productCards.length > 0) {
                noResultsState.classList.remove('d-none');
            } else {
                noResultsState.classList.add('d-none');
            }
        }

        // PRICE FILTER CONTROL
        function setPriceFilter(range, btn) {
            activePriceFilter = range;
            document.querySelectorAll('.price-filter-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            applyFilters();
        }

        // READY STOCK ONLY TOGGLE
        function toggleReadyStockFilter() {
            onlyReadyStock = !onlyReadyStock;
            const btn = document.getElementById('toggleReadyOnly');
            if (btn) {
                if (onlyReadyStock) {
                    btn.classList.remove('btn-outline-secondary');
                    btn.classList.add('btn-success', 'text-white');
                    btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Stok Ready Saja: ON';
                } else {
                    btn.classList.remove('btn-success', 'text-white');
                    btn.classList.add('btn-outline-secondary');
                    btn.innerHTML = '<i class="bi bi-check-circle me-1 text-success"></i> Hanya Stok Ready';
                }
            }
            applyFilters();
        }

        // SORTING FUNCTION
        function applySort() {
            const sortBy = sortSelect.value;
            const sortedCards = [...productCards];

            sortedCards.sort((a, b) => {
                const priceA = parseFloat(a.dataset.price) || 0;
                const priceB = parseFloat(b.dataset.price) || 0;
                const stockA = parseInt(a.dataset.stock) || 0;
                const stockB = parseInt(b.dataset.stock) || 0;
                const nameA = a.dataset.name || '';
                const nameB = b.dataset.name || '';
                const dateA = parseInt(a.dataset.created) || 0;
                const dateB = parseInt(b.dataset.created) || 0;

                switch(sortBy) {
                    case 'price-asc':
                        return priceA - priceB;
                    case 'price-desc':
                        return priceB - priceA;
                    case 'stock-desc':
                        return stockB - stockA;
                    case 'name-asc':
                        return nameA.localeCompare(nameB);
                    case 'default':
                    default:
                        return dateB - dateA;
                }
            });

            sortedCards.forEach(card => productGrid.appendChild(card));
        }

        // EVENT LISTENERS FOR SEARCH
        searchInput.addEventListener('input', () => {
            clearSearchBtn.style.display = searchInput.value ? 'block' : 'none';
            applyFilters();
        });

        clearSearchBtn.addEventListener('click', () => {
            searchInput.value = '';
            clearSearchBtn.style.display = 'none';
            applyFilters();
            searchInput.focus();
        });

        // SHORTCUT KEY (Press '/' to focus search)
        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && document.activeElement !== searchInput) {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });

        // QUICK CHIPS IN HERO
        quickChips.forEach(chip => {
            chip.addEventListener('click', () => {
                quickChips.forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
                activeFilterKeyword = chip.dataset.filter;
                applyFilters();
            });
        });

        // CATEGORY TABS
        categoryTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                categoryTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                activeCategoryKeyword = tab.dataset.category;
                applyFilters();
            });
        });

        // SORT CHANGE
        sortSelect.addEventListener('change', () => {
            applySort();
        });

        // RESET ALL FILTERS
        function resetAllFilters() {
            searchInput.value = '';
            clearSearchBtn.style.display = 'none';
            activeFilterKeyword = 'all';
            activeCategoryKeyword = 'all';
            activePriceFilter = 'all';
            onlyReadyStock = false;

            quickChips.forEach(c => c.classList.toggle('active', c.dataset.filter === 'all'));
            categoryTabs.forEach(t => t.classList.toggle('active', t.dataset.category === 'all'));
            document.querySelectorAll('.price-filter-btn').forEach(b => b.classList.toggle('active', b.dataset.price === 'all'));

            const readyBtn = document.getElementById('toggleReadyOnly');
            if (readyBtn) {
                readyBtn.classList.remove('btn-success', 'text-white');
                readyBtn.classList.add('btn-outline-secondary');
                readyBtn.innerHTML = '<i class="bi bi-check-circle me-1 text-success"></i> Hanya Stok Ready';
            }

            sortSelect.value = 'default';

            applySort();
            applyFilters();
        }

        // COPY OEM CODE FUNCTION WITH TOAST
        function copyOem(code) {
            if (!code || code === '-') return;
            navigator.clipboard.writeText(code).then(() => {
                showEphemeralToast(`Kode OEM '${code}' berhasil disalin ke clipboard!`);
            }).catch(() => {
                // Fallback
                const ta = document.createElement('textarea');
                ta.value = code;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                showEphemeralToast(`Kode OEM '${code}' disalin!`);
            });
        }

        // QUICK VIEW MODAL TRIGGER (TIKTOK SHOP BOTTOM SHEET / QUICK BUY)
        function triggerQuickView(productId) {
            try {
                const p = catalogProducts[productId];
                if (!p) {
                    console.warn('Produk tidak ditemukan di catalogProducts:', productId);
                    return;
                }

                window.currentModalProduct = p;

                const setElText = (id, text) => {
                    const el = document.getElementById(id);
                    if (el) el.innerText = text;
                };

                setElText('modalTitle', p.title || 'Suku Cadang 2-Tak');
                setElText('modalOemBadge', 'OEM #' + (p.oem || '-'));
                setElText('modalOemText', p.oem || '-');
                setElText('modalTahunText', (p.tahun && p.tahun !== '-') ? p.tahun : 'Terverifikasi Asli');
                setElText('modalStoreName', p.store || 'Toko Mitra 2TAK-ORI');
                setElText('modalPrice', p.price || 'Rp 0');
                setElText('modalDesc', p.desc || 'Suku cadang orisinal motor 2-tak teruji presisi.');
                
                const modalImg = document.getElementById('modalImg');
                const modalImgAmbient = document.getElementById('modalImgAmbient');
                if (modalImg) {
                    if (p.image) {
                        modalImg.src = p.image;
                        modalImg.style.display = 'block';
                        if (modalImgAmbient) {
                            modalImgAmbient.style.backgroundImage = `url('${p.image}')`;
                        }
                    } else {
                        modalImg.src = 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22400%22%20height%3D%22300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20400%20300%22%20preserveAspectRatio%3D%22none%22%3E%3Cdefs%3E%3Cstyle%20type%3D%22text%2Fcss%22%3E%23holder_1%20text%20%7B%20fill%3A%2394a3b8%3Bfont-weight%3Abold%3Bfont-family%3AArial%2C%20sans-serif%3Bfont-size%3A18pt%20%7D%20%3C%2Fstyle%3E%3C%2Fdefs%3E%3Cg%20id%3D%22holder_1%22%3E%3Crect%20width%3D%22400%22%20height%3D%22300%22%20fill%3D%22%23f1f5f9%22%3E%3C%2Frect%3E%3Cg%3E%3Ctext%20x%3D%2285%22%20y%3D%22155%22%3E2TAK-ORI%20GENUINE%20PART%3C%2Ftext%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E';
                        if (modalImgAmbient) {
                            modalImgAmbient.style.backgroundImage = 'none';
                        }
                    }
                }

                const stockEl = document.getElementById('modalStockStatus');
                const cartBtn = document.querySelector('#modalCartForm button');
                const buyBtn = document.getElementById('modalBuyBtn');

                if (p.stock > 0) {
                    if (stockEl) stockEl.innerHTML = `<i class="bi bi-check-circle-fill text-success me-1"></i> Stok Siap (${p.stock} pcs)`;
                    if (cartBtn) cartBtn.disabled = false;
                    if (buyBtn) buyBtn.disabled = false;
                } else {
                    if (stockEl) stockEl.innerHTML = `<i class="bi bi-x-circle-fill text-danger me-1"></i> Stok Habis`;
                    if (cartBtn) cartBtn.disabled = true;
                    if (buyBtn) buyBtn.disabled = true;
                }

                const modalCartForm = document.getElementById('modalCartForm');
                if (modalCartForm && p.cartRoute) modalCartForm.action = p.cartRoute;

                const modalBuyForm = document.getElementById('modalBuyForm');
                if (modalBuyForm && p.buyRoute) modalBuyForm.action = p.buyRoute;

                modalQty = 1;
                const qtyInput = document.getElementById('modalQtyInput');
                if (qtyInput) qtyInput.value = 1;

                modalSelectedBank = 'BCA';
                selectModalBank('BCA');

                recalculateModalSummary();
                selectModalPayment('cod_dp');
                if (typeof clearModalBukti === 'function') clearModalBukti();
                const catatanBayarEl = document.getElementById('modalCatatanBayarInput');
                if (catatanBayarEl) catatanBayarEl.value = '';

                const modalEl = document.getElementById('quickViewModal');
                if (modalEl && window.bootstrap) {
                    const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modalInstance.show();
                }
            } catch (err) {
                console.error('triggerQuickView error:', err);
            }
        }

        // HD VIEWER & ZOOM ENGINE
        let currentHdZoom = 1;
        let currentHdProductId = null;

        function openHdPhotoModal(productId) {
            try {
                if (!productId && window.currentModalProduct) {
                    productId = window.currentModalProduct.id;
                }
                const p = catalogProducts[productId];
                if (!p) {
                    console.warn('Produk tidak ditemukan untuk HD modal:', productId);
                    return;
                }
                currentHdProductId = productId;
                currentHdZoom = 1;

                const hdModalTitle = document.getElementById('hdModalTitle');
                const hdModalOem = document.getElementById('hdModalOem');
                const hdModalPrice = document.getElementById('hdModalPrice');
                const hdModalStore = document.getElementById('hdModalStore');
                const hdModalImage = document.getElementById('hdModalImage');
                const hdModalCartForm = document.getElementById('hdModalCartForm');
                const hdZoomLabel = document.getElementById('hdZoomLevelLabel');

                if (hdModalTitle) hdModalTitle.innerText = p.title || 'Suku Cadang 2-Tak';
                if (hdModalOem) hdModalOem.innerText = 'OEM #' + (p.oem || '-');
                if (hdModalPrice) hdModalPrice.innerText = p.price || 'Rp 0';
                if (hdModalStore) hdModalStore.innerText = p.store || 'Toko Mitra 2TAK-ORI';
                if (hdModalCartForm && p.cartRoute) hdModalCartForm.action = p.cartRoute;

                if (hdModalImage) {
                    hdModalImage.src = p.image || '';
                    hdModalImage.style.transform = 'scale(1)';
                }
                if (hdZoomLabel) hdZoomLabel.innerText = '100%';

                const modalEl = document.getElementById('hdPhotoModal');
                if (modalEl && window.bootstrap) {
                    const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modalInstance.show();
                }
            } catch(err) {
                console.error('openHdPhotoModal error:', err);
            }
        }

        function adjustHdZoom(delta) {
            currentHdZoom = Math.max(0.75, Math.min(3, currentHdZoom + delta));
            const img = document.getElementById('hdModalImage');
            const label = document.getElementById('hdZoomLevelLabel');
            if (img) img.style.transform = `scale(${currentHdZoom})`;
            if (label) label.innerText = Math.round(currentHdZoom * 100) + '%';
        }

        function resetHdZoom() {
            currentHdZoom = 1;
            const img = document.getElementById('hdModalImage');
            const label = document.getElementById('hdZoomLevelLabel');
            if (img) img.style.transform = 'scale(1)';
            if (label) label.innerText = '100%';
        }

        function toggleHdMagnify(event) {
            if (event.target.tagName.toLowerCase() === 'button') return;
            if (currentHdZoom === 1) {
                currentHdZoom = 2;
            } else {
                currentHdZoom = 1;
            }
            const img = document.getElementById('hdModalImage');
            const label = document.getElementById('hdZoomLevelLabel');
            if (img) img.style.transform = `scale(${currentHdZoom})`;
            if (label) label.innerText = Math.round(currentHdZoom * 100) + '%';
        }

        function triggerQuickViewFromHd() {
            const modalEl = document.getElementById('hdPhotoModal');
            if (modalEl && window.bootstrap) {
                const modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
            }
            if (currentHdProductId) {
                setTimeout(() => triggerQuickView(currentHdProductId), 300);
            }
        }

        // GRID DENSITY TOGGLE (4 COLUMNS VS 3 COLUMNS)
        function changeGridDensity(density) {
            const cards = document.querySelectorAll('.product-card-wrapper');
            const btn4 = document.getElementById('btnGrid4');
            const btn3 = document.getElementById('btnGrid3');

            if (density === 'grid-3') {
                cards.forEach(c => {
                    c.classList.remove('col-xl-3');
                    c.classList.add('col-xl-4');
                });
                if (btn3) btn3.classList.add('active');
                if (btn4) btn4.classList.remove('active');
            } else {
                cards.forEach(c => {
                    c.classList.remove('col-xl-4');
                    c.classList.add('col-xl-3');
                });
                if (btn4) btn4.classList.add('active');
                if (btn3) btn3.classList.remove('active');
            }
        }

        const MODAL_BANK_DATA = {
            'BCA': { name: 'Bank Central Asia (BCA)', num: '8820-1928-334', clean: '88201928334' },
            'MANDIRI': { name: 'Bank Mandiri', num: '137-00-9821-441', clean: '137009821441' },
            'BRI': { name: 'Bank Rakyat Indonesia (BRI)', num: '0206-01-002931-50-8', clean: '020601002931508' }
        };
        let modalSelectedBank = 'BCA';
        let modalSelectedMetode = 'cod_dp';
        let modalQty = 1;

        function changeModalQty(delta) {
            const p = window.currentModalProduct;
            if (!p) return;
            const maxStock = p.stock || 1;
            let newQty = modalQty + delta;
            if (newQty < 1) newQty = 1;
            if (newQty > maxStock) newQty = maxStock;
            modalQty = newQty;
            const input = document.getElementById('modalQtyInput');
            if (input) input.value = newQty;
            recalculateModalSummary();
        }

        function recalculateModalSummary() {
            const p = window.currentModalProduct;
            if (!p) return;

            const unitPrice = p.rawPrice || 0;
            const grandTotal = unitPrice * modalQty;
            const dpVal = Math.round(grandTotal * 0.40);
            const sisaVal = grandTotal - dpVal;

            const totalFormatted = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
            const dpFormatted = 'Rp ' + new Intl.NumberFormat('id-ID').format(dpVal);
            const sisaFormatted = 'Rp ' + new Intl.NumberFormat('id-ID').format(sisaVal);

            const modalQtyDisplay = document.getElementById('modalQtyDisplay');
            const modalTotalRawDisplay = document.getElementById('modalTotalRawDisplay');
            const modalDpDisplay = document.getElementById('modalDpDisplay');
            const modalSisaDisplay = document.getElementById('modalSisaDisplay');
            const modalFooterTotal = document.getElementById('modalFooterTotal');
            const buyBtn = document.getElementById('modalBuyBtn');

            if (modalQtyDisplay) modalQtyDisplay.innerText = modalQty;
            if (modalTotalRawDisplay) modalTotalRawDisplay.innerText = totalFormatted;
            if (modalDpDisplay) modalDpDisplay.innerText = dpFormatted;
            if (modalSisaDisplay) modalSisaDisplay.innerText = sisaFormatted;
            if (modalFooterTotal) modalFooterTotal.innerText = totalFormatted;

            if (buyBtn) {
                if (modalSelectedMetode === 'cod_dp') {
                    buyBtn.innerHTML = `<i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan (DP ${dpFormatted})`;
                } else if (modalSelectedMetode === 'transfer') {
                    buyBtn.innerHTML = `<i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan (Lunas)`;
                } else {
                    buyBtn.innerHTML = `<i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan (COD Tunai)`;
                }
            }
        }

        function selectModalPayment(metode) {
            modalSelectedMetode = metode;
            const inputMetode = document.getElementById('modalMetodeInput');
            if (inputMetode) inputMetode.value = metode;

            const itemCodDp = document.getElementById('modalPayCodDp');
            const itemTransfer = document.getElementById('modalPayTransfer');
            const itemCodMurni = document.getElementById('modalPayCodMurni');
            const bankSection = document.getElementById('modalBankSection');
            const rowDp = document.getElementById('modalRowDp');
            const rowSisa = document.getElementById('modalRowSisa');

            if (itemCodDp) itemCodDp.classList.remove('active');
            if (itemTransfer) itemTransfer.classList.remove('active');
            if (itemCodMurni) itemCodMurni.classList.remove('active');

            if (metode === 'cod_dp') {
                if (itemCodDp) itemCodDp.classList.add('active');
                if (bankSection) bankSection.style.display = 'block';
                if (rowDp) rowDp.style.display = 'flex';
                if (rowSisa) rowSisa.style.display = 'flex';
            } else if (metode === 'transfer') {
                if (itemTransfer) itemTransfer.classList.add('active');
                if (bankSection) bankSection.style.display = 'block';
                if (rowDp) rowDp.style.display = 'none';
                if (rowSisa) rowSisa.style.display = 'none';
            } else {
                if (itemCodMurni) itemCodMurni.classList.add('active');
                if (bankSection) bankSection.style.display = 'none';
                if (rowDp) rowDp.style.display = 'none';
                if (rowSisa) rowSisa.style.display = 'none';
            }

            recalculateModalSummary();
        }

        function selectModalBank(bank) {
            modalSelectedBank = bank;
            const bankInput = document.getElementById('modalBankInput');
            if (bankInput) bankInput.value = bank;

            ['BCA', 'MANDIRI', 'BRI'].forEach(b => {
                const btn = document.getElementById('modalChip' + b);
                if (btn) {
                    if (b === bank) btn.classList.add('active');
                    else btn.classList.remove('active');
                }
            });

            const data = MODAL_BANK_DATA[bank];
            if (data) {
                const nameLabel = document.getElementById('modalBankNameLabel');
                const numLabel = document.getElementById('modalBankNumLabel');
                if (nameLabel) nameLabel.innerText = data.name;
                if (numLabel) numLabel.innerText = data.num;
            }
        }

        function previewModalBukti(input) {
            const file = input.files && input.files[0];
            const wrap = document.getElementById('modalBuktiPreviewWrap');
            const img = document.getElementById('modalBuktiPreviewImg');
            if (!file) {
                wrap.classList.add('d-none');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto bukti transfer maksimal 5 MB.');
                input.value = '';
                wrap.classList.add('d-none');
                return;
            }
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                wrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }

        function clearModalBukti() {
            const inp = document.getElementById('modalBuktiFileInput');
            const wrap = document.getElementById('modalBuktiPreviewWrap');
            if (inp) inp.value = '';
            if (wrap) wrap.classList.add('d-none');
        }

        function copyModalRekening() {
            const data = MODAL_BANK_DATA[modalSelectedBank];
            if (!data) return;
            navigator.clipboard.writeText(data.clean).then(() => {
                const btn = document.getElementById('modalCopyBtnText');
                if (btn) {
                    btn.innerText = 'Tersalin!';
                    setTimeout(() => btn.innerText = 'Salin', 2000);
                }
                showEphemeralToast(`No. Rekening ${modalSelectedBank} disalin: ${data.clean}`);
            }).catch(() => {
                showEphemeralToast(`No. Rekening ${modalSelectedBank}: ${data.clean}`);
            });
        }

        function showModalBuyAlert(msg, focusEl) {
            const alertEl = document.getElementById('modalBuyAlert');
            if (alertEl) {
                alertEl.textContent = msg;
                alertEl.classList.remove('d-none');
            }
            if (focusEl) {
                focusEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                focusEl.focus();
            }
        }

        function syncModalBuyForm() {
            try {
                const alertEl = document.getElementById('modalBuyAlert');
                if (alertEl) alertEl.classList.add('d-none');

                const mappings = [
                    { src: 'modalNamaPenerimaInput', dst: 'modalFormNamaPenerima', label: 'Nama Lengkap Penerima', required: true },
                    { src: 'modalNoHpInput', dst: 'modalFormNoHp', label: 'No. HP / WhatsApp', required: true },
                    { src: 'modalProvinsiInput', dst: 'modalFormProvinsi', label: 'Provinsi', required: true },
                    { src: 'modalKotaInput', dst: 'modalFormKota', label: 'Kota / Kabupaten', required: true },
                    { src: 'modalKecamatanInput', dst: 'modalFormKecamatan', label: 'Kecamatan', required: true },
                    { src: 'modalKelurahanInput', dst: 'modalFormKelurahan', label: 'Kelurahan / Desa', required: false },
                    { src: 'modalKodePosInput', dst: 'modalFormKodePos', label: 'Kode Pos', required: false },
                    { src: 'modalAlamatLengkapInput', dst: 'modalFormAlamatLengkap', label: 'Alamat Lengkap (Jalan, No. Rumah, RT/RW)', required: true },
                    { src: 'modalPatokanInput', dst: 'modalFormPatokan', label: 'Patokan Lokasi', required: false },
                    { src: 'modalCatatanInput', dst: 'modalFormCatatan', label: 'Catatan Kurir', required: false },
                ];

                for (const m of mappings) {
                    const srcEl = document.getElementById(m.src);
                    const dstEl = document.getElementById(m.dst);
                    const val = srcEl ? srcEl.value.trim() : '';
                    if (m.required && !val) {
                        showModalBuyAlert(`Mohon isi ${m.label} terlebih dahulu agar penjual mudah mengirim pesanan.`, srcEl);
                        return false;
                    }
                    if (dstEl) dstEl.value = val;
                }

                const hpInput = document.getElementById('modalNoHpInput');
                const hpVal = (document.getElementById('modalFormNoHp')?.value || '').replace(/\s+/g, '');
                if (hpVal.length < 8) {
                    showModalBuyAlert('No. HP / WhatsApp minimal 8 digit agar kurir bisa menghubungi Anda.', hpInput);
                    return false;
                }

                const alamatInput = document.getElementById('modalAlamatLengkapInput');
                const alamatVal = document.getElementById('modalFormAlamatLengkap')?.value || '';
                if (alamatVal.length < 8) {
                    showModalBuyAlert('Mohon isi alamat lengkap (jalan, nomor rumah, RT/RW) minimal 8 karakter.', alamatInput);
                    return false;
                }

                const formQty = document.getElementById('modalFormQty');
                if (formQty) {
                    formQty.value = modalQty || 1;
                }

                const formMetode = document.getElementById('modalMetodeInput');
                if (formMetode) {
                    formMetode.value = modalSelectedMetode || 'cod_dp';
                }

                const formBank = document.getElementById('modalBankInput');
                if (formBank) {
                    formBank.value = modalSelectedBank || 'BCA';
                }

                const buyBtn = document.getElementById('modalBuyBtn');
                if (buyBtn) {
                    buyBtn.disabled = true;
                    buyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses Pesanan...';
                }
                return true;
            } catch(e) {
                console.error('syncModalBuyForm error:', e);
                return false;
            }
        }

        // EPHEMERAL TOAST FOR COPY & ACTIONS
        function showEphemeralToast(message) {
            const container = document.querySelector('.custom-toast-container');
            const toast = document.createElement('div');
            toast.className = 'satisfying-toast';
            toast.style.borderLeftColor = 'var(--primary)';

            const iconWrap = document.createElement('div');
            iconWrap.className = 'bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center';
            iconWrap.style.width = '32px';
            iconWrap.style.height = '32px';
            iconWrap.innerHTML = '<i class="bi bi-info-circle fs-6"></i>';

            const bodyWrap = document.createElement('div');
            bodyWrap.className = 'flex-grow-1';
            const titleEl = document.createElement('div');
            titleEl.className = 'fw-bold text-dark small';
            titleEl.textContent = 'Informasi';
            const msgEl = document.createElement('div');
            msgEl.className = 'text-muted small';
            msgEl.textContent = String(message || '');
            bodyWrap.appendChild(titleEl);
            bodyWrap.appendChild(msgEl);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn-close ms-2';
            closeBtn.onclick = () => toast.remove();

            toast.appendChild(iconWrap);
            toast.appendChild(bodyWrap);
            toast.appendChild(closeBtn);
            container.appendChild(toast);
            setTimeout(() => {
                if (toast.parentElement) toast.remove();
            }, 3500);
        }

        // AUTO DISMISS FLASH TOAST
        setTimeout(() => {
            const toast = document.getElementById('sessionToast');
            if (toast) {
                toast.style.transition = 'opacity 0.4s ease';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }
        }, 4000);
    </script>
</body>
</html>