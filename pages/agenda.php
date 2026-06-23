<?php
// pages/agenda.php
 $db = getDB();
 $mendatang = $db->query("SELECT * FROM agenda WHERE status='mendatang' ORDER BY tanggal ASC")->fetchAll();
 $selesai = $db->query("SELECT * FROM agenda WHERE status='selesai' ORDER BY tanggal DESC")->fetchAll();
 $canEdit = isRole('pengurus','bendahara');
?>

<?php if ($canEdit): ?>
<div class="mb-20">
    <button class="btn btn-primary" onclick="modalAgenda()"><i class="fas fa-plus"></i> Tambah Agenda</button>
</div>
<?php endif; ?>

<?php if (!empty($mendatang)): ?>
<h3 class="text-accent fw-bold mb-16" style="font-size:15px;">
    <i class="fas fa-clock" style="margin-right:8px;"></i>Agenda Mendatang
</h3>
<div class="grid-auto mb-28">
    <?php foreach ($mendatang as $a): ?>
    <div class="card border-accent">
        <div class="flex justify-between items-center mb-8">
            <h4 style="font-size:15px;font-weight:700;"><?= e($a['judul']) ?></h4>
            <?php if ($canEdit): ?>
            <div class="flex gap-8">
                <button class="btn btn-ghost btn-sm" style="padding:4px 8px;" onclick='modalAgenda(<?php echo json_encode($a); ?>)'>
                    <i class="fas fa-pen" style="font-size:11px;"></i>
                </button>
                <button class="btn btn-ghost btn-sm" style="padding:4px 8px;color:var(--primary);" onclick="selesaikanAgenda(<?= $a['id'] ?>)">
                    <i class="fas fa-check" style="font-size:11px;"></i>
                </button>
                <button class="btn btn-danger btn-sm" style="padding:4px 8px;" onclick="hapusAgenda(<?= $a['id'] ?>)">
                    <i class="fas fa-trash" style="font-size:11px;"></i>
                </button>
            </div>
            <?php endif; ?>
        </div>
        <p class="text-muted mb-10" style="font-size:13px;"><?= e($a['deskripsi']) ?></p>
        <div class="flex flex-wrap gap-12 text-muted" style="font-size:12px;">
            <span><i class="fas fa-calendar" style="color:var(--accent);margin-right:4px;"></i><?= formatTanggal($a['tanggal']) ?></span>
            <span><i class="fas fa-clock" style="color:var(--accent);margin-right:4px;"></i><?= substr($a['waktu'], 0, 5) ?> WIB</span>
            <span><i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:4px;"></i><?= e($a['tempat']) ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<h3 class="text-muted fw-bold mb-16" style="font-size:15px;">
    <i class="fas fa-check-circle" style="margin-right:8px;"></i>Agenda Selesai
</h3>
<?php if (empty($selesai)): ?>
<p class="text-muted" style="font-size:13px;">Belum ada agenda yang selesai</p>
<?php else: ?>
<div class="grid-auto">
    <?php foreach ($selesai as $a): ?>
    <div class="card" style="opacity:.7;">
        <h4 style="font-size:15px;font-weight:700;text-decoration:line-through;" class="mb-8"><?= e($a['judul']) ?></h4>
        <div class="text-muted" style="font-size:12px;"><?= formatTanggal($a['tanggal']) ?> &middot; <?= e($a['tempat']) ?></div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($canEdit): ?>
<script>
function modalAgenda(data) {
    var isEdit = !!data;
    var judul = isEdit ? data.judul : '';
    var deskripsi = isEdit ? data.deskripsi : '';
    var tanggal = isEdit ? data.tanggal : '<?= date("Y-m-d") ?>';
    var waktu = isEdit ? data.waktu.substr(0, 5) : '19:30';
    var tempat = isEdit ? data.tempat : 'Balai Warga RT 09';

    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-20">' + (isEdit ? 'Edit' : 'Tambah') + ' Agenda</h3>'
        + '<div class="mb-16"><label class="form-label">Judul Kegiatan</label><input id="mAjdl" class="form-input" value="' + judul + '"></div>'
        + '<div class="mb-16"><label class="form-label">Deskripsi</label><textarea id="mAdsk" class="form-input" rows="3">' + deskripsi + '</textarea></div>'
        + '<div class="grid-2 gap-12 mb-16">'
        + '<div><label class="form-label">Tanggal</label><input id="mAtgl" type="date" class="form-input" value="' + tanggal + '"></div>'
        + '<div><label class="form-label">Waktu</label><input id="mAwkt" type="time" class="form-input" value="' + waktu + '"></div>'
        + '</div>'
        + '<div class="mb-20"><label class="form-label">Tempat</label><input id="mAtmp" class="form-input" value="' + tempat + '"></div>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-primary" onclick="simpanAgenda(' + (isEdit ? data.id : 'null') + ')">Simpan</button>'
        + '</div>'
    );
}

async function simpanAgenda(id) {
    var fd = new FormData();
    fd.append('action', id ? 'update' : 'create');
    fd.append('judul', document.getElementById('mAjdl').value.trim());
    fd.append('deskripsi', document.getElementById('mAdsk').value.trim());
    fd.append('tanggal', document.getElementById('mAtgl').value);
    fd.append('waktu', document.getElementById('mAwkt').value + ':00');
    fd.append('tempat', document.getElementById('mAtmp').value.trim());
    if (id) { fd.append('id', id); }

    var res = await fetch('?page=agenda', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) {
        closeModal();
        showToast(json.msg);
        setTimeout(function(){ location.reload(); }, 500);
    } else {
        showToast(json.msg, 'error');
    }
}

async function selesaikanAgenda(id) {
    var fd = new FormData();
    fd.append('action', 'selesai');
    fd.append('id', id);
    var res = await fetch('?page=agenda', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) {
        showToast(json.msg);
        setTimeout(function(){ location.reload(); }, 500);
    }
}

function hapusAgenda(id) {
    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-12">Hapus Agenda?</h3>'
        + '<p class="text-muted mb-20" style="font-size:14px;">Data yang dihapus tidak dapat dikembalikan.</p>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-danger" onclick="doHapusAgenda(' + id + ')">Hapus</button>'
        + '</div>'
    );
}

async function doHapusAgenda(id) {
    var fd = new FormData();
    fd.append('action', 'delete');
    fd.append('id', id);
    var res = await fetch('?page=agenda', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) {
        closeModal();
        showToast(json.msg);
        setTimeout(function(){ location.reload(); }, 500);
    }
}
</script>
<?php endif; ?>