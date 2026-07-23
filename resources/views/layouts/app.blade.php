<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page-title', 'SILOGIN') — Sistem Logistik MBG</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue-700: #0369a1;
            --blue-600: #0284c7;
            --blue-500: #0ea5e9;
            --blue-400: #38bdf8;
            --blue-300: #7dd3fc;
            --blue-200: #bae6fd;
            --blue-100: #e0f2fe;
            --blue-50: #f0f9ff;
            --pink-600: #c2185b;
            --pink-500: #d63384;
            --pink-400: #e83e8c;
            --pink-300: #f06292;
            --pink-200: #f8bbd0;
            --pink-50: #fce4ec;
            --bg: #f5f7fa;
            --bg-card: #ffffff;
            --text: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --sidebar-width: 260px;
            --topbar-height: 60px;
            --bottom-nav-height: 60px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: .9rem;
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 700;
            line-height: 1.3;
            color: var(--text)
        }

        h1 {
            font-size: 1.5rem
        }

        h2 {
            font-size: 1.25rem
        }

        h3 {
            font-size: 1.15rem
        }

        h4 {
            font-size: 1.05rem
        }

        h5 {
            font-size: .95rem
        }

        h6 {
            font-size: .85rem
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 1rem
        }

        /* ===== TOPBAR ===== */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--topbar-height);
            background: #fff;
            z-index: 1040;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06)
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: var(--blue-600);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.05rem
        }

        .topbar-brand:hover {
            color: var(--blue-400)
        }

        .topbar-brand img {
            height: 40px;
            width: auto
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: .5rem
        }

        .topbar-btn {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: all .2s
        }

        .topbar-btn:hover {
            background: var(--blue-50);
            color: var(--blue-600)
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: .5rem;
            color: var(--text);
            padding: .3rem .65rem;
            border-radius: 10px;
            background: var(--bg);
            cursor: pointer;
            transition: all .2s;
            position: relative;
            border: 1px solid var(--border)
        }

        .topbar-user:hover {
            background: var(--blue-50);
            border-color: var(--blue-200)
        }

        .topbar-user .avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--pink-500);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: .75rem;
            color: #fff;
            flex-shrink: 0
        }

        .topbar-user .user-name {
            font-size: .8rem;
            font-weight: 500;
            line-height: 1.2
        }

        .topbar-user .user-role {
            font-size: .62rem;
            color: var(--text-secondary);
            line-height: 1.2
        }

        .notif-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--pink-500);
            color: #fff;
            font-size: .55rem;
            font-weight: 700;
            min-width: 17px;
            height: 17px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #fff
        }

        .topbar-hamburger {
            display: none;
            background: transparent;
            border: none;
            color: var(--text);
            font-size: 1.4rem;
            padding: .25rem;
            cursor: pointer
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: var(--topbar-height);
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--blue-600) 0%, var(--blue-700) 100%);
            z-index: 1030;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform .3s;
            padding-top: .5rem;
            display: flex;
            flex-direction: column
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1
        }

        .sidebar-menu .nav-header {
            padding: .75rem 1.25rem .35rem;
            font-size: .62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: rgba(255, 255, 255, .45)
        }

        .sidebar-menu .nav-item {
            margin: 1px .6rem
        }

        .sidebar-menu .nav-link {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .55rem .7rem;
            color: rgba(255, 255, 255, .75);
            text-decoration: none;
            border-radius: 10px;
            font-size: .83rem;
            font-weight: 500;
            transition: all .2s;
            position: relative
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(255, 255, 255, .15);
            color: #fff
        }

        .sidebar-menu .nav-link.active {
            background: rgba(255, 255, 255, .2);
            color: #fff;
            font-weight: 600
        }

        .sidebar-menu .nav-link.active::before {
            content: '';
            position: absolute;
            left: -.6rem;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 18px;
            background: #fff;
            border-radius: 0 3px 3px 0
        }

        .sidebar-menu .nav-link .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            flex-shrink: 0
        }

        .sidebar-menu .nav-link .nav-text {
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis
        }

        .sidebar-menu .nav-link .nav-arrow {
            font-size: .6rem;
            transition: transform .2s;
            color: rgba(255, 255, 255, .4)
        }

        .sidebar-menu .nav-link .nav-arrow.open {
            transform: rotate(90deg)
        }

        .sidebar-submenu {
            list-style: none;
            padding: 0;
            margin: 0 0 0 2.2rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s
        }

        .sidebar-submenu.open {
            max-height: 500px
        }

        .sidebar-submenu .nav-link {
            padding: .35rem .7rem;
            font-size: .8rem
        }

        /* ===== SIDEBAR LOGOUT ===== */
        .sidebar-footer {
            padding: .6rem .6rem .8rem;
            border-top: 1px solid rgba(255, 255, 255, .12);
            margin-top: auto
        }

        .sidebar-footer .nav-link {
            color: rgba(255, 255, 255, .6);
            border-radius: 10px;
            font-size: .8rem
        }

        .sidebar-footer .nav-link:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff
        }

        /* ===== MAIN ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 1.75rem 2rem;
            min-height: calc(100vh - var(--topbar-height));
            transition: margin-left .3s
        }

        /* ===== BOTTOM NAV ===== */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: var(--bottom-nav-height);
            background: linear-gradient(180deg, var(--blue-600), var(--blue-700));
            z-index: 1040;
            padding: 0 .25rem;
            box-shadow: 0 -2px 8px rgba(2, 132, 199, .2);
            justify-content: space-around;
            align-items: center
        }

        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            padding: .35rem .5rem;
            color: rgba(255, 255, 255, .6);
            text-decoration: none;
            font-size: .52rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all .2s;
            min-width: 56px;
            position: relative
        }

        .bottom-nav-item .nav-icon {
            font-size: 1.15rem;
            line-height: 1
        }

        .bottom-nav-item.active {
            color: var(--pink-300)
        }

        .bottom-nav-item.active::after {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: var(--pink-500);
            border-radius: 0 0 3px 3px
        }

        .bottom-nav-item .notif-badge {
            top: 0;
            right: 6px;
            min-width: 15px;
            height: 15px;
            font-size: .45rem;
            border-width: 1.5px
        }

        /* ===== BREADCRUMB ===== */
        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8rem;
            color: var(--text-secondary);
            margin-bottom: .75rem;
            flex-wrap: wrap
        }

        .breadcrumb-custom a {
            color: var(--blue-600);
            text-decoration: none
        }

        .breadcrumb-custom a:hover {
            color: var(--blue-700)
        }

        .breadcrumb-custom .separator {
            color: var(--border)
        }

        .breadcrumb-custom .current {
            color: var(--pink-500);
            font-weight: 600
        }

        /* ===== CARDS ===== */
        .card-modern {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            transition: box-shadow .2s
        }

        .card-modern:hover {
            box-shadow: 0 4px 14px rgba(2, 132, 199, .08)
        }

        .card-modern .card-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            background: transparent;
            font-weight: 600;
            font-size: .92rem;
            color: var(--text)
        }

        .card-modern .card-body {
            padding: 1.5rem
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            transition: all .2s
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(2, 132, 199, .08)
        }

        .stat-card .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0
        }

        .stat-card .stat-icon.blue {
            background: var(--blue-100);
            color: var(--blue-600)
        }

        .stat-card .stat-icon.pink {
            background: var(--pink-50);
            color: var(--pink-500)
        }

        .stat-card .stat-icon.green {
            background: #e6f7e6;
            color: #2b8442
        }

        .stat-card .stat-icon.orange {
            background: #fef3e2;
            color: #e67e22
        }

        .stat-card .stat-info {
            flex: 1
        }

        .stat-card .stat-info .stat-label {
            font-size: .72rem;
            color: var(--text-secondary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em
        }

        .stat-card .stat-info .stat-value {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.2;
            margin-top: 2px
        }

        .stat-card .stat-info .stat-desc {
            font-size: .72rem;
            color: var(--text-secondary);
            margin-top: 2px
        }

        /* ===== BUTTONS ===== */
        .btn-modern {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem 1rem;
            font-size: .82rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
            line-height: 1.4
        }

        .btn-blue {
            background: var(--blue-600);
            color: #fff
        }

        .btn-blue:hover {
            background: var(--blue-700);
            color: #fff
        }

        .btn-pink {
            background: var(--pink-500);
            color: #fff
        }

        .btn-pink:hover {
            background: var(--pink-600);
            color: #fff
        }

        .btn-green {
            background: #2b8442;
            color: #fff
        }

        .btn-green:hover {
            background: #1e6e33;
            color: #fff
        }

        .btn-orange {
            background: #e67e22;
            color: #fff
        }

        .btn-orange:hover {
            background: #c96c1a;
            color: #fff
        }

        .btn-red {
            background: #dc3545;
            color: #fff
        }

        .btn-red:hover {
            background: #c82333;
            color: #fff
        }

        .btn-teal {
            background: #17a2b8;
            color: #fff
        }

        .btn-teal:hover {
            background: #138496;
            color: #fff
        }

        .btn-outline-blue {
            border: 1.5px solid var(--blue-400);
            color: var(--blue-600);
            background: transparent
        }

        .btn-outline-blue:hover {
            border-color: var(--blue-600);
            background: var(--blue-50)
        }

        /* ===== FORMS ===== */
        .form-modern {
            width: 100%;
            padding: .55rem .85rem;
            font-size: .85rem;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            background: #fff;
            color: var(--text);
            transition: border-color .2s, box-shadow .2s;
            outline: none
        }

        .form-modern:focus {
            border-color: var(--blue-400);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, .08)
        }

        .form-label-custom {
            font-size: .8rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: .35rem;
            display: block
        }

        /* ===== TABLES ===== */
        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: .82rem
        }

        .table-modern thead th {
            background: #f1f5f9;
            color: var(--text);
            font-weight: 600;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            padding: .65rem .85rem;
            border-bottom: 2px solid var(--border);
            text-align: left;
            white-space: nowrap
        }

        .table-modern tbody td {
            padding: .55rem .85rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle
        }

        .table-modern tbody tr:hover {
            background: #f8fafc
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none
        }

        /* ===== BADGES ===== */
        .badge-modern {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            padding: .25rem .6rem;
            font-size: .68rem;
            font-weight: 600;
            border-radius: 20px;
            white-space: nowrap
        }

        .badge-blue {
            background: var(--blue-100);
            color: var(--blue-700)
        }

        .badge-pink {
            background: var(--pink-50);
            color: var(--pink-600)
        }

        .badge-green {
            background: #e6f7e6;
            color: #2b8442
        }

        .badge-orange {
            background: #fef3e2;
            color: #e67e22
        }

        .badge-red {
            background: #fde8e8;
            color: #dc3545
        }

        /* ===== ALERTS ===== */
        .alert-modern {
            padding: .85rem 1rem;
            border-radius: 12px;
            font-size: .85rem;
            border: none;
            margin-bottom: 1rem
        }

        .alert-modern.green {
            background: #e6f7e6;
            color: #2b8442;
            border-left: 4px solid #2b8442
        }

        .alert-modern.red {
            background: #fde8e8;
            color: #dc3545;
            border-left: 4px solid #dc3545
        }

        .alert-modern.orange {
            background: #fef3e2;
            color: #e67e22;
            border-left: 4px solid #e67e22
        }

        .alert-modern.blue {
            background: var(--blue-50);
            color: var(--blue-700);
            border-left: 4px solid var(--blue-500)
        }

        /* ===== WELCOME ===== */
        .welcome-section {
            background: linear-gradient(135deg, var(--blue-600) 0%, var(--blue-700) 100%);
            border-radius: 16px;
            padding: 1.75rem 2rem;
            color: #fff;
            margin-bottom: 1.5rem
        }

        .welcome-section h1 {
            color: #fff;
            font-size: 1.35rem
        }

        .welcome-section p {
            color: rgba(255, 255, 255, .7);
            font-size: .85rem;
            margin-top: .25rem
        }

        .welcome-section .welcome-date {
            color: var(--pink-300);
            font-weight: 600;
            font-size: .8rem
        }

        /* ===== ACTIVITY ===== */
        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            padding: .65rem 0;
            border-bottom: 1px solid var(--border)
        }

        .activity-item:last-child {
            border-bottom: none
        }

        .activity-item .activity-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 5px
        }

        .activity-item .activity-content {
            flex: 1
        }

        .activity-item .activity-text {
            font-size: .82rem;
            color: var(--text)
        }

        .activity-item .activity-time {
            font-size: .68rem;
            color: var(--text-secondary);
            margin-top: 2px
        }

        /* ===== STOCK ===== */
        .stock-alert-item {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .55rem 0;
            border-bottom: 1px solid var(--border)
        }

        .stock-alert-item:last-child {
            border-bottom: none
        }

        .stock-alert-item .stock-name {
            flex: 1;
            font-size: .85rem;
            font-weight: 500
        }

        .stock-alert-item .stock-bar {
            width: 80px;
            height: 6px;
            background: var(--border);
            border-radius: 3px;
            overflow: hidden;
            flex-shrink: 0
        }

        .stock-alert-item .stock-bar-fill {
            height: 100%;
            border-radius: 3px;
            transition: width .5s
        }

        .stock-alert-item .stock-pct {
            font-size: .72rem;
            font-weight: 600;
            min-width: 35px;
            text-align: right
        }

        /* ===== NOTIF POPUP ===== */
        #notifikasi-container {
            position: fixed;
            top: 72px;
            right: 1.25rem;
            z-index: 99999;
            max-width: 380px;
            width: calc(100% - 2.5rem)
        }

        /* ===== NOTIF DROPDOWN ===== */
        .notif-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            width: 380px;
            max-height: 440px;
            overflow-y: auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 12px 48px rgba(0, 0, 0, .15);
            border: 1px solid var(--border);
            display: none;
            z-index: 10500
        }

        .notif-dropdown.show {
            display: block
        }

        .notif-dropdown-header {
            padding: .85rem 1.1rem;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            font-size: .85rem;
            color: var(--text);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: #fff;
            border-radius: 14px 14px 0 0;
            z-index: 1
        }

        .notif-item {
            padding: .7rem 1rem;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: background .15s;
            display: flex;
            gap: .7rem;
            align-items: flex-start
        }

        .notif-item:hover {
            background: #f8fafc
        }

        .notif-item.unread {
            background: var(--blue-50)
        }

        .notif-item:last-child {
            border-bottom: none
        }

        .notif-item .notif-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--pink-500);
            flex-shrink: 0;
            margin-top: 5px
        }

        .notif-item.read .notif-dot {
            background: transparent
        }

        .notif-item .notif-content {
            flex: 1
        }

        .notif-item .notif-title {
            font-size: .82rem;
            font-weight: 600;
            color: var(--text)
        }

        .notif-item .notif-text {
            font-size: .74rem;
            color: var(--text-secondary);
            margin-top: 1px
        }

        .notif-item .notif-time {
            font-size: .64rem;
            color: var(--text-secondary);
            margin-top: 3px
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: var(--text-secondary)
        }

        .empty-state .empty-icon {
            font-size: 2.5rem;
            margin-bottom: .75rem;
            opacity: .4
        }

        .empty-state .empty-text {
            font-size: .9rem
        }

        /* ===== CHART ===== */
        .chart-container {
            position: relative;
            width: 100%;
            max-height: 280px
        }

        .chart-container-sm {
            max-height: 200px
        }

        /* ===== TABLE RESPONSIVE ===== */
        .table-responsive-modern {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 0 -.5rem;
            padding: 0 .5rem
        }

        .table-responsive-modern::-webkit-scrollbar {
            height: 4px
        }

        .table-responsive-modern::-webkit-scrollbar-track:transparent
        }

        .table-responsive-modern::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 2px
        }

        /* ===== SIDEBAR SCROLLBAR ===== */
        .sidebar::-webkit-scrollbar {
            width: 4px
        }

        .sidebar::-webkit-scrollbar-track:transparent
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .2);
            border-radius: 2px
        }

        /* ===== SIDEBAR OVERLAY ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, .4);
            z-index: 1025
        }

        .sidebar-overlay.show {
            display: block
        }

        /* ===== PAGINATION (override Bootstrap) ===== */
        .pagination {
            display: flex;
            gap: .25rem;
            align-items: center;
            flex-wrap: wrap
        }

        .pagination .page-item {
            margin: 0
        }

        .pagination .page-link {
            border: 1px solid var(--border);
            border-radius: 10px !important;
            padding: .4rem .8rem;
            font-size: .8rem;
            color: var(--blue-600);
            background: #fff;
            transition: all .2s;
            margin: 0
        }

        .pagination .page-link:hover {
            background: var(--blue-50);
            border-color: var(--blue-300);
            color: var(--blue-700)
        }

        .pagination .page-item.active .page-link {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: #fff;
            box-shadow: 0 2px 8px rgba(2, 132, 199, .3)
        }

        .pagination .page-item.disabled .page-link {
            background: #f8fafc;
            color: #94a3b8;
            border-color: var(--border)
        }

        /* ===== BOOTSTRAP OVERRIDES ===== */
        .btn-primary {
            background: var(--blue-600) !important;
            border-color: var(--blue-600) !important;
            border-radius: 10px !important
        }

        .btn-primary:hover {
            background: var(--blue-700) !important;
            border-color: var(--blue-700) !important
        }

        .btn-outline-primary {
            border-radius: 10px !important;
            color: var(--blue-600) !important;
            border-color: var(--blue-400) !important
        }

        .btn-outline-primary:hover {
            background: var(--blue-50) !important;
            color: var(--blue-700) !important;
            border-color: var(--blue-600) !important
        }

        .btn-success {
            background: #2b8442 !important;
            border-color: #2b8442 !important;
            border-radius: 10px !important
        }

        .btn-warning {
            background: #e67e22 !important;
            border-color: #e67e22 !important;
            color: #fff !important;
            border-radius: 10px !important
        }

        .btn-info {
            background: #17a2b8 !important;
            border-color: #17a2b8 !important;
            border-radius: 10px !important
        }

        .btn-danger {
            border-radius: 10px !important
        }

        .btn-secondary {
            border-radius: 10px !important;
            background: #64748b !important;
            border-color: #64748b !important;
            color: #fff !important
        }

        .btn-secondary:hover {
            background: #475569 !important;
            border-color: #475569 !important;
            color: #fff !important
        }

        .btn-secondary[disabled] {
            background: #f1f5f9 !important;
            border-color: var(--border) !important;
            color: #94a3b8 !important;
            cursor: default !important;
            opacity: .65
        }

        .btn {
            border-radius: 10px !important
        }

        .card {
            border-radius: 14px !important;
            border: 1px solid var(--border) !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04) !important
        }

        .card-body {
            padding: 1.5rem !important
        }

        .card-header:first-child {
            border-radius: 14px 14px 0 0 !important;
            padding: 1rem 1.5rem !important
        }

        .modal-content {
            border-radius: 16px !important;
            border: none !important
        }

        .bg-primary {
            background: var(--blue-600) !important
        }

        .text-primary {
            color: var(--blue-600) !important
        }

        /* ===== MOBILE ===== */
        @media(max-width:767.98px) {
            .topbar-hamburger {
                display: block
            }

            .sidebar {
                transform: translateX(-100%)
            }

            .sidebar.show {
                transform: translateX(0)
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
                padding-bottom: calc(var(--bottom-nav-height) + 1rem)
            }

            .bottom-nav {
                display: flex
            }

            .topbar-user .user-name,
            .topbar-user .user-role {
                display: none
            }

            #notifikasi-container {
                right: .75rem;
                max-width: calc(100vw - 1.5rem)
            }
        }

        @media(max-width:575.98px) {
            .table-modern thead {
                display: none
            }

            .table-modern tbody tr {
                display: block;
                padding: .85rem;
                border: 1px solid var(--border);
                border-radius: 12px;
                margin-bottom: .75rem;
                background: #fff;
                box-shadow: 0 1px 4px rgba(0,0,0,.04);
                position: relative
            }

            .table-modern tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: .35rem 0;
                border: none;
                font-size: .8rem;
                flex-wrap: wrap;
                gap: .25rem
            }

            .table-modern tbody td:not(:last-child) {
                border-bottom: 1px dashed var(--border);
                padding-bottom: .45rem;
                margin-bottom: .35rem
            }

            .table-modern tbody td::before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--text);
                font-size: .72rem;
                margin-right: .5rem;
                min-width: 80px;
                flex-shrink: 0
            }

            .table-modern tbody td .badge,
            .table-modern tbody td .btn {
                font-size: .7rem
            }

            .table-modern tbody td .btn {
                padding: .25rem .5rem
            }

            .table-modern tbody td[data-label="Aksi"] {
                justify-content: flex-start;
                gap: .35rem;
                border-bottom: none;
                padding-top: .5rem;
                margin-top: .15rem;
                background: var(--bg);
                margin-left: -.85rem;
                margin-right: -.85rem;
                padding-left: .85rem;
                padding-right: .85rem;
                border-radius: 0 0 12px 12px
            }

            .table-modern tbody td[data-label="Aksi"]::before {
                display: none
            }

            .table-modern tbody td[data-label*="Harga"] strong,
            .table-modern tbody td[data-label*="Total"] strong {
                font-size: .9rem;
                color: var(--blue-700)
            }

            .table-modern tbody td[data-label="Status"] .badge {
                font-size: .75rem;
                padding: .3rem .65rem
            }
        }
    
        /* ===== STICKY COLUMNS for wide data tables ===== */
        .table-sticky-first th:first-child,
        .table-sticky-first td:first-child {
            position: sticky;
            left: 0;
            z-index: 2;
            background: inherit
        }

        .table-sticky-first thead th:first-child {
            z-index: 3
        }

        .table-sticky-first tbody td:first-child {
            background: #fff;
            box-shadow: 2px 0 6px rgba(0,0,0,.06)
        }

        .table-sticky-second th:nth-child(2),
        .table-sticky-second td:nth-child(2) {
            position: sticky;
            left: 50px;
            z-index: 2;
            background: inherit
        }

        .table-sticky-second thead th:nth-child(2) {
            z-index: 3
        }

        .table-sticky-second tbody td:nth-child(2) {
            background: #fff;
            box-shadow: 2px 0 6px rgba(0,0,0,.06)
        }

        /* Pastikan kolom angka tidak ketutup */
        .table-responsive table.table-bordered th[width],
        .table-responsive table.table-bordered td[width] {
            min-width: 0
        }
        .table-responsive table.table-bordered th.num,
        .table-responsive table.table-bordered td.num {
            min-width: 70px
        }

        @media(max-width:767.98px) {
            .table-responsive table.table-bordered {
                min-width: 600px
            }

            .table-responsive table.table-bordered th,
            .table-responsive table.table-bordered td {
                white-space: nowrap;
                font-size: .75rem;
                padding: .4rem .35rem
            }

            .table-responsive table.table-bordered th {
                font-size: .7rem;
                padding: .35rem .3rem
            }

            .table-responsive table.table-bordered input,
            .table-responsive table.table-bordered select {
                font-size: .75rem !important;
                padding: .25rem .35rem !important;
                min-width: 55px
            }

            .table-responsive table.table-bordered .btn {
                font-size: .65rem;
                padding: .15rem .3rem
            }
        }

        @media(max-width:575.98px) {
            .table-responsive table.table-bordered {
                min-width: 500px
            }
        }</style>
</head>

<body>

    @php $role = session('role'); @endphp

    <!-- ===== TOPBAR ===== -->
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:0.75rem;">
            <button class="topbar-hamburger" onclick="toggleSidebar()" aria-label="Menu">&#9776;</button>
            <a href="{{ route('dashboard') }}" class="topbar-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
                <span style="display:none;" class="d-none d-sm-inline">SILOGIN</span>
            </a>
        </div>
        <div class="topbar-right">
            <span class="text-white-50 d-none d-md-inline"
                style="font-size:0.75rem;">{{ now()->translatedFormat('l, d F Y') }}</span>

            <!-- NOTIFICATION BELL -->
            <div style="position:relative;">
                <button class="topbar-btn" type="button" onclick="toggleNotifDropdown(event)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    <span id="notif-badge" class="notif-badge" style="display:none;">0</span>
                </button>
                <!-- NOTIF DROPDOWN -->
                <div id="notif-dropdown" class="notif-dropdown">
                    <div class="notif-dropdown-header">
                        <span>Notifikasi</span>
                        <a href="#" id="mark-all-read"
                            style="font-size:0.75rem;color:var(--pink-500);text-decoration:none;font-weight:600;">Tandai
                            dibaca</a>
                    </div>
                    <div id="notif-list">
                        <div class="empty-state" style="padding:1.5rem;">
                            <div class="empty-text">Memuat...</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- USER INFO -->
            <div class="topbar-user">
                <div class="avatar">{{ strtoupper(substr(session('nama') ?? 'U', 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ session('nama') ?? 'User' }}</div>
                    <div class="user-role">{{ ucfirst(session('role') ?? 'Staff') }}</div>
                </div>
            </div>
        </div>
    </header>

    <!-- ===== SIDEBAR OVERLAY ===== -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- ===== SIDEBAR (Desktop) ===== -->
    <aside class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            <li class="nav-header">Menu Utama</li>
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" />
                            <rect x="14" y="3" width="7" height="7" />
                            <rect x="14" y="14" width="7" height="7" />
                            <rect x="3" y="14" width="7" height="7" />
                        </svg>
                    </span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            {{-- ======================== --}}
            {{-- ROLE: PIMPINAN --}}
            {{-- ======================== --}}
            @if($role === 'pimpinan')
                <li class="nav-item">
                    <a href="{{ route('rencana.approval-index') }}"
                        class="nav-link {{ request()->routeIs('rencana.approval*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 11l3 3L22 4" />
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                            </svg>
                        </span>
                        <span class="nav-text">Approval Rencana</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('penerimaan.index') }}"
                        class="nav-link {{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                <line x1="12" y1="22.08" x2="12" y2="12" />
                            </svg>
                        </span>
                        <span class="nav-text">Penerimaan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('penggunaan.index') }}"
                        class="nav-link {{ request()->routeIs('penggunaan.index') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                <path d="M12 18V6" />
                            </svg>
                        </span>
                        <span class="nav-text">Penggunaan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan-jejak.index') }}"
                        class="nav-link {{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                        </span>
                        <span class="nav-text">Laporan Jejak</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        <span class="nav-text">Kelola User</span>
                    </a>
                </li>

                {{-- ======================== --}}
                {{-- ROLE: AKUNTANSI --}}
                {{-- ======================== --}}
            @elseif($role === 'akuntansi')
                <li class="nav-header">Perencanaan</li>
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link {{ request()->routeIs('rencana.*') ? 'active' : '' }}"
                        onclick="toggleSubmenu(this)">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </span>
                        <span class="nav-text">Rencana</span>
                        <span class="nav-arrow {{ request()->routeIs('rencana.*') ? 'open' : '' }}">&#9654;</span>
                    </a>
                    <ul class="sidebar-submenu {{ request()->routeIs('rencana.*') ? 'open' : '' }}">
                        <li class="nav-item">
                            <a href="{{ route('rencana.index') }}"
                                class="nav-link {{ request()->routeIs('rencana.index') && !request()->routeIs('rencana.create') ? 'active' : '' }}">
                                <span class="nav-text">Data Rencana</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('rencana.create') }}"
                                class="nav-link {{ request()->routeIs('rencana.create') ? 'active' : '' }}">
                                <span class="nav-text">Buat Rencana</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('penerimaan.index') }}"
                        class="nav-link {{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                <line x1="12" y1="22.08" x2="12" y2="12" />
                            </svg>
                        </span>
                        <span class="nav-text">Penerimaan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('penggunaan.index') }}"
                        class="nav-link {{ request()->routeIs('penggunaan.index') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                <path d="M12 18V6" />
                            </svg>
                        </span>
                        <span class="nav-text">Penggunaan</span>
                    </a>
                </li>
                <li class="nav-header">Referensi</li>
                <li class="nav-item">
                    <a href="{{ route('satuan.index') }}"
                        class="nav-link {{ request()->routeIs('satuan.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14" />
                                <line x1="4" y1="10" x2="4" y2="3" />
                                <line x1="12" y1="21" x2="12" y2="12" />
                                <line x1="12" y1="8" x2="12" y2="3" />
                                <line x1="20" y1="21" x2="20" y2="16" />
                                <line x1="20" y1="12" x2="20" y2="3" />
                                <line x1="1" y1="14" x2="7" y2="14" />
                                <line x1="9" y1="8" x2="15" y2="8" />
                                <line x1="17" y1="16" x2="23" y2="16" />
                            </svg>
                        </span>
                        <span class="nav-text">Satuan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('master-bahan.index') }}"
                        class="nav-link {{ request()->routeIs('master-bahan.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                                <line x1="7" y1="7" x2="7.01" y2="7" />
                            </svg>
                        </span>
                        <span class="nav-text">Master Bahan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('supplier.index') }}"
                        class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                            </svg>
                        </span>
                        <span class="nav-text">Supplier</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan-jejak.index') }}"
                        class="nav-link {{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                        </span>
                        <span class="nav-text">Laporan Jejak</span>
                    </a>
                </li>

                {{-- ======================== --}}
                {{-- ROLE: LOGISTIK --}}
                {{-- ======================== --}}
            @elseif($role === 'logistik')
                <li class="nav-item">
                    <a href="{{ route('penerimaan.pilih-rencana') }}"
                        class="nav-link {{ request()->routeIs('penerimaan.pilih-rencana') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="16" />
                                <line x1="8" y1="12" x2="16" y2="12" />
                            </svg>
                        </span>
                        <span class="nav-text">Pilih Rencana</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0)"
                        class="nav-link {{ request()->routeIs('penerimaan.*', 'penggunaan.*') ? 'active' : '' }}"
                        onclick="toggleSubmenu(this)">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                            </svg>
                        </span>
                        <span class="nav-text">Operasional</span>
                        <span
                            class="nav-arrow {{ request()->routeIs('penerimaan.*', 'penggunaan.*') ? 'open' : '' }}">&#9654;</span>
                    </a>
                    <ul class="sidebar-submenu {{ request()->routeIs('penerimaan.*', 'penggunaan.*') ? 'open' : '' }}">
                        <li class="nav-item">
                            <a href="{{ route('penerimaan.index') }}"
                                class="nav-link {{ request()->routeIs('penerimaan.index') ? 'active' : '' }}">
                                <span class="nav-text">Penerimaan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('penggunaan.index') }}"
                                class="nav-link {{ request()->routeIs('penggunaan.index') ? 'active' : '' }}">
                                <span class="nav-text">Penggunaan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('penggunaan.create') }}"
                                class="nav-link {{ request()->routeIs('penggunaan.create') ? 'active' : '' }}">
                                <span class="nav-text">Input Penggunaan</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('laporan-jejak.index') }}"
                        class="nav-link {{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                        </span>
                        <span class="nav-text">Laporan Jejak</span>
                    </a>
                </li>
            @endif
        </ul>
        <!-- SIDEBAR FOOTER: LOGOUT -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Yakin ingin logout?')" class="nav-link"
                    style="display:flex;align-items:center;gap:.7rem;width:100%;background:none;border:none;cursor:pointer;padding:.55rem .7rem;color:rgba(255,255,255,.6);border-radius:10px;font-size:.8rem;font-weight:500;">
                    <span class="nav-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </span>
                    <span class="nav-text">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content" id="mainContent">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert-modern green">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-modern red">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert-modern orange">{{ session('warning') }}</div>
        @endif
        @if(session('info'))
            <div class="alert-modern navy">{{ session('info') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-modern red">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:0.25rem 0 0 1.25rem;padding:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- ===== BOTTOM NAV (Mobile) ===== -->
    <nav class="bottom-nav" id="bottomNav">
        <a href="{{ route('dashboard') }}"
            class="bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
            </span>
        </a>

        @if($role === 'pimpinan')
            <a href="{{ route('rencana.approval-index') }}"
                class="bottom-nav-item {{ request()->routeIs('rencana.approval*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </span>
                <span>Approval</span>
            </a>
        @elseif($role === 'akuntansi')
            <a href="{{ route('rencana.index') }}"
                class="bottom-nav-item {{ request()->routeIs('rencana.*') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                </span>
                <span>Rencana</span>
            </a>
        @elseif($role === 'logistik')
            <a href="{{ route('penerimaan.pilih-rencana') }}"
                class="bottom-nav-item {{ request()->routeIs('penerimaan.pilih-rencana') ? 'active' : '' }}">
                <span class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="16" />
                        <line x1="8" y1="12" x2="16" y2="12" />
                    </svg>
                </span>
                <span>Pilih</span>
            </a>
        @endif

        <a href="javascript:void(0)" class="bottom-nav-item"
            onclick="document.querySelector('.topbar-btn[type=\'button\']').click()">
            <span class="nav-icon" style="position:relative;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                </svg>
                <span id="notif-badge-mobile" class="notif-badge" style="display:none;">0</span>
            </span>
            <span>Notif</span>
        </a>

        <a href="{{ route('laporan-jejak.index') }}"
            class="bottom-nav-item {{ request()->routeIs('laporan-jejak.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                </svg>
            </span>
            <span>Laporan</span>
        </a>
    </nav>

    <!-- ===== AUDIO & NOTIF CONTAINER ===== -->
    <audio id="notif-sound" preload="auto">
        <source src="{{ asset('sounds/notif.mp3') }}" type="audio/mpeg">
    </audio>
    <div id="notifikasi-container"></div>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // SIDEBAR TOGGLE
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.querySelector('.sidebar-overlay').classList.toggle('show');
        }

        // SUBMENU TOGGLE
        function toggleSubmenu(element) {
            const submenu = element.nextElementSibling;
            const arrow = element.querySelector('.nav-arrow');
            if (submenu) {
                submenu.classList.toggle('open');
                if (arrow) arrow.classList.toggle('open');
            }
        }

        // NOTIF DROPDOWN TOGGLE
        function toggleNotifDropdown(event) {
            event.stopPropagation();
            const dd = document.getElementById('notif-dropdown');
            dd.classList.toggle('show');
        }
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.topbar-btn') && !e.target.closest('.notif-dropdown')) {
                document.getElementById('notif-dropdown')?.classList.remove('show');
            }
        });

        // LOGOUT DROPDOWN CLOSE
        document.addEventListener('click', function (e) {
            const menu = document.getElementById('logout-menu');
            if (menu && !e.target.closest('.topbar-user') && !e.target.closest('#logout-menu')) {
                menu.classList.remove('show');
            }
        });

        // ============================================
        // 🔔 SISTEM NOTIFIKASI - VERSI FINAL
        // ============================================
        let lastNotifId = 0;
        let currentUser = null;
        let hasShownInitialPopups = false;
        let isChecking = false;

        async function initNotifikasi() {
            try {
                const userInfo = await fetch('/api/user/info').then(r => r.json());
                currentUser = userInfo;
                if (!currentUser.user_id) { return; }
                const storedLastId = localStorage.getItem('notif_lastId_' + currentUser.user_id);
                if (storedLastId) {
                    lastNotifId = parseInt(storedLastId);
                    hasShownInitialPopups = true;
                } else {
                    lastNotifId = 0;
                    hasShownInitialPopups = false;
                }
                checkNotifikasiBaru();
                updateNotifBadge();
                updateNotifList();
            } catch (error) { console.error('❌ Error init notifikasi:', error); }
        }

        function checkNotifikasiBaru() {
            if (isChecking) return;
            isChecking = true;
            fetch('/api/notifikasi/check/' + lastNotifId)
                .then(response => response.json())
                .then(data => {
                    isChecking = false;
                    if (data.notifikasi && data.notifikasi.length > 0) {
                        if (!hasShownInitialPopups) {
                            const popupsToShow = data.notifikasi.slice(0, 3);
                            popupsToShow.forEach(notif => tampilkanNotifikasi(notif));
                            playNotificationSound();
                            hasShownInitialPopups = true;
                        } else {
                            data.notifikasi.forEach(notif => tampilkanNotifikasi(notif));
                            playNotificationSound();
                        }
                        const maxId = Math.max(...data.notifikasi.map(n => n.notifikasi_id));
                        lastNotifId = maxId;
                        if (currentUser) {
                            localStorage.setItem('notif_lastId_' + currentUser.user_id, maxId);
                        }
                        updateNotifBadge();
                        updateNotifList();
                    }
                })
                .catch(error => { isChecking = false; console.error('❌ Error check notifikasi:', error); });
        }

        function tampilkanNotifikasi(notif) {
            const container = document.getElementById('notifikasi-container');
            if (!container) return;
            const notifDiv = document.createElement('div');
            const colors = { 'info': '#3498db', 'success': '#2ecc71', 'warning': '#f39c12', 'error': '#e74c3c' };
            const icons = { 'info': 'ℹ️', 'success': '✅', 'warning': '⚠️', 'error': '❌' };
            notifDiv.className = 'notifikasi-popup';
            notifDiv.style.cssText = `background:white;border-left:4px solid ${colors[notif.tipe] || '#3498db'};padding:15px;margin-bottom:10px;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.15);animation:slideIn 0.3s ease-out;cursor:pointer;`;
            notifDiv.innerHTML = `
            <div style="display:flex;align-items:start;gap:10px;">
                <div style="font-size:24px;">${icons[notif.tipe] || 'ℹ️'}</div>
                <div style="flex:1;">
                    <div style="font-weight:bold;margin-bottom:5px;color:#1e3a5f;">${notif.judul}</div>
                    <div style="font-size:13px;color:#555;">${notif.pesan}</div>
                    <div style="font-size:11px;color:#999;margin-top:5px;">${notif.created_at}</div>
                </div>
                <button onclick="markAsReadAndClose(${notif.notifikasi_id}, this)" style="background:none;border:none;cursor:pointer;font-size:18px;color:#999;padding:0 5px;">×</button>
            </div>`;
            container.appendChild(notifDiv);
            setTimeout(() => {
                if (notifDiv.parentElement) {
                    notifDiv.style.animation = 'slideOut 0.3s ease-out';
                    setTimeout(() => { if (notifDiv.parentElement) notifDiv.remove(); }, 300);
                }
            }, 10000);
        }

        function markAsReadAndClose(notifId, button) {
            const popup = button.closest('.notifikasi-popup');
            if (popup) {
                popup.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => { if (popup.parentElement) popup.remove(); }, 300);
            }
            fetch('/api/notifikasi/mark-as-read/' + notifId, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            }).then(r => r.json()).then(data => { if (data.success) { updateNotifBadge(); updateNotifList(); } });
        }

        function updateNotifBadge() {
            fetch('/api/notifikasi/count').then(r => r.json()).then(data => {
                const badge = document.getElementById('notif-badge');
                const badgeM = document.getElementById('notif-badge-mobile');
                if (badge) {
                    badge.textContent = data.count > 99 ? '99+' : data.count;
                    badge.style.display = data.count > 0 ? 'inline-block' : 'none';
                }
                if (badgeM) {
                    badgeM.textContent = data.count > 99 ? '99+' : data.count;
                    badgeM.style.display = data.count > 0 ? 'inline-block' : 'none';
                }
            });
        }

        function updateNotifList() {
            fetch('/api/notifikasi/list').then(r => r.json()).then(data => {
                const list = document.getElementById('notif-list');
                if (!list) return;
                if (data.notifikasi.length === 0) {
                    list.innerHTML = '<div class="empty-state" style="padding:1.5rem;"><div class="empty-text">Tidak ada notifikasi</div></div>';
                    return;
                }
                let html = '';
                data.notifikasi.forEach(notif => {
                    const icons = { 'info': 'ℹ️', 'success': '✅', 'warning': '⚠️', 'error': '❌' };
                    const isRead = notif.sudah_dibaca == 1;
                    html += `
                    <div class="notif-item ${isRead ? 'read' : 'unread'}" onclick="markAsRead(${notif.notifikasi_id})">
                        <div class="notif-dot"></div>
                        <div class="notif-content">
                            <div class="notif-title">${icons[notif.tipe] || 'ℹ️'} ${notif.judul}</div>
                            <div class="notif-text">${notif.pesan.substring(0, 80)}${notif.pesan.length > 80 ? '...' : ''}</div>
                            <div class="notif-time">${notif.created_at}</div>
                        </div>
                    </div>`;
                });
                list.innerHTML = html;
            });
        }

        function markAsRead(notifId) {
            fetch('/api/notifikasi/mark-as-read/' + notifId, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            }).then(r => r.json()).then(data => { if (data.success) { updateNotifList(); updateNotifBadge(); } });
        }

        document.getElementById('mark-all-read')?.addEventListener('click', function (e) {
            e.preventDefault();
            fetch('/api/notifikasi/mark-all-as-read', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    updateNotifList();
                    updateNotifBadge();
                    if (currentUser && lastNotifId > 0) {
                        localStorage.setItem('notif_lastId_' + currentUser.user_id, lastNotifId);
                    }
                }
            });
        });

        // CSS ANIMATIONS
        const style = document.createElement('style');
        style.textContent = `
        @keyframes slideIn { from { transform: translateX(400px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(400px); opacity: 0; } }
    `;
        document.head.appendChild(style);

        // AUDIO
        let audioUnlocked = false;
        const notifSound = document.getElementById('notif-sound');
        function unlockAudio() {
            if (audioUnlocked) return;
            if (notifSound) {
                notifSound.muted = false;
                notifSound.volume = 1.0;
                notifSound.play().then(() => { notifSound.pause(); notifSound.currentTime = 0; audioUnlocked = true; }).catch(e => { });
            }
        }
        document.addEventListener('click', unlockAudio, { once: true });
        document.addEventListener('keydown', unlockAudio, { once: true });

        function playNotificationSound() {
            if (!audioUnlocked) return;
            if (notifSound) {
                notifSound.currentTime = 0;
                notifSound.volume = 1.0;
                notifSound.play().catch(e => { });
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            initNotifikasi();

            // Auto data-label for mobile card view
            document.querySelectorAll('.table-modern').forEach(tbl => {
                let headers = [];
                tbl.querySelectorAll('thead th').forEach(th => {
                    headers.push(th.textContent.trim());
                });
                if (headers.length === 0) return;
                tbl.querySelectorAll('tbody tr').forEach(tr => {
                    tr.querySelectorAll('td').forEach((td, i) => {
                        if (i < headers.length && !td.hasAttribute('data-label')) {
                            td.setAttribute('data-label', headers[i]);
                        }
                    });
                });
            });

            setInterval(checkNotifikasiBaru, 2000);
            setInterval(() => { updateNotifBadge(); updateNotifList(); }, 5000);
        });
    </script>

    @yield('scripts')
</body>

</html>
