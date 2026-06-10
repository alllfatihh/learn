<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kelas_id'])) {
    $kelas_id = (int)$_POST['kelas_id'];
    
    // Cek apakah belum bergabung
    $stmt = $pdo->prepare("SELECT * FROM kelas_user WHERE kelas_id = ? AND user_id = ?");
    $stmt->execute([$kelas_id, $_SESSION['user_id']]);
    if (!$stmt->fetch()) {
        $insert = $pdo->prepare("INSERT INTO kelas_user (kelas_id, user_id) VALUES (?, ?)");
        $insert->execute([$kelas_id, $_SESSION['user_id']]);
    }
}
header('Location: kelas.php');
exit;
