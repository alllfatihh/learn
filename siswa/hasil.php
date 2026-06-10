<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

$sesi_id = $_GET['sesi_id'] ?? null;
if (!$sesi_id) die("Sesi ujian tidak ditemukan.");

// Validasi
$stmt = $pdo->prepare("
    SELECT s.*, b.title as bab_title, b.kelas_id 
    FROM sesi_ujian s
    JOIN bab b ON s.bab_id = b.id
    WHERE s.id = ? AND s.user_id = ?
");
$stmt->execute([$sesi_id, $_SESSION['user_id']]);
$sesi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sesi) die("Akses ditolak.");

include '../includes/header.php';
?>
<section style="text-align:center; padding: 40px 20px;">
    <h2>Hasil Ujian: <?= htmlspecialchars($sesi['bab_title']) ?></h2>
    
    <div style="margin: 30px auto; background: white; padding: 30px; border-radius: 10px; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 10px; color: #555;">Nilai Anda</h3>
        <h1 style="font-size: 64px; margin: 0; color: <?= $sesi['skor'] >= 75 ? '#28a745' : '#dc3545' ?>;">
            <?= round($sesi['skor']) ?>
        </h1>
        <p style="margin-top: 15px; color: #777;">Selesai pada: <?= date('d M Y, H:i', strtotime($sesi['finished_at'])) ?></p>
    </div>

    <div>
        <a href="bab.php?kelas_id=<?= $sesi['kelas_id'] ?>" style="display:inline-block; padding: 12px 25px; background: #35424a; color: white; text-decoration:none; border-radius:4px;">Kembali ke Daftar Bab</a>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
