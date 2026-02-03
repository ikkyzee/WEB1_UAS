<div class="auth-wrapper">
    <div class="auth-hero">
        <div class="animate-fade-right">
            <h1 class="hero-title">Join The Future of Textile Management</h1>
            <p class="hero-subtitle">Mulai perjalanan efisiensi bisnis anda hari ini. Daftarkan akun baru dalam hitungan
                detik.</p>
        </div>
    </div>

    <div class="auth-form-container">
        <div class="auth-card-modern animate-fade-up delay-200">
            <div class="login-header" style="text-align: left; margin-bottom: 2rem;">
                <h2 style="font-size: 2rem; color: var(--primary-color); font-weight: 700;">Buat Akun Baru</h2>
                <p class="text-muted">Lengkapi data diri untuk mendaftar.</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="animate-fade-up"
                    style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center;">
                    <i class="fas fa-exclamation-circle" style="margin-right: 0.5rem;"></i>
                    <?= $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="modules/auth/process_register.php" method="POST">
                <div class="form-group hover-scale" style="transition: transform 0.2s;">
                    <label class="form-label"
                        style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--secondary-color);">Nama
                        Lengkap</label>
                    <div style="position: relative;">
                        <i class="fas fa-id-card"
                            style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="full_name" class="form-input" required
                            placeholder="Contoh: Budi Santoso" style="padding-left: 2.8rem;">
                    </div>
                </div>

                <div class="form-group hover-scale" style="transition: transform 0.2s;">
                    <label class="form-label"
                        style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--secondary-color);">Username</label>
                    <div style="position: relative;">
                        <i class="fas fa-user"
                            style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="username" class="form-input" required placeholder="Contoh: budi123"
                            style="padding-left: 2.8rem;">
                    </div>
                </div>

                <div class="form-group hover-scale" style="transition: transform 0.2s;">
                    <label class="form-label"
                        style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--secondary-color);">Password</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock"
                            style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="password" name="password" class="form-input" required placeholder="••••••••"
                            style="padding-left: 2.8rem;">
                    </div>
                </div>

                <div class="form-group hover-scale" style="transition: transform 0.2s;">
                    <label class="form-label"
                        style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--secondary-color);">Peran</label>
                    <div style="position: relative;">
                        <i class="fas fa-briefcase"
                            style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <select name="role" class="form-input" required style="padding-left: 2.8rem; appearance: none;">
                            <option value="" disabled selected>Pilih Peran Pekerjaan</option>
                            <option value="gudang">Staf Gudang</option>
                            <option value="toko">Staf Toko / Kasir</option>
                            <option value="purchasing">Staf Purchasing</option>
                            <option value="finance">Staf Finance</option>
                        </select>
                        <i class="fas fa-chevron-down"
                            style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block hover-glow"
                    style="padding: 1rem; font-size: 1rem; border-radius: 12px; margin-top: 2rem;">Daftar
                    Sekarang</button>
            </form>

            <div style="margin-top: 2rem; text-align: center; color: var(--text-muted);">
                <p>Sudah punya akun? <a href="index.php?page=login"
                        style="color: var(--primary-color); text-decoration: none; font-weight: 600; transition: color 0.2s;">Masuk
                        disini</a></p>
            </div>
        </div>
    </div>
</div>