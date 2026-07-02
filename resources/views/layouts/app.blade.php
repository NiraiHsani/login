<!DOCTYPE html>
<html>

<head>
    <!-- Prevent caching -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BISSMILLAH</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Override Bootstrap Container -->
    <style>
        /* Hilangkan padding/margin Bootstrap dari container */
        .container {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
    </style>

    <style>
        /* ========================================
   SIDEBAR - Tosca/Blue Professional
   ======================================== */

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            padding: 0;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.3); border-radius: 3px; }

        .sidebar-brand {
            padding: 22px 20px;
            background: rgba(0, 0, 0, 0.15);
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-brand h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 2px;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,0.7);
            font-size: 11px;
            display: block;
            margin-top: 3px;
        }

        .menu-section {
            padding: 10px 0;
        }

        .menu-title {
            padding: 8px 20px;
            font-size: 10px;
            font-weight: 600;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin: 1px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: #fff;
            text-decoration: none;
            transition: all 0.25s ease;
            border-left: 3px solid transparent;
            font-size: 13px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            border-left-color: #fff;
        }

        .sidebar-menu .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 14px;
            opacity: 0.8;
        }

        .sidebar-menu a i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
            text-align: center;
        }


        /* Badge Notification */
        .badge-menu {
            margin-left: auto;
            background: rgba(255,255,255,0.2);
            color: #fff;
            padding: 1px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Dropdown Menu */
        .dropdown-menu-custom {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0, 0, 0, 0.2);
        }

        .dropdown-menu-custom.show {
            max-height: 500px;
        }

        .dropdown-menu-custom a {
            padding-left: 55px;
            font-size: 13px;
        }

        .dropdown-toggle::after {
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .dropdown-toggle.active::after {
            transform: rotate(180deg);
        }

        /* User Profile Bottom */
        .sidebar-user {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px 20px;
            background: rgba(0, 0, 0, 0.2);
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
        }

        .user-details {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: #fff;
            font-size: 14px;
            margin: 0;
        }

        .user-role {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            margin: 0;
        }

        .btn-logout {
            display: block;
            margin-top: 10px;
            padding: 8px;
            background: #0a3d6b;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: #072a4a;
            color: #fff;
        }

        /* TOP BAR - Sticky */
        .top-bar {
            position: sticky;
            top: 0;
            background: white;
            padding: 15px 30px;
            border-bottom: 2px solid #e2e8f0;
            z-index: 999;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .top-bar-title {
            font-size: 20px;
            font-weight: 700;
            color: #0ea5e9;
            margin: 0;
        }

        .top-bar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #64748b;
        }

        .top-bar-breadcrumb a {
            color: #0284c7;
            text-decoration: none;
        }

        .top-bar-breadcrumb a:hover {
            color: #0ea5e9;
        }

        /* MAIN CONTENT - Adjust for fixed sidebar */
        .main-content {
            margin-left: 260px;
            padding: 0;
            min-height: 100vh;
            background: #f1f5f9;
        }

        .content-wrapper {
            padding: 30px;
        }

        /* Filter Bar */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 16px;
            padding: 12px 16px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .filter-group {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-input {
            padding: 6px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s;
        }

        .filter-input:focus {
            border-color: #0ea5e9;
        }

        /* Responsive */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        .hamburger-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            padding: 4px 8px;
            color: #0ea5e9;
        }

        @media (max-width: 768px) {
            .hamburger-btn {
                display: inline-block;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .main {
                margin-left: 0;
            }
        }

        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f8;
        }

        .container {
            display: flex;
        }



        /* CONTENT */
        .content {
            flex: 1;
            padding: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .title {
            font-size: 18px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #dcdde1;
            border-radius: 6px;
            font-size: 14px;
        }

        table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #eee;
            padding: 8px;
            font-size: 14px;
        }

        th {
            background: #f1f2f6;
        }

        .btn {
            background: #2ed573;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #26c281;
        }

        .btn-add {
            background: #1e90ff;
            margin-top: 10px;
        }

        .row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .col {
            flex: 1;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            font-size: 14px;
        }

        .table-modern th,
        .table-modern td {
            padding: 10px;
            text-align: center;
        }

        .table-modern th {
            background: #f5f5f5;
            font-weight: 600;
        }

        .table-modern tr {
            border-bottom: 1px solid #eee;
        }

        .table-modern tr:hover {
            background: #fafafa;
        }

        /* AKSI */
        .aksi-btn {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .aksi-btn a,
        .aksi-btn button {
            border: none;
            background: #f0f0f0;
            padding: 6px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .aksi-btn a:hover,
        .aksi-btn button:hover {
            background: #ddd;
        }

        /* MODAL */
        #modal-detail {
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }

        /* MAIN LAYOUT */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: 260px;
        }

        /* HEADER */
        .header {
            background: #fff;
            padding: 15px 25px;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }

        /* CONTENT */
        .content {
            padding: 25px;
        }

        /* MODAL BACKGROUND */
        #modal-bg {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /* MODAL BOX */
        #modal-detail {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60%;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            z-index: 1000;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .table td input,
        .table td select {
            min-width: 90px;
        }

        .table td {
            vertical-align: middle;
        }

        .card {
            border-radius: 16px;
        }

        button {
            border-radius: 10px;
        }

        .card {
            border-radius: 16px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .btn {
            border-radius: 999px;
        }

        .badge {
            font-size: 0.8rem;
        }

        .card {
            border-radius: 18px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .btn {
            border-radius: 999px;
        }

        .badge {
            font-size: 12px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .card:hover {
            transform: translateY(-2px);
            transition: 0.2s;
        }

        /* ========================================
    SILOGIN SOFT ENHANCEMENTS - FINAL
   ======================================== */

        /*  Soft Rounded Corners (Kecuali Tabel Header) */
        .card,
        .btn,
        input,
        select,
        #modal-detail {
            border-radius: 14px !important;
        }

        /* Tabel container: rounded luar saja */
        .table-modern {
            border-radius: 12px !important;
            overflow: hidden;
        }

        /* Tabel header & cell: tetap clean & tegas */
        .table-modern th,
        .table-modern td {
            border-radius: 0 !important;
        }

        /* Optional: rounded kecil di pojok atas header */
        .table-modern thead th:first-child {
            border-top-left-radius: 8px;
        }

        .table-modern thead th:last-child {
            border-top-right-radius: 8px;
        }

        /* 🪄 Soft Shadow */
        .card {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        /* Table: Header Gradient + Smooth Hover */
        .table-modern th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .table-modern tbody tr {
            transition: all 0.15s ease;
        }

        .table-modern tbody tr:hover {
            background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%) !important;
            transform: translateX(2px);
        }

        /* 🔘 Tombol: Besar, Rounded, Smooth Click */
        .btn {
            padding: 12px 24px !important;
            font-weight: 500 !important;
            font-size: 1rem !important;
            border: none !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease !important;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669) !important;
        }

        .btn-outline-secondary {
            background: transparent !important;
            border: 2px solid #cbd5e1 !important;
            color: #475569 !important;
        }

        /*  Mobile: Tetap Nyaman di Layar Kecil */
        @media (max-width: 768px) {
            .btn {
                width: 100%;
                justify-content: center;
            }

            .row {
                flex-direction: column;
                gap: 12px;
            }

            .table-modern {
                font-size: 0.85rem;
            }

            .table-modern th,
            .table-modern td {
                padding: 8px 6px;
            }
        }

        /* 🌙 Dark Mode Auto (Untuk Malam Hari) */
        @media (prefers-color-scheme: dark) {
            body {
                background: #0f172a !important;
                color: #f1f5f9;
            }

            .card,
            #modal-detail {
                background: #1e293b !important;
                color: #f1f5f9;
            }

            input,
            select {
                background: #334155 !important;
                border-color: #475569 !important;
                color: #f1f5f9;
            }

            .table-modern {
                background: #1e293b !important;
            }

            .table-modern th {
                background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
            }

            .table-modern tbody tr:hover {
                background: #334155 !important;
            }
        }

        /* ✨ Micro-Animation: Subtle & Fast (Tidak Berat) */
        @keyframes softPulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.95;
            }
        }

        .btn:active {
            animation: softPulse 0.15s ease;
        }

        /* 🧭 Fokus Indikator: Aksesibilitas untuk Semua */
        input:focus,
        select:focus,
        button:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* Fix Modal Centered */
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
        }

        .modal.show .modal-dialog {
            transform: none;
        }

        .modal.modal-static .modal-dialog {
            transform: scale(1.02);
        }

        /* Ensure modal is on top */
        .modal {
            z-index: 1055 !important;
        }

        .modal-backdrop {
            z-index: 1050 !important;
        }

        /* ============================================
       CSS BARU: PAGINATION & TABLE STYLING
       ============================================ */

        /* Fix pagination button size */
        .pagination .page-item .page-link {
            padding: 0.375rem 0.75rem !important;
            font-size: 0.875rem !important;
        }

        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            padding: 0.375rem 0.75rem !important;
        }

        /* Pagination Styling */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            list-style: none;
            padding: 0;
            flex-wrap: wrap;
        }

        .pagination li {
            display: inline;
        }

        .pagination a,
        .pagination span {
            padding: 8px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            text-decoration: none;
            color: #2f3542;
            transition: all 0.3s ease;
            background: white;
            font-weight: 500;
        }

        .pagination a:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .pagination .active span {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            font-weight: 600;
        }

        .pagination .disabled span {
            color: #ccc;
            cursor: not-allowed;
            background: #f8f9fa;
        }

        /* Table Header Biru Gradasi */
        .table-modern thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 14px 10px;
            border: none;
            text-transform: uppercase;
            font-size: 13px;
        }

        /* Hover effect untuk row */
        .table-modern tbody tr:hover {
            background: linear-gradient(90deg, #f0f4ff 0%, #e8eeff 100%) !important;
            transition: all 0.2s ease;
        }

        /* Badge styling */
        .badge {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        /* Tombol Primary (Detail) */
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        /* Text utility */
        .fw-bold {
            font-weight: 600 !important;
        }

        .text-success {
            color: #10b981 !important;
        }

        /* Responsive table */
        @media (max-width: 768px) {
            .table-modern {
                font-size: 12px;
            }

            .table-modern th,
            .table-modern td {
                padding: 8px 5px;
            }

            .pagination {
                gap: 4px;
            }

            .pagination a,
            .pagination span {
                padding: 6px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <!-- Branding -->
            <div class="sidebar-brand">
                <h2 style="display: flex; align-items: center; gap: 10px;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 50px; width: auto;">
                    SILOGIN
                </h2>
                <small>Sistem Logistik MBG</small>
            </div>

            <!-- Menu Utama -->
            @php
                $role = session('role');
            @endphp

            {{-- ======================== --}}
            {{-- ROLE: PIMPINAN --}}
            {{-- ======================== --}}
            @if($role === 'pimpinan')
            <div class="menu-section">
                <div class="menu-title">Menu Utama</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rencana.approval-index') }}"
                            class="{{ request()->routeIs('rencana.approval*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9776;</span>
                            <span>Approval Rencana</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('penerimaan.index') }}"
                            class="{{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Penerimaan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('penggunaan.index') }}"
                            class="{{ request()->routeIs('penggunaan.index') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Penggunaan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan-jejak.index') }}"
                            class="{{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Laporan Jejak</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('users.index') }}"
                            class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Kelola User</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- ======================== --}}
            {{-- ROLE: AKUNTANSI --}}
            {{-- ======================== --}}
            @elseif($role === 'akuntansi')
            <div class="menu-section">
                <div class="menu-title">Perencanaan</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="dropdown-toggle {{ request()->routeIs('rencana.*') ? 'active' : '' }}"
                            onclick="toggleDropdown(this)">
                            <span class="menu-icon">&#9776;</span>
                            <span>Rencana</span>
                        </a>
                        <div class="dropdown-menu-custom {{ request()->routeIs('rencana.*') ? 'show' : '' }}">
                            <a href="{{ route('rencana.index') }}"
                                class="{{ request()->routeIs('rencana.index') ? 'active' : '' }}">
                                Data Rencana
                            </a>
                            <a href="{{ route('rencana.create') }}"
                                class="{{ request()->routeIs('rencana.create') ? 'active' : '' }}">
                                Buat Rencana
                            </a>
                        </div>
                    </li>
                    <li>
                        <a href="{{ route('penerimaan.index') }}"
                            class="{{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Penerimaan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('penggunaan.index') }}"
                            class="{{ request()->routeIs('penggunaan.index') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Penggunaan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('master-bahan.index') }}"
                            class="{{ request()->routeIs('master-bahan.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Master Bahan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('supplier.index') }}"
                            class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Supplier</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan-jejak.index') }}"
                            class="{{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Laporan Jejak</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- ======================== --}}
            {{-- ROLE: LOGISTIK --}}
            {{-- ======================== --}}
            @elseif($role === 'logistik')
            <div class="menu-section">
                <div class="menu-title">Menu Utama</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('penerimaan.pilih-rencana') }}"
                            class="{{ request()->routeIs('penerimaan.pilih-rencana') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Pilih Rencana</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="dropdown-toggle {{ request()->routeIs('penerimaan.*', 'penggunaan.*') ? 'active' : '' }}"
                            onclick="toggleDropdown(this)">
                            <span class="menu-icon">&#9776;</span>
                            <span>Logistik</span>
                        </a>
                        <div class="dropdown-menu-custom {{ request()->routeIs('penerimaan.*', 'penggunaan.*') ? 'show' : '' }}">
                            <a href="{{ route('penerimaan.index') }}"
                                class="{{ request()->routeIs('penerimaan.index') ? 'active' : '' }}">
                                Penerimaan
                            </a>
                            <a href="{{ route('penggunaan.index') }}"
                                class="{{ request()->routeIs('penggunaan.index') ? 'active' : '' }}">
                                Penggunaan
                            </a>
                            <a href="{{ route('penggunaan.create') }}"
                                class="{{ request()->routeIs('penggunaan.create') ? 'active' : '' }}">
                                Input Penggunaan
                            </a>
                        </div>
                    </li>
                    <li>
                        <a href="{{ route('laporan-jejak.index') }}"
                            class="{{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
                            <span class="menu-icon">&#9632;</span>
                            <span>Laporan Jejak</span>
                        </a>
                    </li>
                </ul>
            </div>
            @endif

            <!-- User Profile -->
            <div class="sidebar-user">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(session('nama') ?? 'U', 0, 1)) }}
                    </div>
                    <div class="user-details">
                        <p class="user-name">{{ session('nama') ?? 'User' }}</p>
                        <p class="user-role">{{ ucfirst(session('role') ?? 'Staff') }}</p>
                    </div>
                </div>

                <a href="{{ route('logout') }}" onclick="return confirm('Yakin ingin logout?')"
                    class="btn-logout">
                    Logout
                </a>
            </div>
        </div>

        <!-- SIDEBAR OVERLAY (mobile) -->
        <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

        <!-- MAIN -->
        <div class="main">

            <!-- TOP BAR -->
            <div class="top-bar">
                <div style="display:flex; align-items:center; gap:10px;">
                    <button class="hamburger-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">☰</button>
                    <div>
                        <h1 class="top-bar-title">@yield('page-title', 'Dashboard')</h1>
                        <div class="top-bar-breadcrumb">
                            <a href="#">Home</a>
                            <span>/</span>
                            <span>@yield('breadcrumb', 'Dashboard')</span>
                        </div>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:15px;">
                    <span class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</span>

                    <!-- ✅ USER INFO DI TOP BAR -->
                    <div
                        style="display:flex; align-items:center; gap:10px; padding:5px 15px; background:#f8f9fa; border-radius:999px;">
                        <div
                            style="width:35px; height:35px; border-radius:50%; background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:white; display:flex; align-items:center; justify-content:center; font-weight:700;">
                            {{ strtoupper(substr(session('nama') ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:13px; color:#1e3a5f;">{{ session('nama') }}</div>
                            <div style="font-size:11px; color:#64748b;">{{ ucfirst(session('role')) }}</div>
                        </div>
                    </div>

                    <!-- BELL NOTIFIKASI -->
                    <div class="dropdown" style="position: relative;">
                        <button class="btn"
                            style="position: relative; padding: 8px 12px; background: #f8f9fa; border: none; font-size: 20px;"
                            type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            🔔
                            <span id="notif-badge" class="badge bg-danger"
                                style="position: absolute; top: 0; right: 0; font-size: 10px; padding: 2px 6px; display: none; border-radius: 999px;">0</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown"
                            style="width: 380px; max-height: 450px; overflow-y: auto; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                            <li>
                                <h6 class="dropdown-header"
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 15px; margin: 0; border-radius: 12px 12px 0 0;">
                                    🔔 Notifikasi</h6>
                            </li>
                            <div id="notif-list" style="max-height: 350px; overflow-y: auto;">
                                <li><span class="dropdown-item text-muted text-center"
                                        style="padding: 20px;">Memuat...</span></li>
                            </div>
                            <li>
                                <hr class="dropdown-divider" style="margin: 0;">
                            </li>
                            <li><a class="dropdown-item text-center text-primary" href="#" id="mark-all-read"
                                    style="font-weight: 600; padding: 10px;">✓ Tandai semua dibaca</a></li>
                        </ul>
                    </div>

                    <!-- ✅ TOMBOL LOGOUT DI TOP BAR -->
                    <a href="{{ route('logout') }}" onclick="return confirm('Yakin ingin logout?')"
                        style="padding:8px 15px; background:#dc3545; color:white; text-decoration:none; border-radius:8px; font-size:13px; font-weight:600;">
                        🚪 Logout
                    </a>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="content">
                @yield('content')
            </div>

        </div>

    </div>

    <!-- CUSTOM MODAL untuk DETAIL (bukan Bootstrap) -->
    <div id="custom-modal-bg"></div>

    <!-- HAPUS 'muted' AGAR SUARA BISA KELUAR -->
    <audio id="notif-sound" preload="auto">
        <source src="{{ asset('sounds/notif.mp3') }}" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <!-- POPUP NOTIFIKASI CONTAINER - TAMBAHKAN DI SINI -->
    <div id="notifikasi-container" style="position: fixed; top: 80px; right: 20px; z-index: 9999; max-width: 400px;">
    </div>

    <div style="
    display:none;
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%, -50%);
    width:60%;
    background:#fff;
    padding:20px;
    border-radius:12px;
    z-index:1000;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
    </div>
    <!-- Bootstrap JS (WAJIB untuk modal) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ JAVASCRIPT SIDEBAR: Toggle Dropdown -->
    <script>
        // Toggle Dropdown Menu
        function toggleDropdown(element) {
            event.preventDefault();
            const dropdown = element.nextElementSibling;
            dropdown.classList.toggle('show');
            element.classList.toggle('active');
        }

        // Toggle Sidebar on Mobile
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
            document.querySelector('.sidebar-overlay').classList.toggle('show');
        }

        // Auto-close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            if (!event.target.closest('.sidebar-menu')) {
                document.querySelectorAll('.dropdown-menu-custom').forEach(menu => {
                    menu.classList.remove('show');
                });
                document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                    toggle.classList.remove('active');
                });
            }
        });
    </script>

    <script>
        // ============================================
        // 🔔 SISTEM NOTIFIKASI - VERSI FINAL (PAKE LOCALSTORAGE)
        // ============================================
        let lastNotifId = 0;
        let currentUser = null;
        let hasShownInitialPopups = false;
        let isChecking = false; // Prevent concurrent checks

        // ============================================
        // 🚀 INIT: Dipanggil saat page load
        // ============================================
        async function initNotifikasi() {
            // Ambil info user
            try {
                const userInfo = await fetch('/api/user/info').then(r => r.json());
                currentUser = userInfo;

                if (!currentUser.user_id) {
                    console.log('⚠️ User tidak terdeteksi, notifikasi nonaktif');
                    return;
                }

                // Ambil lastNotifId dari localStorage
                const storedLastId = localStorage.getItem('notif_lastId_' + currentUser.user_id);

                if (storedLastId) {
                    // User sudah pernah login di browser ini
                    lastNotifId = parseInt(storedLastId);
                    hasShownInitialPopups = true; // Tidak tampilkan popup lagi
                    console.log('✅ User sudah pernah login, lastNotifId:', lastNotifId);
                } else {
                    // User baru pertama kali login di browser ini
                    lastNotifId = 0;
                    hasShownInitialPopups = false; // Akan tampilkan popup untuk notifikasi yang ada
                    console.log('✅ User baru login, akan tampilkan semua notifikasi');
                }

                // Fetch notifikasi pertama kali
                checkNotifikasiBaru();

                // Update badge & list
                updateNotifBadge();
                updateNotifList();

            } catch (error) {
                console.error('❌ Error init notifikasi:', error);
            }
        }

        // ============================================
        // 🔍 CHECK NOTIFIKASI BARU
        // ============================================
        function checkNotifikasiBaru() {
            if (isChecking) return; // Prevent concurrent checks
            isChecking = true;

            fetch('/api/notifikasi/check/' + lastNotifId)
                .then(response => response.json())
                .then(data => {
                    isChecking = false;

                    if (data.notifikasi && data.notifikasi.length > 0) {
                        if (!hasShownInitialPopups) {
                            // ✅ PERTAMA KALI LOGIN: Tampilkan semua sebagai popup, bunyi 1x
                            console.log('🔔 Pertama kali login, tampilkan', data.notifikasi.length, 'notifikasi');

                            // Batasi max 3 popup sekaligus
                            const popupsToShow = data.notifikasi.slice(0, 3);
                            popupsToShow.forEach(notif => tampilkanNotifikasi(notif));

                            // Bunyi 1x saja
                            playNotificationSound();
                            hasShownInitialPopups = true;

                        } else {
                            // ✅ SUDAH PERNAH LOGIN: Hanya tampilkan yang benar-benar baru
                            console.log('🔔 Ada', data.notifikasi.length, 'notifikasi baru');

                            data.notifikasi.forEach(notif => tampilkanNotifikasi(notif));
                            playNotificationSound();
                        }

                        // ✅ Update lastNotifId ke ID tertinggi
                        const maxId = Math.max(...data.notifikasi.map(n => n.notifikasi_id));
                        lastNotifId = maxId;

                        // ✅ Simpan ke localStorage
                        if (currentUser) {
                            localStorage.setItem('notif_lastId_' + currentUser.user_id, maxId);
                        }

                        // Update badge & list
                        updateNotifBadge();
                        updateNotifList();
                    }
                })
                .catch(error => {
                    isChecking = false;
                    console.error('❌ Error check notifikasi:', error);
                });
        }

        // ============================================
        // 💬 TAMPILKAN POPUP NOTIFIKASI
        // ============================================
        function tampilkanNotifikasi(notif) {
            const container = document.getElementById('notifikasi-container');
            if (!container) return;

            const notifDiv = document.createElement('div');

            const colors = {
                'info': '#3498db',
                'success': '#2ecc71',
                'warning': '#f39c12',
                'error': '#e74c3c'
            };

            const icons = {
                'info': 'ℹ️',
                'success': '✅',
                'warning': '⚠️',
                'error': '❌'
            };

            notifDiv.className = 'notifikasi-popup';
            notifDiv.style.cssText = `
        background: white;
        border-left: 4px solid ${colors[notif.tipe] || '#3498db'};
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideIn 0.3s ease-out;
        cursor: pointer;
    `;

            notifDiv.innerHTML = `
        <div style="display: flex; align-items: start; gap: 10px;">
            <div style="font-size: 24px;">${icons[notif.tipe] || 'ℹ️'}</div>
            <div style="flex: 1;">
                <div style="font-weight: bold; margin-bottom: 5px; color: #1e3a5f;">${notif.judul}</div>
                <div style="font-size: 13px; color: #555;">${notif.pesan}</div>
                <div style="font-size: 11px; color: #999; margin-top: 5px;">${notif.created_at}</div>
            </div>
            <button onclick="markAsReadAndClose(${notif.notifikasi_id}, this)" 
                    style="background: none; border: none; cursor: pointer; font-size: 18px; color: #999; padding: 0 5px;">×</button>
        </div>
    `;

            container.appendChild(notifDiv);

            // Auto hide setelah 10 detik
            setTimeout(() => {
                if (notifDiv.parentElement) {
                    notifDiv.style.animation = 'slideOut 0.3s ease-out';
                    setTimeout(() => {
                        if (notifDiv.parentElement) {
                            notifDiv.remove();
                        }
                    }, 300);
                }
            }, 10000);
        }

        // ============================================
        // ✅ MARK AS READ & CLOSE POPUP
        // ============================================
        function markAsReadAndClose(notifId, button) {
            const popup = button.closest('.notifikasi-popup');

            // Close popup dulu
            if (popup) {
                popup.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    if (popup.parentElement) {
                        popup.remove();
                    }
                }, 300);
            }

            // Update database
            fetch('/api/notifikasi/mark-as-read/' + notifId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateNotifBadge();
                        updateNotifList();
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // ============================================
        // 🔔 UPDATE BADGE
        // ============================================
        function updateNotifBadge() {
            fetch('/api/notifikasi/count')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notif-badge');
                    if (badge) {
                        if (data.count > 0) {
                            badge.textContent = data.count > 99 ? '99+' : data.count;
                            badge.style.display = 'inline-block';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                });
        }

        // ============================================
        // 📝 UPDATE DROPDOWN LIST
        // ============================================
        function updateNotifList() {
            fetch('/api/notifikasi/list')
                .then(response => response.json())
                .then(data => {
                    const list = document.getElementById('notif-list');
                    if (!list) return;

                    if (data.notifikasi.length === 0) {
                        list.innerHTML = '<li><span class="dropdown-item text-muted text-center" style="padding: 20px;">Tidak ada notifikasi</span></li>';
                        return;
                    }

                    let html = '';
                    data.notifikasi.forEach(notif => {
                        const icons = {
                            'info': 'ℹ️',
                            'success': '✅',
                            'warning': '⚠️',
                            'error': '❌'
                        };

                        // ✅ Yang belum dibaca: bold + background biru muda
                        // ✅ Yang sudah dibaca: opacity 0.6
                        const isRead = notif.sudah_dibaca == 1;
                        const readStyle = isRead
                            ? 'opacity: 0.6; background: #f8f9fa;'
                            : 'font-weight: 600; background: #f0f9ff;';

                        html += `
                    <li>
                        <a class="dropdown-item" href="#" onclick="markAsRead(${notif.notifikasi_id}); return false;" 
                           style="white-space: normal; padding: 10px 15px; border-bottom: 1px solid #eee; ${readStyle}">
                            <div style="display: flex; gap: 8px;">
                                <span style="font-size: 20px;">${icons[notif.tipe] || 'ℹ️'}</span>
                                <div style="flex: 1;">
                                    <div style="font-size: 13px;">${notif.judul}</div>
                                    <div style="font-size: 12px; color: #666;">${notif.pesan.substring(0, 80)}${notif.pesan.length > 80 ? '...' : ''}</div>
                                    <div style="font-size: 11px; color: #999; margin-top: 3px;">${notif.created_at}</div>
                                </div>
                            </div>
                        </a>
                    </li>
                `;
                    });
                    list.innerHTML = html;
                });
        }

        // ============================================
        // ✅ MARK AS READ FROM DROPDOWN
        // ============================================
        function markAsRead(notifId) {
            fetch('/api/notifikasi/mark-as-read/' + notifId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateNotifList();
                        updateNotifBadge();
                    }
                });
        }

        // ============================================
        // ✅ MARK ALL AS READ
        // ============================================
        document.getElementById('mark-all-read')?.addEventListener('click', function (e) {
            e.preventDefault();

            fetch('/api/notifikasi/mark-all-as-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateNotifList();
                        updateNotifBadge();

                        // ✅ Update localStorage ke ID tertinggi
                        if (currentUser && lastNotifId > 0) {
                            localStorage.setItem('notif_lastId_' + currentUser.user_id, lastNotifId);
                        }
                    }
                });
        });

        // ============================================
        // 🎨 CSS ANIMATION
        // ============================================
        const style = document.createElement('style');
        style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
`;
        document.head.appendChild(style);

        // ============================================
        // 🔊 AUDIO UNLOCK - WAJIB UNTUK BROWSER MODERN
        // ============================================
        let audioUnlocked = false;
        const notifSound = document.getElementById('notif-sound');

        function unlockAudio() {
            if (audioUnlocked) return;

            if (notifSound) {
                notifSound.muted = false;
                notifSound.volume = 1.0;

                notifSound.play().then(() => {
                    notifSound.pause();
                    notifSound.currentTime = 0;
                    audioUnlocked = true;
                    console.log('✅ Audio unlocked successfully');
                }).catch(e => {
                    console.log('⚠️ Audio unlock failed:', e);
                });
            }
        }

        document.addEventListener('click', unlockAudio, { once: true });
        document.addEventListener('keydown', unlockAudio, { once: true });

        // ============================================
        // 🔊 PLAY NOTIFICATION SOUND
        // ============================================
        function playNotificationSound() {
            if (!audioUnlocked) {
                console.log('⚠️ Audio not unlocked yet');
                return;
            }

            if (notifSound) {
                notifSound.currentTime = 0;
                notifSound.volume = 1.0;

                notifSound.play().catch(e => {
                    console.log('❌ Failed to play sound:', e);
                });
            }
        }

        // ============================================
        // START: Init saat page load
        // ============================================
        document.addEventListener('DOMContentLoaded', function () {
            initNotifikasi();

            // ✅ CHECK SETIAP 2 DETIK (sesuai permintaan Nira)
            setInterval(checkNotifikasiBaru, 2000);

            // ✅ Update badge & list setiap 5 detik
            setInterval(() => {
                updateNotifBadge();
                updateNotifList();
            }, 5000);
        });
    </script>

    @yield('scripts')
</body>

</html>