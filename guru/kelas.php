<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('guru');

$guru_id = $_SESSION['user_id'];

// Ambil daftar kelas yang diajar
$stmt = $pdo->prepare("SELECT * FROM kelas WHERE guru_id = ? ORDER BY created_at DESC");
$stmt->execute([$guru_id]);
$kelas_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Manajemen Kelas</h1>
        <p class="text-sm text-gray-600">Kelola kelas, materi, dan soal ujian Anda di sini.</p>
    </div>
    <button onclick="document.getElementById('modalTambahKelas').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
        + Buat Kelas Baru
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
        <?php if(count($kelas_list) > 0): ?>
            <?php foreach($kelas_list as $k): ?>
                <li>
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <p class="text-lg font-medium text-indigo-600 truncate">
                                <?= htmlspecialchars($k['name']) ?>
                            </p>
                            <div class="ml-2 flex-shrink-0 flex space-x-2">
                                <a href="bab.php?kelas_id=<?= $k['id'] ?>" class="text-sm text-blue-600 hover:text-blue-900 font-medium">Kelola Bab & Materi</a>
                                <span class="text-gray-300">|</span>
                                <button onclick="editKelas(<?= $k['id'] ?>, '<?= htmlspecialchars($k['name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($k['description'], ENT_QUOTES) ?>')" class="text-sm text-yellow-600 hover:text-yellow-900 font-medium">Edit</button>
                                <span class="text-gray-300">|</span>
                                <form action="kelas_proses.php" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kelas ini? Semua materi dan data siswa di dalamnya akan ikut terhapus.')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $k['id'] ?>">
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    <?= htmlspecialchars($k['description']) ?>
                                </p>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                <p>Dibuat: <?= date('d M Y', strtotime($k['created_at'])) ?></p>
                            </div>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>
                <div class="px-4 py-4 sm:px-6 text-sm text-gray-500 text-center">Anda belum memiliki kelas. Silakan buat kelas baru.</div>
            </li>
        <?php endif; ?>
    </ul>
</div>

<!-- Modal Tambah/Edit Kelas -->
<div id="modalTambahKelas" class="fixed z-10 inset-0 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
      <form action="kelas_proses.php" method="POST" id="formKelas">
          <input type="hidden" name="action" id="formAction" value="create">
          <input type="hidden" name="id" id="formId" value="">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Buat Kelas Baru</h3>
            <div class="mt-4">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Nama Kelas</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="name" type="text" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Deskripsi</label>
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="description" name="description" rows="3"></textarea>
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
    document.getElementById('modalTambahKelas').classList.add('hidden');
    document.getElementById('formKelas').reset();
    document.getElementById('formAction').value = 'create';
    document.getElementById('formId').value = '';
    document.getElementById('modal-title').innerText = 'Buat Kelas Baru';
}

function editKelas(id, name, description) {
    document.getElementById('formAction').value = 'update';
    document.getElementById('formId').value = id;
    document.getElementById('name').value = name;
    document.getElementById('description').value = description;
    document.getElementById('modal-title').innerText = 'Edit Kelas';
    document.getElementById('modalTambahKelas').classList.remove('hidden');
}
</script>

<?php include '../includes/footer.php'; ?>
