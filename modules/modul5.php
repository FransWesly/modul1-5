<div class="card">
    <h2>🌐 Implicit Intent</h2>
    <p>Membuka aplikasi lain atau fitur sistem menggunakan Implicit Intent.</p>

    <div class="btn-grid">
        <button class="btn btn-primary" onclick="bukaWebsite()">
            <span>🌍</span> Buka Website
        </button>
        <button class="btn btn-primary" onclick="bukaMaps()">
            <span>🗺️</span> Google Maps
        </button>
        <button class="btn btn-primary" onclick="bukaEmail()">
            <span>📧</span> Buka Email
        </button>
        <button class="btn btn-primary" onclick="bukaTelepon()">
            <span>📞</span> Telepon
        </button>
        <button class="btn btn-primary" onclick="document.getElementById('file-picker').click()">
            <span>🖼️</span> Pilih Gambar
        </button>
        <button class="btn btn-primary" onclick="bukaAlarm()">
            <span>⏰</span> Alarm
        </button>
    </div>

    <input type="file" id="file-picker" accept="image/*" style="display:none;" onchange="previewGambar(event)">
    <img id="preview-img" class="preview-image" style="display:none;" alt="Preview Gambar">
</div>

<script>
function bukaWebsite() {
    window.open('https://developer.android.com', '_blank');
    showToast('Membuka developer.android.com...');
}

function bukaMaps() {
    window.open('https://www.google.com/maps/search/Jayapura', '_blank');
    showToast('Membuka Google Maps (Jayapura)...');
}

function bukaEmail() {
    showToast('Membuka aplikasi Email...');
    setTimeout(() => {
        window.location.href = 'mailto:test@example.com?subject=Halo dari Aplikasi&body=Assalamualaikum';
    }, 500);
}

function bukaTelepon() {
    showToast('Membuka Dialer...');
    setTimeout(() => {
        window.location.href = 'tel:+62123456789';
    }, 500);
}

function previewGambar(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('preview-img');
            img.src = e.target.result;
            img.style.display = 'block';
            showToast('Gambar berhasil dipilih!');
        };
        reader.readAsDataURL(file);
    }
}

function bukaAlarm() {
    showToast('⏰ Alarm: Waktunya belajar Android!', 4000);

    const sim = document.createElement('div');
    sim.className = 'alarm-sim show';
    sim.innerHTML = '<strong>Alarm!</strong><br>Waktunya belajar Android!';
    document.body.appendChild(sim);

    setTimeout(() => {
        sim.classList.remove('show');
        setTimeout(() => sim.remove(), 300);
    }, 3000);
}
</script>
