<?php
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['user'])) {
    jsonResponse(false, 'Anda belum login');
}

 $action = $_POST['action'] ?? '';
 $db = getDB();

if ($action === 'ganti') {
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi    = $_POST['konfirmasi'] ?? '';

    if (!$password_lama || !$password_baru || !$konfirmasi) {
        jsonResponse(false, 'Semua field wajib diisi');
    }

    if (strlen($password_baru) < 6) {
        jsonResponse(false, 'Password baru minimal 6 karakter');
    }

    if ($password_baru !== $konfirmasi) {
        jsonResponse(false, 'Konfirmasi password tidak cocok');
    }

    $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user']['id']]);
    $row = $stmt->fetch();

    if (!password_verify($password_lama, $row['password'])) {
        jsonResponse(false, 'Password lama salah');
    }

    $hash = password_hash($password_baru, PASSWORD_BCRYPT);
    $db->prepare("UPDATE users SET password = ? WHERE id = ?")
       ->execute([$hash, $_SESSION['user']['id']]);

    jsonResponse(true, 'Password berhasil diubah');
}

jsonResponse(false, 'Aksi tidak dikenali');