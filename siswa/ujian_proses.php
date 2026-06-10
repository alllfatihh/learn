<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$bab_id = $_POST['bab_id'] ?? null;
$jawabanUser = $_POST['jawaban'] ?? [];

if (!$bab_id || empty($jawabanUser)) {
    die("Data ujian tidak lengkap.");
}

// Buat Sesi Ujian baru
$stmtSesi = $pdo->prepare("INSERT INTO sesi_ujian (user_id, bab_id, finished_at) VALUES (?, ?, NOW())");
$stmtSesi->execute([$_SESSION['user_id'], $bab_id]);
$sesi_ujian_id = $pdo->lastInsertId();

$benar = 0;
$total = count($jawabanUser);

// Proses jawaban
$stmtCekSoal = $pdo->prepare("SELECT id, correct_answer FROM soal WHERE id = ?");
$stmtInsertJawaban = $pdo->prepare("INSERT INTO jawaban (sesi_ujian_id, soal_id, jawaban_user, is_correct) VALUES (?, ?, ?, ?)");

foreach ($jawabanUser as $soal_id => $jawaban_terpilih) {
    $stmtCekSoal->execute([$soal_id]);
    $soalInfo = $stmtCekSoal->fetch(PDO::FETCH_ASSOC);
    
    if ($soalInfo) {
        $is_correct = ($soalInfo['correct_answer'] === $jawaban_terpilih) ? 1 : 0;
        if ($is_correct) {
            $benar++;
        }
        $stmtInsertJawaban->execute([$sesi_ujian_id, $soal_id, $jawaban_terpilih, $is_correct]);
    }
}

// Hitung Skor (Skala 100)
$skor = ($benar / $total) * 100;

// Update Skor di Sesi Ujian
$stmtUpdateSkor = $pdo->prepare("UPDATE sesi_ujian SET skor = ? WHERE id = ?");
$stmtUpdateSkor->execute([$skor, $sesi_ujian_id]);

header("Location: hasil.php?sesi_id=$sesi_ujian_id");
exit;
