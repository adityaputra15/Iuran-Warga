<?php
 $db = getDB();
 $user = $_SESSION['user'];

 $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
 $stmt->execute([$user['id']]);
 $dbUser = $stmt->fetch();

 $kkInfo = null;
 $iuranLunas = 0;
 $iuranBelum = 0;

if ($dbUser['no_kk']) {
    $stmt = $db->prepare("SELECT * FROM warga WHERE no_kk = ? LIMIT 1");
    $stmt->execute([$dbUser['no_kk']]);
    $kkInfo = $stmt->fetch();

    if ($kkInfo) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM iuran WHERE warga_id = ? AND status = 'lunas'");
        $stmt->execute([$kkInfo['id']]);
        $iuranLunas = $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM iuran WHERE warga_id = ? AND status = 'belum'");
        $stmt->execute([$kkInfo['id']]);
        $iuranBelum = $stmt->fetchColumn();
    }
}
?>
<div style="max-width:600px;">
    <div class="card mb-24">
        <div class="flex items-center gap-16 mb-20">
            <div style="width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;color:#fff;font-size:24px;flex-shrink:0;">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <div style="font-size:20px;font-weight:700;"><?= e($dbUser['nama']) ?></div>
                <div class="text-muted" style="font-size:13px;text-transform:capitalize;"><?= e($dbUser['role']) ?></div>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:140px 1fr;gap:8px 16px;font-size:14px;">
            <span class="text-muted">Username</span>
            <span class="fw-semi"><?= e($dbUser['username']) ?></span>
            <span class="text-muted">Role</span>
            <span><span class="badge badge-green" style="text-transform:capitalize;"><?= e($dbUser['role']) ?></span></span>
            <?php if ($kkInfo): ?>
            <span class="text-muted">No. KK</span>
            <span class="fw-semi"><?= e($kkInfo['no_kk']) ?></span>
            <span class="text-muted">Alamat</span>
            <span><?= e($kkInfo['alamat']) ?></span>
            <span class="text-muted">No. HP</span>
            <span><?= e($kkInfo['no_hp']) ?></span>
            <span class="text-muted">Iuran Lunas</span>
            <span class="text-primary fw-semi"><?= $iuranLunas ?> bulan</span>
            <span class="text-muted">Iuran Belum</span>
            <span class="text-danger fw-semi"><?= $iuranBelum ?> bulan</span>
            <?php else: ?>
            <span class="text-muted">Akses</span>
            <span class="fw-semi">Pengelolaan penuh sistem</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="card border-primary">
        <h3 class="fw-bold mb-20" style="font-size:16px;">
            <i class="fas fa-key" style="margin-right:8px;color:var(--primary);"></i>Ganti Password
        </h3>
        <div class="mb-16">
            <label class="form-label">Password Lama</label>
            <input type="password" id="pwdLama" class="form-input" placeholder="Masukkan password lama">
        </div>
        <div class="mb-16">
            <label class="form-label">Password Baru</label>
            <input type="password" id="pwdBaru" class="form-input" placeholder="Minimal 6 karakter">
        </div>
        <div class="mb-20">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" id="pwdKonfirmasi" class="form-input" placeholder="Ulangi password baru">
        </div>
        <button class="btn btn-primary" onclick="gantiPassword()">
            <i class="fas fa-save"></i> Simpan Password
        </button>
    </div>
</div>
<script>
async function gantiPassword() {
    var lama = document.getElementById('pwdLama').value;
    var baru = document.getElementById('pwdBaru').value;
    var konfirmasi = document.getElementById('pwdKonfirmasi').value;
    if (!lama || !baru || !konfirmasi) { showToast('Semua field wajib diisi', 'error'); return; }
    var fd = new FormData();
    fd.append('action', 'ganti');
    fd.append('password_lama', lama);
    fd.append('password_baru', baru);
    fd.append('konfirmasi', konfirmasi);
    var res = await fetch('?page=profil', { method: 'POST', body: fd });
    var json = await res.json();
    if (json.ok) {
        showToast(json.msg);
        document.getElementById('pwdLama').value = '';
        document.getElementById('pwdBaru').value = '';
        document.getElementById('pwdKonfirmasi').value = '';
    } else {
        showToast(json.msg, 'error');
    }
}
</script>