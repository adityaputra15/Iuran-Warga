<?php
// actions/agenda.php
require_once __DIR__ . '/../includes/functions.php';

if (!isRole('pengurus', 'bendahara'))    jsonResponse(false, 'Akses ditolak');

 $action = $_POST['action'] ?? '';
 $db = getDB();

if ($action === 'create' || $action === 'update') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $waktu = $_POST['waktu'] ?? '19:30';
    $tempat = trim($_POST['tempat'] ?? '');

    if (!$judul || !$tanggal) jsonResponse(false, 'Judul dan tanggal wajib diisi');

    if ($action === 'update') {
        $id = (int)$_POST['id'];
        $db->prepare("UPDATE agenda SET judul=?, deskripsi=?, tanggal=?, waktu=?, tempat=? WHERE id=?")
           ->execute([$judul, $deskripsi, $tanggal, $waktu, $tempat, $id]);
    } else {
        $db->prepare("INSERT INTO agenda (judul, deskripsi, tanggal, waktu, tempat) VALUES (?,?,?,?,?)")
           ->execute([$judul, $deskripsi, $tanggal, $waktu, $tempat]);
    }
    jsonResponse(true, 'Agenda berhasil disimpan');
}

if ($action === 'selesai') {
    $id = (int)$_POST['id'];
    $db->prepare("UPDATE agenda SET status='selesai' WHERE id=?")->execute([$id]);
    jsonResponse(true, 'Agenda ditandai selesai');
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $db->prepare("DELETE FROM agenda WHERE id=?")->execute([$id]);
    jsonResponse(true, 'Agenda berhasil dihapus');
}

jsonResponse(false, 'Aksi tidak dikenali');