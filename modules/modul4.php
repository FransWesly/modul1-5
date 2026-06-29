<div class="card">
    <h2>📤 Explicit Intent</h2>
    <p>Kirim data dari halaman pertama ke halaman kedua menggunakan Intent eksplisit.</p>

    <div id="intent-page1">
        <div class="form-group">
            <label for="int-nama">Nama</label>
            <input type="text" id="int-nama" placeholder="Nama lengkap">
        </div>
        <div class="form-group">
            <label for="int-email">Email</label>
            <input type="email" id="int-email" placeholder="email@contoh.com">
        </div>
        <div class="form-group">
            <label for="int-telepon">No. Telepon</label>
            <input type="tel" id="int-telepon" placeholder="0812-3456-7890">
        </div>
        <button class="btn btn-primary" onclick="kirimIntent()">Send</button>
    </div>

    <div id="intent-page2" style="display:none;">
        <a class="back-link" onclick="kembaliIntent()">← Kembali</a>
        <h3>Data Diterima:</h3>
        <div class="card" style="background:#f1f8f4; border-left: 4px solid var(--primary);">
            <p><strong>Nama:</strong> <span id="hasil-nama"></span></p>
            <p><strong>Email:</strong> <span id="hasil-email"></span></p>
            <p><strong>No. Telepon:</strong> <span id="hasil-telepon"></span></p>
        </div>
    </div>
</div>

<script>
function kirimIntent() {
    const nama = document.getElementById('int-nama').value.trim();
    const email = document.getElementById('int-email').value.trim();
    const telepon = document.getElementById('int-telepon').value.trim();

    if (!nama || !email || !telepon) {
        showToast('Mohon isi semua field terlebih dahulu!');
        return;
    }

    document.getElementById('hasil-nama').textContent = nama;
    document.getElementById('hasil-email').textContent = email;
    document.getElementById('hasil-telepon').textContent = telepon;

    document.getElementById('intent-page1').style.display = 'none';
    document.getElementById('intent-page2').style.display = 'block';
    showToast('Data berhasil dikirim!');
}

function kembaliIntent() {
    document.getElementById('intent-page2').style.display = 'none';
    document.getElementById('intent-page1').style.display = 'block';
}
</script>
