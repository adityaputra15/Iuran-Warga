<?php
// index.php — entry point
session_start();
require_once __DIR__ . '/includes/functions.php';

// Proses logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    redirect('index.php');
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    require_once __DIR__ . '/actions/auth.php';
    exit;
}

// Cek sudah login belum
if (!isset($_SESSION['user'])) {
    // Tampilkan halaman login
    require_once __DIR__ . '/includes/login.php';
    exit;
}

// Tentukan halaman
 $page = $_GET['page'] ?? 'dashboard';
 $allowed = getAllowedPages($_SESSION['user']['role']);
if (!in_array($page, $allowed)) {
    $page = $allowed[0];
}

// Proses actions (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actionMap = [
        'profil' => 'ganti_password',
    ];
    $actionName = $actionMap[$page] ?? $page;
    $actionFile = __DIR__ . '/actions/' . $actionName . '.php';
    if (file_exists($actionFile)) {
        require_once $actionFile;
        exit;
    }
}

// Render halaman
 $flash = getFlash();
require_once __DIR__ . '/includes/header.php';
 $pageFile = __DIR__ . '/pages/' . $page . '.php';
if (file_exists($pageFile)) {
    require_once $pageFile;
} else {
    echo '<p style="padding:40px;color:var(--fg-muted);">Halaman tidak ditemukan.</p>';

}
require_once __DIR__ . '/includes/footer.php';