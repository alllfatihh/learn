<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('guru');

$bab_id = (int)($_GET['bab_id'] ?? 0);
$guru_id = $_SESSION['user_id'];

// Pastikan bab ini ada dan kelasnya milik guru
$stmt = $pdo->prepare("SELECT b.*, k.name as kelas_name, k.id as kelas_id FROM bab b JOIN kelas k ON b.kelas_id = k.id WHERE b.id = ? AND k.guru_id = ?");
$stmt->execute([$bab_id, $guru_id]);
$bab = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bab) {
    $_SESSION['error'] = 'Bab tidak ditemukan atau akses ditolak.';
    header('Location: kelas.php');
    exit;
}

// Ambil daftar materi
$stmt = $pdo->prepare("SELECT * FROM materi WHERE bab_id = ? ORDER BY `order` ASC, id ASC");
$stmt->execute([$bab_id]);
$materi_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="mb-4">
    <a href="bab.php?kelas_id=<?= $bab['kelas_id'] ?>" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">&larr; Kembali ke Bab & Materi</a>
</div>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Kelola Materi: <?= htmlspecialchars($bab['title']) ?></h1>
        <p class="text-sm text-gray-600">Kelas: <?= htmlspecialchars($bab['kelas_name']) ?></p>
    </div>
    <button onclick="bukaModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
        + Tambah Materi
    </button>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="bg-white shadow overflow-hidden sm:rounded-md">
    <ul class="divide-y divide-gray-200">
        <?php if(count($materi_list) > 0): ?>
            <?php foreach($materi_list as $m): ?>
                <li>
                    <div class="px-4 py-4 sm:px-6 flex items-center justify-between">
                        <div>
                            <p class="text-lg font-medium text-indigo-600 truncate">
                                <?= htmlspecialchars($m['title']) ?>
                            </p>
                            <p class="text-sm text-gray-500">Tipe Konten: <span class="font-semibold uppercase"><?= htmlspecialchars($m['tipe']) ?></span></p>
                        </div>
                        <div class="space-x-2">
                            <a href="materi_preview.php?id=<?= $m['id'] ?>" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium">Lihat (Preview)</a>
                            <form action="materi_proses.php" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="bab_id" value="<?= $bab_id ?>">
                                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium">Hapus</button>
                            </form>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>
                <div class="px-4 py-4 sm:px-6 text-sm text-gray-500 text-center">Belum ada materi untuk bab ini.</div>
            </li>
        <?php endif; ?>
    </ul>
</div>

<!-- Modal Tambah Materi -->
<div id="modalTambahMateri" class="fixed z-10 inset-0 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
      <form action="materi_proses.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" value="create">
          <input type="hidden" name="bab_id" value="<?= $bab_id ?>">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Tambah Materi Baru</h3>
            <div class="mt-4">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Judul Materi</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="title" name="title" type="text" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="tipe">Tipe Konten</label>
                    <select class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="tipe" name="tipe" onchange="gantiTipe(this.value)" required>
                        <option value="teks">Teks Editor / HTML</option>
                        <option value="video">Link YouTube</option>
                        <option value="pdf">Upload PDF / Dokumen</option>
                    </select>
                </div>

                <div id="input_teks" class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="konten_teks">Isi Materi (Teks)</label>
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="konten_teks" name="konten_teks" rows="5"></textarea>
                </div>

                <div id="input_video" class="mb-4 hidden">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="link_video">Link YouTube</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="link_video" name="link_video" type="url" placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <div id="input_pdf" class="mb-4 hidden">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="file_upload">Upload File (PDF/Word/Excel dll)</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="file_upload" name="file_upload" type="file">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="order">Urutan Tampil (Angka)</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="order" name="order" type="number" value="0">
                </div>
            </div>
          </div>
          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
            <button type="button" onclick="tutupModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
function bukaModal() {
    document.getElementById('modalTambahMateri').classList.remove('hidden');
}

function tutupModal() {
    document.getElementById('modalTambahMateri').classList.add('hidden');
}

function gantiTipe(tipe) {
    document.getElementById('input_teks').classList.add('hidden');
    document.getElementById('input_video').classList.add('hidden');
    document.getElementById('input_pdf').classList.add('hidden');
    
    if (tipe === 'teks') {
        document.getElementById('input_teks').classList.remove('hidden');
    } else if (tipe === 'video') {
        document.getElementById('input_video').classList.remove('hidden');
    } else if (tipe === 'pdf') {
        document.getElementById('input_pdf').classList.remove('hidden');
    }
}
</script>

<?php include '../includes/footer.php'; ?>
