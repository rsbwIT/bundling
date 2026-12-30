<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>RSBW | @yield('title')</title>

    {{-- Instant Theme Initialization (Zero FOUC) --}}
    <script>
        (function() {
            var mode = localStorage.getItem('theme_mode') || localStorage.getItem('theme') || 'light';
            var color = localStorage.getItem('theme_color');
            if (!color || color === 'emerald') {
                color = 'ocean';
                localStorage.setItem('theme_color', 'ocean');
            }
            if (mode === 'dark') {
                document.documentElement.classList.add('dark-mode');
            } else {
                document.documentElement.classList.remove('dark-mode');
            }
            document.documentElement.setAttribute('data-theme-color', color);
        })();
    </script>
    <link rel="icon" href="/img/rs.png" type="image/png">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
    <link rel="stylesheet" href="/plugins/fontawesome-free/css/all.min.css" />
    {{-- <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" /> --}}
    <link rel="stylesheet" href="/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css" />
    <link rel="stylesheet" href="/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" href="/plugins/icheck-bootstrap/icheck-bootstrap.min.css" />
    <link rel="stylesheet" href="/plugins/jqvmap/jqvmap.min.css" />
    <link rel="stylesheet" href="/dist/css/adminlte.min.css" />
    <link rel="stylesheet" href="/plugins/overlayScrollbars/css/OverlayScrollbars.min.css" />
    <link rel="stylesheet" href="/plugins/daterangepicker/daterangepicker.css" />
    <link rel="stylesheet" href="/plugins/summernote/summernote-bs4.min.css" />
    <script src="/js/plotly-latest.min.js"></script>
    <script src="/plugins/jquery/jquery.min.js"></script>
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}

    {{-- Modal skrining --}}
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">


    {{-- DUALIS --}}
    <link rel="stylesheet" href="/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">
    <script src="/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
    {{-- TEST --}}
    <style>
        u {
            border-bottom: 2px solid black;
            /* Ketebalan garis bawah */
            text-decoration: none;
            /* Menghilangkan garis bawah default */
            display: inline-block;
            /* Membuat elemen menjadi blok inline */
            position: relative;
        }
    </style>

    <style>
        /* ================= THEME COLOR PALETTES (CSS VARIABLES) ================= */
        :root,
        html[data-theme-color="ocean"], body[data-theme-color="ocean"] {
            --theme-primary: #0284c7;
            --theme-primary-hover: #0369a1;
            --theme-accent: #38bdf8;
            --theme-sidebar-bg: linear-gradient(180deg, #0284c7 0%, #0f172a 100%);
            --theme-gradient: linear-gradient(135deg, #0284c7, #0369a1);
        }

        html[data-theme-color="emerald"], body[data-theme-color="emerald"] {
            --theme-primary: #1d7969;
            --theme-primary-hover: #166255;
            --theme-accent: #eb6e25;
            --theme-sidebar-bg: #1d7969;
            --theme-gradient: linear-gradient(135deg, #1d7969, #166255);
        }

        html[data-theme-color="blue"], body[data-theme-color="blue"] {
            --theme-primary: #1d4ed8;
            --theme-primary-hover: #1e40af;
            --theme-accent: #0284c7;
            --theme-sidebar-bg: #1d4ed8;
            --theme-gradient: linear-gradient(135deg, #1d4ed8, #1e40af);
        }

        html[data-theme-color="purple"], body[data-theme-color="purple"] {
            --theme-primary: #6d28d9;
            --theme-primary-hover: #5b21b6;
            --theme-accent: #a855f7;
            --theme-sidebar-bg: #6d28d9;
            --theme-gradient: linear-gradient(135deg, #6d28d9, #5b21b6);
        }

        html[data-theme-color="crimson"], body[data-theme-color="crimson"] {
            --theme-primary: #991b1b;
            --theme-primary-hover: #7f1d1d;
            --theme-accent: #f43f5e;
            --theme-sidebar-bg: #991b1b;
            --theme-gradient: linear-gradient(135deg, #991b1b, #7f1d1d);
        }

        html[data-theme-color="teal"], body[data-theme-color="teal"] {
            --theme-primary: #0f766e;
            --theme-primary-hover: #115e59;
            --theme-accent: #14b8a6;
            --theme-sidebar-bg: #0f766e;
            --theme-gradient: linear-gradient(135deg, #0f766e, #115e59);
        }

        html[data-theme-color="midnight"], body[data-theme-color="midnight"] {
            --theme-primary: #1e293b;
            --theme-primary-hover: #0f172a;
            --theme-accent: #38bdf8;
            --theme-sidebar-bg: #1e293b;
            --theme-gradient: linear-gradient(135deg, #1e293b, #0f172a);
        }

        /* Accent on buttons & primary elements */
        .btn-primary {
            background-color: var(--theme-primary) !important;
            border-color: var(--theme-primary) !important;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--theme-primary-hover) !important;
            border-color: var(--theme-primary-hover) !important;
        }
        .text-primary {
            color: var(--theme-primary) !important;
        }
        .badge-primary, .bg-primary {
            background-color: var(--theme-primary) !important;
        }

        /* ================= LIGHT MODE BASE (SERASI LOGIN) ================= */
        body:not(.dark-mode) .content-wrapper,
        html:not(.dark-mode) .content-wrapper {
            background-color: #f5f8fc !important;
        }

        body:not(.dark-mode) .main-header,
        html:not(.dark-mode) .main-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
        }

        /* ================= SIDEBAR (LIGHT MODE) ================= */
        body:not(.dark-mode) .main-sidebar,
        html:not(.dark-mode) .main-sidebar {
            background: var(--theme-sidebar-bg) !important;
            transition: background 0.3s ease;
        }

        body:not(.dark-mode) .brand-link,
        html:not(.dark-mode) .brand-link {
            background: rgba(15, 23, 42, 0.25) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
            transition: background 0.3s ease;
        }

        body:not(.dark-mode) .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35) !important;
            border-radius: 8px !important;
        }

        /* ================= DARK MODE CORE ================= */
        html.dark-mode,
        body.dark-mode {
            background-color: #18181b !important;
            color: #e4e4e7 !important;
        }

        /* Content Wrapper */
        body.dark-mode .content-wrapper,
        html.dark-mode .content-wrapper {
            background-color: #18181b !important;
        }

        /* Navbar */
        body.dark-mode .main-header,
        html.dark-mode .main-header {
            background-color: #1f1f23 !important;
            border-bottom: 1px solid #27272a !important;
        }

        body.dark-mode .main-header .nav-link,
        body.dark-mode .main-header i {
            color: #e4e4e7 !important;
        }

        /* Sidebar Dark */
        body.dark-mode .main-sidebar,
        html.dark-mode .main-sidebar {
            background-color: #18181b !important;
            border-right: 1px solid #27272a !important;
        }

        body.dark-mode .brand-link,
        html.dark-mode .brand-link {
            background-color: #1f1f23 !important;
            border-bottom: 1px solid #27272a !important;
            color: #e4e4e7 !important;
        }

        body.dark-mode .brand-link img {
            filter: brightness(0.95);
        }

        body.dark-mode .nav-sidebar .nav-link {
            color: #a1a1aa !important;
        }

        body.dark-mode .nav-sidebar .nav-link:hover {
            background-color: #27272a !important;
            color: #ffffff !important;
        }

        body.dark-mode .nav-sidebar .nav-link.active,
        body.dark-mode .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            background-color: #27272a !important;
            color: var(--theme-accent) !important;
            border-left: 3px solid var(--theme-accent) !important;
        }

        /* Cards */
        body.dark-mode .card,
        html.dark-mode .card {
            background-color: #202024 !important;
            color: #e4e4e7 !important;
            border: 1px solid #2e2e33 !important;
            box-shadow: 0 4px 14px rgba(0,0,0,0.3) !important;
        }

        body.dark-mode .card-header,
        html.dark-mode .card-header {
            background-color: #202024 !important;
            border-bottom: 1px solid #2e2e33 !important;
        }

        body.dark-mode .card-header.bg-white,
        body.dark-mode .bg-white {
            background-color: #202024 !important;
            color: #e4e4e7 !important;
        }

        body.dark-mode .text-dark,
        html.dark-mode .text-dark {
            color: #f4f4f5 !important;
        }

        body.dark-mode .text-muted,
        html.dark-mode .text-muted {
            color: #a1a1aa !important;
        }

        /* Tables */
        body.dark-mode .table,
        html.dark-mode .table {
            background-color: #202024 !important;
            color: #e4e4e7 !important;
        }

        body.dark-mode .table thead th,
        html.dark-mode .table thead th {
            background-color: #27272a !important;
            color: #f4f4f5 !important;
            border-color: #3f3f46 !important;
        }

        body.dark-mode .table td,
        body.dark-mode .table th,
        html.dark-mode .table td,
        html.dark-mode .table th {
            border-color: #2e2e33 !important;
        }

        body.dark-mode .table tbody tr:hover,
        html.dark-mode .table tbody tr:hover {
            background-color: #2a2a30 !important;
        }

        body.dark-mode .table-secondary,
        html.dark-mode .table-secondary {
            background-color: #27272a !important;
            color: #f4f4f5 !important;
        }

        body.dark-mode .table-light,
        html.dark-mode .table-light {
            background-color: #27272e !important;
            color: #f4f4f5 !important;
        }

        body.dark-mode .table-primary,
        html.dark-mode .table-primary {
            background-color: #1e3a5f !important;
            color: #f4f4f5 !important;
        }

        body.dark-mode .table-warning,
        html.dark-mode .table-warning {
            background-color: #3f2d12 !important;
            color: #fef08a !important;
        }

        body.dark-mode .table-info,
        html.dark-mode .table-info {
            background-color: #133954 !important;
            color: #7dd3fc !important;
        }

        /* Forms */
        body.dark-mode input.form-control,
        body.dark-mode select.form-control,
        body.dark-mode textarea.form-control,
        body.dark-mode input:not([type="checkbox"]):not([type="radio"]),
        body.dark-mode select,
        body.dark-mode textarea {
            background-color: #27272a !important;
            color: #f4f4f5 !important;
            border: 1px solid #3f3f46 !important;
        }

        body.dark-mode input.form-control:focus,
        body.dark-mode select.form-control:focus,
        body.dark-mode textarea.form-control:focus {
            border-color: var(--theme-primary) !important;
            box-shadow: 0 0 0 .15rem rgba(29, 121, 105, .25) !important;
        }

        body.dark-mode input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        /* Buttons in Dark Mode */
        body.dark-mode .btn-outline-secondary {
            color: #d4d4d8 !important;
            border-color: #52525b !important;
        }
        body.dark-mode .btn-outline-secondary:hover {
            background-color: #3f3f46 !important;
            color: #ffffff !important;
        }

        /* Modals & Dropdowns */
        body.dark-mode .modal-content {
            background-color: #202024 !important;
            color: #e4e4e7 !important;
            border: 1px solid #2e2e33 !important;
        }

        body.dark-mode .modal-header,
        body.dark-mode .modal-footer {
            border-color: #2e2e33 !important;
        }

        body.dark-mode .dropdown-menu {
            background-color: #202024 !important;
            border-color: #2e2e33 !important;
            color: #e4e4e7 !important;
        }

        body.dark-mode .dropdown-item {
            color: #e4e4e7 !important;
        }

        body.dark-mode .dropdown-item:hover {
            background-color: #2a2a30 !important;
            color: #ffffff !important;
        }

        body.dark-mode .dropdown-divider {
            border-top: 1px solid #2e2e33 !important;
        }

        /* Tabs & Alerts */
        body.dark-mode .nav-tabs {
            border-bottom: 1px solid #2e2e33 !important;
        }
        body.dark-mode .nav-tabs .nav-link {
            color: #a1a1aa;
        }
        body.dark-mode .nav-tabs .nav-link.active {
            background-color: #202024 !important;
            color: #ffffff !important;
            border-color: #2e2e33 #2e2e33 #202024 !important;
        }

        body.dark-mode .alert-info {
            background-color: #172554 !important;
            border-color: #1e3a8a !important;
            color: #bfdbfe !important;
        }

        /* ================= THEME SWITCHER DROPDOWN & SWATCHES ================= */
        .theme-dropdown-menu {
            transition: all 0.25s ease;
        }
        .theme-swatches-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
            margin-top: 6px;
        }

        .theme-swatch {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid transparent;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            outline: none;
            padding: 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .theme-swatch:hover {
            transform: scale(1.15);
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .theme-swatch.active {
            border-color: #ffffff;
            box-shadow: 0 0 0 2px var(--theme-primary), 0 4px 10px rgba(0,0,0,0.35);
            transform: scale(1.1);
        }

        .theme-swatch .swatch-check {
            color: #ffffff;
            font-size: 13px;
            display: none;
        }

        .theme-swatch.active .swatch-check {
            display: block;
        }

        .mode-btn.active {
            background-color: var(--theme-primary) !important;
            color: #ffffff !important;
            border-color: var(--theme-primary) !important;
        }

        .footer-animal {
            position: relative;
            overflow: hidden;
        }

        /* Hewan jalan */
        .butterfly {
            position: fixed;
            bottom: 20px;
            left: 10%;
            font-size: 22px;
            animation: fly 12s ease-in-out infinite;
            pointer-events: none;
            z-index: 999;
        }

        @keyframes fly {
            0%   { transform: translate(0,0) rotate(0deg); }
            25%  { transform: translate(120px,-40px) rotate(10deg); }
            50%  { transform: translate(260px,0) rotate(-10deg); }
            75%  { transform: translate(120px,40px) rotate(10deg); }
            100% { transform: translate(0,0) rotate(0deg); }
        }

        .footer-cat {
            position: relative;
            overflow: hidden;
            min-height: 55px;
        }

        /* KUCING */
        .cat-walk {
            position: absolute;
            bottom: 6px;
            left: 50%;
            font-size: 26px;
            transform: translateX(-50%);
            animation: catWalk 14s linear infinite;
            pointer-events: none;
        }

        /* ANIMASI JALAN BOLAK-BALIK */
        @keyframes catWalk {
            0% {
                transform: translateX(-150px) scaleX(1);
            }
            49% {
                transform: translateX(150px) scaleX(1);
            }
            50% {
                transform: translateX(150px) scaleX(-1);
            }
            99% {
                transform: translateX(-150px) scaleX(-1);
            }
            100% {
                transform: translateX(-150px) scaleX(1);
            }
        }

        /* DARK MODE */
        body.dark-mode .cat-walk {
            filter: drop-shadow(0 0 4px rgba(255,255,255,0.35));
        }
    </style>


    <style>
        /* ================= WELCOME NOTIFICATION ================= */
        .welcome-toast {
            position: fixed;
            top: 70px;
            right: 20px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: #fff;
            padding: 14px 18px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            opacity: 0;
            transform: translateX(40px);
            z-index: 9999;
            transition: all 0.5s ease;
            pointer-events: none;
        }

        .welcome-toast.show {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }

        .welcome-toast strong {
            font-size: 15px;
        }

        .welcome-toast p {
            margin: 0;
            font-size: 13px;
            opacity: 0.9;
        }

        /* DARK MODE */
        body.dark-mode .welcome-toast {
            background: linear-gradient(135deg, #222324, #222324);
        }

        /* ================= THEME TOGGLE ICON ================= */
        .rotate-icon {
            font-size: 1.2rem;
            transition: transform .4s ease, color .3s ease;
            will-change: transform;
        }

        /* Dark mode → icon muter + kuning */
        body.dark-mode .rotate-icon {
            transform: rotate(180deg);
            color: #facc15; /* kuning soft */
        }

        /* Light mode → posisi normal + biru */
        body:not(.dark-mode) .rotate-icon {
            transform: rotate(0deg);
            color: #60a5fa; /* biru soft */
        }
    </style>

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
{{-- <div id="welcomeNotif" class="welcome-toast">
    <strong>👋 Selamat Datang</strong>
    <p>di <b>Bundling 2026</b></p>
</div> --}}
    <div class="wrapper">
        @php
            $getSeting = DB::table('setting')->select('setting.nama_instansi', 'setting.logo')->first();
            $auth = session('user') ?? null;
            $bpjsQuickStatus = \App\Http\Controllers\AntrianPendaftaran\AntrianPendaftaranBaru::getBpjsTvStatus();
        @endphp
        <!-- Preloader -->
        {{-- <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="/img/rs.png" height="50" width="60" />
        </div> --}}


        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">

            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">

                {{-- 🚨 TOMBOL CEPAT STATUS BPJS TV --}}
                <li class="nav-item d-flex align-items-center mr-2">
                    <button type="button" id="btnQuickToggleBpjs" 
                        class="btn btn-sm px-2 py-1 {{ !empty($bpjsQuickStatus['is_gangguan']) ? 'btn-danger font-weight-bold shadow-sm' : 'btn-outline-success font-weight-bold' }}"
                        onclick="toggleBpjsQuickStatus(event)"
                        style="border-radius: 20px; font-size: 11.5px; transition: all 0.3s ease;"
                        title="Klik untuk ubah status gangguan BPJS di Layar TV Antrian">
                        <i id="quickBpjsIcon" class="fas {{ !empty($bpjsQuickStatus['is_gangguan']) ? 'fa-exclamation-triangle' : 'fa-broadcast-tower' }} mr-1"></i>
                        <span id="quickBpjsText">BPJS TV: {{ !empty($bpjsQuickStatus['is_gangguan']) ? 'GANGGUAN' : 'NORMAL' }}</span>
                    </button>
                </li>

                {{-- 🎨 DROPDOWN PENGATURAN TEMA & WARNA --}}
                <li class="nav-item dropdown mr-1">
                    <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#" title="Ganti Tema & Warna Aplikasi" id="themeDropdownBtn" role="button" aria-haspopup="true" aria-expanded="false" style="cursor: pointer;">
                        <i class="fas fa-palette text-warning" style="font-size: 1.15rem;"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right p-3 shadow-lg border-0 theme-dropdown-menu" style="width: 290px; border-radius: 12px; z-index: 1050;">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <h6 class="mb-0 font-weight-bold" style="font-size: 13px;">
                                <i class="fas fa-paint-brush mr-1 text-primary"></i> Pengaturan Tema
                            </h6>
                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="resetTheme()" title="Reset ke Default" style="font-size: 10px; border-radius: 6px;">
                                <i class="fas fa-undo mr-1"></i> Reset
                            </button>
                        </div>

                        {{-- Mode Tampilan: Terang vs Gelap --}}
                        <div class="mb-3">
                            <label class="text-muted text-uppercase mb-1 font-weight-bold d-block" style="font-size: 10px; letter-spacing: 0.5px;">Mode Tampilan</label>
                            <div class="btn-group btn-group-sm w-100" role="group">
                                <button type="button" class="btn btn-outline-secondary font-weight-bold mode-btn" id="btnModeLight" onclick="setThemeMode('light')">
                                    <i class="fas fa-sun text-warning mr-1"></i> Terang
                                </button>
                                <button type="button" class="btn btn-outline-secondary font-weight-bold mode-btn" id="btnModeDark" onclick="setThemeMode('dark')">
                                    <i class="fas fa-moon text-info mr-1"></i> Gelap
                                </button>
                            </div>
                        </div>

                        {{-- Pilihan Warna Aksen --}}
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="text-muted text-uppercase mb-0 font-weight-bold" style="font-size: 10px; letter-spacing: 0.5px;">Warna Aksen</label>
                                <small id="currentThemeLabel" class="font-weight-bold text-primary" style="font-size: 11px;">Hijau RSBW</small>
                            </div>
                            <div class="theme-swatches-grid pt-1">
                                <button type="button" class="theme-swatch" data-theme="ocean" style="background: linear-gradient(135deg, #0284c7, #0f172a);" onclick="setThemeColor('ocean', 'Biru SIMRS')" title="Biru SIMRS (Serasi Login)">
                                    <i class="fas fa-check swatch-check"></i>
                                </button>
                                <button type="button" class="theme-swatch" data-theme="emerald" style="background: #1d7969;" onclick="setThemeColor('emerald', 'Hijau RSBW')" title="Hijau RSBW">
                                    <i class="fas fa-check swatch-check"></i>
                                </button>
                                <button type="button" class="theme-swatch" data-theme="blue" style="background: #1d4ed8;" onclick="setThemeColor('blue', 'Biru Bahari')" title="Biru Bahari">
                                    <i class="fas fa-check swatch-check"></i>
                                </button>
                                <button type="button" class="theme-swatch" data-theme="purple" style="background: #6d28d9;" onclick="setThemeColor('purple', 'Ungu Modern')" title="Ungu Modern">
                                    <i class="fas fa-check swatch-check"></i>
                                </button>
                                <button type="button" class="theme-swatch" data-theme="crimson" style="background: #991b1b;" onclick="setThemeColor('crimson', 'Merah Marun')" title="Merah Marun">
                                    <i class="fas fa-check swatch-check"></i>
                                </button>
                                <button type="button" class="theme-swatch" data-theme="teal" style="background: #0f766e;" onclick="setThemeColor('teal', 'Teal Tropis')" title="Teal Tropis">
                                    <i class="fas fa-check swatch-check"></i>
                                </button>
                                <button type="button" class="theme-swatch" data-theme="midnight" style="background: #1e293b;" onclick="setThemeColor('midnight', 'Midnight Slate')" title="Midnight Slate">
                                    <i class="fas fa-check swatch-check"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </li>

                {{-- 🌙☀️ QUICK TOGGLE DARK MODE --}}
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="toggleTheme(event)" title="Klik Cepat: Mode Terang / Gelap">
                        <i id="themeIcon" class="fas fa-sun rotate-icon"></i>
                    </a>
                </li>
                {{-- USER --}}


                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                        @include('partials.avatar', ['nik' => $auth->nik ?? null, 'class' => 'img-circle', 'style' => 'width:32px;height:32px;object-fit:cover'])
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#profileModal">
                            <i class="fas fa-user-circle mr-2"></i> Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('logout') }}">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>

            </ul>
        </nav>

        
        <!-- /.navbar -->

        <!-- Profile modal (upload photo) -->
        <div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profileModalLabel">Update Foto Profil</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="/profile/upload-photo" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body text-center">
                            <div class="mb-3">
                                @include('partials.avatar', ['nik' => $auth->nik ?? null, 'id' => 'profilePreview', 'style' => 'width:120px;height:120px;object-fit:cover;border-radius:50%;'])
                            </div>
                            <div class="form-group">
                                <input type="file" accept="image/*" name="photo" id="photoInput" class="form-control-file" required>
                            </div>
                            <small class="text-muted">Format: JPG/PNG. Maks 2MB.</small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Unggah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function(){
                const input = document.getElementById('photoInput');
                const preview = document.getElementById('profilePreview');
                if(input){
                    input.addEventListener('change', function(e){
                        const f = e.target.files[0];
                        if(!f) return;
                        if(f.size > 2 * 1024 * 1024){ alert('File terlalu besar (maks 2MB)'); input.value=''; return; }
                        const reader = new FileReader();
                        reader.onload = function(ev){ preview.src = ev.target.result; }
                        reader.readAsDataURL(f);
                    });
                }
            });
        </script>



        <!-- INI MENUUU SAMPING -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            @php
                if(!isset($getSeting) || !$getSeting){
                    $getSeting = DB::table('setting')->select('logo','nama_instansi')->first();
                }
            @endphp

            <a href="{{ url('/') }}" class="brand-link">
                @if(!empty($getSeting->logo))
                    <img src="data:image/png;base64,{{ base64_encode($getSeting->logo) }}" alt="Logo"
                        class="brand-image img-circle elevation-3" style="opacity: 0.8" />
                @else
                    <img src="{{ asset('img/logo-placeholder.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: 0.8" />
                @endif

                <span class="brand-text font-weight-light">{{ $getSeting->nama_instansi ?? config('app.name') }}</span>
            </a>

            <!-- INI MENUUU SAMPING -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">


                        @include('partials.avatar', ['nik' => $auth->nik ?? null, 'class' => 'img-circle elevation-2', 'style' => 'width:35px; height:35px; object-fit:cover;'])
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">
                            @if (session()->has('user'))
                                {{ $auth->nama }}
                            @endif
                        </a>
                    </div>
                </div>
                <nav class="mt-2 sidebar-nav">
                    <ul id="sidebarnav" class="nav nav-pills nav-sidebar flex-column" data-widget="treeview"
                        role="menu" data-accordion="false">
                        {{-- MENU HOME (MONITORING SINYAL) --}}
                        <li class="nav-item">
                            <a href="{{ url('/') }}" class="nav-link">
                                <i class="nav-icon fas fa-heartbeat"></i>
                                <p>Dashboard BPJS</p>
                            </a>
                        </li>
                        
                        {{-- MENU MONITORING PERFORMA --}}
                        <li class="nav-item">
                            <a href="{{ url('/monitoring-performa') }}" class="nav-link">
                                <i class="fas fa-tachometer-alt nav-icon text-danger"></i>
                                <p>Monitoring Performa</p>
                            </a>
                        </li>
                        
                        {{-- MENU BRIDGING LIS (EX-HOME) --}}
                        <li class="nav-item">
                            <a href="{{ url('/bridging-lis') }}" class="nav-link">
                                <i class="nav-icon fas fa-th"></i>
                                <p>Bridging LIS</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/mapping-lis') }}" class="nav-link">
                                <i class="nav-icon fas fa-network-wired text-info"></i>
                                <p>Mapping LIS</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/cek-template-lab') }}" class="nav-link">
                                <i class="nav-icon fas fa-flask text-primary"></i>
                                <p>Cek Template Lab</p>
                            </a>
                        </li>
                        
                        {{-- MENU PANTAU UGD --}}
                        <li class="nav-item">
                            <a href="{{ url('/pantau-ugd') }}" class="nav-link">
                                <i class="nav-icon fas fa-ambulance"></i>
                                <p>Pantau UGD</p>
                            </a>
                        </li>
                        {{-- <li class="nav-item">
                            <a href="{{ url('/chat') }}" class="nav-link">
                                <i class="nav-icon fas fa-robot"></i>
                                <p>
                                    AI Chat
                                   
                                </p>
                            </a>
                        </li> --}}

                        {{-- MENU KEUANGAN --}}
                        @if(\App\Helpers\AksesHelper::cekAny(['/laporan-pengeluaran-harian', '/returObat', '/pembayaran-ralan', '/cari-piutang-ralan', '/cari-piutang-ranap', '/cari-bayar-piutang', '/bayar-piutang-khanza', '/cari-cob-bayar-piutang', '/cob-harian', '/piutang-harian', '/cari-bayar-umum', '/bayar-piutang-karyawan', '/invoice-asuransi', '/pasien-terdaftar', '/ralan-dokter', '/ralan-paramedis', '/ralan-dokter-paramedis', '/operasi-and-vk', '/operasi-and-vk-kso', '/ranap-dokter', '/ranap-paramedis', '/ranap-dokter-paramedis', '/periksa-radiologi', '/periksalabpa', '/jm-asuransi', '/jm-piutang-asuransi', '/ralan-dokter2', '/ralan-paramedis2', '/ralan-dokter-paramedis2', '/ranap-dokter4', '/ranap-paramedis2', '/ranap-dokter-paramedis2', '/periksa-radiologi2', '/operasi-and-vk1', '/periksalabpabulanan', '/jm-bpjs', '/ralan-dokter-umum', '/ralan-paramedis-umum', '/ralan-dokter-paramedis-umum', '/operasi-and-vk-umum', '/ranap-dokter-umum', '/ranap-paramedis-umum', '/ranap-dokter-paramedis-umum', '/periksa-radiologi-umum', '/periksalabpaumum', '/jm-umum', '/ralan-dokter-bpjs', '/ralan-paramedis-bpjs', '/ralan-dokter-paramedis-bpjs', '/ranap-dokter-bpjs', '/ranap-paramedis-bpjs', '/ranap-dokter-paramedis-bpjs', '/periksa-radiologi-bpjs', '/operasi-and-vk-bpjs', '/periksalabpabpjs', '/lab-pk']))
                        <li class="nav-header user-panel"></li>
                        <li class="nav-header">Transaksi</li>
                        @endif
                        @if(\App\Helpers\AksesHelper::cek('/lab-pk'))
                        <li class="nav-item">
                            <a href="{{ url('/lab-pk') }}" class="nav-link" target="_blank">
                                <i class="nav-icon fas fa-flask"></i>
                                <p>Laporan Lab (PK & PA)</p>
                            </a>
                        </li>
                        @endif
@if(\App\Helpers\AksesHelper::cekAny(['/laporan-pengeluaran-harian', '/returObat', '/pembayaran-ralan', '/cari-piutang-ralan', '/cari-piutang-ranap', '/cari-bayar-piutang', '/bayar-piutang-khanza', '/keuangan-piutang-belum-lunas', '/keuangan-piutang-obat-belum-lunas', '/cari-cob-bayar-piutang', '/cob-harian', '/piutang-harian', '/cari-bayar-umum', '/bayar-piutang-karyawan', '/invoice-asuransi', '/pasien-terdaftar']))
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-credit-card"></i>
                                <p>
                                    Keuangan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if(\App\Helpers\AksesHelper::cek('/laporan-pengeluaran-harian'))
<li class="nav-item">
                                    <a href="{{ url('/laporan-pengeluaran-harian') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-invoice-dollar nav-icon text-warning"></i>
                                        <p>Pengeluaran Harian</p>
                                    </a>
                                </li>
@endif
                            <li class="nav-item">
                                    <a href="{{ url('/returObat') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-pills nav-icon text-danger"></i>
                                        <p>Retur Obat</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/pembayaran-ralan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-cash-register nav-icon text-info"></i>
                                        <p>Pembayaran Ralan</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/cari-piutang-ralan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-receipt nav-icon text-primary"></i>
                                        <p>Piutang Ralan</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/cari-piutang-ranap') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-procedures nav-icon text-warning"></i>
                                        <p>Piutang Ranap</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/cari-bayar-piutang') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-money-bill-wave nav-icon text-success"></i>
                                        <p>Bayar Piutang</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/bayar-piutang-khanza') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-coins nav-icon text-warning"></i>
                                        <p>Bayar Piutang <span class="text-xs">(Khanza)</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/keuangan-piutang-belum-lunas') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hand-holding-usd nav-icon text-success"></i>
                                        <p>Pelunasan Piutang <span class="badge badge-success text-xxs">JS</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/keuangan-piutang-obat-belum-lunas') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-pills nav-icon text-success"></i>
                                        <p>Pelunasan Piutang Obat</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/cari-cob-bayar-piutang') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-handshake nav-icon text-teal"></i>
                                        <p>COB</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/cob-harian') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-calendar-check nav-icon text-teal"></i>
                                        <p>Pasien COB <span class="text-xs">(Harian)</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/piutang-harian') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-calendar-alt nav-icon text-orange"></i>
                                        <p>Pasien Piutang <span class="text-xs">(Harian)</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/cari-bayar-umum') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-wallet nav-icon text-info"></i>
                                        <p>Bayar Umum</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/bayar-piutang-karyawan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-id-badge nav-icon text-purple"></i>
                                        <p>Bayar Piutang Karyawan</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/invoice-asuransi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-medical-alt nav-icon text-danger"></i>
                                        <p>Invoice Asuransi</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/pasien-terdaftar') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-clipboard-list nav-icon text-cyan"></i>
                                        <p>Pasien Terdaftar</p>
                                    </a>
                                </li>

                            </ul>
                        </li>
@endif
                        {{-- MENU DETAIL TINDAKAN --}}
@if(\App\Helpers\AksesHelper::cekAny(['/ralan-dokter', '/ralan-paramedis', '/ralan-dokter-paramedis', '/operasi-and-vk', '/operasi-and-vk-kso', '/ranap-dokter', '/ranap-paramedis', '/ranap-dokter-paramedis', '/periksa-radiologi', '/periksalabpa', '/jm-asuransi', '/jm-piutang-asuransi']))
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-hospital-user"></i>
                                <p>
                                    Detail Tindakan <span class="text-xs">(Asuransi)</span>
                                </p>
                                <i class="right fas fa-angle-left"></i>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/ralan-dokter') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-md nav-icon text-info"></i>
                                        <p>Ralan Dokter</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ralan-paramedis') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-nurse nav-icon text-teal"></i>
                                        <p>Ralan Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ralan-dokter-paramedis') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-friends nav-icon text-primary"></i>
                                        <p>Ralan Dokter Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/operasi-and-vk') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-syringe nav-icon text-danger"></i>
                                        <p>Operasi & VK</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/operasi-and-vk-kso') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-handshake nav-icon text-warning"></i>
                                        <p>Operasi & VK (KSO)</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-dokter') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-stethoscope nav-icon text-success"></i>
                                        <p>Ranap Dokter</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-paramedis') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-heartbeat nav-icon text-pink"></i>
                                        <p>Ranap Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-dokter-paramedis') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hospital nav-icon text-indigo"></i>
                                        <p>Ranap Dokter Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/periksa-radiologi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-x-ray nav-icon text-warning"></i>
                                        <p>Periksa Radiologi</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/periksalabpa') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-microscope nav-icon text-purple"></i>
                                        <p>
                                            Periksa LAB PA
                                            <span class="badge badge-danger right">NEW</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/jm-asuransi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hand-holding-usd nav-icon text-success"></i>
                                        <p>
                                            JM Medis (Asuransi)
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/jm-piutang-asuransi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-invoice-dollar nav-icon text-info"></i>
                                        <p>
                                            JM Piutang Asuransi Murni
                                            <span class="badge badge-info right">NEW</span>
                                        </p>
                                    </a>
                                </li>
                            </ul>
                        </li>
@endif
@if(\App\Helpers\AksesHelper::cekAny(['/ralan-dokter2', '/ralan-paramedis2', '/ralan-dokter-paramedis2', '/ranap-dokter4', '/ranap-paramedis2', '/ranap-dokter-paramedis2', '/periksa-radiologi2', '/operasi-and-vk1', '/periksalabpabulanan', '/jm-bpjs']))
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-hospital-user"></i>
                                <p>
                                    Detail Tindakan <span class="text-xs">(Bulanan)</span>
                                </p>
                                <i class="right fas fa-angle-left"></i>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/ralan-dokter2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-md nav-icon text-info"></i>
                                        <p>Ralan Dokter</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ralan-paramedis2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-nurse nav-icon text-teal"></i>
                                        <p>Ralan Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ralan-dokter-paramedis2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-friends nav-icon text-primary"></i>
                                        <p>Ralan Dokter Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-dokter4') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-stethoscope nav-icon text-success"></i>
                                        <p>Ranap Dokter</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-paramedis2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-heartbeat nav-icon text-pink"></i>
                                        <p>Ranap Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-dokter-paramedis2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hospital nav-icon text-indigo"></i>
                                        <p>Ranap Dokter Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/periksa-radiologi2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-x-ray nav-icon text-warning"></i>
                                        <p>Periksa Radiologi</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/operasi-and-vk1') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-syringe nav-icon text-danger"></i>
                                        <p>Operasi & VK</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/periksalabpabulanan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-microscope nav-icon text-purple"></i>
                                        <p>
                                            Periksa LAB PA
                                            <span class="badge badge-danger right">NEW</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/jm-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hand-holding-usd nav-icon text-success"></i>
                                        <p>
                                            JM Medis (BPJS)
                                        </p>
                                    </a>
                                </li>
                            </ul>
                        </li>
@endif
                        {{-- DETAIL TINDAKAN UMUM --}}
                        @if (session('edit_registrasi') === 'true')
@if(\App\Helpers\AksesHelper::cekAny(['/ralan-dokter-umum', '/ralan-paramedis-umum', '/ralan-dokter-paramedis-umum', '/operasi-and-vk-umum', '/ranap-dokter-umum', '/ranap-paramedis-umum', '/ranap-dokter-paramedis-umum', '/periksa-radiologi-umum', '/periksalabpaumum', '/jm-umum']))
                            <li class="nav-item">{{-- menu-open --}}
                                <a href="#" class="nav-link">{{-- active --}}
                                    <i class="nav-icon fas fa-hospital-user"></i>
                                    <p>
                                        Detail Tindakan <span class="text-xs">(Umum)</span>
                                    </p>
                                    <i class="right fas fa-angle-left"></i>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ url('/ralan-dokter-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-user-md nav-icon text-info"></i>
                                            <p>Ralan Dokter <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('/ralan-paramedis-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-user-nurse nav-icon text-teal"></i>
                                            <p>Ralan Paramedis <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('/ralan-dokter-paramedis-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-user-friends nav-icon text-primary"></i>
                                            <p>Ralan Dokter Paramedis <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('/operasi-and-vk-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-syringe nav-icon text-danger"></i>
                                            <p>Operasi & VK <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('/ranap-dokter-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-stethoscope nav-icon text-success"></i>
                                            <p>Ranap Dokter <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('/ranap-paramedis-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-heartbeat nav-icon text-pink"></i>
                                            <p>Ranap Paramedis <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('/ranap-dokter-paramedis-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-hospital nav-icon text-indigo"></i>
                                            <p>Ranap Dokter Paramedis <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('/periksa-radiologi-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-x-ray nav-icon text-warning"></i>
                                            <p>Periksa Radiologi <span class="text-xs">(um)</span></p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                    <a href="{{ url('/periksalabpaumum') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-microscope nav-icon text-purple"></i>
                                        <p>
                                            Periksa LAB PA (um)
                                            <span class="badge badge-danger right">NEW</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                        <a href="{{ url('/jm-umum') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-hand-holding-usd nav-icon text-success"></i>
                                            <p>
                                                JM Medis (Umum)
                                            </p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
@endif
                        @endif
                                                {{-- DETAIL TINDAKAN BPJS --}}
@if(\App\Helpers\AksesHelper::cekAny(['/ralan-dokter-bpjs', '/ralan-paramedis-bpjs', '/ralan-dokter-paramedis-bpjs', '/ranap-dokter-bpjs', '/ranap-paramedis-bpjs', '/ranap-dokter-paramedis-bpjs', '/periksa-radiologi-bpjs', '/operasi-and-vk-bpjs', '/periksalabpabpjs', '/jm-bpjs']))
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-hospital-user"></i>
                                <p>
                                    Detail Tindakan <span class="text-xs">(BPJS)</span>
                                </p>
                                <i class="right fas fa-angle-left"></i>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/ralan-dokter-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-md nav-icon text-info"></i>
                                        <p>Ralan Dokter</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ralan-paramedis-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-nurse nav-icon text-teal"></i>
                                        <p>Ralan Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ralan-dokter-paramedis-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-friends nav-icon text-primary"></i>
                                        <p>Ralan Dokter Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-dokter-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-stethoscope nav-icon text-success"></i>
                                        <p>Ranap Dokter</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-paramedis-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-heartbeat nav-icon text-pink"></i>
                                        <p>Ranap Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/ranap-dokter-paramedis-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hospital nav-icon text-indigo"></i>
                                        <p>Ranap Dokter Paramedis</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/periksa-radiologi-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-x-ray nav-icon text-warning"></i>
                                        <p>Periksa Radiologi</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/operasi-and-vk-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-syringe nav-icon text-danger"></i>
                                        <p>Operasi & VK</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/periksalabpabpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-microscope nav-icon text-purple"></i>
                                        <p>
                                            Periksa LAB PA
                                            <span class="badge badge-danger right">NEW</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/jm-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hand-holding-usd nav-icon text-success"></i>
                                        <p>
                                            JM Medis (BPJS)
                                        </p>
                                    </a>
                                </li>
                            </ul>
                        </li>
@endif
                        {{-- MENU REKAP PENDAPATAN --}}
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>
                                    Rekap Pendapatan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/pdf-tindakan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-pdf nav-icon text-danger"></i>
                                        <p>PDF Tindakan</p>
                                    </a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a href="{{ url('/pdf-tindakan/jasdok') }}" class="nav-link" target="_blank">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Jasdok</p>
                                    </a>
                                </li> --}}
                                <li class="nav-item">
                                    <a href="{{ url('/rekap-pendapatan-bulanan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-calendar-alt nav-icon text-primary"></i>
                                        <p>Rekap Pendapatan Bulanan</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/rekap-pendapatan-harian') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-calendar-day nav-icon text-info"></i>
                                        <p>Rekap Pendapatan Harian</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/rekap-pendapatan-asuransi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-shield-alt nav-icon text-teal"></i>
                                        <p>Rekap Pendapatan Asuransi</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/rekap-pendapatan-asuransi-belum-bayar') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-invoice-dollar nav-icon text-danger"></i>
                                        <p>Asuransi Belum Bayar</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/rekap-pendapatan-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-clinic-medical nav-icon text-success"></i>
                                        <p>Rekap Pendapatan BPJS</p>
                                    </a>
                                </li>
                                @if(\App\Helpers\AksesHelper::cek('/pendapatan-alat-dokter'))
                                <li class="nav-item">
                                    <a href="{{ url('/pendapatan-alat-dokter') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-tools nav-icon text-warning"></i>
                                        <p>Rekap Alat Dokter</p>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        {{-- MENU CASEMIX --}}
                        <li class="nav-header user-panel"></li>
                        <li class="nav-header">Gabung Berkas - Tools</li>
@if(\App\Helpers\AksesHelper::cekAny(['/list-pasein-ralan', '/list-pasein-ralan2', '/list-pasein-ranap', '/list-pasein-ranap2', '/data-inacbg', '/casemix-home', '/bpjs/croscek-pasien-pulang', '/croscheck-coding', '/setting-bpjs-casemix', '/setting-kunjungan-fisio']))
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-hospital"></i>
                                <p>
                                    Case-mix
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/list-pasein-ralan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-injured nav-icon text-info"></i>
                                        <p>List Pasien Ralan</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/list-pasein-ralan2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-users nav-icon text-teal"></i>
                                        <p>List Pasien Ralan 2</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/list-pasein-ranap') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-bed nav-icon text-warning"></i>
                                        <p>List Pasien Ranap</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/list-pasein-ranap2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-procedures nav-icon text-orange"></i>
                                        <p>List Pasien Ranap 2</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/data-inacbg') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-laptop-medical nav-icon text-primary"></i>
                                        <p>Inacbg</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/bpjs/rekap-klaim-inacbg') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-invoice-dollar nav-icon text-success"></i>
                                        <p>Rekap Klaim Terkirim</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/casemix-home') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-archive nav-icon text-purple"></i>
                                        <p>Gabung Berkas</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/bpjs/croscek-pasien-pulang') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-check nav-icon text-success"></i>
                                        <p>Croscek Pasien Pulang</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/croscheck-coding') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-spell-check nav-icon text-danger"></i>
                                        <p>Cross Check Coding</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/setting-bpjs-casemix') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-layer-group nav-icon text-secondary"></i>
                                        <p>Setting Bundling</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/setting-kunjungan-fisio') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-stethoscope nav-icon text-success"></i>
                                        <p>Setting Kunjungan Fisio</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
@endif
                        {{-- MENU FARMASI --}}
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-mortar-pestle"></i>
                                <p>
                                    Farmasi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            @if (session('obat') === 'true')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ url('list-pasien-farmasi') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-file-invoice-dollar nav-icon text-warning"></i>
                                            <p>Piutang Obat & Alkes</p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('list-pasien-farmasi2') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-receipt nav-icon text-info"></i>
                                            <p>Piutang Obat & Alkes 2</p>
                                        </a>
                                    </li>
                                <li class="nav-item">
                                        <a href="{{ url('minimal-stok-obat') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-exclamation-triangle nav-icon text-danger"></i>
                                            <p>Stok Minimal Obat</p>
                                        </a>
                                    </li>
                                </ul>
                            @endif
                        </li>
                        {{-- MENU BRIGING BPJS --}}
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-file"></i>
                                <p>
                                    Bridging BPJS
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('pre-claim-validator') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-clipboard-check nav-icon text-success"></i>
                                        <p>
                                            Kroscek Klaim BPJS
                                            <span class="badge badge-success right">New</span>
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('kirim-taskid-bpjs') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-paper-plane nav-icon text-info"></i>
                                        <p>
                                            Cekin / Kirim TaskID
                                            <span class="badge badge-info right">dev</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('kirim-taskid-bpjs2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-share-square nav-icon text-teal"></i>
                                        <p>
                                            Kirim TaskID 2
                                            <span class="badge badge-info right">dev</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('update-jadwal-dokter') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-calendar-alt nav-icon text-primary"></i>
                                        <p>
                                            HFIS
                                            <span class="badge badge-info right">dev</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('sep-vclaim') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-contract nav-icon text-success"></i>
                                        <p>
                                            Simpan SEP Vclaim
                                            <span class="badge badge-info right">dev</span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('icare') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-heartbeat nav-icon text-danger"></i>
                                        <p>
                                            Icare
                                            <span class="badge badge-info right">dev</span>
                                        </p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-header user-panel"></li>
                        <li class="nav-header">Pelayanan - RM</li>
                        {{-- MENU ANTRIAN --}}
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-user"></i>
                                <p>
                                    Antrian Loket
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            @if (session('registrasi') === 'true')
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ url('anjungan-mandiri') }}" class="nav-link" target="_blank">
                                            <i class="fas fa-desktop nav-icon text-info"></i>
                                            <p>Anjungan Mandiri</p>
                                        </a>
                                    </li>
                                </ul>
                            @endif
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('antrian-pendaftaran') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-list-ol nav-icon text-primary"></i>
                                        <p>List Pendaftaran</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('antrian') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-bullhorn nav-icon text-success"></i>
                                        <p>Panggil Pasien <span class="badge bg-success">Baru</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('antrian/tv') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-tv nav-icon text-teal"></i>
                                        <p>Display TV Baru <span class="badge bg-success">Baru</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ route('antrian.status-bpjs.view') }}" class="nav-link {{ request()->is('antrian/tv/status-bpjs*') ? 'active' : '' }}">
                                        <i class="fas fa-broadcast-tower nav-icon text-warning"></i>
                                        <p>
                                            Status BPJS TV
                                            <span id="sidebarBpjsBadge" class="badge {{ !empty($bpjsQuickStatus['is_gangguan']) ? 'badge-danger' : 'badge-success' }} right">
                                                {{ !empty($bpjsQuickStatus['is_gangguan']) ? 'GANGGUAN' : 'NORMAL' }}
                                            </span>
                                        </p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('regperiksabilling') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-notes-medical nav-icon text-info"></i>
                                        <p>Reg Periksa</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('info-kamar-ruangan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-cogs nav-icon text-secondary"></i>
                                        <p>Setting Ruangan/Kamar</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('info-kamar') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-door-open nav-icon text-warning"></i>
                                        <p>Info Kamar</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('info-kamar2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-hotel nav-icon text-orange"></i>
                                        <p>Info Kamar 2</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/info-kamar3') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-mobile-alt nav-icon text-success"></i>
                                        <p>Info Kamar 3 <span class="text-xs">(MJKN)</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('info-kamar-baru') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-bed nav-icon text-teal"></i>
                                        <p>Info Kamar 4<span class="badge bg-success">Baru</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('setting-antrian') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-sliders-h nav-icon text-primary"></i>
                                        <p>Setting Antrian</p>
                                    </a>
                                </li>
                            </ul>

                        </li>
                        {{-- ANTRIAN POLI --}}
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-layer-group"></i>
                                <p>
                                    Antrian Poli
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('antrian-poli') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-desktop nav-icon text-info"></i>
                                        <p>List Display</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('setting-antrian-poli') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-cog nav-icon text-warning"></i>
                                        <p>Setting Poli</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('jadwal-dokter') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-calendar-check nav-icon text-success"></i>
                                        <p>Jadwal Dokter</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        {{-- ANTRIAN FARMASI --}}
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-pills"></i>
                                <p>
                                    Antrian Farmasi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('antrian-farmasi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-ticket-alt nav-icon text-primary"></i>
                                        <p>Ambil Antrian</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('farmasi/antrian') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-bullhorn nav-icon text-info"></i>
                                        <p>Panggil Antrian</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('antrian-farmasi/panggil') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-volume-up nav-icon text-teal"></i>
                                        <p>Panggil Antrian<span class="badge bg-success">Baru</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('antrian-farmasi-baru') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-tv nav-icon text-success"></i>
                                        <p>Display Farmasi<span class="badge bg-success">Baru</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('antrian-farmasi/display-v2') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-desktop nav-icon text-warning"></i>
                                        <p>Display Farmasi V2<span class="badge bg-success">Baru</span></p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('display-farmasi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-photo-video nav-icon text-info"></i>
                                        <p>Display TV</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/waktu-tunggu-farmasi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-stopwatch nav-icon text-danger"></i>
                                        <p>Waktu Tunggu Farmasi</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                            {{-- MENU RM --}}
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-file"></i>
                                <p>
                                    E-Rekam Medis
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('laporan-borlosetc') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-chart-pie nav-icon text-primary"></i>
                                        <p>Sensus Bulanan</p>
                                    </a>
                                </li>
                                   <li class="nav-item">
                                    <a href="{{ url('kroscek-pasien') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-check nav-icon text-success"></i>
                                        <p>Kroscek Pasien</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('kroscek-general-consent') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-signature nav-icon text-info"></i>
                                        <p>Kroscek General Consent</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('laporan-pasien') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-medical nav-icon text-teal"></i>
                                        <p>Laporan Pasien</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('laporan-operasi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-procedures nav-icon text-danger"></i>
                                        <p>Laporan Operasi</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('rm/pasien-baru-tahunan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-plus nav-icon text-success"></i>
                                        <p>Pasien Baru (Tahunan)</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('persetujuan-penolakan-tindakan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-signature nav-icon text-primary"></i>
                                        <p>Persetujuan Tindakan</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('rm/diagnosa') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-stethoscope nav-icon text-warning"></i>
                                        <p>Diagnosa Pasien</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('berkas-rm') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-folder-open nav-icon text-success"></i>
                                        <p>Berkas Pasien BPJS</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('waktu-tunggu-pasien-bayar') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-cash-register nav-icon text-info"></i>
                                        <p>Pasien Bayar</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('rawat-jalan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-walking nav-icon text-primary"></i>
                                        <p>Rawat Jalan</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('kunjungan-ralan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-calendar-day nav-icon text-cyan"></i>
                                        <p>Kunjungan Ralan</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('status-data-rm') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-tasks nav-icon text-warning"></i>
                                        <p>Status Data RM</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('pasien-pulang-ranap') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-door-open nav-icon text-success"></i>
                                        <p>Pasien Pulang Ranap</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('pasien-ranap-igd') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-ambulance nav-icon text-danger"></i>
                                        <p>Pasien Ranap IGD</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('pasien-per-episode') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-history nav-icon text-indigo"></i>
                                        <p>Pasien Per Episode</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('tabulasi-igd') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-table nav-icon text-danger"></i>
                                        <p>Tabulasi Pasien IGD</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('pasien-meninggal') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-ribbon nav-icon text-secondary"></i>
                                        <p>Pasien Meninggal</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('jumlah-pasien') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-chart-bar nav-icon text-info"></i>
                                        <p>Jumlah Pasien</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('skrining-ispa') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-head-side-mask nav-icon text-warning"></i>
                                        <p>Skrining ISPA</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('kodingan-rm') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-code nav-icon text-purple"></i>
                                        <p>Kodingan Versi RM</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        {{-- Pasien --}}
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-procedures"></i>
                                <p>
                                    Kamar
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('rawat-inap') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-procedures nav-icon text-warning"></i>
                                        <p>Rawat Inap</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('infokamarinap') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-bed nav-icon text-info"></i>
                                        <p>Info Kamar Inap</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('kamar-inap-dr') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-md nav-icon text-success"></i>
                                        <p>Rawat Inap DPJP</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-boxes"></i>
                                <p>
                                    Inventaris
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('inventaris-barang') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-print nav-icon text-teal"></i>
                                        <p>Cetak Inventaris</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-microscope"></i>
                                <p>Laboratorium
                                <i class="right fas fa-angle-left"></i>
                                        </p>
                                </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('laboratorium') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-vial nav-icon text-danger"></i>
                                        <p>Pemeriksaan LAB</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                       <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-fingerprint"></i>
                                <p>
                                    Biometrik
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('biometrik.rajal.index') }}" class="nav-link">
                                        <i class="fas fa-fingerprint nav-icon text-info"></i>
                                        <p>Biometrik Rajal</p>
                                    </a>
                                </li>
                                {{-- kalau ada tambahan submenu, tinggal taruh di sini --}}
                                <li class="nav-item">
                                    <a href="{{ route('biometrik.ranap.index') }}" class="nav-link">
                                        <i class="fas fa-fingerprint nav-icon text-warning"></i>
                                        <p>Biometrik Ranap</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('biometrik.rajal.listSuratRj') }}" class="nav-link">
                                        <i class="fas fa-list nav-icon text-teal"></i>
                                        <p>List Biometrik Rajal</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('biometrik.rajal.create') }}" class="nav-link">
                                        <i class="fas fa-edit nav-icon text-primary"></i>
                                        <p>Input SEP Biom Rajal</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('biometrik.ranap.listSuratRi') }}" class="nav-link">
                                        <i class="fas fa-clipboard-list nav-icon text-orange"></i>
                                        <p>List Biometrik Ranap</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('biometrik.ranap.create') }}" class="nav-link">
                                        <i class="fas fa-file-medical nav-icon text-success"></i>
                                        <p>Input SEP Biom Ranap</p>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-mobile-alt"></i>
                                <p>
                                    M-JKN
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                <li class="nav-item">
                                    <a href="{{ url('/mjkn') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-mobile-alt nav-icon text-success"></i>
                                        <p>Ambil Antrean M-JKN</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/mjkn/taskid') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-tasks nav-icon text-info"></i>
                                        <p>Task ID BPJS</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/bpjs/mjkn/antrean') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-paper-plane nav-icon text-primary"></i>
                                        <p>Kirim Task Id M-JKN</p>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="nav-header user-panel"></li>
                        <li class="nav-header">Komunikasi</li>
                        <li class="nav-item">
                            <a href="{{ url('/chat') }}" class="nav-link">
                                <i class="nav-icon fas fa-comments"></i>
                                <p>Real-time Chat</p>
                            </a>
                        </li>
                        <li class="nav-header user-panel"></li>
                        <li class="nav-header">Tools - Keperawatan</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-utensils"></i>
                                <p>
                                    Pelayanan Gizi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/gizi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-utensils nav-icon text-warning"></i>
                                        <p>Data Diet Pasien</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-md"></i>
                                <p>
                                    Urologi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/urologi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-x-ray nav-icon text-teal"></i>
                                        <p>Urologi USG</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-lungs"></i>
                                <p>
                                    Skrining TBC
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/skriningtbc') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-lungs-virus nav-icon text-danger"></i>
                                        <p>Skrining TBC</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/skrining-tbc') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-medical-alt nav-icon text-warning"></i>
                                        <p>Data Skrining TBC</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        {{-- MENU KEPERAWATAN --}}
                        <li class="nav-item">{{-- menu-open --}}
                            <a href="#" class="nav-link">{{-- active --}}
                                <i class="nav-icon fas fa-user-nurse"></i>
                                <p>
                                    Keperawatan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('home-keperawatan') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-nurse nav-icon text-pink"></i>
                                        <p>Kegiatan Keperawtan</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/pasien-lebih-dari-1') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-user-injured nav-icon text-warning"></i>
                                        <p>Pasien >1 Berobat</p>
                                    </a>
                                </li>
                            </ul>
                            
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-diagnoses"></i>
                                <p>
                                    Fisioterapi
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/fisioterapi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-running nav-icon text-success"></i>
                                        <p>Pasien Fisioterapi</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/antrian-fisioterapi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-bullhorn nav-icon text-info"></i>
                                        <p>Panggil Pasien</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/display-fisioterapi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-tv nav-icon text-teal"></i>
                                        <p>Display Panggilan</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/setting-kunjungan-fisio') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-sliders-h nav-icon text-warning"></i>
                                        <p>Setting Kunjungan Fisio</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-flask"></i>
                                <p>
                                    Laporan Lab
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/laporan-lab/anti-hiv') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-ribbon nav-icon text-danger"></i>
                                        <p>Pasien HIV</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('/lab/gambaran-darah-tepi') }}" class="nav-link">
                                        <i class="fas fa-tint nav-icon text-red"></i>
                                        <p>Gambaran Darah Tepi</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-file-invoice"></i>
                                <p>
                                Pemesanan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/pemesanan-farmasi') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-truck-loading nav-icon text-info"></i>
                                        <p>Pemesanan Farmasi</p>
                                    </a>
                                </li>
                            <li class="nav-item">
                                    <a href="{{ url('/belanja') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-shopping-cart nav-icon text-success"></i>
                                        <p>Rencana Belanja Farmasi</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>
                                    PKPA
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('pkpa.monitoring') }}" class="nav-link">
                                        <i class="fas fa-user-graduate nav-icon text-purple"></i>
                                        <p>Monitoring PKPA</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-envelope-open-text"></i>
                                <p>
                                    Surat-Surat
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/listnama') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-envelope nav-icon text-info"></i>
                                        <p>List Nama Pasien</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- MENU KASIR --}}
                        <li class="nav-header">Kasir</li>
                        <li class="nav-item">
                            <a href="{{ url('/list-nama-kasir') }}" class="nav-link">
                                <i class="nav-icon fas fa-cash-register"></i>
                                <p>Rincian Kasir</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('/mapping-penjamin-kasir') }}" class="nav-link">
                                <i class="nav-icon fas fa-tasks"></i>
                                <p>Mapping Penjamin Kasir</p>
                            </a>
                        </li>

                        {{-- MENU KEPEGAWAIAN --}}
                        <li class="nav-header user-panel"></li>
                        <li class="nav-header">Kepegawaian</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>
                                    Kepegawaian
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ url('/berkas-pegawai') }}" class="nav-link" target="_blank">
                                        <i class="fas fa-file-upload nav-icon text-danger"></i>
                                        <p>Upload Berkas Pegawai
                                            <span class="badge badge-danger right">NEW</span>
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('berkas.pegawai.semua') }}" class="nav-link">
                                        <i class="fas fa-folder-open nav-icon text-primary"></i>
                                        <p>Semua Berkas Pegawai</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item mt-5">
                        </li>

                        @if(session('user') && session('user')->nik == '01091999')
                        <li class="nav-header user-panel"></li>
                        <li class="nav-header">Pengaturan Admin</li>
                        <li class="nav-item">
                            <a href="{{ route('akses.bundling') }}" class="nav-link">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>Akses Bundling</p>
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a href="{{ route('ai.user') }}" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>User Bundling</p>
                            </a>
                        </li> -->
                        @endif

                        <li class="nav-item mt-5">
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- INI MENUUU SAMPING -->

        <!-- KONTENT UTAMA -->
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-0">
                        <div class="col-sm-6">
                            <h3 class="m-0">@yield('title')</h3>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">@yield('title')</a></li>
                            </ol>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.container-fluid -->
            </div>
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            @yield('konten')
                            
                            {{-- 🧩 Konten halaman tambahan --}}
                            <main class="p-0,5">
                                @yield('content')
                            </main>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- KONTENT UTAMA -->

        <footer class="main-footer footer-animal">
            {{-- <div class="butterfly">🦋</div> --}}


            <strong>Template &copy; By
                <a href="https://rsbumiwaras.co.id/">Rs Bumi Waras</a>.
            </strong>

            <!-- KUCING JALAN -->
            {{-- <div class="cat-walk">🐈</div> --}}

            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 11.2.0
            </div>
        </footer>


        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
        </aside>
    </div>

    <script src="/plugins/jquery-ui/jquery-ui.min.js"></script>
    <script>
        $.widget.bridge("uibutton", $.ui.button);
    </script>
    <script src="/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/plugins/chart.js/Chart.min.js"></script>
    <script src="/plugins/sparklines/sparkline.js"></script>
    <script src="/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <script src="/plugins/jquery-knob/jquery.knob.min.js"></script>
    <script src="/plugins/moment/moment.min.js"></script>
    <script src="/plugins/daterangepicker/daterangepicker.js"></script>
    <script src="/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="/plugins/summernote/summernote-bs4.min.js"></script>
    <script src="/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <script src="/dist/js/adminlte.js" defer></script>
    <script src="/dist/js/pages/dashboard.js" defer></script>
    <script src="/js/sidebarmenu.js" defer></script>
    <script src="/plugins/sweetalert2/sweetalert2.min.js" defer></script>
    {{-- DUALIST --}}
    {{-- TEST --}}


    <script>
        $(document).ready(function() {
            $('.product-image-thumb').on('click', function() {
                var $image_element = $(this).find('img')
                $('.product-image').prop('src', $image_element.attr('src'))
                $('.product-image-thumb.active').removeClass('active')
                $(this).addClass('active')
            })
        })
        $(function() {
            bsCustomFileInput.init();
        });

        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
    @include('layout.component.allert')

    {{-- ================= SYSTEM PENGATURAN TEMA & WARNA ================= --}}
    <script>
    const THEME_NAMES = {
        ocean: 'Biru SIMRS (Serasi Login)',
        emerald: 'Hijau RSBW',
        blue: 'Biru Bahari',
        purple: 'Ungu Modern',
        crimson: 'Merah Marun',
        teal: 'Teal Tropis',
        midnight: 'Midnight Slate'
    };

    function applyTheme(mode, color) {
        mode = mode || localStorage.getItem('theme_mode') || localStorage.getItem('theme') || 'light';
        color = color || localStorage.getItem('theme_color') || 'ocean';
        if (color === 'emerald' && !localStorage.getItem('theme_color_customized')) {
            color = 'ocean';
            localStorage.setItem('theme_color', 'ocean');
        }

        const isDark = (mode === 'dark');

        // Apply classes to both html and body
        if (isDark) {
            document.documentElement.classList.add('dark-mode');
            if (document.body) document.body.classList.add('dark-mode');
        } else {
            document.documentElement.classList.remove('dark-mode');
            if (document.body) document.body.classList.remove('dark-mode');
        }

        document.documentElement.setAttribute('data-theme-color', color);
        if (document.body) document.body.setAttribute('data-theme-color', color);

        // Update Quick Icon
        const icon = document.getElementById('themeIcon');
        if (icon) {
            icon.classList.remove('fa-sun', 'fa-moon');
            icon.classList.add(isDark ? 'fa-moon' : 'fa-sun');
        }

        // Update Mode Buttons in dropdown
        const btnLight = document.getElementById('btnModeLight');
        const btnDark = document.getElementById('btnModeDark');
        if (btnLight && btnDark) {
            btnLight.classList.toggle('active', !isDark);
            btnDark.classList.toggle('active', isDark);
        }

        // Update Swatches in dropdown
        document.querySelectorAll('.theme-swatch').forEach(el => {
            const swatchTheme = el.getAttribute('data-theme');
            el.classList.toggle('active', swatchTheme === color);
        });

        // Update Color Label
        const label = document.getElementById('currentThemeLabel');
        if (label) {
            label.textContent = THEME_NAMES[color] || 'Hijau RSBW';
        }
    }

    function toggleTheme(e) {
        if (e) e.preventDefault();
        const currentMode = localStorage.getItem('theme_mode') || localStorage.getItem('theme') || 'light';
        const newMode = (currentMode === 'dark') ? 'light' : 'dark';
        setThemeMode(newMode);
    }

    function setThemeMode(mode) {
        localStorage.setItem('theme_mode', mode);
        localStorage.setItem('theme', mode);
        applyTheme(mode, null);
    }

    function setThemeColor(color, labelText) {
        localStorage.setItem('theme_color', color);
        localStorage.setItem('theme_color_customized', 'true');
        applyTheme(null, color);
    }

    function resetTheme() {
        localStorage.setItem('theme_mode', 'light');
        localStorage.setItem('theme', 'light');
        localStorage.setItem('theme_color', 'ocean');
        localStorage.removeItem('theme_color_customized');
        applyTheme('light', 'ocean');
    }

    document.addEventListener('DOMContentLoaded', () => {
        applyTheme();
    });
    </script>


    {{-- notif login --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (!sessionStorage.getItem("welcome_shown")) {
                const notif = document.getElementById("welcomeNotif");

                setTimeout(() => {
                    notif.classList.add("show");
                }, 500);

                setTimeout(() => {
                    notif.classList.remove("show");
                }, 4500);

                sessionStorage.setItem("welcome_shown", "yes");
            }
        });
    </script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}'
            });
        @endif
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: '{{ $errors->first() }}'
            });
        @endif
    });
</script>

{{-- ⚡ SCRIPT CEPAT STATUS BPJS TV --}}
<script>
    function toggleBpjsQuickStatus(e) {
        if (e) e.preventDefault();

        const btn = document.getElementById('btnQuickToggleBpjs');
        const text = document.getElementById('quickBpjsText');

        const isCurrentlyGangguan = text ? text.innerText.includes('GANGGUAN') : false;
        const confirmTitle = isCurrentlyGangguan 
            ? 'Kembalikan TV ke Mode Normal?' 
            : 'Aktifkan Mode Gangguan BPJS di TV?';
        const confirmText = isCurrentlyGangguan 
            ? 'TV Antrian akan kembali menampilkan daftar antrian loket biasa.' 
            : 'TV Antrian (http://localhost/antrian/tv) akan menampilkan pemberitahuan layar penuh.';
        const confirmBtnColor = isCurrentlyGangguan ? '#28a745' : '#d33';
        const confirmBtnText = isCurrentlyGangguan ? 'Ya, Normal Kembali' : 'Ya, Aktifkan Gangguan!';

        Swal.fire({
            title: confirmTitle,
            text: confirmText,
            icon: isCurrentlyGangguan ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonColor: confirmBtnColor,
            confirmButtonText: confirmBtnText,
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...';
                }

                fetch("{{ route('antrian.status-bpjs.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        syncQuickNavbarBtn(data.is_gangguan);

                        Swal.fire({
                            icon: 'success',
                            title: 'Status TV Berhasil Diubah!',
                            text: data.message,
                            timer: 2500,
                            showConfirmButton: false
                        });

                        // Jika saat ini di halaman status-bpjs, sync tampilan form
                        if (typeof applyVisualStatus === 'function') {
                            applyVisualStatus(data.is_gangguan, data.data);
                        }
                    } else {
                        throw new Error(data.message || 'Gagal mengubah status');
                    }
                })
                .catch(err => {
                    console.error(err);
                    syncQuickNavbarBtn(isCurrentlyGangguan);
                    Swal.fire('Gagal', 'Terjadi kesalahan sistem saat mengubah status.', 'error');
                });
            }
        });
    }

    function syncQuickNavbarBtn(isGangguan) {
        const btn = document.getElementById('btnQuickToggleBpjs');
        const sidebarBadge = document.getElementById('sidebarBpjsBadge');

        if (btn) {
            btn.disabled = false;
            if (isGangguan) {
                btn.className = 'btn btn-sm px-2 py-1 btn-danger font-weight-bold shadow-sm';
                btn.innerHTML = '<i id="quickBpjsIcon" class="fas fa-exclamation-triangle mr-1"></i> <span id="quickBpjsText">BPJS TV: GANGGUAN</span>';
            } else {
                btn.className = 'btn btn-sm px-2 py-1 btn-outline-success font-weight-bold';
                btn.innerHTML = '<i id="quickBpjsIcon" class="fas fa-broadcast-tower mr-1"></i> <span id="quickBpjsText">BPJS TV: NORMAL</span>';
            }
        }

        if (sidebarBadge) {
            if (isGangguan) {
                sidebarBadge.className = 'badge badge-danger right';
                sidebarBadge.innerText = 'GANGGUAN';
            } else {
                sidebarBadge.className = 'badge badge-success right';
                sidebarBadge.innerText = 'NORMAL';
            }
        }
    }
</script>
@stack('scripts')

</body>

</html>
