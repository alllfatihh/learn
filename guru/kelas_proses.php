<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('guru');

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $guru_id = $_SESSION['user_id'];

    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO kelas (guru_id, name, description) VALUES (?, ?, ?)");
        $stmt->execute([$guru_id, $name, $description]);
        $_SESSION['success'] = 'Kelas berhasil dibuat!';
    } else {
        $_SESSION['error'] = 'Nama kelas wajib diisi!';
    }
} elseif ($action === 'update') {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $guru_id = $_SESSION['user_id'];

    if (!empty($name)) {
        // Pastikan kelas ini milik guru yang login
        $stmt = $pdo->prepare("UPDATE kelas SET name = ?, description = ? WHERE id = ? AND guru_id = ?");
        $stmt->execute([$name, $description, $id, $guru_id]);
        $_SESSION['success'] = 'Kelas berhasil diperbarui!';
    } else {
        $_SESSION['error'] = 'Nama kelas wajib diisi!';
    }
} elseif ($action === 'delete') {
    $id = (int)$_POST['id'];
    $guru_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("DELETE FROM kelas WHERE id = ? AND guru_id = ?");
    $stmt->execute([$id, $guru_id]);
    $_SESSION['success'] = 'Kelas berhasil dihapus!';
}

header('Location: kelas.php');
exit;
?>
