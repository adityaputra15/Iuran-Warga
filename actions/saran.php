<?php
// actions/saran.php
require_once __DIR__ . '/../includes/functions.php';

 $action = $_POST['action'] ?? '';
 $db = getDB();

if ($action === 'kirim') {
    $nama = trim($_POST['nama'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if (!$isi) jsonResponse(false, 'Saran/kritik tidak boleh kosong');

    $db->prepare("INSERT INTO saran (nama, isi, tanggal) VALUES (?,?,?)")
       ->execute([$nama, $isi, date('Y-m-d')]);

    jsonResponse(true, 'Saran berhasil dikirim, terima kasih!');
}

if ($action === 'balas') {
    if (!isRole('pengurus', 'bendahara')) jsonResponse(false, 'Akses ditolak');

    $id = (int)$_POST['id'];
    $balasan = trim($_POST['balasan'] ?? '');
    if (!$balasan) jsonResponse(false, 'Balasan tidak boleh kosong');

    $db->prepare("UPDATE saran SET balasan=? WHERE id=?")->execute([$balasan, $id]);
    jsonResponse(true, 'Balasan berhasil dikirim');
}

jsonResponse(false, 'Aksi tidak dikenali');