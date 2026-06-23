<?php
// includes/header.php
 $user = $_SESSION['user'];
 $allowed = getAllowedPages($user['role']);
 $page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(ucfirst($page)) ?> - RT 09 RW 01</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if ($flash): ?>
    <div id="serverFlash" data-type="<?= e($flash['type']) ?>" data-msg="<?= e($flash['msg']) ?>"></div>
<?php endif; ?>

<aside id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo"><i class="fas fa-landmark"></i></div>
        <div>
            <div class="sidebar-title">RT 09 RW 01</div>
            <div class="sidebar-subtitle">Petukangan Utara</div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <?php
        $menuIcons = [
            'dashboard'=>'fa-chart-pie','pengumuman'=>'fa-bullhorn','agenda'=>'fa-calendar-alt',
            'iuran'=>'fa-money-bill-wave','laporan'=>'fa-file-invoice-dollar',
            'kontak'=>'fa-address-book','galeri'=>'fa-images','saran'=>'fa-comment-dots',
            'profil'=>'fa-user-circle'
        ];
        $menuLabels = [
            'dashboard'=>'Dashboard','pengumuman'=>'Pengumuman','agenda'=>'Agenda',
            'iuran'=>'Iuran Kas','laporan'=>'Laporan Kas','kontak'=>'Kontak Pengurus',
            'galeri'=>'Galeri Kegiatan','saran'=>'Saran & Kritik',
            'profil'=>'Profil Saya'
        ];
        foreach ($allowed as $p):
        ?>
        <a href="?page=<?= $p ?>" class="nav-item <?= $page===$p?'active':'' ?>">
            <i class="fas <?= $menuIcons[$p] ?? 'fa-circle' ?>"></i>
            <span><?= $menuLabels[$p] ?? ucfirst($p) ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><i class="fas fa-user"></i></div>
            <div class="sidebar-userinfo">
                <div class="sidebar-username"><?= e($user['nama']) ?></div>
                <div class="sidebar-role"><?= e($user['role']) ?></div>
            </div>
            <a href="?action=logout" class="sidebar-logout" title="Keluar">
                <i class="fas fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>

<div id="mainContent">
    <header id="topBar">
        <button class="mobile-toggle btn btn-ghost btn-sm" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h2 id="pageTitle"><?= $menuLabels[$page] ?? ucfirst($page) ?></h2>
        <div id="topBarDate"><?= (new DateTime())->format('l, d F Y') ?></div>
    </header>
    <div class="page-section active" id="pageContent">