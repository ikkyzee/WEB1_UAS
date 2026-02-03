<?php
?>
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
    <div class="loading-text">Memproses...</div>
</div>

<div class="shape shape-cube"></div>
<div class="shape shape-sphere"></div>
<div class="shape shape-torus"></div>

<div class="sliding-auth-container <?= (isset($_GET['page']) && $_GET['page'] === 'register') ? 'sign-up-mode' : '' ?>">
    <a href="index.php?page=landing" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    <div class="forms-container">
        <div class="signin-signup">

            <form action="modules/auth/process_login.php" method="POST" class="sign-in-form">
                <h2 class="title">Sign in</h2>

                <?php if (!empty($_SESSION['error']) && isset($_GET['page']) && $_GET['page'] == 'login'): ?>
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($_SESSION['success'])): ?>
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?= $_SESSION['success'];
                        unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required />
                </div>

                <div style="width: 100%; text-align: right; margin-top: -10px; margin-bottom: 20px;">
                    <a href="index.php?page=forgot_password"
                        style="color: #666; font-size: 0.9rem; text-decoration: none; font-weight: 500;">
                        Lupa Password?
                    </a>
                </div>

                <input type="submit" value="Login" class="btn solid" />

                <p class="social-text">Or Sign in with social platforms</p>
                <div class="social-media">
                    <a href="https://www.facebook.com/login" target="_blank" class="social-icon"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/login" target="_blank" class="social-icon"><i
                            class="fab fa-twitter"></i></a>
                    <a href="https://accounts.google.com/signin" target="_blank" class="social-icon"><i
                            class="fab fa-google"></i></a>
                    <a href="https://www.linkedin.com/login" target="_blank" class="social-icon"><i
                            class="fab fa-linkedin-in"></i></a>
                </div>
            </form>

            <form action="modules/auth/process_register.php" method="POST" class="sign-up-form">
                <h2 class="title">Sign up</h2>

                <?php if (!empty($_SESSION['error']) && isset($_GET['page']) && $_GET['page'] == 'register'): ?>
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <div class="input-field">
                    <i class="fas fa-id-card"></i>
                    <input type="text" name="full_name" placeholder="Full Name" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-briefcase"></i>
                    <select name="role" required class="browser-default-select"
                        style="width: 100%; border:none; background: transparent; outline: none; height: 100%;">
                        <option value="" disabled selected>Select Role</option>
                        <option value="gudang">Staf Gudang</option>
                        <option value="toko">Staf Toko / Kasir</option>
                        <option value="purchasing">Staf Purchasing</option>
                        <option value="finance">Staf Finance</option>
                    </select>
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required />
                </div>
                <input type="submit" class="btn solid" value="Sign Up" />

                <p class="social-text">Or Sign up with social platforms</p>
                <div class="social-media">
                    <a href="https://www.facebook.com/login" target="_blank" class="social-icon"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/login" target="_blank" class="social-icon"><i
                            class="fab fa-twitter"></i></a>
                    <a href="https://accounts.google.com/signin" target="_blank" class="social-icon"><i
                            class="fab fa-google"></i></a>
                    <a href="https://www.linkedin.com/login" target="_blank" class="social-icon"><i
                            class="fab fa-linkedin-in"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="panels-container">
        <div class="panel left-panel">
            <div class="content">
                <h3>New here ?</h3>
                <p>
                    Bergabunglah bersama kami untuk mengelola bisnis tekstil anda dengan lebih efisien dan modern.
                </p>
                <button class="btn transparent" id="sign-up-btn">
                    Sign up
                </button>
            </div>
            <img src="assets/img/sign_in.png" class="image" alt="Login Illustration" />
        </div>
        <div class="panel right-panel">
            <div class="content">
                <h3>One of us ?</h3>
                <p>
                    Sudah memiliki akun? Masuk kembali untuk melanjutkan aktivitas bisnis anda.
                </p>
                <button class="btn transparent" id="sign-in-btn">
                    Sign in
                </button>
            </div>
            <img src="assets/img/sign_up.png" class="image" alt="Register Illustration" />
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loginForm = document.querySelector('.sign-in-form');
        const overlay = document.getElementById('loadingOverlay');

        if (loginForm) {
            loginForm.addEventListener('submit', function (e) {
                e.preventDefault();
                overlay.classList.add('active');

                setTimeout(function () {
                    loginForm.submit();
                }, 3000);
            });
        }
    });
</script>