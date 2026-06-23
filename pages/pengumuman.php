<?php
// pages/pengumuman.php
 $db = getDB();
 $pengumuman = $db->query("SELECT * FROM pengumuman ORDER BY tanggal DESC")->fetchAll();
$canEdit = isRole('pengurus','bendahara');
?>

<?php if ($canEdit): ?>
<div class="mb-20">
    <button class="btn btn-primary" onclick="modalPengumuman()"><i class="fas fa-plus"></i> Tambah Pengumuman</button>
</div>
<?php endif; ?>

<?php if (empty($pengumuman)): ?>
<div class="card empty-state"><i class="fas fa-bullhorn"></i>Belum ada pengumuman</div>
<?php else: foreach ($pengumuman as $p): ?>
<div class="card mb-16">
    <div class="flex justify-between items-center gap-16">
        <div class="flex-1">
            <div class="flex items-center gap-10 mb-8">
                <span class="badge badge-green"><i class="fas fa-bullhorn" style="margin-right:4px;font-size:10px;"></i>Pengumuman</span>
                <span class="text-muted" style="font-size:11px;"><?= formatTanggal($p['tanggal']) ?> &middot; <?= e($p['penulis']) ?></span>
            </div>
            <h3 style="font-size:17px;font-weight:700;" class="mb-8"><?= e($p['judul']) ?></h3>
            <p class="text-muted" style="font-size:14px;line-height:1.7;"><?= nl2br(e($p['isi'])) ?></p>
        </div>
        <?php if ($canEdit): ?>
        <div class="flex gap-8" style="flex-shrink:0;">
            <button class="btn btn-ghost btn-sm" onclick='modalPengumuman(<?= json_encode($p) ?>)'><i class="fas fa-pen"></i></button>
            <button class="btn btn-danger btn-sm" onclick="hapusPengumuman(<?= $p['id'] ?>)"><i class="fas fa-trash"></i></button>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; endif; ?>

<?php if ($canEdit): ?>
<script>
function modalPengumuman(data) {
    const isEdit = !!data;
    openModal(`
        <h3 style="font-size:18px;font-weight:700;" class="mb-20">${isEdit?'Edit':'Tambah'} Pengumuman</h3>
        <div class="mb-16"><label class="form-label">Judul</label><input id="mPjdl" class="form-input" value="${isEdit?data.judul.replace(/"/g,'&quot;'):''}"></div>
        <div class="mb-16"><label class="form-label">Isi Pengumuman</label><textarea id="mPisi" class="form-input" rows="5">${isEdit?data.isi.replace(/</g,'&lt;'):''}</textarea></div>
        <div class="mb-20"><label class="form-label">Tanggal</label><input id="mPtgl" type="date" class="form-input" value="${isEdit?data.tanggal:'<?= date('Y-m-d') ?>'}"></div>
        <div class="flex gap-10 justify-end">
            <button class="btn btn-ghost" onclick="closeModal()">Batal</button>
            <button class="btn btn-primary" onclick="simpanPengumuman(${isEdit?data.id:'null'})">Simpan</button>
        </div>
    `);
}

async function simpanPengumuman(id) {
    const judul = document.getElementById('mPjdl').value.trim();
    const isi = document.getElementById('mPisi').value.trim();
    const tanggal = document.getElementById('mPtgl').value;
    if (!judul || !isi) { showToast('Judul dan isi wajib diisi','error'); return; }
    const fd = new FormData();
    fd.append('action', id ? 'update' : 'create');
    fd.append('judul', judul);
    fd.append('isi', isi);
    fd.append('tanggal', tanggal);
    if (id) fd.append('id', id);
    const res = await fetch('?page=pengumuman', {method:'POST', body:fd});
    const json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(()=>location.reload(),500); }
    else showToast(json.msg,'error');
}

function hapusPengumuman(id) {
    openModal(`
        <h3 style="font-size:18px;font-weight:700;" class="mb-12">Hapus Pengumuman?</h3>
        <p class="text-muted mb-20" style="font-size:14px;">Data yang dihapus tidak dapat dikembalikan.</p>
        <div class="flex gap-10 justify-end">
            <button class="btn btn-ghost" onclick="closeModal()">Batal</button>
            <button class="btn btn-danger" onclick="doHapusPengumuman(${id})">Hapus</button>
        </div>
    `);
}
async function doHapusPengumuman(id) {
    const fd = new FormData(); fd.append('action','delete'); fd.append('id',id);
    const res = await fetch('?page=pengumuman',{method:'POST',body:fd});
    const json = await res.json();
    if (json.ok) { closeModal(); showToast(json.msg); setTimeout(()=>location.reload(),500); }
    else showToast(json.msg,'error');
}
</script>
<?php endif; ?>