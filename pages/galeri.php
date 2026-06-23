<?php
// pages/galeri.php
 $db = getDB();
 $galeri = $db->query("SELECT * FROM galeri ORDER BY id DESC")->fetchAll();
 $canManage = isRole('pengurus');
?>

<?php if ($canManage): ?>
<div class="mb-20">
    <button class="btn btn-primary" onclick="modalGaleri()"><i class="fas fa-plus"></i> Tambah Foto</button>
</div>
<?php endif; ?>

<div class="galeri-grid">
<?php foreach ($galeri as $g): ?>
    <div class="galeri-item">
        <img src="<?= e($g['foto']) ?>" alt="<?= e($g['judul']) ?>" loading="lazy" onerror="this.src='https://picsum.photos/seed/<?= $g['id'] ?>/600/400'">
        <div class="galeri-caption">
            <div class="fw-semi mb-8" style="font-size:14px;"><?= e($g['judul']) ?></div>
            <div class="text-muted" style="font-size:12px;line-height:1.4;"><?= e($g['deskripsi']) ?></div>
            <?php if ($canManage): ?>
            <div class="mt-8">
                <button class="btn btn-danger btn-sm" style="padding:3px 8px;font-size:11px;" onclick="hapusGaleri(<?= $g['id'] ?>)">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php if (empty($galeri)): ?>
<div class="card empty-state mt-8">
    <i class="fas fa-images"></i>Belum ada foto kegiatan
</div>
<?php endif; ?>

<?php if ($canManage): ?>
<script>
function modalGaleri() {
    openModal(`
        <h3 style="font-size:18px;font-weight:700;" class="mb-20">Tambah Foto Kegiatan</h3>
        <div class="mb-16">
            <label class="form-label">Judul</label>
            <input id="mGjdl" class="form-input" placeholder="Contoh: Kerja Bakti Juni 2025">
        </div>
        <div class="mb-16">
            <label class="form-label">Deskripsi Singkat</label>
            <textarea id="mGdsk" class="form-input" rows="2"></textarea>
        </div>
        <div class="mb-16">
            <label class="form-label">URL Foto (opsional jika upload file)</label>
            <input id="mGurl" class="form-input" placeholder="https://...">
        </div>
        <div class="mb-20">
            <label class="form-label">Atau Upload File</label>
            <input type="file" id="mGfile" accept="image/*" class="form-input" style="padding:8px;" onchange="previewGaleriFile(this)">
            <div id="mGpreview" class="mt-8"></div>
        </div>
        <div class="flex gap-10 justify-end">
            <button class="btn btn-ghost" onclick="closeModal()">Batal</button>
            <button class="btn btn-primary" onclick="simpanGaleri()">Simpan</button>
        </div>
    `);
}

async function simpanGaleri() {
    const judul = document.getElementById('mGjdl').value.trim();
    const deskripsi = document.getElementById('mGdsk').value.trim();
    const foto = document.getElementById('mGurl').value.trim();
    const fileInput = document.getElementById('mGfile');

    if (!judul) {
        showToast('Judul wajib diisi', 'error');
        return;
    }

    const fd = new FormData();
    fd.append('action', 'create');
    fd.append('judul', judul);
    fd.append('deskripsi', deskripsi || '-');
    fd.append('foto', foto);
    if (fileInput.files.length > 0) {
        fd.append('file', fileInput.files[0]);
    }

    const res = await fetch('?page=galeri', { method: 'POST', body: fd });
    const json = await res.json();

    if (json.ok) {
        closeModal();
        showToast(json.msg);
        setTimeout(() => location.reload(), 500);
    } else {
        showToast(json.msg, 'error');
    }
}

function hapusGaleri(id) {
    openModal(`
        <h3 style="font-size:18px;font-weight:700;" class="mb-12">Hapus Foto?</h3>
        <p class="text-muted mb-20" style="font-size:14px;">Foto yang dihapus tidak dapat dikembalikan.</p>
        <div class="flex gap-10 justify-end">
            <button class="btn btn-ghost" onclick="closeModal()">Batal</button>
            <button class="btn btn-danger" onclick="doHapusGaleri(${id})">Hapus</button>
        </div>
    `);
}

async function doHapusGaleri(id) {
    const fd = new FormData();
    fd.append('action', 'delete');
    fd.append('id', id);

    const res = await fetch('?page=galeri', { method: 'POST', body: fd });
    const json = await res.json();

    if (json.ok) {
        closeModal();
        showToast(json.msg);
        setTimeout(() => location.reload(), 500);
    }
}
</script>
<?php endif; ?>