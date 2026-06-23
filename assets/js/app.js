// assets/js/app.js — fungsi umum: modal, toast, sidebar, export

// === SIDEBAR ===
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}

// === TOAST ===
function showToast(msg, type = 'success') {
    const c = document.getElementById('toastContainer');
    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle' };
    const el = document.createElement('div');
    el.className = 'toast toast-' + type;
    el.innerHTML = '<i class="fas ' + (icons[type] || icons.info) + '"></i><span>' + msg + '</span>';
    c.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(40px)';
        el.style.transition = 'all .3s';
        setTimeout(() => el.remove(), 300);
    }, 3000);
}

// === MODAL ===
function openModal(html) {
    document.getElementById('modalBox').innerHTML = html;
    document.getElementById('modalOverlay').classList.add('show');
}
function closeModal() {
    document.getElementById('modalOverlay').classList.remove('show');
}

// === EXPORT PDF (dipanggil dari laporan.php) ===
function exportPDF(rowsJSON) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const rows = JSON.parse(rowsJSON);
    doc.setFontSize(16);
    doc.text('Laporan Keuangan RT 09 RW 01', 14, 20);
    doc.setFontSize(10);
    doc.text('Petukangan Utara', 14, 27);
    if (rows.summary) {
        doc.text('Total Pemasukan: ' + rows.summary.masuk, 14, 36);
        doc.text('Total Pengeluaran: ' + rows.summary.keluar, 14, 42);
        doc.text('Saldo: ' + rows.summary.saldo, 14, 48);
        doc.autoTable({
            startY: 56,
            head: [['Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Nominal']],
            body: rows.data,
            theme: 'grid',
            styles: { fontSize: 8 }
        });
    }
    doc.save('Laporan_Keuangan_RT09.pdf');
    showToast('PDF berhasil diunduh');
}

// === EXPORT CSV ===
function exportCSV(rowsJSON) {
    const rows = JSON.parse(rowsJSON);
    let csv = 'Tanggal,Jenis,Kategori,Keterangan,Nominal\n';
    rows.forEach(r => { csv += r.join(',') + '\n'; });
    const blob = new Blob([csv], { type: 'text/csv' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'Laporan_Keuangan_RT09.csv';
    a.click();
    showToast('CSV berhasil diunduh');
}

// === CHART DASHBOARD (dipanggil dari dashboard.php) ===
function renderDashChart(data) {
    const canvas = document.getElementById('dashChart');
    if (!canvas) return;
    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                { label: 'Pemasukan', data: data.masuk, backgroundColor: 'rgba(16,185,129,0.7)', borderRadius: 6, barPercentage: 0.4 },
                { label: 'Pengeluaran', data: data.keluar, backgroundColor: 'rgba(239,68,68,0.5)', borderRadius: 6, barPercentage: 0.4 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#7FA393', font: { size: 12 } } } },
            scales: {
                x: { ticks: { color: '#7FA393' }, grid: { color: 'rgba(30,53,39,0.5)' } },
                y: { ticks: { color: '#7FA393', callback: v => 'Rp ' + v.toLocaleString('id-ID') }, grid: { color: 'rgba(30,53,39,0.5)' } }
            }
        }
    });
}

// === CHART LAPORAN (dipanggil dari laporan.php) ===
function renderLaporanChart(data) {
    const canvas = document.getElementById('laporanChart');
    if (!canvas) return;
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [
                { label: 'Pemasukan', data: data.masuk, borderColor: '#10B981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true, tension: .4, pointRadius: 4 },
                { label: 'Pengeluaran', data: data.keluar, borderColor: '#EF4444', backgroundColor: 'rgba(239,68,68,0.1)', fill: true, tension: .4, pointRadius: 4 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#7FA393', font: { size: 12 } } } },
            scales: {
                x: { ticks: { color: '#7FA393' }, grid: { color: 'rgba(30,53,39,0.5)' } },
                y: { ticks: { color: '#7FA393', callback: v => 'Rp ' + v.toLocaleString('id-ID') }, grid: { color: 'rgba(30,53,39,0.5)' } }
            }
        }
    });
}

// === PREVIEW UPLOAD GALERI ===
function previewGaleriFile(input) {
    const preview = document.getElementById('mGpreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.innerHTML = '<img src="' + e.target.result + '" style="max-width:100%;max-height:200px;border-radius:8px;border:1px solid var(--border);">';
            document.getElementById('mGurl').value = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}