<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

$kelas_id = $_GET['kelas_id'] ?? null;
$id = $_GET['id'] ?? null;

if (!$kelas_id) die("ID Kelas dibutuhkan.");

// Validasi
$stmt = $pdo->prepare("SELECT name FROM kelas WHERE id = ? AND guru_id = ?");
$stmt->execute([$kelas_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) die("Akses ditolak.");

$bab = ['title' => '', 'order' => 0];
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM bab WHERE id = ? AND kelas_id = ?");
    $stmt->execute([$id, $kelas_id]);
    $bab = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $order = (int)$_POST['order'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE bab SET title = ?, `order` = ? WHERE id = ?");
        $stmt->execute([$title, $order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO bab (kelas_id, title, `order`) VALUES (?, ?, ?)");
        $stmt->execute([$kelas_id, $title, $order]);
    }
    header("Location: bab.php?kelas_id=$kelas_id");
    exit;
}

include '../includes/header.php';
?>
<section>
    <h2><?= $id ? 'Edit' : 'Tambah' ?> Bab</h2>
    <form method="POST" style="max-width: 500px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Judul Bab</label>
            <input type="text" name="title" value="<?= htmlspecialchars($bab['title']) ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Urutan</label>
            <input type="number" name="order" value="<?= $bab['order'] ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>
        <button type="submit" style="padding: 10px 15px; background: #35424a; color: white; border: none; border-radius:4px; cursor: pointer;">Simpan</button>
        <a href="bab.php?kelas_id=<?= $kelas_id ?>" style="margin-left: 10px; color: #555; text-decoration: none;">Batal</a>
    </form>
</section>
<?php include '../includes/footer.php'; ?>
