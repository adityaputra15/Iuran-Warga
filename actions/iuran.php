<?php
// actions/iuran.php
require_once __DIR__ . '/../includes/functions.php';

if (!isRole('pengurus', 'bendahara')) jsonResponse(false, 'Akses ditolak');

 $action = $_POST['action'] ?? '';
 $db = getDB();

// ===== TAMBAH IURAN BARU =====
if ($action === 'tambah') {
    $warga_id = (int)$_POST['warga_id'];
    $bulan = (int)$_POST['bulan'];
    $tahun = (int)$_POST['tahun'];
    $nominal = (int)$_POST['nominal'];
    $status = $_POST['status'] === 'lunas' ? 'lunas' : 'belum';
    $tanggal = $_POST['tanggal'] ?: null;

    if (!$warga_id || !$bulan || !$tahun) jsonResponse(false, 'Warga, bulan, dan tahun wajib diisi');
    if ($nominal <= 0) jsonResponse(false, 'Nominal harus lebih dari 0');

    // Cek apakah sudah ada
    $cek = $db->prepare("SELECT id FROM iuran WHERE warga_id = ? AND bulan = ? AND tahun = ?");
    $cek->execute([$warga_id, $bulan, $tahun]);
    if ($cek->fetch()) jsonResponse(false, 'Data iuran sudah ada untuk KK ini di bulan tersebut');

    // Jika status lunas tapi tidak ada tanggal, isi tanggal hari ini
    if ($status === 'lunas' && !$tanggal) {
        $tanggal = date('Y-m-d');
    }

    // ✅ DIPERBAIKI: 6 tanda "?" untuk 6 kolom
    $stmt = $db->prepare("INSERT INTO iuran (warga_id, bulan, tahun, nominal, tanggal_bayar, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$warga_id, $bulan, $tahun, $nominal, $tanggal, $status]);

    // Jika lunas, catat ke keuangan
    if ($status === 'lunas') {
        $stmt = $db->prepare("SELECT kepala_keluarga, no_kk FROM warga WHERE id = ?");
        $stmt->execute([$warga_id]);
        $w = $stmt->fetch();
        if ($w) {
            $ket = "Iuran " . $w['kepala_keluarga'] . " (" . $w['no_kk'] . ") - " . getBulanNama($bulan) . " " . $tahun;
            $db->prepare("INSERT INTO keuangan (jenis, kategori, nominal, tanggal, keterangan) VALUES ('pemasukan','Iuran Kas Bulanan',?,?,?,?)")
               ->execute([$nominal, $tanggal, $ket]);
        }
    }

    jsonResponse(true, 'Data iuran berhasil ditambahkan');
}

// ===== GENERATE IURAN BULANAN =====
if ($action === 'generate') {
    $bulan = (int)$_POST['bulan'];
    $tahun = (int)$_POST['tahun'];
    if ($bulan < 1 || $bulan > 12) jsonResponse(false, 'Bulan tidak valid');
    if ($tahun < 2020 || $tahun > 2030) jsonResponse(false, 'Tahun tidak valid');

    $warga = $db->query("SELECT id, nominal_iuran FROM warga")->fetchAll();
    $count = 0;
    foreach ($warga as $w) {
        $cek = $db->prepare("SELECT id FROM iuran WHERE warga_id = ? AND bulan = ? AND tahun = ?");
        $cek->execute([$w['id'], $bulan, $tahun]);
        if ($cek->fetch()) continue;
        $stmt = $db->prepare("INSERT INTO iuran (warga_id, bulan, tahun, nominal, status) VALUES (?, ?, ?, ?, 'belum')");
        $stmt->execute([$w['id'], $bulan, $tahun, $w['nominal_iuran']]);
        $count++;
    }
    if ($count > 0) jsonResponse(true, $count . ' data iuran ' . getBulanNama($bulan) . ' ' . $tahun . ' berhasil digenerate');
    else jsonResponse(false, 'Data iuran bulan ini sudah ada semua');
}

// ===== BAYAR SATUAN =====
if ($action === 'bayar_satuan') {
    $id = (int)$_POST['id'];
    $today = date('Y-m-d');
    $stmt = $db->prepare("SELECT i.*, w.kepala_keluarga, w.no_kk FROM iuran i JOIN warga w ON i.warga_id=w.id WHERE i.id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row || $row['status'] === 'lunas') jsonResponse(false, 'Data tidak valid');
    $db->prepare("UPDATE iuran SET status='lunas', tanggal_bayar=? WHERE id=?")->execute([$today, $id]);
    $ket = "Iuran {$row['kepala_keluarga']} ({$row['no_kk']}) - " . getBulanNama($row['bulan']) . " {$row['tahun']}";
    $db->prepare("INSERT INTO keuangan (jenis, kategori, nominal, tanggal, keterangan) VALUES ('pemasukan','Iuran Kas Bulanan',?,?,?)")
       ->execute([$row['nominal'], $today, $ket]);
    jsonResponse(true, 'Iuran dicatat lunas');
}

// ===== BATAL BAYAR =====
if ($action === 'batal') {
    $id = (int)$_POST['id'];
    $stmt = $db->prepare("SELECT * FROM iuran WHERE id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) jsonResponse(false, 'Data tidak ditemukan');
    $db->prepare("UPDATE iuran SET status='belum', tanggal_bayar=NULL WHERE id=?")->execute([$id]);
    if ($row['tanggal_bayar']) {
        $db->prepare("DELETE FROM keuangan WHERE kategori='Iuran Kas Bulanan' AND tanggal=?")->execute([$row['tanggal_bayar']]);
    }
    jsonResponse(true, 'Pembayaran dibatalkan');
}

// ===== HAPUS IURAN =====
if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $db->prepare("SELECT tanggal_bayar FROM iuran WHERE id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['tanggal_bayar']) {
        $db->prepare("DELETE FROM keuangan WHERE kategori='Iuran Kas Bulanan' AND tanggal=?")->execute([$row['tanggal_bayar']]);
    }
    $db->prepare("DELETE FROM iuran WHERE id=?")->execute([$id]);
    jsonResponse(true, 'Data iuran berhasil dihapus');
}

// ===== BAYAR BULK =====
if ($action === 'bayar_bulk') {
    $ids = json_decode($_POST['ids'], true);
    if (!$ids || empty($ids)) jsonResponse(false, 'Pilih minimal 1 KK');
    $today = date('Y-m-d');
    $count = 0;
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $db->prepare("SELECT i.*, w.kepala_keluarga, w.no_kk FROM iuran i JOIN warga w ON i.warga_id=w.id WHERE i.id IN ($placeholders) AND i.status='belum'");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    $updateStmt = $db->prepare("UPDATE iuran SET status='lunas', tanggal_bayar=? WHERE id=?");
    $insertStmt = $db->prepare("INSERT INTO keuangan (jenis, kategori, nominal, tanggal, keterangan) VALUES ('pemasukan','Iuran Kas Bulanan',?,?,?)");
    foreach ($rows as $row) {
        $updateStmt->execute([$today, $row['id']]);
        $ket = "Iuran {$row['kepala_keluarga']} ({$row['no_kk']}) - " . getBulanNama($row['bulan']) . " {$row['tahun']}";
        $insertStmt->execute([$row['nominal'], $today, $ket]);
        $count++;
    }
    jsonResponse(true, "$count iuran berhasil dicatat");
}

jsonResponse(false, 'Aksi tidak dikenali');