<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    if (empty($username) || empty($email)) {
        $_SESSION['error'] = "Username dan Email wajib diisi!";
        header('Location: ../../index.php?page=forgot_password');
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE username = ? AND email = ?");
        $stmt->execute([$username, $email]);
        $user = $stmt->fetch();

        if ($user) {
            $default_pass = '123456';
            $hashed_pass = password_hash($default_pass, PASSWORD_DEFAULT);

            $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->execute([$hashed_pass, $user['id']]);

            $_SESSION['success'] = "Identitas terverifikasi! <br> Password Anda telah direset menjadi: <b>" . $default_pass . "</b> <br> Silakan login dan segera ganti password Anda.";
            header('Location: ../../index.php?page=login');
        } else {
            $_SESSION['error'] = "Data tidak ditemukan! Pastikan Username dan Email benar.";
            header('Location: ../../index.php?page=forgot_password');
        }
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan sistem.";
        header('Location: ../../index.php?page=forgot_password');
        exit;
    }
} else {
    header('Location: ../../index.php?page=login');
    exit;
}
