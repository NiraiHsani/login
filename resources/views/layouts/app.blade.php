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

        /* Pastikan sidebar tetap fixed */
        .sidebar {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            height: 100vh !important;
        }

        /* Main content menyesuaikan */
        .main {
            margin-left: 220px !important;
            /* Sesuaikan lebar sidebar */
            width: calc(100% - 220px) !important;
        }
    </style>

    <style>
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

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            background: #2f3542;
            color: white;
            min-height: 100vh;
            padding: 20px;
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #dfe4ea;
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: #57606f;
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
            <h2>SILOGIN</h2>

            <a href="#">Dashboard</a>
            <a href="#">Master Bahan</a>
            <a href="#">Supplier</a>
            <a href="#">Rencana</a>
            <a href="#">Penerimaan</a>
            <!-- Di dalam menu sidebar -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('penerimaan.pilih-rencana') }}">
                    📦 Pilih Rencana
                </a>
            </li>

            <a href="{{ route('penggunaan.create') }}">🍳 Penggunaan</a>
            <a href="#">Stok</a>
        </div>

        <!-- MAIN -->
        <div class="main">

            <!-- HEADER -->
            <div class="header">
                <div class="title-app">Sistem Logistik MBG</div>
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
    @yield('scripts')
</body>

</html>