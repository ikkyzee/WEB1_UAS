document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.sidebar');
    const hamburger = document.getElementById('hamburger-menu');

    if (hamburger) {
        hamburger.addEventListener('click', function (e) {
            e.stopPropagation();
            sidebar.classList.toggle('active');
        });
    }

    const sign_in_btn = document.querySelector("#sign-in-btn");
    const sign_up_btn = document.querySelector("#sign-up-btn");
    const container = document.querySelector(".sliding-auth-container");

    if (container && sign_in_btn && sign_up_btn) {
        sign_up_btn.addEventListener("click", () => {
            container.classList.add("sign-up-mode");
        });

        sign_in_btn.addEventListener("click", () => {
            container.classList.remove("sign-up-mode");
        });
    }

    const headerProfileBtn = document.getElementById('headerProfileBtn');
    const profileDropdown = document.getElementById('profileDropdown');
    const headerSettingsBtn = document.getElementById('headerSettingsBtn');
    const headerLogoutBtn = document.getElementById('headerLogoutBtn');
    const profileModal = document.getElementById('profileModal');
    const logoutModal = document.getElementById('logoutModal');
    const closeProfileModalBtn = document.getElementById('closeProfileModalBtn');
    const closeLogoutModalBtn = document.getElementById('closeLogoutModalBtn');
    const cancelLogoutBtn = document.getElementById('cancelLogoutBtn');

    if (headerProfileBtn && profileDropdown) {
        headerProfileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });
    }

    if (headerSettingsBtn && profileModal) {
        headerSettingsBtn.addEventListener('click', function (e) {
            e.preventDefault();
            profileModal.classList.remove('hidden');
            profileModal.style.display = 'flex';
            if (profileDropdown) profileDropdown.classList.add('hidden');
        });
    }

    if (headerLogoutBtn && logoutModal) {
        headerLogoutBtn.addEventListener('click', function (e) {
            e.preventDefault();
            logoutModal.classList.remove('hidden');
            if (profileDropdown) profileDropdown.classList.add('hidden');
        });
    }

    if (closeProfileModalBtn && profileModal) {
        closeProfileModalBtn.addEventListener('click', function () {
            profileModal.classList.add('hidden');
            profileModal.style.display = 'none';
        });
    }

    if (closeLogoutModalBtn && logoutModal) {
        closeLogoutModalBtn.addEventListener('click', function () {
            logoutModal.classList.add('hidden');
        });
    }

    if (cancelLogoutBtn && logoutModal) {
        cancelLogoutBtn.addEventListener('click', function () {
            logoutModal.classList.add('hidden');
        });
    }

    window.addEventListener('click', function (event) {
        if (sidebar && sidebar.classList.contains('active')) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnHamburger = hamburger && hamburger.contains(event.target);

            if (!isClickInsideSidebar && !isClickOnHamburger) {
                sidebar.classList.remove('active');
            }
        }

        if (profileDropdown && !profileDropdown.classList.contains('hidden')) {
            if (!event.target.closest('#headerProfileBtn') && !event.target.closest('#profileDropdown')) {
                profileDropdown.classList.add('hidden');
            }
        }

        if (event.target.classList.contains('modal-backdrop')) {
            event.target.classList.add('hidden');
        }
    });

    const profileInput = document.getElementById('profile_pic');
    const profilePreview = document.getElementById('profileImagePreview');

    if (profileInput && profilePreview) {
        profileInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    profilePreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    const navLinks = document.querySelectorAll('a.nav-link, .app-container a:not([target="_blank"]):not([href^="#"]):not([href^="javascript:"])');
    const contentWrapper = document.querySelector('.content-wrapper');

    if (contentWrapper && navLinks.length > 0) {
        navLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');

                if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.includes('logout.php')) return;

                e.preventDefault();

                contentWrapper.classList.add('animate-fade-out');

                setTimeout(() => {
                    window.location.href = href;
                }, 300);
            });
        });
    }

    const landingNavLinks = document.querySelectorAll('.landing-nav .nav-link');
    if (landingNavLinks.length > 0) {
        landingNavLinks.forEach(link => {
            link.addEventListener('click', function () {
                landingNavLinks.forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
    }
});

const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
const globalOverlay = document.getElementById('loadingOverlay');

if (confirmLogoutBtn && globalOverlay) {
    confirmLogoutBtn.addEventListener('click', function (e) {
        e.preventDefault();

        globalOverlay.classList.add('active');
        if (logoutModal) logoutModal.classList.add('hidden');

        setTimeout(function () {
            window.location.href = confirmLogoutBtn.getAttribute('href');
        }, 1500);
    });
}

const alerts = document.querySelectorAll('.alert-success, .alert-error');
if (alerts.length > 0) {
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';

        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';

            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 3000);
    });
}
