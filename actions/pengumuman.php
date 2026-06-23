<?php
// actions/pengumuman.php
require_once __DIR__ . '/../includes/functions.php';

if (!isRole('pengurus', 'bendahara')) {
    jsonResponse(false, 'Akses ditolak');
}

 $action = $_POST['action'] ?? '';
 $db = getDB();

if ($action === 'create' || $action === 'update') {
    $judul = trim($_POST['judul'] ?? '');
    $isi   = trim($_POST['isi'] ?? '');
    $tgl   = $_POST['tanggal'] ?? date('Y-m-d');

    if (!$judul || !$isi) {
        jsonResponse(false, 'Judul dan isi wajib diisi');
    }

    if ($action === 'update') {
        $id = (int)$_POST['id'];
        $stmt = $db->prepare("UPDATE pengumuman SET judul=?, isi=?, tanggal=? WHERE id=?");
        $stmt->execute([$judul, $isi, $tgl, $id]);
    } else {
        $stmt = $db->prepare("INSERT INTO pengumuman (judul, isi, tanggal, penulis) VALUES (?,?,?,?)");
        $stmt->execute([$judul, $isi, $tgl, $_SESSION['user']['nama']]);
    }
    jsonResponse(true, 'Pengumuman berhasil disimpan');
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $db->prepare("DELETE FROM pengumuman WHERE id=?")->execute([$id]);
    jsonResponse(true, 'Pengumuman berhasil dihapus');
}

jsonResponse(false, 'Aksi tidak dikenali');