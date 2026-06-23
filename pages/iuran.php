<?php
// pages/iuran.php
 $db = getDB();
 $user = $_SESSION['user'];
 $now = new DateTime();
 $curBulan = (int)$now->format('n');
 $curTahun = (int)$now->format('Y');  // ✅ Sudah benar

// ==============================
// WARGA: hanya lihat KK sendiri
// ==============================
if ($user['role'] === 'warga') {
    $stmt = $db->prepare("SELECT * FROM warga WHERE no_kk = ? LIMIT 1");
    $stmt->execute([$user['no_kk']]);
    $myKK = $stmt->fetch();

    if (!$myKK) {
        echo '<div class="card empty-state"><i class="fas fa-user-slash"></i><p>Data KK tidak ditemukan. Hubungi pengurus.</p></div>';
        return;
    }

    $stmt = $db->prepare("SELECT * FROM iuran WHERE warga_id = ? ORDER BY tahun DESC, bulan DESC");
    $stmt->execute([$myKK['id']]);
    $myIuran = $stmt->fetchAll();

    $stmt = $db->prepare("SELECT COALESCE(SUM(nominal),0) FROM iuran WHERE warga_id = ? AND status = 'lunas'");
    $stmt->execute([$myKK['id']]);
    $totalBayar = (int)$stmt->fetchColumn();
    ?>
    <div class="card mb-24">
        <div class="flex justify-between items-center flex-wrap gap-12">
            <div>
                <div class="text-muted mb-8" style="font-size:12px;">Kepala Keluarga</div>
                <div style="font-size:18px;font-weight:700;"><?= e($myKK['kepala_keluarga']) ?></div>
                <div class="text-muted mb-4" style="font-size:12px;">NIK: <?= e($myKK['nik']) ?></div>
                <div class="text-muted" style="font-size:13px;"><?= e($myKK['no_kk']) ?> &middot; <?= e($myKK['alamat']) ?></div>
            </div>
            <div style="text-align:right;">
                <div class="text-muted mb-8" style="font-size:12px;">Nominal Iuran/Bulan</div>
                <div class="text-accent fw-bold" style="font-size:18px;"><?= formatRp($myKK['nominal_iuran']) ?></div>
                <div class="text-muted mt-8" style="font-size:12px;">Total dibayar: <?= formatRp($totalBayar) ?></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="fw-bold mb-16" style="font-size:15px;">Riwayat Pembayaran Iuran</div>
        <div class="overflow-x">
            <table class="data-table">
                <thead>
                    <tr><th>Bulan</th><th>Tahun</th><th>Nominal</th><th>Tanggal Bayar</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($myIuran as $i): ?>
                    <tr>
                        <td><?= getBulanNama($i['bulan']) ?></td>
                        <td><?= $i['tahun'] ?></td>
                        <td><?= formatRp($i['nominal']) ?></td>
                        <td><?= $i['tanggal_bayar'] ? formatTanggalShort($i['tanggal_bayar']) : '-' ?></td>
                        <td>
                            <span class="badge <?= $i['status'] === 'lunas' ? 'badge-green' : 'badge-red' ?>">
                                <?= $i['status'] === 'lunas' ? 'Lunas' : 'Belum Bayar' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php return;
}

// ============================================
// PENGURUS / BENDAHARA: kelola semua iuran
// ============================================
 $canManage = isRole('pengurus', 'bendahara');
 $filterBulan = (int)($_GET['bulan'] ?? $curBulan);
 $filterTahun = (int)($_GET['tahun'] ?? $curTahun);  // ✅ DIPERBAIKI: $curTuran → $curTahun

 $stmt = $db->prepare("
    SELECT i.*, w.no_kk, w.nik, w.kepala_keluarga 
    FROM iuran i 
    JOIN warga w ON i.warga_id = w.id 
    WHERE i.bulan = ? AND i.tahun = ? 
    ORDER BY i.status ASC, w.no_kk ASC
");
 $stmt->execute([$filterBulan, $filterTahun]);
 $dataIuran = $stmt->fetchAll();

 $lunasCount = 0;
 $belumCount = 0;
 $totalNominal = 0;
 $totalTerbayar = 0;
 $belumArr = array();

foreach ($dataIuran as $row) {
    $totalNominal += $row['nominal'];
    if ($row['status'] === 'lunas') {
        $lunasCount++;
        $totalTerbayar += $row['nominal'];
    } else {
        $belumCount++;
        $belumArr[] = $row;
    }
}

 $bulanOpts = '';
for ($i = 1; $i <= 12; $i++) {
    $sel = $i === $filterBulan ? 'selected' : '';
    $bulanOpts .= '<option value="' . $i . '" ' . $sel . '>' . getBulanNama($i) . '</option>';
}

 $tahunList = array();
 $tahunData = $db->query("SELECT DISTINCT tahun FROM iuran ORDER BY tahun DESC")->fetchAll();
foreach ($tahunData as $t) { $tahunList[] = (int)$t['tahun']; }
if (!in_array($curTahun, $tahunList)) { array_unshift($tahunList, $curTahun); }
 $tahunList = array_unique($tahunList);
sort($tahunList);
 $tahunList = array_reverse($tahunList);

 $tahunOpts = '';
foreach ($tahunList as $t) {
    $sel = $t === $filterTahun ? 'selected' : '';
    $tahunOpts .= '<option value="' . $t . '" ' . $sel . '>' . $t . '</option>';
}

 $belumJSON = json_encode($belumArr);
 $genBulanOpts = '';
for ($i = 1; $i <= 12; $i++) {
    $sel = $i === $curBulan ? 'selected' : '';
    $genBulanOpts .= '<option value="' . $i . '" ' . $sel . '>' . getBulanNama($i) . '</option>';
}
 $filterBulanNama = getBulanNama($filterBulan);
 $filterTahunStr = (string)$filterTahun;
 $curBulanNum = $filterBulan;
 $curTahunNum = $filterTahun;
 $wargaListJSON = json_encode($db->query("SELECT id, no_kk, kepala_keluarga, nominal_iuran FROM warga ORDER BY no_kk ASC")->fetchAll());
?>

<div class="flex justify-between items-center flex-wrap gap-12 mb-20">
    <form method="GET" class="flex gap-10 items-center flex-wrap">
        <input type="hidden" name="page" value="iuran">
        <select name="bulan" class="form-input" style="width:auto;" onchange="this.form.submit()"><?= $bulanOpts ?></select>
        <select name="tahun" class="form-input" style="width:auto;" onchange="this.form.submit()"><?= $tahunOpts ?></select>
    </form>
    <?php if ($canManage): ?>
    <div class="flex gap-8 flex-wrap">
        <button class="btn btn-primary" onclick="modalGenerateIuran()"><i class="fas fa-list-check"></i> Generate Iuran</button>
        <button class="btn btn-accent" onclick="modalBayarBulk()"><i class="fas fa-check-circle"></i> Bayar Iuran</button>
        <button class="btn btn-primary" onclick="modalTambahIuran()" style="background:#0D9668;"><i class="fas fa-plus-circle"></i> Tambah Iuran</button>
    </div>
    <?php endif; ?>
</div>

<div class="grid-4 mb-24">
    <div class="stat-card green">
        <div class="text-muted fw-semi mb-8" style="font-size:12px;">Total KK</div>
        <div style="font-size:24px;font-weight:800;color:var(--primary);"><?= count($dataIuran) ?></div>
    </div>
    <div class="stat-card green">
        <div class="text-muted fw-semi mb-8" style="font-size:12px;">Sudah Lunas</div>
        <div style="font-size:24px;font-weight:800;color:var(--primary);"><?= $lunasCount ?></div>
    </div>
    <div class="stat-card red">
        <div class="text-muted fw-semi mb-8" style="font-size:12px;">Belum Bayar</div>
        <div style="font-size:24px;font-weight:800;color:var(--danger);"><?= $belumCount ?></div>
    </div>
    <div class="stat-card amber">
        <div class="text-muted fw-semi mb-8" style="font-size:12px;">Terbayar</div>
        <div style="font-size:22px;font-weight:800;color:var(--accent);"><?= formatRp($totalTerbayar) ?></div>
        <div class="text-muted" style="font-size:11px;margin-top:2px;">dari <?= formatRp($totalNominal) ?></div>
    </div>
</div>

<div class="card">
    <?php if (empty($dataIuran)): ?>
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <p>Data iuran <?= $filterBulanNama ?> <?= $filterTahunStr ?> belum tersedia</p>
        <?php if ($canManage): ?>
        <p class="text-muted" style="font-size:12px;margin-top:4px;">Klik "Generate Iuran" atau "Tambah Iuran" untuk membuat data.</p>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="overflow-x">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. KK</th>
                    <th>NIK</th>
                    <th>Kepala Keluarga</th>
                    <th>Nominal</th>
                    <th>Tanggal Bayar</th>
                    <th>Status</th>
                    <?php if ($canManage): ?><th>Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php $idx = 0; foreach ($dataIuran as $iur): $idx++; ?>
                <tr>
                    <td><?= $idx ?></td>
                    <td style="font-size:12px;"><?= e($iur['no_kk']) ?></td>
                    <td style="font-size:12px;"><?= e($iur['nik']) ?></td>
                    <td><?= e($iur['kepala_keluarga']) ?></td>
                    <td><?= formatRp($iur['nominal']) ?></td>
                    <td><?= $iur['tanggal_bayar'] ? formatTanggalShort($iur['tanggal_bayar']) : '-' ?></td>
                    <td>
                        <span class="badge <?= $iur['status'] === 'lunas' ? 'badge-green' : 'badge-red' ?>">
                            <?= $iur['status'] === 'lunas' ? 'Lunas' : 'Belum' ?>
                        </span>
                    </td>
                    <?php if ($canManage): ?>
                    <td>
                        <div class="flex gap-8">
                            <?php if ($iur['status'] === 'belum'): ?>
                            <button class="btn btn-primary btn-sm" onclick="bayarSatu(<?= $iur['id'] ?>)">Bayar</button>
                            <?php else: ?>
                            <button class="btn btn-ghost btn-sm" onclick="batalIuran(<?= $iur['id'] ?>)">Batal</button>
                            <?php endif; ?>
                            <button class="btn btn-danger btn-sm" onclick="hapusIuran(<?= $iur['id'] ?>)"><i class="fas fa-trash" style="font-size:11px;"></i></button>
                        </div>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php if ($canManage): ?>
<script>
var belumData = <?= $belumJSON ?>;
var genBulanOpts = '<?= $genBulanOpts ?>';
var filterBulanNama = '<?= $filterBulanNama ?>';
var filterTahun = '<?= $filterTahunStr ?>';  // ✅ Gunakan variable yang benar
var curBulanNum = '<?= $curBulanNum ?>';
var curTahunNum = '<?= $curTahunNum ?>';
var wargaList = <?= $wargaListJSON ?>;

function modalGenerateIuran() {
    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-20">Generate Iuran Bulanan</h3>'
        + '<div class="mb-16"><label class="form-label">Bulan</label><select id="mGenBulan" class="form-input">' + genBulanOpts + '</select></div>'
        + '<div class="mb-20"><label class="form-label">Tahun</label><input id="mGenTahun" type="number" class="form-input" value="' + curTahunNum + '" min="2020" max="2030"></div>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-primary" onclick="prosesGenerate()">Generate</button>'
        + '</div>'
    );
}

function modalTambahIuran() {
    var opts = '';
    for (var i = 0; i < wargaList.length; i++) {
        var w = wargaList[i];
        opts += '<option value="' + w.id + '">' + w.no_kk + ' - ' + w.kepala_keluarga + ' (Rp ' + Number(w.nominal_iuran).toLocaleString('id-ID') + ')</option>';
    }
    var bulanOpts = '<option value="">-- Pilih Bulan --</option>';
    <?php 
    for ($i = 1; $i <= 12; $i++) {
        echo "bulanOpts += '<option value=\"" . $i . "\">" . getBulanNama($i) . "</option>';";
    }
    ?>
    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-20">Tambah Data Iuran</h3>'
        + '<div class="mb-16"><label class="form-label">Pilih KK</label><select id="mTambahKK" class="form-input"><option value="">-- Pilih KK --</option>' + opts + '</select></div>'
        + '<div class="grid-2 gap-12 mb-16">'
        + '<div><label class="form-label">Bulan</label><select id="mTambahBulan" class="form-input">' + bulanOpts + '</select></div>'
        + '<div><label class="form-label">Tahun</label><input id="mTambahTahun" type="number" class="form-input" value="' + curTahunNum + '" min="2020" max="2030"></div>'
        + '</div>'
        + '<div class="grid-2 gap-12 mb-16">'
        + '<div><label class="form-label">Nominal (Rp)</label><input id="mTambahNom" type="number" class="form-input" placeholder="50000" min="0"></div>'
        + '<div><label class="form-label">Status</label><select id="mTambahStatus" class="form-input">'
        + '<option value="belum">Belum Bayar</option><option value="lunas">Lunas</option>'
        + '</select></div>'
        + '</div>'
        + '<div class="mb-16"><label class="form-label">Tanggal Bayar (opsional)</label><input id="mTambahTgl" type="date" class="form-input"></div>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-primary" onclick="prosesTambahIuran()">Simpan</button>'
        + '</div>'
    );
}

async function prosesTambahIuran() {
    var warga_id = document.getElementById('mTambahKK').value;
    var bulan = document.getElementById('mTambahBulan').value;
    var tahun = document.getElementById('mTambahTahun').value;
    var nominal = document.getElementById('mTambahNom').value;
    var status = document.getElementById('mTambahStatus').value;
    var tanggal = document.getElementById('mTambahTgl').value;
    if (!warga_id || !bulan || !tahun) { showToast('KK, bulan, dan tahun wajib diisi', 'error'); return; }
    if (!nominal || nominal <= 0) { showToast('Nominal harus lebih dari 0', 'error'); return; }
    if (!status) { status = 'belum'; }
    if (status === 'lunas' && !tanggal) { tanggal = new Date().toISOString().slice(0,10); }
    var fd = new FormData();
    fd.append('action', 'tambah');
    fd.append('warga_id', warga_id);
    fd.append('bulan', bulan);
    fd.append('tahun', tahun);
    fd.append('nominal', nominal);
    fd.append('status', status);
    fd.append('tanggal', tanggal);
    var res = await fetch('?page=iuran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(function(){ location.reload(); }, 500); }
    else { showToast(json.msg, 'error'); }
}

async function prosesGenerate() {
    var fd = new FormData();
    fd.append('action', 'generate');
    fd.append('bulan', document.getElementById('mGenBulan').value);
    fd.append('tahun', document.getElementById('mGenTahun').value);
    var res = await fetch('?page=iuran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(function(){ location.reload(); }, 500); }
    else { showToast(json.msg, 'error'); }
}

async function bayarSatu(id) {
    var fd = new FormData();
    fd.append('action', 'bayar_satuan');
    fd.append('id', id);
    var res = await fetch('?page=iuran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { showToast(json.msg); setTimeout(function(){ location.reload(); }, 500); }
    else { showToast(json.msg, 'error'); }
}

async function batalIuran(id) {
    var fd = new FormData();
    fd.append('action', 'batal');
    fd.append('id', id);
    var res = await fetch('?page=iuran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { showToast(json.msg, 'info'); setTimeout(function(){ location.reload(); }, 500); }
    else { showToast(json.msg, 'error'); }
}

function hapusIuran(id) {
    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-12">Hapus Data Iuran?</h3>'
        + '<p class="text-muted mb-20" style="font-size:14px;">Data yang dihapus tidak dapat dikembalikan.</p>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-danger" onclick="doHapusIuran(' + id + ')">Hapus</button>'
        + '</div>'
    );
}

async function doHapusIuran(id) {
    var fd = new FormData();
    fd.append('action', 'delete');
    fd.append('id', id);
    var res = await fetch('?page=iuran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(function(){ location.reload(); }, 500); }
}

function modalBayarBulk() {
    if (!belumData.length) { showToast('Tidak ada iuran belum dibayar', 'info'); return; }
    var rows = '';
    for (var i = 0; i < belumData.length; i++) {
        var item = belumData[i];
        rows += '<label style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--border);cursor:pointer;font-size:14px;">'
            + '<input type="checkbox" class="bulkCheck" value="' + item.id + '" checked style="accent-color:var(--primary);width:16px;height:16px;">'
            + '<span style="font-size:12px;">' + item.no_kk + '</span>'
            + '<span class="fw-semi">' + item.kepala_keluarga + '</span>'
            + '<span style="margin-left:auto;color:var(--accent);font-size:13px;">Rp ' + Number(item.nominal).toLocaleString('id-ID') + '</span>'
            + '</label>';
    }
    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-12">Bayar Iuran ' + filterBulanNama + ' ' + filterTahun + '</h3>'
        + '<p class="text-muted mb-16" style="font-size:13px;">Pilih KK yang akan ditandai lunas:</p>'
        + '<div style="max-height:300px;overflow-y:auto;" class="mb-20">' + rows + '</div>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-primary" onclick="prosesBulk()">Proses Pembayaran</button>'
        + '</div>'
    );
}

async function prosesBulk() {
    var checks = document.querySelectorAll('.bulkCheck:checked');
    var ids = [];
    for (var i = 0; i < checks.length; i++) { ids.push(checks[i].value); }
    if (!ids.length) { showToast('Pilih minimal 1 KK', 'error'); return; }
    var fd = new FormData();
    fd.append('action', 'bayar_bulk');
    fd.append('ids', JSON.stringify(ids));
    var res = await fetch('?page=iuran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(function(){ location.reload(); }, 500); }
    else { showToast(json.msg, 'error'); }
}
</script>
<?php endif; ?>