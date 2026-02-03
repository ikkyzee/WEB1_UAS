<div class="auth-wrapper">
    <div class="auth-hero">
        <div class="animate-fade-right">
            <h1 class="hero-title">Manage Your Textile Business With Ease</h1>
            <p class="hero-subtitle">Sistem ERP terintegrasi untuk pengelolaan stok, penjualan, dan keuangan yang lebih
                efisien.</p>
        </div>
    </div>

    <div class="auth-form-container">
        <div class="auth-card-modern animate-fade-up delay-200">
            <div class="login-header" style="text-align: left; margin-bottom: 2.5rem;">
                <h2 style="font-size: 2rem; color: var(--primary-color); font-weight: 700;">Selamat Datang Kembali</h2>
                <p class="text-muted">Masuk untuk mengakses dashboard anda.</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="animate-fade-up"
                    style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center;">
                    <i class="fas fa-exclamation-circle" style="margin-right: 0.5rem;"></i>
                    <?= $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="animate-fade-up"
                    style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center;">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                    <?= $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form action="modules/auth/process_login.php" method="POST">
                <div class="form-group hover-scale" style="transition: transform 0.2s;">
                    <label class="form-label"
                        style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--secondary-color);">Username</label>
                    <div style="position: relative;">
                        <i class="fas fa-user"
                            style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                        <input type="text" name="username" class="form-input" required
                            placeholder="Masukan username anda" style="padding-left: 2.8rem;">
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

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" style="margin-right: 0.5rem;"> <span class="text-muted"
                            style="font-size: 0.9rem;">Ingat saya</span>
                    </label>
                    <a href="#"
                        style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem; font-weight: 500;">Lupa
                        Password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-block hover-glow"
                    style="padding: 1rem; font-size: 1rem; border-radius: 12px;">Masuk Sekarang</button>
            </form>

            <div style="margin-top: 2rem; text-align: center; color: var(--text-muted);">
                <p>Belum memiliki akun? <a href="index.php?page=register"
                        style="color: var(--primary-color); text-decoration: none; font-weight: 600; transition: color 0.2s;">Daftar
                        akun baru</a></p>
            </div>
        </div>
    </div>
</div>