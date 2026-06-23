<?php
// pages/kontak.php
 $db = getDB();
 $pengurus = $db->query("
    SELECT * FROM pengurus 
    ORDER BY FIELD(jabatan, 'Ketua RT', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Seksi Keamanan', 'Seksi Sosial', 'Seksi Pembenahan')
")->fetchAll();

 $warnaJabatan = [
    'Ketua RT'        => 'var(--accent)',
    'Wakil Ketua'     => 'var(--primary)',
    'Sekretaris'      => '#60A5FA',
    'Bendahara'       => '#F472B6',
    'Seksi Keamanan'  => '#EF4444',
    'Seksi Sosial'    => '#A78BFA',
    'Seksi Pembenahan'=> '#34D399'
];
?>

<p class="text-muted mb-20" style="font-size:14px;">
    Hubungi pengurus RT 09 melalui WhatsApp untuk keperluan administrasi, keamanan, atau sosial.
</p>

<div class="grid-auto">
<?php foreach ($pengurus as $p):
    $warna = $warnaJabatan[$p['jabatan']] ?? 'var(--fg-muted)';
?>
    <div class="card flex gap-16 items-center">
        <div style="width:48px;height:48px;border-radius:12px;background:<?= $warna ?>15;border:1px solid <?= $warna ?>30;display:flex;align-items:center;justify-content:center;color:<?= $warna ?>;font-size:18px;flex-shrink:0;">
            <i class="fas fa-user-tie"></i>
        </div>
        <div class="flex-1" style="min-width:0;">
            <div style="font-size:15px;font-weight:700;" class="mb-8"><?= e($p['nama']) ?></div>
            <div class="fw-semi mb-8" style="font-size:12px;color:<?= $warna ?>;"><?= e($p['jabatan']) ?></div>
            <div class="text-muted mb-10" style="font-size:13px;line-height:1.5;"><?= e($p['tugas']) ?></div>
            <a href="https://wa.me/<?= e($p['no_wa']) ?>" target="_blank" class="btn btn-sm btn-wa">
                <i class="fab fa-whatsapp"></i> Chat WhatsApp
            </a>
        </div>
    </div>
<?php endforeach; ?>
</div>