<?php
// pages/laporan.php
 $db = getDB();
 $canManage = isRole('admin', 'bendahara');

 $totalMasuk = (int)$db->query("SELECT COALESCE(SUM(nominal),0) FROM keuangan WHERE jenis='pemasukan'")->fetchColumn();
 $totalKeluar = (int)$db->query("SELECT COALESCE(SUM(nominal),0) FROM keuangan WHERE jenis='pengeluaran'")->fetchColumn();
 $saldo = $totalMasuk - $totalKeluar;

// Filter
 $filter = $_GET['filter'] ?? 'semua';
if ($filter === 'pemasukan' || $filter === 'pengeluaran') {
    $stmt = $db->prepare("SELECT * FROM keuangan WHERE jenis = ? ORDER BY tanggal DESC");
    $stmt->execute([$filter]);
    $keuangan = $stmt->fetchAll();
} else {
    $keuangan = $db->query("SELECT * FROM keuangan ORDER BY tanggal DESC")->fetchAll();
}

// Chart data
 $chartLabels = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun');
 $chartMasuk = array(0, 0, 0, 0, 0, 0);
 $chartKeluar = array(0, 0, 0, 0, 0, 0);
 $stmt = $db->query("SELECT MONTH(tanggal)-1 AS bln, jenis, SUM(nominal) AS total FROM keuangan WHERE MONTH(tanggal) BETWEEN 1 AND 6 GROUP BY MONTH(tanggal), jenis");
while ($r = $stmt->fetch()) {
    $bln = (int)$r['bln'];
    if ($bln >= 0 && $bln < 6) {
        if ($r['jenis'] === 'pemasukan') {
            $chartMasuk[$bln] = (int)$r['total'];
        } else {
            $chartKeluar[$bln] = (int)$r['total'];
        }
    }
}
 $chartJSON = json_encode(array('labels' => $chartLabels, 'masuk' => $chartMasuk, 'keluar' => $chartKeluar));

// Data export
 $exportRows = $db->query("SELECT * FROM keuangan ORDER BY tanggal ASC")->fetchAll();
 $exportDataArr = array();
foreach ($exportRows as $r) {
    $exportDataArr[] = array(
        formatTanggalShort($r['tanggal']),
        $r['jenis'] === 'pemasukan' ? 'Masuk' : 'Keluar',
        $r['kategori'],
        str_replace(',', ' ', $r['keterangan']),
        $r['nominal']
    );
}
 $exportFull = json_encode(array(
    'data' => $exportDataArr,
    'summary' => array(
        'masuk'  => formatRp($totalMasuk),
        'keluar' => formatRp($totalKeluar),
        'saldo'  => formatRp($saldo)
    )
));
 $exportCSV = json_encode($exportDataArr);
?>

<!-- Summary Cards -->
<div class="grid-3 mb-24">
    <div class="stat-card green">
        <div class="text-muted fw-semi mb-8" style="font-size:12px;">Total Pemasukan</div>
        <div style="font-size:22px;font-weight:800;color:var(--primary);"><?= formatRp($totalMasuk) ?></div>
    </div>
    <div class="stat-card red">
        <div class="text-muted fw-semi mb-8" style="font-size:12px;">Total Pengeluaran</div>
        <div style="font-size:22px;font-weight:800;color:#F87171;"><?= formatRp($totalKeluar) ?></div>
    </div>
    <div class="stat-card <?= $saldo >= 0 ? 'amber' : 'red' ?>">
        <div class="text-muted fw-semi mb-8" style="font-size:12px;">Saldo Akhir</div>
        <div style="font-size:22px;font-weight:800;color:<?= $saldo >= 0 ? 'var(--accent)' : 'var(--danger)' ?>;"><?= formatRp($saldo) ?></div>
    </div>
</div>

<!-- Actions -->
<div class="flex justify-between items-center flex-wrap gap-12 mb-16">
    <form method="GET" class="flex gap-10 items-center flex-wrap">
        <input type="hidden" name="page" value="laporan">
        <select name="filter" class="form-input" style="width:auto;" onchange="this.form.submit()">
            <option value="semua" <?= $filter === 'semua' ? 'selected' : '' ?>>Semua Transaksi</option>
            <option value="pemasukan" <?= $filter === 'pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
            <option value="pengeluaran" <?= $filter === 'pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
        </select>
    </form>
    <div class="flex gap-8">
        <?php if ($canManage): ?>
        <button class="btn btn-primary" onclick="modalKeuangan('pemasukan')">
            <i class="fas fa-plus"></i> Pemasukan
        </button>
        <button class="btn btn-danger" onclick="modalKeuangan('pengeluaran')">
            <i class="fas fa-minus"></i> Pengeluaran
        </button>
        <?php endif; ?>
        <button class="btn btn-ghost" onclick='exportPDF(<?= $exportFull ?>)'>
            <i class="fas fa-file-pdf"></i> PDF
        </button>
        <button class="btn btn-ghost" onclick='exportCSV(<?= $exportCSV ?>)'>
            <i class="fas fa-file-excel"></i> Excel
        </button>
    </div>
</div>

<!-- Chart -->
<div class="card mb-20">
    <canvas id="laporanChart" height="180"></canvas>
</div>

<!-- Table -->
<div class="card">
    <div class="overflow-x">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th style="text-align:right;">Nominal</th>
                    <?php if ($canManage): ?><th>Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; foreach ($keuangan as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= formatTanggalShort($k['tanggal']) ?></td>
                    <td>
                        <span class="badge <?= $k['jenis'] === 'pemasukan' ? 'badge-green' : 'badge-red' ?>">
                            <?= $k['jenis'] === 'pemasukan' ? '+ Pemasukan' : '- Pengeluaran' ?>
                        </span>
                    </td>
                    <td><?= e($k['kategori']) ?></td>
                    <td class="text-ellipsis" style="max-width:260px;"><?= e($k['keterangan']) ?></td>
                    <td style="text-align:right;font-weight:600;color:<?= $k['jenis'] === 'pemasukan' ? 'var(--primary)' : '#F87171' ?>;">
                        <?= $k['jenis'] === 'pemasukan' ? '+' : '-' ?><?= formatRp($k['nominal']) ?>
                    </td>
                    <?php if ($canManage): ?>
                    <td>
                        <button class="btn btn-danger btn-sm" style="padding:4px 8px;" onclick="hapusKeuangan(<?= $k['id'] ?>)">
                            <i class="fas fa-trash" style="font-size:11px;"></i>
                        </button>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
renderLaporanChart(<?= $chartJSON ?>);

<?php if ($canManage): ?>
function modalKeuangan(jenis) {
    var kats = jenis === 'pemasukan'
        ? ['Iuran Kas Bulanan', 'Sumbangan', 'Lain-lain']
        : ['Alat Kebersihan', 'Pembangunan', 'Operasional', 'Kegiatan', 'Lain-lain'];

    var opts = '';
    for (var i = 0; i < kats.length; i++) { opts += '<option>' + kats[i] + '</option>'; }

    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-20">Tambah ' + (jenis === 'pemasukan' ? 'Pemasukan' : 'Pengeluaran') + '</h3>'
        + '<div class="mb-16"><label class="form-label">Kategori</label><select id="mKKat" class="form-input">' + opts + '</select></div>'
        + '<div class="mb-16"><label class="form-label">Nominal (Rp)</label><input id="mKNom" type="number" class="form-input" placeholder="0" min="0"></div>'
        + '<div class="mb-16"><label class="form-label">Tanggal</label><input id="mKTgl" type="date" class="form-input" value="<?= date('Y-m-d') ?>"></div>'
        + '<div class="mb-20"><label class="form-label">Keterangan</label><textarea id="mKKet" class="form-input" rows="2"></textarea></div>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn ' + (jenis === 'pemasukan' ? 'btn-primary' : 'btn-danger') + '" onclick="simpanKeuangan(\'' + jenis + '\')">Simpan</button>'
        + '</div>'
    );
}

async function simpanKeuangan(jenis) {
    var nominal = parseInt(document.getElementById('mKNom').value);
    if (!nominal || nominal <= 0) { showToast('Nominal harus lebih dari 0', 'error'); return; }

    var fd = new FormData();
    fd.append('action', 'create');
    fd.append('jenis', jenis);
    fd.append('kategori', document.getElementById('mKKat').value);
    fd.append('nominal', nominal);
    fd.append('tanggal', document.getElementById('mKTgl').value);
    fd.append('keterangan', document.getElementById('mKKet').value.trim() || '-');

    var res = await fetch('?page=laporan', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(function(){ location.reload(); }, 500); }
    else { showToast(json.msg, 'error'); }
}

function hapusKeuangan(id) {
    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-12">Hapus Transaksi?</h3>'
        + '<p class="text-muted mb-20" style="font-size:14px;">Data yang dihapus tidak dapat dikembalikan.</p>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-danger" onclick="doHapusKeuangan(' + id + ')">Hapus</button>'
        + '</div>'
    );
}

async function doHapusKeuangan(id) {
    var fd = new FormData();
    fd.append('action', 'delete');
    fd.append('id', id);
    var res = await fetch('?page=laporan', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(function(){ location.reload(); }, 500); }
}
<?php endif; ?>
</script>