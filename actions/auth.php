<?php
// actions/auth.php
require_once __DIR__ . '/../includes/functions.php';

 $username = trim($_POST['username'] ?? '');
 $password = $_POST['password'] ?? '';

if (!$username || !$password) {
    setFlash('error', 'Username dan password wajib diisi');
    redirect('index.php');
}

 $db = getDB();
 $stmt = $db->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
 $stmt->execute([$username]);
 $user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    setFlash('error', 'Username atau password salah');
    redirect('index.php');
}

 $_SESSION['user'] = [
    'id'     => $user['id'],
    'username' => $user['username'],
    'role'   => $user['role'],
    'nama'   => $user['nama'],
    'no_kk'  => $user['no_kk']
];

setFlash('success', 'Selamat datang, ' . $user['nama']);
redirect('index.php?page=dashboard');