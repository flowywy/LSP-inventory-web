<nav class="nav navbar navbar-expand-lg navbar-light iq-navbar">
    <div class="container-fluid navbar-inner">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <h4 class="logo-title">ATK JeWePe</h4>
        </a>

        {{-- Tombol toggle sidebar --}}
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20px" class="icon-20" viewBox="0 0 24 24">
                    <path fill="currentColor"
                        d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" />
                </svg>
            </i>
        </div>

        {{-- Dropdown user kanan atas --}}
        <div class="collapse navbar-collapse">
            <ul class="mb-2 navbar-nav ms-auto align-items-center navbar-list mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="py-0 nav-link d-flex align-items-center" href="#"
                        data-bs-toggle="dropdown">
                        <div class="me-2">
                            <img src="{{ asset('hope-ui/assets/images/avatars/01.png') }}"
                                 alt="{{ auth()->user()->username ?? 'Admin' }}"
                                 class="rounded-circle border border-2 border-white shadow-sm"
                                 style="width:40px;height:40px;object-fit:cover;">
                        </div>
                        <div class="caption ms-1 d-none d-md-block">
                            <h6 class="mb-0 caption-title">
                                {{ auth()->user()->username ?? 'Admin' }}
                            </h6>
                            <p class="mb-0 caption-sub-title">Administrator</p>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                Profil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.password') }}">
                                Ubah Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>

    </div>
</nav>