<?php
// pages/saran.php
 $db = getDB();
 $saran = $db->query("SELECT * FROM saran ORDER BY tanggal DESC")->fetchAll();
 $canReply = isRole('pengurus', 'bendahara');
 $isWarga = isRole('warga');
?>

<?php if ($isWarga): ?>
<div class="card border-accent mb-24">
    <h3 class="fw-bold mb-16" style="font-size:16px;">Sampaikan Saran & Kritik</h3>
    <p class="text-muted mb-16" style="font-size:13px;">Nama bersifat opsional. Saran anonim juga kami terima.</p>
    <div class="mb-16">
        <label class="form-label">Nama (opsional)</label>
        <input id="mSNama" class="form-input" placeholder="Anonim">
    </div>
    <div class="mb-16">
        <label class="form-label">Saran / Kritik</label>
        <textarea id="mSIsi" class="form-input" rows="3" placeholder="Tulis saran atau kritik Anda..."></textarea>
    </div>
    <button class="btn btn-accent" onclick="kirimSaran()">
        <i class="fas fa-paper-plane"></i> Kirim
    </button>
</div>
<?php endif; ?>

<h3 class="fw-bold mb-16" style="font-size:16px;">Daftar Saran & Kritik</h3>

<?php if (empty($saran)): ?>
<div class="card empty-state">Belum ada saran masuk</div>
<?php else: foreach ($saran as $s): ?>
<div class="card mb-16">
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-10">
            <div style="width:30px;height:30px;border-radius:50%;background:var(--accent-glow);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:12px;">
                <i class="fas fa-user"></i>
            </div>
            <span class="fw-semi" style="font-size:14px;"><?= e($s['nama']) ?: 'Anonim' ?></span>
        </div>
        <span class="text-muted" style="font-size:11px;"><?= formatTanggalShort($s['tanggal']) ?></span>
    </div>
    <p style="font-size:14px;line-height:1.6;padding-left:38px;<?= $s['balasan'] ? 'margin-bottom:12px' : '' ?>">
        <?= nl2br(e($s['isi'])) ?>
    </p>
    <?php if ($s['balasan']): ?>
    <div class="balasan-box">
        <div class="text-primary fw-semi mb-8" style="font-size:11px;">
            <i class="fas fa-reply" style="margin-right:4px;"></i>Balasan Pengurus
        </div>
        <p style="font-size:13px;line-height:1.5;"><?= nl2br(e($s['balasan'])) ?></p>
    </div>
    <?php elseif ($canReply): ?>
    <div class="mt-8" style="padding-left:38px;">
        <button class="btn btn-ghost btn-sm" onclick="modalBalasan(<?= $s['id'] ?>)">
            <i class="fas fa-reply"></i> Balas
        </button>
    </div>
    <?php endif; ?>
</div>
<?php endforeach; endif; ?>

<script>
<?php if ($isWarga): ?>
async function kirimSaran() {
    var nama = document.getElementById('mSNama').value.trim();
    var isi = document.getElementById('mSIsi').value.trim();
    if (!isi) { showToast('Saran/kritik tidak boleh kosong', 'error'); return; }

    var fd = new FormData();
    fd.append('action', 'kirim');
    fd.append('nama', nama);
    fd.append('isi', isi);

    var res = await fetch('?page=saran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) {
        showToast(json.msg);
        setTimeout(function(){ location.reload(); }, 500);
    } else {
        showToast(json.msg, 'error');
    }
}
<?php endif; ?>

<?php if ($canReply): ?>
function modalBalasan(id) {
    openModal(
        '<h3 style="font-size:18px;font-weight:700;" class="mb-20">Balas Saran</h3>'
        + '<div class="mb-20"><label class="form-label">Balasan</label><textarea id="mSBalas" class="form-input" rows="3"></textarea></div>'
        + '<div class="flex gap-10 justify-end">'
        + '<button class="btn btn-ghost" onclick="closeModal()">Batal</button>'
        + '<button class="btn btn-primary" onclick="kirimBalasan(' + id + ')">Kirim Balasan</button>'
        + '</div>'
    );
}

async function kirimBalasan(id) {
    var balasan = document.getElementById('mSBalas').value.trim();
    if (!balasan) { showToast('Balasan tidak boleh kosong', 'error'); return; }

    var fd = new FormData();
    fd.append('action', 'balas');
    fd.append('id', id);
    fd.append('balasan', balasan);

    var res = await fetch('?page=saran', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) {
        closeModal();
        showToast(json.msg);
        setTimeout(function(){ location.reload(); }, 500);
    } else {
        showToast(json.msg, 'error');
    }
}
<?php endif; ?>
</script>