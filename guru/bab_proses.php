<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('guru');

$action = $_POST['action'] ?? '';
$kelas_id = (int)($_POST['kelas_id'] ?? 0);
$guru_id = $_SESSION['user_id'];

// Pastikan kelas ini milik guru
$stmt = $pdo->prepare("SELECT id FROM kelas WHERE id = ? AND guru_id = ?");
$stmt->execute([$kelas_id, $guru_id]);
if (!$stmt->fetch()) {
    $_SESSION['error'] = 'Akses ditolak.';
    header("Location: kelas.php");
    exit;
}

if ($action === 'create') {
    $title = trim($_POST['title'] ?? '');
    $order = (int)($_POST['order'] ?? 0);

    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO bab (kelas_id, title, `order`) VALUES (?, ?, ?)");
        $stmt->execute([$kelas_id, $title, $order]);
        $_SESSION['success'] = 'Bab berhasil dibuat!';
    } else {
        $_SESSION['error'] = 'Judul bab wajib diisi!';
    }
} elseif ($action === 'update') {
    $id = (int)$_POST['id'];
    $title = trim($_POST['title'] ?? '');
    $order = (int)($_POST['order'] ?? 0);

    if (!empty($title)) {
        $stmt = $pdo->prepare("UPDATE bab SET title = ?, `order` = ? WHERE id = ? AND kelas_id = ?");
        $stmt->execute([$title, $order, $id, $kelas_id]);
        $_SESSION['success'] = 'Bab berhasil diperbarui!';
    } else {
        $_SESSION['error'] = 'Judul bab wajib diisi!';
    }
} elseif ($action === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM bab WHERE id = ? AND kelas_id = ?");
    $stmt->execute([$id, $kelas_id]);
    $_SESSION['success'] = 'Bab berhasil dihapus!';
}

header("Location: bab.php?kelas_id=" . $kelas_id);
exit;
?>
