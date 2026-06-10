<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

$bab_id = $_GET['bab_id'] ?? null;
if (!$bab_id) die("Bab tidak ditemukan.");

// Validasi
$stmt = $pdo->prepare("
    SELECT b.title, b.kelas_id 
    FROM bab b 
    JOIN kelas_user ku ON b.kelas_id = ku.kelas_id 
    WHERE b.id = ? AND ku.user_id = ?
");
$stmt->execute([$bab_id, $_SESSION['user_id']]);
$babInfo = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$babInfo) die("Akses ditolak.");

// Ambil Soal
$stmtSoal = $pdo->prepare("SELECT * FROM soal WHERE bab_id = ? ORDER BY RAND()");
$stmtSoal->execute([$bab_id]);
$soalList = $stmtSoal->fetchAll(PDO::FETCH_ASSOC);

if (count($soalList) === 0) {
    die("Belum ada soal ujian untuk bab ini. <a href='bab.php?kelas_id={$babInfo['kelas_id']}'>Kembali</a>");
}

include '../includes/header.php';
?>
<section>
    <h2>Ujian: <?= htmlspecialchars($babInfo['title']) ?></h2>
    <p>Silakan jawab pertanyaan di bawah ini dengan memilih satu jawaban yang paling tepat.</p>
    
    <form action="ujian_proses.php" method="POST" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <input type="hidden" name="bab_id" value="<?= $bab_id ?>">
        
        <?php foreach($soalList as $index => $soal): ?>
            <?php $options = json_decode($soal['options'], true); ?>
            <div style="margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <p><strong><?= ($index+1) ?>. <?= nl2br(htmlspecialchars($soal['question'])) ?></strong></p>
                
                <?php foreach(['a','b','c','d'] as $opt): ?>
                    <label style="display:block; margin-bottom: 8px; cursor:pointer;">
                        <input type="radio" name="jawaban[<?= $soal['id'] ?>]" value="<?= $opt ?>" required>
                        <?= strtoupper($opt) ?>. <?= htmlspecialchars($options[$opt]) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        
        <button type="submit" style="padding: 12px 20px; background: #35424a; color: white; border: none; border-radius:4px; cursor: pointer; font-size: 16px;">Kirim Jawaban & Selesaikan Ujian</button>
    </form>
</section>
<?php include '../includes/footer.php'; ?>
