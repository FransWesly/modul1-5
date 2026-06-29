<div class="card">
    <h2>🧩 Linear Layout & Relative Layout</h2>
    <p>Modul ini menjelaskan dua jenis layout dasar di Android dan demonstrasi visualnya.</p>

    <div id="login-page" class="sub-page active">
        <h3>Halaman Login <span style="font-size:0.8rem; color:var(--text-secondary);">(Linear Layout)</span></h3>
        <p>Elemen disusun secara vertikal (sesuai LinearLayout).</p>

        <div class="form-group">
            <label for="log-email">Email</label>
            <input type="email" id="log-email" placeholder="email@contoh.com">
        </div>
        <div class="form-group">
            <label for="log-pass">Password</label>
            <input type="password" id="log-pass" placeholder="******">
        </div>
        <button class="btn btn-primary" onclick="showToast('Login berhasil!')">Login</button>
        <p style="margin-top:12px;">
            <a class="back-link" onclick="showPage('register-page')" style="margin:0;">Belum punya akun? Register</a>
        </p>
    </div>

    <div id="register-page" class="sub-page">
        <h3>Halaman Register <span style="font-size:0.8rem; color:var(--text-secondary);">(Relative Layout)</span></h3>
        <p>Elemen dapat diposisikan relatif terhadap elemen lain atau parent.</p>

        <div class="relative-box">
            <div class="rb" style="top:10px; left:10px;">Nama</div>
            <div class="rb" style="top:10px; right:10px;">Email</div>
            <div class="rb" style="bottom:60px; left:10px;">Password</div>
            <div class="rb" style="bottom:10px; right:10px;">Register</div>
        </div>

        <div class="form-group" style="margin-top:16px;">
            <label for="reg-nama">Nama</label>
            <input type="text" id="reg-nama" placeholder="Nama lengkap">
        </div>
        <div class="form-group">
            <label for="reg-email">Email</label>
            <input type="email" id="reg-email" placeholder="email@contoh.com">
        </div>
        <div class="form-group">
            <label for="reg-pass">Password</label>
            <input type="password" id="reg-pass" placeholder="******">
        </div>
        <button class="btn btn-primary" onclick="showToast('Registrasi berhasil!')">Register</button>
        <p style="margin-top:12px;">
            <a class="back-link" onclick="showPage('login-page')" style="margin:0;">Sudah punya akun? Login</a>
        </p>
    </div>
</div>

<div class="card">
    <h2>Demo Layout Visual</h2>
    <p>Perbedaan penampilan <strong>LinearLayout</strong> dan <strong>RelativeLayout</strong>.</p>

    <div class="layout-demo">
        <div class="layout-box">
            <h4>LinearLayout (Vertical)</h4>
            <div class="linear-vertical">
                <div class="box">A</div>
                <div class="box">B</div>
                <div class="box">C</div>
            </div>
            <p style="margin-top:8px; font-size:0.85rem; color:var(--text-secondary);">Elemen bertumpuk ke bawah satu per satu.</p>
        </div>

        <div class="layout-box">
            <h4>LinearLayout (Horizontal)</h4>
            <div class="linear-horizontal">
                <div class="box">A</div>
                <div class="box">B</div>
                <div class="box">C</div>
            </div>
            <p style="margin-top:8px; font-size:0.85rem; color:var(--text-secondary);">Elemen berbaris ke samping secara berurutan.</p>
        </div>
    </div>

    <div class="layout-demo" style="margin-top:0;">
        <div class="layout-box">
            <h4>RelativeLayout</h4>
            <div class="relative-box">
                <div class="rb" style="top:10px; align-self:flex-start; left:10px;">TextView</div>
                <div class="rb" style="top:50%; left:50%; transform:translate(-50%,-50%);">ImageView</div>
                <div class="rb" style="bottom:10px; align-self:flex-end; right:10px;">Button</div>
            </div>
            <p style="margin-top:8px; font-size:0.85rem; color:var(--text-secondary);">Elemen diposisikan relatif — misal di bawah, kiri, atau tengah.</p>
        </div>
    </div>
</div>

<script>
function showPage(pageId) {
    document.querySelectorAll('.sub-page').forEach(el => el.classList.remove('active'));
    document.getElementById(pageId).classList.add('active');
}
</script>
