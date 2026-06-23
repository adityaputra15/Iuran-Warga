<?php
require_once __DIR__ . '/../config/database.php';

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function formatRp(int $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}

function formatTanggal(string $d): string {
    if (!$d) return '-';
    return (new DateTime($d))->format('d F Y');
}

function formatTanggalShort(string $d): string {
    if (!$d) return '-';
    return (new DateTime($d))->format('d M Y');
}

function getBulanNama(int $m): string {
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    return $bulan[$m] ?? '';
}

function isRole(...$roles): bool {
    return isset($_SESSION['user']) && in_array($_SESSION['user']['role'], $roles);
}

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function jsonResponse(bool $ok, string $msg, array $data = []): void {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['ok' => $ok, 'msg' => $msg], $data));
    exit;
}

function getAllowedPages(string $role): array {
    if ($role === 'pengurus') {
        return array('dashboard','pengumuman','agenda','iuran','laporan','kontak','galeri','saran','profil');
    }
    if ($role === 'bendahara') {
        return array('dashboard','pengumuman','agenda','iuran','laporan','kontak','galeri','saran','profil');
    }
    if ($role === 'warga') {
        return array('dashboard','pengumuman','agenda','iuran','kontak','galeri','saran','profil');
    }
    return array('dashboard');
}