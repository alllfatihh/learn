<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('siswa');
$user_id = $_SESSION['user_id'];
$kelas_id = $_GET['kelas_id'] ?? 0;

// Cek apakah siswa terdaftar di kelas ini
$stmt = $pdo->prepare("SELECT k.*, u.name as nama_guru FROM kelas k JOIN kelas_user ku ON k.id = ku.kelas_id JOIN users u ON k.guru_id = u.id WHERE k.id = ? AND ku.user_id = ?");
$stmt->execute([$kelas_id, $user_id]);
$kelas = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kelas) {
    header('Location: kelas.php');
    exit;
}

// Ambil daftar bab beserta materi dan status ujian
$stmt = $pdo->prepare("SELECT * FROM bab WHERE kelas_id = ? ORDER BY `order` ASC, id ASC");
$stmt->execute([$kelas_id]);
$bab_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="mb-4">
    <a href="kelas.php" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">&larr; Kembali ke Daftar Kelas Saya</a>
</div>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($kelas['name']) ?></h1>
    <p class="text-sm text-gray-600">Guru: <?= htmlspecialchars($kelas['nama_guru']) ?></p>
    <p class="text-sm text-gray-600 mt-2"><?= nl2br(htmlspecialchars($kelas['description'])) ?></p>
</div>

<div class="space-y-6">
    <?php if(count($bab_list) > 0): ?>
        <?php foreach($bab_list as $b): ?>
            <?php
            // Ambil materi untuk bab ini
            $stmt = $pdo->prepare("SELECT * FROM materi WHERE bab_id = ? ORDER BY `order` ASC, id ASC");
            $stmt->execute([$b['id']]);
            $materi_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Ambil status ujian terakhir untuk bab ini
            $stmt = $pdo->prepare("SELECT skor, finished_at FROM sesi_ujian WHERE user_id = ? AND bab_id = ? ORDER BY finished_at DESC LIMIT 1");
            $stmt->execute([$user_id, $b['id']]);
            $ujian = $stmt->fetch(PDO::FETCH_ASSOC);
            ?>
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Bab: <?= htmlspecialchars($b['title']) ?></h3>
                    <?php if($ujian && $ujian['finished_at']): ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Skor Ujian: <?= $ujian['skor'] ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Daftar Materi:</h4>
                    <?php if(count($materi_list) > 0): ?>
                        <ul class="list-disc pl-5 space-y-2 mb-6">
                            <?php foreach($materi_list as $m): ?>
                                <li>
                                    <a href="materi.php?id=<?= $m['id'] ?>" class="text-indigo-600 hover:text-indigo-900">
                                        <?= htmlspecialchars($m['title']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-sm text-gray-500 italic mb-6">Belum ada materi di bab ini.</p>
                    <?php endif; ?>

                    <div class="border-t border-gray-200 pt-4">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Ujian Bab:</h4>
                        <?php if($ujian && $ujian['finished_at']): ?>
                            <p class="text-sm text-gray-600 mb-3">Anda sudah menyelesaikan ujian untuk bab ini pada <?= date('d M Y H:i', strtotime($ujian['finished_at'])) ?>.</p>
                            <a href="ujian.php?bab_id=<?= $b['id'] ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                Kerjakan Ulang Ujian
                            </a>
                        <?php else: ?>
                            <p class="text-sm text-gray-600 mb-3">Selesaikan semua materi sebelum memulai ujian.</p>
                            <form action="ujian.php" method="GET" class="inline">
                                <input type="hidden" name="bab_id" value="<?= $b['id'] ?>">
                                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Mulai Ujian
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
            <p class="text-sm text-yellow-700">Guru belum menambahkan bab untuk kelas ini.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
