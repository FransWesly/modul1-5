<div class="card">
    <h2>✏️ Input Data & Toast</h2>
    <p>Coba masukkan Nama dan NPM, lalu klik tombol untuk menampilkan pesan Toast.</p>

    <div class="form-group">
        <label for="nama">Nama</label>
        <input type="text" id="nama" placeholder="Masukkan nama kamu">
    </div>

    <div class="form-group">
        <label for="npm">NPM</label>
        <input type="text" id="npm" placeholder="Masukkan NPM kamu">
    </div>

    <button class="btn btn-primary" onclick="tampilkanToast()">
        Show Message
    </button>
</div>

<script>
function tampilkanToast() {
    const nama = document.getElementById('nama').value.trim();
    const npm = document.getElementById('npm').value.trim();

    if (!nama || !npm) {
        showToast('Mohon isi Nama dan NPM terlebih dahulu!');
        return;
    }

    showToast('Halo ' + nama + ' (NPM: ' + npm + ')');
}
</script>
