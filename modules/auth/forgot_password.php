<?php
?>
<div class="shape shape-cube"></div>
<div class="shape shape-sphere"></div>
<div class="shape shape-torus"></div>

<div class="forgot-container" style="
    position: relative;
    width: 100%;
    max-width: 500px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    border-radius: 20px;
    padding: 3rem;
    margin: 50px auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    z-index: 50;
    background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); 
">
    <div style="width: 100%; text-align: left; margin-bottom: 2rem;">
        <a href="index.php?page=login" class="back-btn"
            style="position: static; margin-bottom: 1rem; display: inline-flex; transform: none;">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="modules/auth/process_forgot.php" method="POST"
        style="width: 100%; display: flex; flex-direction: column; align-items: center;">
        <h2 class="title" style="margin-bottom: 1rem;">Reset Password</h2>
        <p style="text-align: center; margin-bottom: 20px; color: #444; line-height: 1.6;">
            Masukkan Username dan Email yang terdaftar. <br>
            Password akan direset ke default: <b>123456</b>
        </p>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert-error" style="margin-bottom: 15px; width: 100%;">
                <i class="fas fa-exclamation-circle"></i>
                <?= $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="input-field" style="width: 100%; margin-bottom: 1rem;">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required style="width: 100%;" />
        </div>
        <div class="input-field" style="width: 100%; margin-bottom: 2rem;">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required style="width: 100%;" />
        </div>

        <input type="submit" value="Reset Password" class="btn solid" style="width: 100%;" />
    </form>
</div>

<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
    <div class="loading-text">Memproses...</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const resetForm = document.querySelector('form');
        const overlay = document.getElementById('loadingOverlay');

        if (resetForm) {
            resetForm.addEventListener('submit', function (e) {
                e.preventDefault();
                overlay.classList.add('active');

                setTimeout(function () {
                    resetForm.submit();
                }, 500);
            });
        }
    });
</script>