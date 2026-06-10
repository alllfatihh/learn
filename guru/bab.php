<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('guru');

$kelas_id = $_GET['kelas_id'] ?? 0;
$guru_id = $_SESSION['user_id'];

// Pastikan kelas ini milik guru yang login
$stmt = $pdo->prepare("SELECT * FROM kelas WHERE id = ? AND guru_id = ?");
$stmt->execute([$kelas_id, $guru_id]);
$kelas = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kelas) {
    header('Location: kelas.php');
    exit;
}

// Ambil daftar bab
$stmt = $pdo->prepare("SELECT * FROM bab WHERE kelas_id = ? ORDER BY `order` ASC, id ASC");
$stmt->execute([$kelas_id]);
$bab_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="mb-4">
    <a href="kelas.php" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">&larr; Kembali ke Daftar Kelas</a>
</div>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Bab & Materi: <?= htmlspecialchars($kelas['name']) ?></h1>
        <p class="text-sm text-gray-600">Kelola bab, materi, dan soal untuk kelas ini.</p>
    </div>
    <button onclick="document.getElementById('modalTambahBab').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
        + Buat Bab Baru
    </button>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="space-y-4">
    <?php if(count($bab_list) > 0): ?>
        <?php foreach($bab_list as $b): ?>
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 flex justify-between items-center bg-gray-50 border-b border-gray-200">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Bab: <?= htmlspecialchars($b['title']) ?></h3>
                    </div>
                    <div class="space-x-2">
                        <button onclick="editBab(<?= $b['id'] ?>, '<?= htmlspecialchars($b['title'], ENT_QUOTES) ?>', <?= $b['order'] ?>)" class="text-sm text-yellow-600 hover:text-yellow-900 font-medium">Edit Bab</button>
                        <form action="bab_proses.php" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus bab ini beserta materi & soalnya?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="kelas_id" value="<?= $kelas_id ?>">
                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                            <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium">Hapus Bab</button>
                        </form>
                    </div>
                </div>
                <div class="px-4 py-5 sm:p-6 flex space-x-4">
                    <!-- Navigasi Materi dan Soal untuk Bab ini -->
                    <a href="materi.php?bab_id=<?= $b['id'] ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                        Kelola Materi
                    </a>
                    <a href="soal.php?bab_id=<?= $b['id'] ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                        Kelola Soal Ujian
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 text-center text-gray-500">
            Belum ada bab untuk kelas ini. Buat bab pertama Anda.
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah/Edit Bab -->
<div id="modalTambahBab" class="fixed z-10 inset-0 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
      <form action="bab_proses.php" method="POST" id="formBab">
          <input type="hidden" name="action" id="formAction" value="create">
          <input type="hidden" name="kelas_id" value="<?= $kelas_id ?>">
          <input type="hidden" name="id" id="formId" value="">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Buat Bab Baru</h3>
            <div class="mt-4">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Judul Bab</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="title" name="title" type="text" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="order">Urutan (Angka)</label>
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
function tutupModal() {
    document.getElementById('modalTambahBab').classList.add('hidden');
    document.getElementById('formBab').reset();
    document.getElementById('formAction').value = 'create';
    document.getElementById('formId').value = '';
    document.getElementById('modal-title').innerText = 'Buat Bab Baru';
}

function editBab(id, title, order) {
    document.getElementById('formAction').value = 'update';
    document.getElementById('formId').value = id;
    document.getElementById('title').value = title;
    document.getElementById('order').value = order;
    document.getElementById('modal-title').innerText = 'Edit Bab';
    document.getElementById('modalTambahBab').classList.remove('hidden');
}
</script>

<?php include '../includes/footer.php'; ?>
