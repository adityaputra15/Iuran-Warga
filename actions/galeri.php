<?php
// actions/galeri.php
require_once __DIR__ . '/../includes/functions.php';

if (!isRole('pengurus')) jsonResponse(false, 'Akses ditolak');

 $action = $_POST['action'] ?? '';
 $db = getDB();

if ($action === 'create') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '-');
    $foto = trim($_POST['foto'] ?? '');

    if (!$judul) jsonResponse(false, 'Judul wajib diisi');

    // Jika ada upload file
    if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowed)) jsonResponse(false, 'Format file tidak diizinkan');

        $filename = 'galeri_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = __DIR__ . '/../uploads/galeri/' . $filename;

        if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
        move_uploaded_file($_FILES['file']['tmp_name'], $dest);
        $foto = 'uploads/galeri/' . $filename;
    }

    if (!$foto) $foto = 'https://picsum.photos/seed/' . bin2hex(random_bytes(4)) . '/600/400';

    $db->prepare("INSERT INTO galeri (judul, deskripsi, foto) VALUES (?,?,?)")
       ->execute([$judul, $deskripsi, $foto]);

    jsonResponse(true, 'Foto berhasil ditambahkan');
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    // Hapus file jika lokal
    $row = $db->prepare("SELECT foto FROM galeri WHERE id=?");
    $row->execute([$id]);
    $f = $row->fetch();
    if ($f && strpos($f['foto'], 'uploads/') === 0) {
        $filepath = __DIR__ . '/../' . $f['foto'];
        if (file_exists($filepath)) unlink($filepath);
    }
    $db->prepare("DELETE FROM galeri WHERE id=?")->execute([$id]);
    jsonResponse(true, 'Foto berhasil dihapus');
}

jsonResponse(false, 'Aksi tidak dikenali');