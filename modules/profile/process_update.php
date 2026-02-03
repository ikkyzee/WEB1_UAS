<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

try {
    if (empty($full_name) || empty($email)) {
        throw new Exception("Nama dan Email wajib diisi.");
    }

    $profile_pic_name = null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            throw new Exception("Format file tidak valid. Gunakan JPG, PNG, atau GIF.");
        }

        if ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            throw new Exception("Ukuran file terlalu besar. Maksimal 2MB.");
        }

        $upload_dir = '../../uploads/profile/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_filename = uniqid() . '.' . $ext;
        $destination = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destination)) {
            $profile_pic_name = $new_filename;
        } else {
            throw new Exception("Gagal mengupload foto profil.");
        }
    }

    $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?";
    $params = [$full_name, $email, $phone];

    if ($profile_pic_name) {
        $sql .= ", profile_pic = ?";
        $params[] = $profile_pic_name;

        $_SESSION['profile_pic'] = $profile_pic_name;
    }

    if (!empty($password)) {
        if ($password !== $confirm_password) {
            throw new Exception("Konfirmasi password tidak cocok.");
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql .= ", password = ?";
        $params[] = $hashed_password;
    }

    $sql .= " WHERE id = ?";
    $params[] = $user_id;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $_SESSION['full_name'] = $full_name;

    $_SESSION['success'] = "Profil berhasil diperbarui!";
    header('Location: ../../index.php');
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header('Location: ../../index.php');
    exit;
}
