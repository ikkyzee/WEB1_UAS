<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan password wajib diisi!";
        header('Location: ../../index.php?page=login');
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, username, password, full_name, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                header('Location: ../../index.php');
                exit;
            } else {
                $_SESSION['error'] = "Password salah!";
                header('Location: ../../index.php?page=login');
                exit;
            }
        } else {
            $_SESSION['error'] = "Username tidak ditemukan!";
            header('Location: ../../index.php?page=login');
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header('Location: ../../index.php?page=login');
        exit;
    }
} else {
    header('Location: ../../index.php?page=login');
    exit;
}
