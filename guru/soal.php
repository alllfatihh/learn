<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

$bab_id = $_GET['bab_id'] ?? null;
if (!$bab_id) die("ID Bab tidak ditemukan.");

// Validasi
$stmt = $pdo->prepare("
    SELECT b.title, b.kelas_id 
    FROM bab b 
    JOIN kelas k ON b.kelas_id = k.id 
    WHERE b.id = ? AND k.guru_id = ?
");
$stmt->execute([$bab_id, $_SESSION['user_id']]);
$babInfo = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$babInfo) die("Akses ditolak.");

// Hapus Soal
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM soal WHERE id = ? AND bab_id = ?");
    $stmt->execute([$id, $bab_id]);
    header("Location: soal.php?bab_id=$bab_id");
    exit;
}

// Daftar Soal
$stmt = $pdo->prepare("SELECT * FROM soal WHERE bab_id = ? ORDER BY created_at ASC");
$stmt->execute([$bab_id]);
$soalList = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>
<section>
    <h2>Bank Soal: <?= htmlspecialchars($babInfo['title']) ?></h2>
    <div style="margin-bottom: 15px;">
        <a href="bab.php?kelas_id=<?= $babInfo['kelas_id'] ?>" style="display:inline-block; padding: 10px; background: #6c757d; color: white; text-decoration:none; border-radius:4px;">&laquo; Kembali ke Bab</a>
        <a href="soal_form.php?bab_id=<?= $bab_id ?>" style="display:inline-block; padding: 10px; background: #28a745; color: white; text-decoration:none; border-radius:4px;">+ Tambah Soal Pilihan Ganda</a>
    </div>
    
    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background-color: #eee;">
                <th>Pertanyaan</th>
                <th>Kunci Jawaban</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($soalList) > 0): ?>
                <?php foreach($soalList as $index => $soal): ?>
                    <tr>
                        <td><?= ($index+1). '. ' . htmlspecialchars(substr($soal['question'], 0, 100)) ?>...</td>
                        <td><strong><?= strtoupper($soal['correct_answer']) ?></strong></td>
                        <td>
                            <a href="soal_form.php?bab_id=<?= $bab_id ?>&id=<?= $soal['id'] ?>" style="color: orange;">Edit</a> |
                            <a href="soal.php?bab_id=<?= $bab_id ?>&delete=<?= $soal['id'] ?>" style="color: red;" onclick="return confirm('Yakin?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center;">Belum ada soal di bab ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
<?php include '../includes/footer.php'; ?>
