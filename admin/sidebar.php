<div class="sidebar">
    <div class="sidebar-brand">ALENDRA</div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>" data-tooltip="Dashboard">
                <i class="fas fa-chart-pie"></i> <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="kategori.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kategori.php' ? 'active' : '' ?>" data-tooltip="Kategori">
                <i class="fas fa-folder"></i> <span>Kategori</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="produk.php" class="nav-link <?= strpos(basename($_SERVER['PHP_SELF']), 'produk') !== false ? 'active' : '' ?>" data-tooltip="Produk">
                <i class="fas fa-box"></i> <span>Produk</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="galeri.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'galeri.php' ? 'active' : '' ?>" data-tooltip="Galeri">
                <i class="fas fa-images"></i> <span>Galeri</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="profile.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>" data-tooltip="Keamanan">
                <i class="fas fa-user-shield"></i> <span>Keamanan</span>
            </a>
        </li>
    </ul>
    <a href="logout.php" class="nav-link logout-link" data-tooltip="Logout">
        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
    </a>
</div>