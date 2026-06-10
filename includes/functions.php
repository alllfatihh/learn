<?php
// includes/functions.php

function checkAuth() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login.php');
        exit;
    }
}

function checkRole($role) {
    checkAuth();
    if ($_SESSION['role'] !== $role) {
        header('Location: /index.php');
        exit;
    }
}

function getStatsGuru($pdo, $guru_id) {
    // Total kelas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kelas WHERE guru_id = ?");
    $stmt->execute([$guru_id]);
    $total_kelas = $stmt->fetchColumn();

    // Total siswa di semua kelas
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) FROM kelas_user ku JOIN kelas k ON ku.kelas_id = k.id WHERE k.guru_id = ?");
    $stmt->execute([$guru_id]);
    $total_siswa = $stmt->fetchColumn();

    // Total ujian yang sudah selesai
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM sesi_ujian su JOIN bab b ON su.bab_id = b.id JOIN kelas k ON b.kelas_id = k.id WHERE k.guru_id = ? AND su.finished_at IS NOT NULL");
    $stmt->execute([$guru_id]);
    $total_ujian = $stmt->fetchColumn();

    return [
        'total_kelas' => $total_kelas,
        'total_siswa' => $total_siswa,
        'total_ujian' => $total_ujian
    ];
}

function getStatsSiswa($pdo, $siswa_id) {
    // Total kelas yang diikuti
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kelas_user WHERE user_id = ?");
    $stmt->execute([$siswa_id]);
    $total_kelas = $stmt->fetchColumn();

    // Total ujian selesai
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM sesi_ujian WHERE user_id = ? AND finished_at IS NOT NULL");
    $stmt->execute([$siswa_id]);
    $total_ujian = $stmt->fetchColumn();

    // Rata-rata skor
    $stmt = $pdo->prepare("SELECT AVG(skor) FROM sesi_ujian WHERE user_id = ? AND finished_at IS NOT NULL");
    $stmt->execute([$siswa_id]);
    $rata_skor = $stmt->fetchColumn();

    return [
        'total_kelas' => $total_kelas,
        'total_ujian' => $total_ujian,
        'rata_skor' => $rata_skor ? round($rata_skor) : 0
    ];
}
?>
