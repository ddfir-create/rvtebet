<ul class="menu">
    @can('dashboard page')
        <li class="sidebar-title">Menu</li>
        <li class="sidebar-item">
            <a href="/admin/dashboard" class='sidebar-link'>
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
    @endcan

    <li class="sidebar-title">Manajemen Data</li>
    <li class="sidebar-item">
        <a href="/admin/vaksin" class='sidebar-link'>
            <i class="bi bi-capsule"></i>
            <span>Vaksin</span>
        </a>
        <a href="/admin/waktu-kerja" class='sidebar-link'>
            <i class="bi bi-calendar-check"></i>
            <span>Waktu kerja</span>
        </a>
        <a href="/admin/estimasi-pelayanan" class='sidebar-link'>
            <i class="bi bi-clock"></i>
            <span>Estimasi Pelayanan</span>
        </a>
        <a href="/admin/blacklist-pasien" class='sidebar-link'>
            <i class="bi bi-person-exclamation"></i>
            <span>Blacklist Pasien</span>
        </a>
    </li>

    <li class="sidebar-title">Pendaftaran</li>
    <li class="sidebar-item">
        <a href="/admin/pendaftaran" class='sidebar-link'>
            <i class="bi bi-people"></i>
            <span>Daftar Pasien</span>
        </a>
    </li>

    <li class="sidebar-title">Laporan</li>
    <li class="sidebar-item">
        <a href="/admin/laporan-harian" class='sidebar-link'>
            <i class="bi bi-journal-medical"></i>
            <span>Harian</span>
        </a>
        <a href="/admin/laporan-semua-tanggal" class='sidebar-link'>
            <i class="bi bi-journal-text"></i>
            <span>Semua Tanggal</span>
        </a>
    </li>

    <li class="sidebar-title">Settings</li>
    <li class="sidebar-item">
        <a href="/admin/sites" class='sidebar-link'>
            <i class="bi bi-browser-chrome"></i>
            <span>Profil Situs</span>
        </a>
        <a href="/admin/whatsapp" class='sidebar-link'>
            <i class="bi bi-whatsapp"></i>
            <span>Whatsapp</span>
        </a>
    </li>

    <li class="sidebar-item">
        <a href="#" class="sidebar-link" onclick="confirmLogout(event)">
            <i class="bi bi-power"></i>
            <span>Logout</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>


</ul>
