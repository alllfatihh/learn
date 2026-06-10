<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

checkAuth();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'guru') {
    $stats = getStatsGuru($pdo, $user_id);
    
    // Aktivitas terbaru: sesi ujian siswa di kelas guru ini
    $stmt = $pdo->prepare("SELECT u.name as nama_siswa, b.title as judul_bab, k.name as nama_kelas, su.skor, su.finished_at FROM sesi_ujian su JOIN bab b ON su.bab_id = b.id JOIN kelas k ON b.kelas_id = k.id JOIN users u ON su.user_id = u.id WHERE k.guru_id = ? AND su.finished_at IS NOT NULL ORDER BY su.finished_at DESC LIMIT 5");
    $stmt->execute([$user_id]);
    $recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stats = getStatsSiswa($pdo, $user_id);
    
    // Aktivitas terbaru: sesi ujian siswa ini
    $stmt = $pdo->prepare("SELECT b.title as judul_bab, k.name as nama_kelas, su.skor, su.finished_at FROM sesi_ujian su JOIN bab b ON su.bab_id = b.id JOIN kelas k ON b.kelas_id = k.id WHERE su.user_id = ? AND su.finished_at IS NOT NULL ORDER BY su.finished_at DESC LIMIT 5");
    $stmt->execute([$user_id]);
    $recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

include 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
    <p class="mt-2 text-sm text-gray-600">Ini adalah ringkasan aktivitas dan performa Anda di LMS.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-8">
    <?php if($role === 'guru'): ?>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Total Kelas Diajar</dt>
                <dd class="mt-1 text-3xl font-semibold text-indigo-600"><?= $stats['total_kelas'] ?></dd>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Total Siswa</dt>
                <dd class="mt-1 text-3xl font-semibold text-green-600"><?= $stats['total_siswa'] ?></dd>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Total Ujian Dinilai</dt>
                <dd class="mt-1 text-3xl font-semibold text-blue-600"><?= $stats['total_ujian'] ?></dd>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Kelas Diikuti</dt>
                <dd class="mt-1 text-3xl font-semibold text-indigo-600"><?= $stats['total_kelas'] ?></dd>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Ujian Selesai</dt>
                <dd class="mt-1 text-3xl font-semibold text-blue-600"><?= $stats['total_ujian'] ?></dd>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Rata-rata Skor</dt>
                <dd class="mt-1 text-3xl font-semibold text-green-600"><?= $stats['rata_skor'] ?></dd>
            </div>
        </div>
    <?php endif; ?>
</div>

<h2 class="text-xl font-bold text-gray-900 mb-4">Aktivitas Ujian Terbaru</h2>
<div class="bg-white shadow overflow-hidden sm:rounded-md">
    <ul class="divide-y divide-gray-200">
        <?php if(count($recent_activities) > 0): ?>
            <?php foreach($recent_activities as $activity): ?>
                <li>
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-indigo-600 truncate">
                                <?= htmlspecialchars($activity['judul_bab']) ?> - <?= htmlspecialchars($activity['nama_kelas']) ?>
                            </p>
                            <div class="ml-2 flex-shrink-0 flex">
                                <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $activity['skor'] >= 70 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    Skor: <?= $activity['skor'] ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <?php if($role === 'guru'): ?>
                                    <p class="flex items-center text-sm text-gray-500 mr-6">
                                        Siswa: <?= htmlspecialchars($activity['nama_siswa']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                <p>Selesai pada: <?= date('d M Y H:i', strtotime($activity['finished_at'])) ?></p>
                            </div>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>
                <div class="px-4 py-4 sm:px-6 text-sm text-gray-500">Belum ada aktivitas ujian yang selesai.</div>
            </li>
        <?php endif; ?>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>
