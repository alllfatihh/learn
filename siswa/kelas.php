<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('siswa');
$user_id = $_SESSION['user_id'];

// Ambil kelas yang DIIKUTI oleh siswa
$stmt = $pdo->prepare("SELECT k.*, u.name as nama_guru FROM kelas k JOIN kelas_user ku ON k.id = ku.kelas_id JOIN users u ON k.guru_id = u.id WHERE ku.user_id = ? ORDER BY k.created_at DESC");
$stmt->execute([$user_id]);
$kelas_diikuti = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Kelas Saya</h1>
        <p class="text-sm text-gray-600">Daftar kelas yang sedang Anda ikuti.</p>
    </div>
    <a href="gabung_kelas.php" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
        + Gabung Kelas Lain
    </a>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php if(count($kelas_diikuti) > 0): ?>
        <?php foreach($kelas_diikuti as $k): ?>
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="px-4 py-5 sm:p-6 flex flex-col h-full">
                    <h3 class="text-lg font-medium text-indigo-600 truncate"><?= htmlspecialchars($k['name']) ?></h3>
                    <p class="mt-1 text-sm text-gray-500 mb-4 flex-grow"><?= htmlspecialchars($k['description']) ?></p>
                    <div class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600">Guru: <?= htmlspecialchars($k['nama_guru']) ?></span>
                        <a href="bab.php?kelas_id=<?= $k['id'] ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Masuk Kelas
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full">
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">Anda belum mengikuti kelas apapun. Silakan klik tombol "Gabung Kelas Lain" di atas untuk mencari kelas.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
