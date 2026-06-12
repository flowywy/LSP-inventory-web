<aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <h4 class="logo-title">ATK JWP</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </i>
        </div>
    </div>

    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">

                <li class="nav-item static-item">
                    <a class="nav-link static-item disabled" href="#" tabindex="-1">
                        <span class="default-icon">Menu</span>
                        <span class="mini-icon">-</span>
                    </a>
                </li>

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="icon">
                            <svg width="20" viewBox="0 0 24 24" fill="none" class="icon-20">
                                <path opacity="0.4" d="M16.0756 2H19.4616C20.8639 2 22.0001 3.14585 22.0001 4.55996V7.97452C22.0001 9.38864 20.8639 10.5345 19.4616 10.5345H16.0756C14.6734 10.5345 13.5371 9.38864 13.5371 7.97452V4.55996C13.5371 3.14585 14.6734 2 16.0756 2Z" fill="currentColor"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.53852 2H7.92449C9.32676 2 10.463 3.14585 10.463 4.55996V7.97452C10.463 9.38864 9.32676 10.5345 7.92449 10.5345H4.53852C3.13626 10.5345 2 9.38864 2 7.97452V4.55996C2 3.14585 3.13626 2 4.53852 2Z" fill="currentColor"/>
                                <path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M4.53852 13.4655H7.92449C9.32676 13.4655 10.463 14.6114 10.463 16.0255V19.44C10.463 20.8541 9.32676 22 7.92449 22H4.53852C3.13626 22 2 20.8541 2 19.44V16.0255C2 14.6114 3.13626 13.4655 4.53852 13.4655Z" fill="currentColor"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.0756 13.4655H19.4616C20.8639 13.4655 22.0001 14.6114 22.0001 16.0255V19.44C22.0001 20.8541 20.8639 22 19.4616 22H16.0756C14.6734 22 13.5371 20.8541 13.5371 19.44V16.0255C13.5371 14.6114 14.6734 13.4655 16.0756 13.4655Z" fill="currentColor"/>
                            </svg>
                        </i>
                        <span class="item-name">Dashboard</span>
                    </a>
                </li>

                {{-- Persediaan Barang --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}"
                        href="{{ route('inventory.index') }}">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.4" d="M3 7.5L12 2.5L21 7.5V16.5L12 21.5L3 16.5V7.5Z" fill="currentColor"/>
                                <path d="M12 12L21 7.5L12 2.5L3 7.5L12 12Z" fill="currentColor"/>
                            </svg>
                        </i>
                        <span class="item-name">Persediaan Barang</span>
                    </a>
                </li>

                {{-- Master Data --}}
                @php
                    $masterActive = request()->routeIs('master-data.kategori-barang.*')
                        || request()->routeIs('master-data.daftar-barang.*')
                        || request()->routeIs('master-data.manajemen-pengguna.*');
                @endphp
                <li class="nav-item">
                    <a class="nav-link {{ $masterActive ? 'active' : '' }}"
                        data-bs-toggle="collapse"
                        href="#master-data"
                        role="button"
                        aria-expanded="{{ $masterActive ? 'true' : 'false' }}"
                        aria-controls="master-data">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.4" d="M16.191 2H7.81C4.77 2 3 3.78 3 6.83V17.16C3 20.26 4.77 22 7.81 22H16.191C19.28 22 21 20.26 21 17.16V6.83C21 3.78 19.28 2 16.191 2Z" fill="currentColor"/>
                                <path d="M8 7.5H16M8 11.5H16M8 15.5H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </i>
                        <span class="item-name">Master Data</span>
                        <i class="right-icon">
                            <svg class="icon-18" xmlns="http://www.w3.org/2000/svg" width="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ $masterActive ? 'show' : '' }}" id="master-data" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('master-data.kategori-barang.*') ? 'active' : '' }}"
                                href="{{ route('master-data.kategori-barang.index') }}">
                                <i class="sidenav-mini-icon">K</i>
                                <span class="item-name">Kategori Barang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('master-data.daftar-barang.*') ? 'active' : '' }}"
                                href="{{ route('master-data.daftar-barang.index') }}">
                                <i class="sidenav-mini-icon">B</i>
                                <span class="item-name">Daftar Barang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('master-data.manajemen-pengguna.*') ? 'active' : '' }}"
                                href="{{ route('master-data.manajemen-pengguna.index') }}">
                                <i class="sidenav-mini-icon">P</i>
                                <span class="item-name">Kelola Pengguna</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Laporan --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                        href="{{ route('reports.index') }}">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.4" d="M16.191 2H7.81C4.77 2 3 3.78 3 6.83V17.16C3 20.26 4.77 22 7.81 22H16.191C19.28 22 21 20.26 21 17.16V6.83C21 3.78 19.28 2 16.191 2Z" fill="currentColor"/>
                                <path d="M8 8H16M8 12H16M8 16H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </i>
                        <span class="item-name">Laporan</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="sidebar-footer"></div>
</aside>

{{--
============================================================
NOTE: Semua CSS dan JS override warna brand sudah dipusatkan
di layouts/app.blade.php (SETELAH semua link CSS Hope UI)
sehingga specificity terjamin. Tidak ada duplikasi di sini.
============================================================
--}}
