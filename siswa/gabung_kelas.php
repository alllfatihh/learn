<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('siswa');
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas_id = (int)$_POST['kelas_id'];
    // Cek apakah sudah gabung
    $stmt = $pdo->prepare("SELECT * FROM kelas_user WHERE kelas_id = ? AND user_id = ?");
    $stmt->execute([$kelas_id, $user_id]);
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO kelas_user (kelas_id, user_id) VALUES (?, ?)");
        $stmt->execute([$kelas_id, $user_id]);
        $_SESSION['success'] = "Berhasil bergabung ke kelas!";
    }
    header("Location: kelas.php");
    exit;
}

// Ambil kelas yang BELUM diikuti oleh siswa
$stmt = $pdo->prepare("SELECT k.*, u.name as nama_guru FROM kelas k JOIN users u ON k.guru_id = u.id WHERE k.id NOT IN (SELECT kelas_id FROM kelas_user WHERE user_id = ?) ORDER BY k.created_at DESC");
$stmt->execute([$user_id]);
$kelas_tersedia = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Gabung Kelas Baru</h1>
    <p class="text-sm text-gray-600">Pilih kelas yang tersedia di bawah ini untuk mulai belajar.</p>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php if(count($kelas_tersedia) > 0): ?>
        <?php foreach($kelas_tersedia as $k): ?>
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
                <div class="px-4 py-5 sm:p-6 flex flex-col h-full">
                    <h3 class="text-lg font-medium text-indigo-600 truncate"><?= htmlspecialchars($k['name']) ?></h3>
                    <p class="mt-1 text-sm text-gray-500 mb-4 flex-grow"><?= htmlspecialchars($k['description']) ?></p>
                    <div class="mt-4 pt-4 border-t border-gray-200 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600">Guru: <?= htmlspecialchars($k['nama_guru']) ?></span>
                        <form method="POST">
                            <input type="hidden" name="kelas_id" value="<?= $k['id'] ?>">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Gabung
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full">
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                <div class="flex">
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">Tidak ada kelas baru yang tersedia saat ini. Anda mungkin sudah mengikuti semua kelas, atau belum ada guru yang membuat kelas.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
