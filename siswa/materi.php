<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('siswa');
$user_id = $_SESSION['user_id'];
$materi_id = $_GET['id'] ?? 0;

// Ambil data materi, bab, dan kelas, pastikan siswa terdaftar di kelas tsb
$stmt = $pdo->prepare("
    SELECT m.*, b.title as bab_title, k.id as kelas_id, k.name as kelas_name 
    FROM materi m 
    JOIN bab b ON m.bab_id = b.id 
    JOIN kelas k ON b.kelas_id = k.id 
    JOIN kelas_user ku ON k.id = ku.kelas_id 
    WHERE m.id = ? AND ku.user_id = ?
");
$stmt->execute([$materi_id, $user_id]);
$materi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$materi) {
    // Jika tidak ditemukan atau bukan kelasnya
    header('Location: kelas.php');
    exit;
}

include '../includes/header.php';
?>

<div class="mb-4">
    <a href="bab.php?kelas_id=<?= $materi['kelas_id'] ?>" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">&larr; Kembali ke Bab</a>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h1 class="text-2xl leading-6 font-bold text-gray-900"><?= htmlspecialchars($materi['title']) ?></h1>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">
            Bab: <?= htmlspecialchars($materi['bab_title']) ?> | Kelas: <?= htmlspecialchars($materi['kelas_name']) ?>
        </p>
    </div>
    <div class="px-4 py-6 sm:px-6 prose max-w-none text-gray-800">
        <?php if($materi['tipe'] === 'teks'): ?>
            <?= nl2br(htmlspecialchars($materi['konten_teks'])) ?>
        <?php elseif($materi['tipe'] === 'video' && !empty($materi['link_video'])): ?>
            <?php
            // Konversi link youtube standar ke format embed
            $embed_url = $materi['link_video'];
            if (preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $materi['link_video'], $matches)) {
                $embed_url = 'https://www.youtube.com/embed/' . $matches[1];
            } elseif (preg_match('/youtu\\.be\\/([^\\?\\&]+)/', $materi['link_video'], $matches)) {
                $embed_url = 'https://www.youtube.com/embed/' . $matches[1];
            }
            ?>
            <div class="aspect-w-16 aspect-h-9">
                <iframe src="<?= htmlspecialchars($embed_url) ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%; height:500px;"></iframe>
            </div>
        <?php elseif($materi['tipe'] === 'pdf' && !empty($materi['file_path'])): ?>
            <div style="height: 600px;">
                <embed src="/<?= htmlspecialchars($materi['file_path']) ?>" type="application/pdf" width="100%" height="100%" />
            </div>
            <div class="mt-4">
                <a href="/<?= htmlspecialchars($materi['file_path']) ?>" target="_blank" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">Download File jika tidak tampil</a>
            </div>
        <?php else: ?>
            <p class="text-gray-500 italic">Konten tidak tersedia.</p>
        <?php endif; ?>
    </div>
    <div class="px-4 py-4 sm:px-6 bg-gray-50 border-t border-gray-200 flex justify-end">
        <a href="bab.php?kelas_id=<?= $materi['kelas_id'] ?>" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Selesai Membaca
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
