<?php
session_start();
require_once __DIR__ . '/config/database.php';

$action = $_GET['action'] ?? '';

if ($action === 'register') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'siswa';

    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = 'Semua kolom wajib diisi.';
        header('Location: register.php');
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password, $role]);
        $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
        header('Location: login.php');
        exit;
    } catch(PDOException $e) {
        $_SESSION['error'] = 'Email sudah digunakan atau terjadi kesalahan sistem.';
        header('Location: register.php');
        exit;
    }
}

if ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header('Location: index.php');
        exit;
    } else {
        $_SESSION['error'] = 'Email atau password salah.';
        header('Location: login.php');
        exit;
    }
}
