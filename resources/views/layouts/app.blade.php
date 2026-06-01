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
   SIDEBAR & TOP BAR - NAVY + YELLOW
   ======================================== */

        /* SIDEBAR - Fixed Position */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1e3a5f 0%, #0f172a 100%);
            color: white;
            min-height: 100vh;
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

        /* Custom Scrollbar untuk Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #0f172a;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 3px;
        }

        /* Branding */
        .sidebar-brand {
            padding: 25px 20px;
            background: rgba(0, 0, 0, 0.2);
            border-bottom: 2px solid #fbbf24;
        }

        .sidebar-brand h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #fbbf24;
            letter-spacing: 1px;
        }

        .sidebar-brand small {
            color: #94a3b8;
            font-size: 12px;
            display: block;
            margin-top: 5px;
        }

        /* Menu Section */
        .menu-section {
            padding: 15px 0;
        }

        .menu-title {
            padding: 10px 20px;
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        /* Menu Items */
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin: 2px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(251, 191, 36, 0.1);
            color: #fbbf24;
            border-left-color: #fbbf24;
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
            background: #fbbf24;
            color: #0f172a;
            padding: 2px 8px;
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
            background: rgba(0, 0, 0, 0.3);
            border-top: 1px solid rgba(251, 191, 36, 0.3);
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
            background: #fbbf24;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #0f172a;
        }

        .user-details {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: #fbbf24;
            font-size: 14px;
            margin: 0;
        }

        .user-role {
            font-size: 11px;
            color: #94a3b8;
            margin: 0;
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
            color: #1e3a5f;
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
            color: #3b82f6;
            text-decoration: none;
        }

        .top-bar-breadcrumb a:hover {
            color: #fbbf24;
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

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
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

        /* SIDEBAR FIX */
        .sidebar {
            width: 220px;
            background: #2f3542;
            color: white;
            min-height: 100vh;
            padding: 20px;
            position: sticky;
            top: 0;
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

        /* 📊 Tabel: Header Gradient Lembut + Hover Smooth */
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
                <h2>SILOGIN</h2>
                <small>Sistem Logistik MBG</small>
            </div>

            <!-- Menu Utama -->
            <div class="menu-section">
                <div class="menu-title">Menu Utama</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="#" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i>📊</i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- Dropdown: Perencanaan -->
                    <li>
                        <a href="#" class="dropdown-toggle {{ request()->routeIs('rencana.*') ? 'active' : '' }}"
                            onclick="toggleDropdown(this)">
                            <i>📝</i>
                            <span>Perencanaan</span>
                            <span class="badge-menu">2</span>
                        </a>
                        <div class="dropdown-menu-custom {{ request()->routeIs('rencana.*') ? 'show' : '' }}">
                            <a href="{{ route('rencana.index') }}"
                                class="{{ request()->routeIs('rencana.index') ? 'active' : '' }}">
                                📋 Data Rencana
                            </a>
                            <a href="{{ route('rencana.create') }}"
                                class="{{ request()->routeIs('rencana.create') ? 'active' : '' }}">
                                ➕ Buat Rencana
                            </a>
                        </div>
                    </li>

                    <!-- Dropdown: Logistik -->
                    <li>
                        <a href="#"
                            class="dropdown-toggle {{ request()->routeIs('penerimaan.*', 'penggunaan.*') ? 'active' : '' }}"
                            onclick="toggleDropdown(this)">
                            <i>📦</i>
                            <span>Logistik</span>
                        </a>
                        <div
                            class="dropdown-menu-custom {{ request()->routeIs('penerimaan.*', 'penggunaan.*') ? 'show' : '' }}">
                            <a href="{{ route('penerimaan.index') }}"
                                class="{{ request()->routeIs('penerimaan.index') ? 'active' : '' }}">
                                📥 Penerimaan
                            </a>
                            <a href="{{ route('penggunaan.index') }}"
                                class="{{ request()->routeIs('penggunaan.index') ? 'active' : '' }}">
                                🍳 Penggunaan
                            </a>
                            <a href="{{ route('penggunaan.create') }}"
                                class="{{ request()->routeIs('penggunaan.create') ? 'active' : '' }}">
                                ➕ Input Penggunaan
                            </a>
                        </div>
                    </li>

                    <li>
                        <a href="{{ route('master-bahan.index') }}"
                            class="{{ request()->routeIs('master-bahan.*') ? 'active' : '' }}">
                            <i>📦</i>
                            <span>Master Bahan</span>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                            <i>🏪</i>
                            <span>Supplier</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Laporan -->
            <div class="menu-section">
                <div class="menu-title">Laporan</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('laporan-jejak.index') }}"
                            class="{{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
                            <i>📊</i>
                            <span>Laporan Jejak</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('laporan-jejak.form-penerimaan') }}"
                            class="{{ request()->routeIs('laporan-jejak.form-penerimaan') ? 'active' : '' }}">
                            <i>📋</i>
                            <span>Form Penerimaan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- User Profile -->
            <div class="sidebar-user">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div class="user-details">
                        <p class="user-name">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="user-role">{{ auth()->user()->role ?? 'Staff' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN -->
        <div class="main">

            <!-- TOP BAR -->
            <div class="top-bar">
                <div>
                    <h1 class="top-bar-title">@yield('page-title', 'Dashboard')</h1>
                    <div class="top-bar-breadcrumb">
                        <a href="#">Home</a>
                        <span>/</span>
                        <span>@yield('breadcrumb', 'Dashboard')</span>
                    </div>
                </div>
                <div>
                    <span class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</span>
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

    @yield('scripts')
</body>

</html>