<?php
if (!isset($_SESSION['user_id'])) {
    exit;
}

require_once 'config/database.php';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Pengaturan Akun</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <img src="<?= !empty($user['profile_pic']) ? 'uploads/profile/' . $user['profile_pic'] : 'assets/img/default-avatar.png' ?>"
                    alt="Foto Profil" class="img-fluid rounded-circle mb-3"
                    style="width: 150px; height: 150px; object-fit: cover; border: 4px solid var(--border-color);">
                <h4>
                    <?= htmlspecialchars($user['full_name']) ?>
                </h4>
                <p class="text-muted">
                    <?= ucfirst($user['role']) ?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card show-up-animation">
            <div class="card-body">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?= $_SESSION['success'];
                        unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="modules/profile/process_update.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="profile_pic" class="form-label">Ganti Foto Profil</label>
                        <input type="file" class="form-input" id="profile_pic" name="profile_pic" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, GIF. Maks 2MB.</small>
                    </div>

                    <div class="form-group">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-input" id="full_name" name="full_name"
                            value="<?= htmlspecialchars($user['full_name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-input" id="email" name="email"
                            value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-input" id="phone" name="phone"
                            value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+62...">
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-input" id="username" name="username"
                            value="<?= htmlspecialchars($user['username']) ?>" readonly
                            style="background-color: #f1f5f9;">
                        <small class="text-muted">Username tidak dapat diubah.</small>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Ganti Password (Opsional)</h5>
                    <div class="form-group">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-input" id="password" name="password"
                            placeholder="Kosongkan jika tidak ingin mengganti password">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-input" id="confirm_password" name="confirm_password">
                    </div>

                    <div class="text-right mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save" style="margin-right: 8px;"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>