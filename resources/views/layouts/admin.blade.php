<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin {{ config('puskesmas.name', 'Puskesmas Madukara 1') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #047857;
            --primary-dark: #065f46;
            --primary-darker: #022c22;
            --accent-color: #fbbf24;
            --teal: #0f766e;
            --sky: #0284c7;
            --ink: #0f172a;
            --ink-soft: #334155;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg-light: #f1f5f9;
            --mint: #ecfdf5;
            --danger: #dc2626;
            --warning: #d97706;
            --success: #059669;
            --sidebar-w: 268px;
            --sidebar-mini-w: 78px;
            --radius: 16px;
            --radius-sm: 11px;
            --shadow-xs: 0 1px 3px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 4px 14px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 10px 28px rgba(4, 120, 87, 0.10);
            --ease: cubic-bezier(.22, 1, .36, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background-color: var(--bg-light); color: var(--ink-soft); min-height: 100vh; }
        a { text-decoration: none; }
        button { cursor: pointer; font-family: inherit; }

        /* =========================================================
           LAYOUT STRUCTURE
        ========================================================= */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* =========================================================
           SIDEBAR (FORMAL EMERALD & CUSTOM SCROLLBAR)
        ========================================================= */
        .sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(180deg, #065f46 0%, #044e3a 52%, #022c22 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            z-index: 200;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 6px 0 24px rgba(2, 44, 34, 0.14);
            transition: width 0.28s var(--ease), transform 0.28s var(--ease);
        }

        .sidebar-brand {
            padding: 16px 18px;
            min-height: 70px;
            background: rgba(2, 44, 34, 0.35);
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
            display: flex;
            align-items: center;
            gap: 12px;
            overflow: hidden;
        }

        .sidebar-brand img {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .sidebar-brand-text {
            flex: 1;
            min-width: 0;
            transition: opacity 0.2s ease;
        }

        .sidebar-brand-text .name {
            font-family: 'League Spartan', sans-serif;
            font-weight: 800;
            font-size: 14.5px;
            line-height: 1.15;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            color: #ffffff;
            white-space: nowrap;
        }

        .sidebar-brand-text .sub {
            font-size: 10.5px;
            color: #a7f3d0;
            font-weight: 500;
            margin-top: 2px;
            white-space: nowrap;
        }

        /* Navigasi Sidebar dengan Scrollbar Tipis & Tidak Melompat */
        .sidebar-nav {
            flex: 1;
            padding: 14px 10px;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.22) transparent;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.22);
            border-radius: 999px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        .nav-category {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            color: rgba(167, 243, 208, 0.55);
            padding: 12px 12px 6px;
            margin-top: 4px;
            white-space: nowrap;
        }

        .nav-category:first-child { margin-top: 0; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 13px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 13px;
            font-weight: 500;
            border-radius: var(--radius-sm);
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            border-left: 3px solid transparent;
            margin-bottom: 3px;
            white-space: nowrap;
            width: 100%;
            background: transparent;
            border-top: none;
            border-right: none;
            border-bottom: none;
            text-align: left;
        }

        .nav-item i:first-child {
            width: 20px;
            flex-shrink: 0;
            text-align: center;
            font-size: 14.5px;
            opacity: 0.9;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }

        .nav-item.active {
            background: linear-gradient(90deg, rgba(251, 191, 36, 0.18), rgba(255, 255, 255, 0.08));
            color: #fde68a;
            font-weight: 600;
            border-left-color: var(--accent-color);
        }

        .nav-item.active i:first-child {
            color: var(--accent-color);
            opacity: 1;
        }

        /* =========================================================
           DROPDOWN / ACCORDION SUB-MENU SIDEBAR
        ========================================================= */
        .nav-group {
            margin-bottom: 3px;
        }

        .nav-group-toggle {
            justify-content: space-between;
            margin-bottom: 0;
        }

        .nav-group-label {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .nav-chevron {
            font-size: 10.5px;
            opacity: 0.7;
            transition: transform 0.25s var(--ease);
            flex-shrink: 0;
        }

        .nav-group.open .nav-chevron {
            transform: rotate(180deg);
        }

        .nav-submenu {
            display: none;
            flex-direction: column;
            gap: 2px;
            padding: 4px 0 6px 14px;
            margin-left: 16px;
            border-left: 1px dashed rgba(167, 243, 208, 0.28);
        }

        .nav-group.open .nav-submenu {
            display: flex;
        }

        .nav-subitem {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            color: rgba(255, 255, 255, 0.74);
            font-size: 12.3px;
            font-weight: 500;
            border-radius: 9px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .nav-subitem i {
            width: 16px;
            flex-shrink: 0;
            text-align: center;
            font-size: 12px;
            opacity: 0.8;
        }

        .nav-subitem:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .nav-subitem.active {
            background: rgba(251, 191, 36, 0.16);
            color: #fde68a;
            font-weight: 600;
        }

        .nav-subitem.active i {
            color: var(--accent-color);
            opacity: 1;
        }

        .nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 12px 10px;
        }

        .sidebar-footer {
            padding: 12px 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.09);
            background: rgba(2, 44, 34, 0.4);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 10px 12px;
            background: rgba(239, 68, 68, 0.14);
            color: #fecaca;
            border: 1px solid rgba(248, 113, 113, 0.28);
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .logout-btn:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        /* =========================================================
           MODE SIDEBAR COMPACT (SAAT HAMBURGER DIKLIK DI DESKTOP)
        ========================================================= */
        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-mini-w);
        }
        body.sidebar-collapsed .main-content {
            margin-left: var(--sidebar-mini-w);
        }
        body.sidebar-collapsed .sidebar-brand-text,
        body.sidebar-collapsed .nav-category,
        body.sidebar-collapsed .nav-item span,
        body.sidebar-collapsed .nav-chevron,
        body.sidebar-collapsed .nav-submenu,
        body.sidebar-collapsed .logout-btn span {
            display: none !important;
        }
        body.sidebar-collapsed .sidebar-brand {
            justify-content: center;
            padding: 16px 10px;
        }
        body.sidebar-collapsed .nav-item {
            justify-content: center;
            padding: 11px;
            border-left-width: 0;
        }
        body.sidebar-collapsed .nav-group-label {
            justify-content: center;
        }
        body.sidebar-collapsed .nav-item.active {
            background: rgba(251, 191, 36, 0.22);
        }

        /* =========================================================
           MAIN CONTENT AREA & TOP HEADER
        ========================================================= */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
            transition: margin-left 0.28s var(--ease);
        }

        .top-header {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            padding: 12px 28px;
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 150;
            box-shadow: var(--shadow-xs);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .hamburger-btn {
            width: 38px;
            height: 38px;
            padding: 0;
            flex-shrink: 0;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: #ffffff;
            color: var(--primary-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        .hamburger-btn:hover {
            background: var(--mint);
            border-color: rgba(4, 120, 87, 0.35);
            color: var(--primary-color);
        }

        .header-title-wrap {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .page-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
            letter-spacing: -0.2px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11.5px;
            color: var(--muted);
        }

        .breadcrumb a { color: var(--primary-color); font-weight: 600; }
        .breadcrumb i { font-size: 8px; opacity: 0.7; }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .view-website-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            background: #ffffff;
            color: var(--primary-color);
            border: 1px solid rgba(4, 120, 87, 0.32);
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .view-website-btn:hover {
            background: var(--primary-color);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.24);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 14px 5px 6px;
            background: var(--mint);
            border: 1px solid #d1fae5;
            border-radius: 999px;
        }

        .admin-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
        }

        .admin-details { display: flex; flex-direction: column; line-height: 1.2; }
        .admin-name { font-size: 12.5px; font-weight: 700; color: var(--ink); }
        .admin-role { font-size: 10.5px; color: var(--primary-dark); font-weight: 500; }

        /* Content Body */
        .content-body {
            flex: 1;
            padding: 26px 28px;
        }

        /* =========================================================
           CARDS & COMPONENTS (FORMAL & CLEAN)
        ========================================================= */
        .card {
            background: #ffffff;
            border-radius: var(--radius);
            padding: 22px 24px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.25s var(--ease), transform 0.25s var(--ease);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--line);
        }

        .card-title {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--mint);
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            transition: all 0.2s var(--ease);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--teal));
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.24);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(4, 120, 87, 0.34);
        }

        .btn-secondary {
            background: #ffffff;
            color: var(--primary-color);
            border: 1px solid rgba(4, 120, 87, 0.3);
        }

        .btn-secondary:hover {
            background: var(--mint);
            border-color: var(--primary-color);
        }

        .btn-danger {
            background: #fef2f2;
            color: var(--danger);
            border: 1px solid #fecaca;
        }

        .btn-danger:hover {
            background: var(--danger);
            color: #ffffff;
        }

        .btn-sm { padding: 7px 13px; font-size: 12px; border-radius: 8px; }

        /* Form Elements */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 7px; }
        .form-input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            color: var(--ink);
            transition: all 0.2s ease;
            background: #ffffff;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.12);
        }
        textarea.form-input { resize: vertical; min-height: 115px; }
        .form-hint { font-size: 12px; color: var(--muted); margin-top: 6px; line-height: 1.5; }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* Table */
        .table-wrapper { overflow-x: auto; border-radius: var(--radius-sm); border: 1px solid var(--line); }
        .data-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        .data-table thead { background: #f8fafc; }
        .data-table th {
            padding: 13px 16px;
            text-align: left;
            font-weight: 700;
            color: var(--muted);
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--line);
        }
        .data-table td { padding: 13px 16px; border-bottom: 1px solid var(--line); color: var(--ink); }
        .data-table tbody tr:hover { background: #f0fdf4; }
        .data-table tbody tr:last-child td { border-bottom: none; }

        /* Action Links */
        .action-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 11px; border-radius: 8px; font-size: 12px; font-weight: 600; transition: all 0.2s ease; }
        .action-edit { color: var(--primary-color); background: var(--mint); }
        .action-edit:hover { background: var(--primary-color); color: #ffffff; }
        .action-delete { color: var(--danger); background: #fef2f2; }
        .action-delete:hover { background: var(--danger); color: #ffffff; }

        /* Thumbnails & Badges */
        .thumb { width: 60px; height: 60px; border-radius: 10px; object-fit: cover; border: 1px solid var(--line); }
        .thumb-lg { width: 120px; height: 80px; }
        .badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-primary { background: var(--mint); color: var(--primary-color); border: 1px solid #a7f3d0; }
        .badge-warning { background: #fef3c7; color: #b45309; }

        /* Empty State */
        .empty-state { text-align: center; padding: 44px 20px; color: var(--muted); }
        .empty-state i { font-size: 40px; margin-bottom: 12px; color: var(--primary-color); opacity: 0.45; }
        .empty-state p { font-size: 13.5px; }

        /* Pagination */
        .pagination-wrapper { margin-top: 22px; display: flex; justify-content: center; }
        .pagination { display: flex; gap: 5px; }
        .pagination a, .pagination span {
            display: flex; align-items: center; justify-content: center;
            min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px;
            font-size: 12.5px; font-weight: 600; color: var(--muted);
            background: #ffffff; border: 1px solid var(--line);
        }
        .pagination a:hover { background: var(--mint); color: var(--primary-color); border-color: var(--primary-color); }
        .pagination .active { background: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }

        /* Grid System */
        .grid { display: grid; gap: 20px; }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }

        /* File Upload Styling */
        .file-upload {
            display: block; width: 100%; padding: 18px 16px;
            border: 2px dashed #cbd5e1; border-radius: var(--radius-sm);
            text-align: center; cursor: pointer; transition: all 0.2s ease;
            background: #f8fafc;
        }
        .file-upload:hover { border-color: var(--primary-color); background: var(--mint); }
        .file-upload input[type="file"] { display: none; }
        .file-upload i { font-size: 24px; color: var(--primary-color); margin-bottom: 6px; }
        .file-upload p { font-size: 13px; color: var(--muted); }
        .file-upload .highlight { color: var(--primary-color); font-weight: 700; }

        /* Checkbox */
        .checkbox-wrapper { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .checkbox-wrapper input[type="checkbox"] { width: 17px; height: 17px; accent-color: var(--primary-color); }

        /* Backdrop Mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(2, 44, 34, 0.48);
            backdrop-filter: blur(2px);
            z-index: 190;
        }
        .sidebar-backdrop.show { display: block; }

        /* Footer */
        .admin-footer {
            background: #ffffff;
            padding: 14px 28px;
            border-top: 1px solid var(--line);
            text-align: center;
            font-size: 12px;
            color: var(--muted);
        }

        @media (max-width: 1200px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 992px) {
            .grid-3 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-w) !important;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .content-body { padding: 18px; }
            .top-header { padding: 10px 16px; }
            .admin-details, .view-website-btn span { display: none; }
            .admin-info { padding: 4px; }
        }
    </style>
</head>
<body>
@php
    // Cek status aktif untuk setiap grup dropdown
    $isBerandaActive = request()->routeIs(
        'admin.sliders.*',
        'admin.quick-buttons.*',
        'admin.sambutan.*',
        'admin.videos.*',
        'admin.settings.*'
    );

    $isProfilActive = request()->routeIs(
        'admin.profiles.*',
        'admin.organization-structures.*'
    );

    $isLayananActive = request()->routeIs(
        'admin.hours.*',
        'admin.service-types.*',
        'admin.service-charters.*',
        'admin.service-qualities.*'
    );

    $isPengaduanActive = request()->routeIs(
        'admin.complaint-wbs.*',
        'admin.complaint-flow.*',
        'admin.complaint-mechanism.*'
    );
@endphp

<div class="sidebar-backdrop" id="sidebar-backdrop"></div>

<div class="admin-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="https://www.freepnglogos.com/uploads/logo-puskesmas-png/logo-puskesmas-lambang-baru-puskesmas-puskesmas-makale-3.png" alt="Logo">
            <div class="sidebar-brand-text">
                <div class="name">Puskesmas<br>Madukara 1</div>
                <div class="sub">Panel Administrator</div>
            </div>
        </div>

        <nav class="sidebar-nav" id="sidebar-nav">
            <div class="nav-category">Menu Utama</div>

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               title="Dashboard"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge"></i>
                <span>Dashboard</span>
            </a>

            {{-- 1. BERANDA (Dropdown) --}}
            <div class="nav-group {{ $isBerandaActive ? 'open' : '' }}">
                <button type="button"
                        class="nav-item nav-group-toggle {{ $isBerandaActive ? 'active' : '' }}"
                        title="Beranda">
                    <div class="nav-group-label">
                        <i class="fa-solid fa-house-chimney"></i>
                        <span>Beranda</span>
                    </div>
                    <i class="fa-solid fa-chevron-down nav-chevron"></i>
                </button>
                <div class="nav-submenu">
                    <a href="{{ route('admin.sliders.index') }}"
                       class="nav-subitem {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-images"></i>
                        <span>Carousel</span>
                    </a>
                    <a href="{{ route('admin.quick-buttons.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.quick-buttons.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-bolt"></i>
                        <span>3 Tombol di Bawahnya</span>
                    </a>
                    <a href="{{ route('admin.sambutan.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.sambutan.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-doctor"></i>
                        <span>Sambutan</span>
                    </a>
                    <a href="{{ route('admin.videos.index') }}"
                       class="nav-subitem {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-video"></i>
                        <span>Video Edukasi</span>
                    </a>
                    <a href="{{ route('admin.settings.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-address-book"></i>
                        <span>Kontak, Sosmed &amp; Logo</span>
                    </a>
                </div>
            </div>

            {{-- 2. PROFIL (Dropdown) --}}
            <div class="nav-group {{ $isProfilActive ? 'open' : '' }}">
                <button type="button"
                        class="nav-item nav-group-toggle {{ $isProfilActive ? 'active' : '' }}"
                        title="Profil">
                    <div class="nav-group-label">
                        <i class="fa-solid fa-building"></i>
                        <span>Profil</span>
                    </div>
                    <i class="fa-solid fa-chevron-down nav-chevron"></i>
                </button>
                <div class="nav-submenu">
                    <a href="{{ route('admin.profiles.tentang.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.profiles.tentang.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-hospital"></i>
                        <span>Profil</span>
                    </a>
                    <a href="{{ route('admin.profiles.visi-misi.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.profiles.visi-misi.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-bullseye"></i>
                        <span>Visi, Misi &amp; Motto</span>
                    </a>
                    <a href="{{ route('admin.profiles.tata-nilai.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.profiles.tata-nilai.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gem"></i>
                        <span>Tata Nilai</span>
                    </a>
                    <a href="{{ route('admin.profiles.struktur.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.profiles.struktur.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-sitemap"></i>
                        <span>Struktur</span>
                    </a>
                </div>
            </div>

            {{-- 3. LAYANAN (Dropdown) --}}
            <div class="nav-group {{ $isLayananActive ? 'open' : '' }}">
                <button type="button"
                        class="nav-item nav-group-toggle {{ $isLayananActive ? 'active' : '' }}"
                        title="Layanan">
                    <div class="nav-group-label">
                        <i class="fa-solid fa-hand-holding-medical"></i>
                        <span>Layanan</span>
                    </div>
                    <i class="fa-solid fa-chevron-down nav-chevron"></i>
                </button>
                <div class="nav-submenu">
                    <a href="{{ route('admin.hours.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.hours.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clock"></i>
                        <span>Jam Pelayanan</span>
                    </a>
                    <a href="{{ route('admin.service-types.index') }}"
                       class="nav-subitem {{ request()->routeIs('admin.service-types.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-stethoscope"></i>
                        <span>Jenis Pelayanan</span>
                    </a>
                    <a href="{{ route('admin.service-charters.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.service-charters.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-scroll"></i>
                        <span>Maklumat</span>
                    </a>
                    <a href="{{ route('admin.service-qualities.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.service-qualities.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-award"></i>
                        <span>Mutu</span>
                    </a>
                </div>
            </div>

            {{-- 4. STANDAR LAYANAN --}}
            <a href="{{ route('admin.service-standards.index') }}"
               title="Standar Layanan"
               class="nav-item {{ request()->routeIs('admin.service-standards.*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i>
                <span>Standar Layanan</span>
            </a>

            {{-- 5. BERITA --}}
            <a href="{{ route('admin.news.index') }}"
               title="Berita"
               class="nav-item {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper"></i>
                <span>Berita</span>
            </a>

            {{-- 6. GALERI --}}
            <a href="{{ route('admin.gallery.index') }}"
               title="Galeri"
               class="nav-item {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                <i class="fa-solid fa-photo-film"></i>
                <span>Galeri</span>
            </a>

            {{-- 7. PENGADUAN (Dropdown) --}}
            <div class="nav-group {{ $isPengaduanActive ? 'open' : '' }}">
                <button type="button"
                        class="nav-item nav-group-toggle {{ $isPengaduanActive ? 'active' : '' }}"
                        title="Pengaduan">
                    <div class="nav-group-label">
                        <i class="fa-solid fa-headset"></i>
                        <span>Pengaduan</span>
                    </div>
                    <i class="fa-solid fa-chevron-down nav-chevron"></i>
                </button>
                <div class="nav-submenu">
                    <a href="{{ route('admin.complaint-wbs.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.complaint-wbs.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>WBS</span>
                    </a>
                    <a href="{{ route('admin.complaint-flow.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.complaint-flow.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-diagram-project"></i>
                        <span>Alur</span>
                    </a>
                    <a href="{{ route('admin.complaint-mechanism.edit') }}"
                       class="nav-subitem {{ request()->routeIs('admin.complaint-mechanism.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-check"></i>
                        <span>Mekanisme</span>
                    </a>
                </div>
            </div>

            <div class="nav-divider"></div>

            <div class="nav-category">Aksi Cepat</div>
            <a href="{{ route('home') }}" target="_blank" title="Lihat Website" class="nav-item">
                <i class="fa-solid fa-globe"></i>
                <span>Lihat Website</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn" title="Keluar">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <header class="top-header">
            <div class="header-left">
                <button type="button" class="hamburger-btn" id="sidebar-toggle" aria-label="Toggle Menu" title="Buka / Tutup Sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="header-title-wrap">
                    <h1 class="page-title">@yield('heading', 'Dashboard')</h1>
                    <div class="breadcrumb">
                        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a>
                        <i class="fa-solid fa-chevron-right"></i>
                        <span>@yield('breadcrumb', 'Dashboard')</span>
                    </div>
                </div>
            </div>

            <div class="header-right">
                <a href="{{ route('home') }}" target="_blank" class="view-website-btn">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>Lihat Website</span>
                </a>
                <div class="admin-info">
                    <div class="admin-avatar">A</div>
                    <div class="admin-details">
                        <span class="admin-name">Admin</span>
                        <span class="admin-role">Puskesmas Madukara 1</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="content-body">
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="margin-top: 4px; margin-left: 16px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="admin-footer">
            &copy; {{ date('Y') }} Panel Admin Puskesmas Madukara 1 Kabupaten Banjarnegara. All Rights Reserved.
        </footer>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('sidebar-toggle');
        const sidebar   = document.getElementById('sidebar');
        const backdrop  = document.getElementById('sidebar-backdrop');
        const navBox    = document.getElementById('sidebar-nav');

        // 1. Kembalikan posisi scroll sidebar agar tidak lompat ke paling atas saat pindah menu
        if (navBox) {
            const savedScroll = sessionStorage.getItem('adminSidebarScroll');
            if (savedScroll !== null) {
                navBox.scrollTop = parseInt(savedScroll, 10);
            }
            navBox.addEventListener('scroll', function () {
                sessionStorage.setItem('adminSidebarScroll', navBox.scrollTop);
            }, { passive: true });
        }

        // 2. Pulihkan status sidebar compact di desktop
        if (window.innerWidth > 768 && localStorage.getItem('adminSidebarCollapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }

        // 3. Klik tombol hamburger tanpa menggeser posisi layar
        toggleBtn?.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
                const isCollapsed = document.body.classList.contains('sidebar-collapsed');
                localStorage.setItem('adminSidebarCollapsed', isCollapsed ? '1' : '0');
            }
        });

        backdrop?.addEventListener('click', function () {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        });

        // 4. Accordion / Dropdown Menu Samping
        document.querySelectorAll('.nav-group-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                // Jika sidebar sedang mode mini (compact), buka dulu agar sub-menu terlihat
                if (window.innerWidth > 768 && document.body.classList.contains('sidebar-collapsed')) {
                    document.body.classList.remove('sidebar-collapsed');
                    localStorage.setItem('adminSidebarCollapsed', '0');
                }
                const group = btn.closest('.nav-group');
                group.classList.toggle('open');
            });
        });
    });
</script>
</body>
</html>