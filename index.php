<?php
session_start();
require_once 'config/database.php';

$page = $_GET['page'] ?? 'landing';
$action = $_GET['action'] ?? 'view';

if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT full_name, role, profile_pic FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['profile_pic'] = $user['profile_pic'];
        }
    } catch (PDOException $e) {
    }

    if ($page === 'login' || $page === 'register' || $page === 'landing' || $page === 'forgot_password') {
        header('Location: index.php?page=dashboard');
        exit;
    }
} else {
    if ($page !== 'login' && $page !== 'register' && $page !== 'landing' && $page !== 'forgot_password') {
        header('Location: index.php?page=login');
        exit;
    }
}

if ($page === 'login' || $page === 'register') {
    $module_path = "modules/auth/form.php";
} elseif ($page === 'forgot_password') {
    $module_path = "modules/auth/forgot_password.php";
} elseif ($page === 'landing') {
    $module_path = "modules/landing/view.php";
} elseif ($page === 'toko_stok') {
    $module_path = "modules/toko/stok.php";
} else {
    $module_path = "modules/$page/$action.php";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karunia Textile System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="assets/css/landing.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if ($page !== 'landing'): ?>
        <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>
</head>

<body class="<?= !isset($_SESSION['user_id']) ? 'bg-theme' : '' ?>">
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="loading-overlay" id="loadingOverlay">
            <div class="spinner"></div>
            <div class="loading-text">Memproses...</div>
        </div>

        <div class="app-container">
            <?php include 'templates/sidebar.php'; ?>

            <main class="main-content">
                <header class="top-bar">
                    <button id="hamburger-menu" class="hamburger-menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <?php if ($page === 'dashboard'): ?>
                        <div class="header-greeting">
                            <h1>Selamat datang kembali, <?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?></h1>
                            <p class="text-muted" style="margin: 0; font-size: 0.9rem;">
                                <?= ucfirst($_SESSION['role'] ?? 'Admin') ?> Dashboard
                            </p>
                        </div>
                    <?php endif; ?>
                    <div class="user-menu ms-auto">
                        <div class="relative">
                            <button id="headerProfileBtn" class="flex items-center gap-3 focus:outline-none group">
                                <div class="hidden md:flex flex-col text-right">
                                    <span
                                        class="text-sm font-semibold text-gray-700 group-hover:text-blue-600 transition-colors">
                                        <?= htmlspecialchars(explode(' ', $_SESSION['full_name'] ?? 'User')[0]) ?>
                                    </span>
                                    <span class="text-xs text-gray-400"><?= ucfirst($_SESSION['role'] ?? 'Staff') ?></span>
                                </div>
                                <div class="relative">
                                    <img src="<?= !empty($_SESSION['profile_pic']) ? 'uploads/profile/' . $_SESSION['profile_pic'] . '?t=' . time() : 'assets/img/default-avatar.png' ?>"
                                        alt="Profile"
                                        class="w-10 h-10 rounded-full object-cover border-2 border-transparent group-hover:border-blue-500 shadow-md transition-all">
                                    <div
                                        class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full">
                                    </div>
                                </div>
                                <i
                                    class="fas fa-chevron-down text-gray-400 text-xs transition-transform group-hover:rotate-180"></i>
                            </button>

                            <div id="profileDropdown"
                                class="hidden absolute right-0 mt-4 w-72 bg-white rounded-2xl shadow-2xl border border-gray-100 ring-1 ring-black ring-opacity-5 z-[2000] overflow-hidden transform origin-top-right transition-all duration-200">
                                <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 text-white text-center">
                                    <div class="relative inline-block mb-3">
                                        <img src="<?= !empty($_SESSION['profile_pic']) ? 'uploads/profile/' . $_SESSION['profile_pic'] . '?t=' . time() : 'assets/img/default-avatar.png' ?>"
                                            alt="Profile"
                                            class="w-20 h-20 rounded-full object-cover border-4 border-white/30 shadow-lg">
                                        <div
                                            class="absolute bottom-1 right-1 bg-green-500 border-2 border-blue-800 p-1.5 rounded-full">
                                        </div>
                                    </div>
                                    <h3 class="font-bold text-lg"><?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?>
                                    </h3>
                                    <p class="text-blue-200 text-sm"><?= ucfirst($_SESSION['role'] ?? 'Staff') ?></p>
                                </div>

                                <div class="p-2 space-y-1">
                                    <a href="#" id="headerSettingsBtn"
                                        class="flex items-center px-4 py-3 text-sm text-gray-700 rounded-xl hover:bg-gray-50 transition-colors group">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mr-3 group-hover:bg-blue-100 transition-colors">
                                            <i class="fas fa-user-cog"></i>
                                        </div>
                                        <div>
                                            <span class="font-medium">Pengaturan Akun</span>
                                            <p class="text-xs text-gray-500">Update profil & password</p>
                                        </div>
                                    </a>

                                    <div class="h-px bg-gray-100 my-2 mx-4"></div>

                                    <a href="#" id="headerLogoutBtn"
                                        class="flex items-center px-4 py-3 text-sm text-red-600 rounded-xl hover:bg-red-50 transition-colors group">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center mr-3 group-hover:bg-red-100 transition-colors">
                                            <i class="fas fa-sign-out-alt"></i>
                                        </div>
                                        <span class="font-medium">Logout</span>
                                    </a>
                                </div>

                                <div class="bg-gray-50 p-3 text-center border-t border-gray-100">
                                    <p class="text-[10px] text-gray-400 uppercase tracking-widest font-semibold">Karunia
                                        Textile System</p>
                                </div>
                            </div>
                        </div>
                </header>

                <div class="content-wrapper animate-fade-up">
                    <?php
                    if (file_exists($module_path)) {
                        include $module_path;
                    } else {
                        echo "<div class='card'><h2>Halaman tidak ditemukan</h2><p>Modul: $page</p></div>";
                    }
                    ?>
                </div>
            </main>
        </div>

        <?php
        if (isset($_SESSION['user_id'])) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $currentUser = $stmt->fetch();
        }
        ?>

        <div id="profileModal"
            class="hidden fixed inset-0 z-[3000] flex items-center justify-center bg-gray-900 bg-opacity-60 backdrop-blur-sm modal-backdrop transition-opacity duration-300">
            <div
                class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform scale-100 transition-transform duration-300 animate-fade-in-up m-4 relative">
                <button id="closeProfileModalBtn"
                    class="absolute top-4 right-4 text-white hover:text-gray-200 z-10 focus:outline-none">
                    <i class="fas fa-times text-xl"></i>
                </button>

                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-8 text-center text-white">
                    <h2 class="text-2xl font-bold mb-1">Pengaturan Akun</h2>
                    <p class="text-blue-100 text-sm opacity-90">Update profile information & security</p>

                    <div class="relative inline-block mt-6">
                        <img src="<?= !empty($currentUser['profile_pic']) ? 'uploads/profile/' . $currentUser['profile_pic'] . '?t=' . time() : 'assets/img/default-avatar.png' ?>"
                            id="profileImagePreview" alt="Foto Profil"
                            class="w-24 h-24 rounded-full object-cover border-4 border-white/30 shadow-lg bg-white">
                        <label for="profile_pic"
                            class="absolute bottom-0 right-0 bg-white text-blue-600 p-2 rounded-full shadow-md cursor-pointer hover:bg-gray-100 transition-colors">
                            <i class="fas fa-camera text-sm"></i>
                        </label>
                    </div>
                </div>

                <div class="p-8">
                    <form action="modules/profile/process_update.php" method="POST" enctype="multipart/form-data"
                        class="space-y-5">
                        <input type="file" id="profile_pic" name="profile_pic" accept="image/*" class="hidden">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" name="full_name"
                                        value="<?= htmlspecialchars($currentUser['full_name']) ?>" required
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" name="email"
                                        value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>" required
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="text" name="phone"
                                        value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>" placeholder="+62..."
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm">
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-5">
                            <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center"><i
                                    class="fas fa-lock mr-2 text-gray-400"></i> Keamanan (Opsional)</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <input type="password" name="password" placeholder="Password Baru"
                                        class="block w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50 focus:bg-white">
                                </div>
                                <div>
                                    <input type="password" name="confirm_password" placeholder="Konfirmasi"
                                        class="block w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-gray-50 focus:bg-white">
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center">
                                <i class="fas fa-save mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="logoutModal"
            class="hidden fixed inset-0 z-[3000] flex items-center justify-center bg-gray-900 bg-opacity-60 backdrop-blur-sm modal-backdrop transition-opacity duration-300">
            <div
                class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center transform scale-100 transition-transform duration-300 animate-fade-in-up m-4">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-sign-out-alt text-2xl text-red-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Logout</h3>
                <p class="text-gray-500 mb-6 text-sm">Apakah anda yakin ingin keluar dari aplikasi?</p>

                <div class="flex gap-3 justify-center">
                    <button id="cancelLogoutBtn"
                        class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <a href="modules/auth/logout.php" id="confirmLogoutBtn"
                        class="px-5 py-2.5 rounded-xl bg-red-600 text-white font-medium hover:bg-red-700 shadow-lg hover:shadow-xl transition-all">
                        Ya, Keluar
                    </a>
                </div>
                <button id="closeLogoutModalBtn" class="hidden"></button>
            </div>
        </div>

    <?php else: ?>
        <?php
        if (file_exists($module_path)) {
            include $module_path;
        } else {
            echo "Halaman tidak ditemukan.";
        }
        ?>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js?v=<?= time() ?>"></script>
</body>

</html>