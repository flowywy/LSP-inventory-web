<!doctype html>
<html lang="id" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>@yield('title', 'Sistem Inventaris ATK')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('hope-ui/assets/css/core/libs.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('hope-ui/assets/vendor/aos/dist/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('hope-ui/assets/css/hope-ui.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('hope-ui/assets/css/custom.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('hope-ui/assets/css/dark.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('hope-ui/assets/css/customizer.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('hope-ui/assets/css/rtl.min.css') }}" />

    @stack('styles')

    {{--
    ============================================================
    GLOBAL BRAND OVERRIDES
    Diletakkan SETELAH semua CSS Hope UI agar specificity menang.
    Kombinasi CSS + MutationObserver JS memastikan warna tetap
    benar meski Hope UI inject inline style via JavaScript-nya.
    ============================================================
    --}}
    <style>
        :root {
            --brand:        #DB5363;
            --brand-hover:  #c4404f;
            --brand-soft:   rgba(219, 83, 99, 0.10);
            --btn-add:      #366AF0;
            --btn-add-hover:#2857d6;
        }

        /* ─── Tombol Primary ─────────────────────────── */
        .btn-primary,
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: var(--btn-add) !important;
            border-color:     var(--btn-add) !important;
            color: #fff !important;
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--btn-add-hover) !important;
            border-color:     var(--btn-add-hover) !important;
        }
        .btn-outline-primary {
            border-color: var(--btn-add) !important;
            color:        var(--btn-add) !important;
        }
        .btn-outline-primary:hover {
            background-color: var(--btn-add) !important;
            color: #fff !important;
        }
        .badge.bg-primary { background-color: var(--btn-add) !important; }

        /* ─── Page Header ────────────────────────────── */
        .iq-navbar-header {
            background: var(--brand) !important;
            position: relative;
            overflow: hidden;
        }
        .iq-navbar-header .iq-header-img { display: none !important; }
        .iq-navbar-header h1,
        .iq-navbar-header h2,
        .iq-navbar-header p   { color: #fff !important; }
        .iq-navbar-header .breadcrumb-item,
        .iq-navbar-header .breadcrumb-item a,
        .iq-navbar-header .breadcrumb-item.active { color: rgba(255,255,255,0.8) !important; }

        /* ─── SIDEBAR: Active State ──────────────────── */
        /*
         * Kita pakai seluruh kemungkinan selector Hope UI supaya CSS-nya
         * memenangkan specificity battle. Kombinasi ini + JS MutationObserver
         * di bawah menutup semua celah.
         */
        .sidebar .nav-link.active,
        .sidebar .nav-link.active:hover,
        .sidebar .nav-link.active:focus,
        .sidebar .nav-link.active:active,
        .sidebar-default .nav-link.active,
        .sidebar-default .nav-link.active:hover,
        .sidebar-white .nav-link.active,
        .sidebar-base .nav-link.active,
        .iq-sidebar-menu .nav-link.active,
        .iq-sidebar-menu .nav-link.active:hover,
        aside.sidebar .nav-link.active,
        aside.sidebar .nav-link.active:hover,
        .sidebar .iq-main-menu .nav-link.active,
        .sidebar .iq-main-menu .nav-link.active:hover,
        .sidebar .sub-nav .nav-link.active,
        .sidebar .sub-nav .nav-link.active:hover {
            background-color: var(--brand) !important;
            background:       var(--brand) !important;
            color:            #fff !important;
            box-shadow:       none !important;
            outline:          none !important;
        }

        /* Teks & ikon di dalam link active */
        .sidebar .nav-link.active .icon,
        .sidebar .nav-link.active .icon svg,
        .sidebar .nav-link.active .item-name,
        .sidebar .nav-link.active .right-icon,
        .sidebar .nav-link.active .right-icon svg,
        .sidebar .nav-link.active i,
        .sidebar .iq-main-menu .nav-link.active .icon svg,
        .sidebar .iq-main-menu .nav-link.active .item-name,
        .sidebar .sub-nav .nav-link.active .item-name {
            color: #fff !important;
            fill: #fff !important;
        }

        /* SVG path di dalam link active */
        .sidebar .nav-link.active .icon svg path,
        .sidebar .nav-link.active .icon svg circle,
        .sidebar .nav-link.active .icon svg rect,
        .sidebar .sub-nav .nav-link.active .icon svg path {
            fill:   #fff !important;
            stroke: #fff !important;
            color:  #fff !important;
        }

        /* ─── SIDEBAR: aria-expanded (collapse trigger) ─ */
        /*
         * Hope UI memberi warna biru pada <a> yang memiliki
         * data-bs-toggle="collapse" saat expanded.
         * Rule ini menutup celah tersebut.
         */
        .sidebar .nav-link[aria-expanded],
        .sidebar .nav-link[data-bs-toggle="collapse"] {
            color: inherit;
        }

        /* Saat expanded tapi BUKAN active → brand soft hover */
        .sidebar .nav-link[aria-expanded="true"]:not(.active),
        .sidebar .nav-link[data-bs-toggle="collapse"]:not(.active):not(.collapsed):not(.static-item) {
            background-color: var(--brand-soft) !important;
            color: var(--brand) !important;
        }
        .sidebar .nav-link[aria-expanded="true"]:not(.active) .item-name,
        .sidebar .nav-link[aria-expanded="true"]:not(.active) .right-icon svg {
            color: var(--brand) !important;
        }
        .sidebar .nav-link[aria-expanded="true"]:not(.active) .icon svg path,
        .sidebar .nav-link[aria-expanded="true"]:not(.active) .icon svg circle {
            fill: var(--brand) !important;
        }

        /* Saat expanded DAN active → brand solid merah */
        .sidebar .nav-link[aria-expanded="true"].active,
        .sidebar .nav-link.active[aria-expanded="true"] {
            background-color: var(--brand) !important;
            background:       var(--brand) !important;
            color:            #fff !important;
        }

        /* ─── SIDEBAR: Hover (non-active) ────────────── */
        .sidebar .nav-link:not(.active):not(.static-item):not(:disabled):hover {
            background-color: var(--brand-soft) !important;
            color: var(--brand) !important;
        }

        /* ─── SIDEBAR: Focus / Active click reset ─────── */
        .sidebar .nav-link:focus,
        .sidebar .nav-link:focus-visible {
            box-shadow: none !important;
            outline: none !important;
        }

        /* ─── Tabel ───────────────────────────────────── */
        .table thead th {
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        /* ─── Footer ──────────────────────────────────── */
        .footer { background: #fff; border-top: 1px solid #f0f0f0; }

        /* ─── Logo Title ─────────────────────────────── */
        .logo-title,
        .navbar-brand .logo-title,
        .sidebar-header .logo-title {
            color: var(--brand) !important;
        }

        /* ─── NAVBAR: Profile & Dropdown Overrides ───── */
        /* Hapus semua biru dari dropdown Hope UI */
        .navbar .dropdown-item:hover,
        .navbar .dropdown-item:focus,
        .iq-navbar .dropdown-item:hover,
        .iq-navbar .dropdown-item:focus,
        .topbar .dropdown-item:hover,
        .topbar .dropdown-item:focus {
            background-color: var(--brand-soft) !important;
            color: var(--brand) !important;
        }

        .navbar .dropdown-item.active,
        .navbar .dropdown-item:active,
        .iq-navbar .dropdown-item.active,
        .iq-navbar .dropdown-item:active,
        .topbar .dropdown-item.active,
        .topbar .dropdown-item:active {
            background-color: var(--brand) !important;
            color: #fff !important;
        }

        /* Tombol profile / toggle navbar */
        .navbar .nav-item .nav-link:hover,
        .iq-navbar .nav-item .nav-link:hover,
        .topbar .nav-item .nav-link:hover {
            color: var(--brand) !important;
        }

        /* Icon / badge di navbar */
        .navbar .btn-icon:hover,
        .iq-navbar .btn-icon:hover {
            background-color: var(--brand-soft) !important;
            color: var(--brand) !important;
        }

        /* Focus ring biru → brand */
        .navbar .nav-link:focus,
        .iq-navbar .nav-link:focus,
        .navbar .btn:focus,
        .iq-navbar .btn:focus {
            box-shadow: 0 0 0 3px rgba(219, 83, 99, 0.2) !important;
            outline: none !important;
        }

        /* Active state toggle (misal notifikasi / search ditekan) */
        .navbar .nav-link.active,
        .iq-navbar .nav-link.active {
            color: var(--brand) !important;
        }

        /* Hope UI spesifik: iq-nav-user avatar border active */
        .iq-nav-user.active,
        .iq-nav-user:hover {
            border-color: var(--brand) !important;
        }

        /* Dropdown menu border top accent */
        .navbar .dropdown-menu,
        .iq-navbar .dropdown-menu {
            border-top: 2px solid var(--brand) !important;
        }

        /* Avatar / profile circle: hapus blue ring */
        .navbar .avatar,
        .iq-navbar .avatar {
            border: 2px solid var(--brand) !important;
        }
    </style>
</head>
<body>

    {{--
    ============================================================
    GUARD LAYER: middleware 'auth' di web.php adalah perlindungan
    utama. Ini adalah lapisan ke-2 sebagai fallback JS.
    ============================================================
    --}}
    @guest
        <script>window.location.replace("{{ route('login') }}");</script>
    @endguest

    <div id="loading">
        <div class="loader simple-loader">
            <div class="loader-body"></div>
        </div>
    </div>

    @include('partials.sidebar')

    <main class="main-content">
        <div class="position-relative iq-banner">
            @include('partials.navbar')
            @yield('page-header')
        </div>
        @yield('content')
        @include('partials.footer')
    </main>

    @include('partials.scripts')

    {{--
    ============================================================
    BRAND ENFORCER JS
    Hope UI kadang inject inline-style via JS-nya sendiri setelah
    DOMContentLoaded, sehingga mengalahkan CSS kita.
    Solusinya: pakai MutationObserver yang terus mengawasi perubahan
    atribut 'style' & 'class' pada semua .nav-link, lalu paksa ulang
    warna brand setiap kali ada perubahan.
    ============================================================
    --}}
    <script>
    (function () {
        var BRAND     = '#DB5363';
        var BRAND_SOFT_BG = 'rgba(219,83,99,0.1)';

        function applyBrand() {
            // Active links → brand merah
            document.querySelectorAll('.sidebar .nav-link.active').forEach(function (el) {
                el.style.setProperty('background-color', BRAND, 'important');
                el.style.setProperty('background',       BRAND, 'important');
                el.style.setProperty('color',            '#fff', 'important');

                el.querySelectorAll('svg path, svg circle, svg rect').forEach(function (p) {
                    p.style.setProperty('fill',   '#fff', 'important');
                    p.style.setProperty('stroke', '#fff', 'important');
                });
                el.querySelectorAll('.item-name, .right-icon, .right-icon svg').forEach(function (t) {
                    t.style.setProperty('color', '#fff', 'important');
                });
            });

            // Expanded (aria-expanded=true) tapi BUKAN active → brand soft
            document.querySelectorAll('.sidebar .nav-link[aria-expanded="true"]:not(.active)').forEach(function (el) {
                el.style.setProperty('background-color', BRAND_SOFT_BG, 'important');
                el.style.setProperty('color',            BRAND,         'important');
            });
        }

        // Jalankan segera setelah DOM siap
        document.addEventListener('DOMContentLoaded', function () {
            applyBrand();

            // Jalankan lagi setelah Hope UI selesai inisialisasi
            setTimeout(applyBrand, 100);
            setTimeout(applyBrand, 300);
            setTimeout(applyBrand, 600);

            // MutationObserver: awasi perubahan class/style pada sidebar
            var sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                var observer = new MutationObserver(function (mutations) {
                    var relevant = mutations.some(function (m) {
                        return m.type === 'attributes' &&
                               (m.attributeName === 'class' || m.attributeName === 'style' || m.attributeName === 'aria-expanded');
                    });
                    if (relevant) { applyBrand(); }
                });

                observer.observe(sidebar, {
                    subtree: true,
                    attributes: true,
                    attributeFilter: ['class', 'style', 'aria-expanded']
                });
            }
        });

        // Navbar dropdown: override active/hover color on click
        document.addEventListener('click', function(e) {
            var item = e.target.closest('.dropdown-item');
            if (item) {
                // Reset semua item di dropdown ini
                var menu = item.closest('.dropdown-menu');
                if (menu) {
                    menu.querySelectorAll('.dropdown-item').forEach(function(el) {
                        el.style.removeProperty('background-color');
                        el.style.removeProperty('color');
                    });
                }
            }
        });

    })();
    </script>

    @stack('scripts')
</body>
</html>
