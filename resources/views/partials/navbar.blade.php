<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0 wow fadeIn" data-wow-delay="0.1s">
    <a href="/" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
        <img src="{{ asset('storage/' . $sites->logo) }}" alt="Logo" style="height:75px; width:140px;">
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="/" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="/profil" class="nav-item nav-link {{ request()->is('profil') ? 'active' : '' }}">Profil</a>
            <a href="/vaksin" class="nav-item nav-link {{ request()->is('vaksin') ? 'active' : '' }}">Vaksin</a>
            <a href="/jadwal" class="nav-item nav-link {{ request()->is('jadwal') ? 'active' : '' }}">Jadwal</a>
            <a href="/contact" class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">Kontak</a>

            @auth
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                            class="fa fa-solid fa-user"></i> {{ auth()->user()->name }}</a>
                    <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                        @if (auth()->user()->hasRole('admin'))
                            <a href="/admin/dashboard" class="dropdown-item">Admin Dashboard</a>
                        @else
                            <a href="/riwayat-pendaftaran" class="dropdown-item">Riwayat Pendaftaran</a>
                        @endif
                        <a href="javascript:void(0);" class="dropdown-item" onclick="confirmLogout(event)">Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            @else
                <a href="/login" class="nav-item nav-link {{ request()->is('login') ? 'active' : '' }}">Login</a>
            @endauth

        </div>
        <a href="/pendaftaran-online" class="btn btn-success rounded-0 py-4 px-lg-5">Pendaftaran
            Online<i class="fa fa-arrow-right ms-3"></i></a>
    </div>

</nav>
<!-- Navbar End -->
