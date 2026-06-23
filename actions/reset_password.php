<?php
// actions/reset_password.php
require_once __DIR__ . '/../includes/functions.php';

if (!isRole('pengurus')) jsonResponse(false, 'Hanya pengurus yang bisa reset password');

 $action = $_POST['action'] ?? '';
 $db = getDB();

if ($action === 'reset') {
    $user_id = (int)$_POST['user_id'];
    $password_baru = password_hash('Rt09Petukangan2026!', PASSWORD_BCRYPT);

    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$password_baru, $user_id]);

    if ($stmt->rowCount() > 0) {
        jsonResponse(true, 'Password berhasil direset');
    } else {
        jsonResponse(false, 'User tidak ditemukan');
    }
}

if ($action === 'list_users') {
    $users = $db->query("SELECT id, username, nama, role, no_kk FROM users ORDER BY role, nama")->fetchAll();
    jsonResponse(true, 'OK', ['users' => $users]);
}

jsonResponse(false, 'Aksi tidak dikenali');