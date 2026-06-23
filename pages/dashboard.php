<?php
// pages/dashboard.php
 $db = getDB();
 $user = $_SESSION['user'];
 $now = new DateTime();
 $bulanIni = (int)$now->format('n');
 $tahunIni = (int)$now->format('Y');

// Statistik
 $totalWarga = $db->query("SELECT COUNT(*) FROM warga")->fetchColumn();
 $stmt = $db->prepare("SELECT COUNT(*) FROM iuran WHERE bulan=? AND tahun=? AND status='lunas'");
 $stmt->execute([$bulanIni, $tahunIni]);
 $lunasBulanIni = $stmt->fetchColumn();

 $totalMasuk = (int)$db->query("SELECT COALESCE(SUM(nominal),0) FROM keuangan WHERE jenis='pemasukan'")->fetchColumn();
 $totalKeluar = (int)$db->query("SELECT COALESCE(SUM(nominal),0) FROM keuangan WHERE jenis='pengeluaran'")->fetchColumn();
 $saldo = $totalMasuk - $totalKeluar;
 $jmlPengumuman = $db->query("SELECT COUNT(*) FROM pengumuman")->fetchColumn();
 $jmlAgenda = $db->query("SELECT COUNT(*) FROM agenda WHERE status='mendatang'")->fetchColumn();

// Chart data
 $chartLabels = ['Jan','Feb','Mar','Apr','Mei','Jun'];
 $chartMasuk = array_fill(0,6,0);
 $chartKeluar = array_fill(0,6,0);
 $stmt = $db->query("SELECT MONTH(tanggal)-1 AS bln, jenis, SUM(nominal) AS total FROM keuangan WHERE MONTH(tanggal) BETWEEN 1 AND 6 GROUP BY MONTH(tanggal), jenis");
while ($r = $stmt->fetch()) {
    if ($r['bln'] >= 0 && $r['bln'] < 6) {
        if ($r['jenis'] === 'pemasukan') $chartMasuk[$r['bln']] = (int)$r['total'];
        else $chartKeluar[$r['bln']] = (int)$r['total'];
    }
}
 $chartJSON = json_encode(['labels'=>$chartLabels, 'masuk'=>$chartMasuk, 'keluar'=>$chartKeluar]);

// Agenda mendatang
 $agenda = $db->query("SELECT * FROM agenda WHERE status='mendatang' ORDER BY tanggal ASC")->fetchAll();

// Pengumuman terbaru
 $pengumuman = $db->query("SELECT * FROM pengumuman ORDER BY tanggal DESC LIMIT 3")->fetchAll();
?>

<div class="mb-28">
    <h2 class="font-display" style="font-size:24px;" class="mb-8">Selamat Datang, <?= e($user['nama']) ?></h2>
    <p class="text-muted" style="font-size:14px;">Ringkasan informasi RT 09 RW 01 Petukangan Utara</p>
</div>

<!-- Stat Cards -->
<div class="grid-4 mb-28">
    <div class="stat-card green">
        <div style="font-size:12px;color:var(--fg-muted);font-weight:600;" class="mb-8"><i class="fas fa-users" style="margin-right:6px;"></i>Total KK</div>
        <div style="font-size:28px;font-weight:800;color:var(--primary);"><?= $totalWarga ?></div>
        <div style="font-size:11px;color:var(--fg-muted);margin-top:4px;">Kepala Keluarga terdaftar</div>
    </div>
    <div class="stat-card amber">
        <div style="font-size:12px;color:var(--fg-muted);font-weight:600;" class="mb-8"><i class="fas fa-check-double" style="margin-right:6px;"></i>Iuran <?= getBulanNama($bulanIni) ?></div>
        <div style="font-size:28px;font-weight:800;color:var(--accent);"><?= $lunasBulanIni ?><span style="font-size:14px;color:var(--fg-muted);font-weight:400;">/<?= $totalWarga ?></span></div>
        <div style="font-size:11px;color:var(--fg-muted);margin-top:4px;">KK sudah membayar</div>
    </div>
    <div class="stat-card <?= $saldo >= 0 ? 'green' : 'red' ?>">
        <div style="font-size:12px;color:var(--fg-muted);font-weight:600;" class="mb-8"><i class="fas fa-wallet" style="margin-right:6px;"></i>Saldo Kas</div>
        <div style="font-size:24px;font-weight:800;color:<?= $saldo >= 0 ? 'var(--primary)' : 'var(--danger)' ?>;"><?= formatRp($saldo) ?></div>
        <div style="font-size:11px;color:var(--fg-muted);margin-top:4px;">Per <?= formatTanggalShort(date('Y-m-d')) ?></div>
    </div>
    <div class="stat-card blue">
        <div style="font-size:12px;color:var(--fg-muted);font-weight:600;" class="mb-8"><i class="fas fa-bell" style="margin-right:6px;"></i>Info & Agenda</div>
        <div style="font-size:28px;font-weight:800;color:#60A5FA;"><?= $jmlPengumuman + $jmlAgenda ?></div>
        <div style="font-size:11px;color:var(--fg-muted);margin-top:4px;"><?= $jmlPengumuman ?> pengumuman, <?= $jmlAgenda ?> agenda</div>
    </div>
</div>

<!-- Chart & Agenda -->
<div class="grid-15-1 mb-28">
    <div class="card">
        <div style="font-size:15px;font-weight:700;" class="mb-16">Grafik Keuangan Bulanan</div>
        <canvas id="dashChart" height="220"></canvas>
    </div>
    <div class="card" style="max-height:340px;overflow-y:auto;">
        <div style="font-size:15px;font-weight:700;" class="mb-16">Agenda Mendatang</div>
        <?php if (empty($agenda)): ?>
            <p class="text-muted" style="font-size:13px;">Tidak ada agenda mendatang</p>
        <?php else: foreach ($agenda as $a): ?>
            <div style="padding:12px 0;border-bottom:1px solid var(--border);">
                <div style="font-size:14px;font-weight:600;" class="mb-8"><?= e($a['judul']) ?></div>
                <div style="font-size:12px;color:var(--fg-muted);"><i class="fas fa-calendar" style="width:16px;margin-right:4px;"></i><?= formatTanggal($a['tanggal']) ?> &middot; <?= substr($a['waktu'],0,5) ?> WIB</div>
                <div style="font-size:12px;color:var(--fg-muted);"><i class="fas fa-map-marker-alt" style="width:16px;margin-right:4px;"></i><?= e($a['tempat']) ?></div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<!-- Pengumuman Terbaru -->
<div class="card">
    <div style="font-size:15px;font-weight:700;" class="mb-16">Pengumuman Terbaru</div>
    <?php foreach ($pengumuman as $p): ?>
    <div style="padding:14px 0;border-bottom:1px solid var(--border);">
        <div class="flex justify-between items-center gap-12">
            <div class="flex-1">
                <div style="font-size:14px;font-weight:600;" class="mb-8"><?= e($p['judul']) ?></div>
                <div class="text-muted line-clamp-2" style="font-size:13px;line-height:1.6;"><?= e($p['isi']) ?></div>
            </div>
            <div class="text-muted" style="font-size:11px;white-space:nowrap;"><?= formatTanggalShort($p['tanggal']) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
renderDashChart(<?= $chartJSON ?>);
</script>