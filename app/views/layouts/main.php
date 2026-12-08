
<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$activeMenu = match ($currentPage) {
    'buku.php' => 'buku',
    'anggota.php' => 'anggota',
    'sirkulasi.php' => 'sirkulasi',
    'laporan.php' => 'laporan',
    default => 'dashboard'
};
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'SiPustaka') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="app-container">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <h4>SiPustaka</h4>
                <span>Library Management</span>
            </div>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="sidebar-nav">
            <a href="/index.php" class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                <span>▦</span> Dashboard
            </a>

            <a href="/buku.php" class="nav-link <?= $activeMenu === 'buku' ? 'active' : '' ?>">
                <span>▤</span> Data Buku
            </a>

            <a href="/anggota.php" class="nav-link <?= $activeMenu === 'anggota' ? 'active' : '' ?>">
                <span>♙</span> Data Anggota
            </a>

            <a href="/sirkulasi.php" class="nav-link <?= $activeMenu === 'sirkulasi' ? 'active' : '' ?>">
                <span>⇄</span> Sirkulasi
            </a>

            <div class="sidebar-label mt-4">LAINNYA</div>

            <a href="/laporan.php" class="nav-link <?= $activeMenu === 'laporan' ? 'active' : '' ?>">
                <span>▥</span> Laporan
            </a>
        </nav>

        <div class="sidebar-footer">
    <div class="profile-avatar">A</div>

    <div>
        <strong>
            <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Administrator') ?>
        </strong>
        <small>Admin SiPustaka</small>
    </div>

    <a href="/logout.php" class="nav-link" style="margin-left: auto;">
        Logout
    </a>
</div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <h5><?= htmlspecialchars($pageHeading ?? 'Dashboard') ?></h5>
                <p>Selamat datang di sistem informasi perpustakaan.</p>
            </div>

            <div class="topbar-right">
                <span class="status-dot"></span>
                <span><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Administrator') ?></span>
            </div>
        </header>

        <section class="page-content">
            <?= $content ?? '' ?>
        </section>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/app.js"></script>
</body>
</html>
