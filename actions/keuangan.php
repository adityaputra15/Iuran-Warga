<?php
// actions/keuangan.php
require_once __DIR__ . '/../includes/functions.php';

if (!isRole('admin', 'bendahara')) jsonResponse(false, 'Akses ditolak');

 $action = $_POST['action'] ?? '';
 $db = getDB();

if ($action === 'create') {
    $jenis = $_POST['jenis'] === 'pemasukan' ? 'pemasukan' : 'pengeluaran';
    $kategori = trim($_POST['kategori'] ?? '');
    $nominal = (int)$_POST['nominal'];
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $keterangan = trim($_POST['keterangan'] ?? '-');

    if ($nominal <= 0) jsonResponse(false, 'Nominal harus lebih dari 0');

    $db->prepare("INSERT INTO keuangan (jenis, kategori, nominal, tanggal, keterangan) VALUES (?,?,?,?,?)")
       ->execute([$jenis, $kategori, $nominal, $tanggal, $keterangan]);

    jsonResponse(true, 'Transaksi berhasil dicatat');
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $db->prepare("DELETE FROM keuangan WHERE id=?")->execute([$id]);
    jsonResponse(true, 'Transaksi berhasil dihapus');
}

jsonResponse(false, 'Aksi tidak dikenali');