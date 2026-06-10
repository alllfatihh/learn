<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

$bab_id = $_GET['bab_id'] ?? null;
$id = $_GET['id'] ?? null;

if (!$bab_id) die("ID Bab dibutuhkan.");

// Validasi akses
$stmt = $pdo->prepare("
    SELECT b.id FROM bab b 
    JOIN kelas k ON b.kelas_id = k.id 
    WHERE b.id = ? AND k.guru_id = ?
");
$stmt->execute([$bab_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) die("Akses ditolak.");

$materi = ['title' => '', 'content' => '', 'order' => 0];
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM materi WHERE id = ? AND bab_id = ?");
    $stmt->execute([$id, $bab_id]);
    $materi = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $order = (int)$_POST['order'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE materi SET title = ?, content = ?, `order` = ? WHERE id = ?");
        $stmt->execute([$title, $content, $order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO materi (bab_id, title, content, `order`) VALUES (?, ?, ?, ?)");
        $stmt->execute([$bab_id, $title, $content, $order]);
    }
    header("Location: materi.php?bab_id=$bab_id");
    exit;
}

include '../includes/header.php';
?>
<section>
    <h2><?= $id ? 'Edit' : 'Tambah' ?> Materi</h2>
    <form method="POST" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Judul Materi</label>
            <input type="text" name="title" value="<?= htmlspecialchars($materi['title']) ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Urutan</label>
            <input type="number" name="order" value="<?= $materi['order'] ?>" required style="width: 100%; padding: 8px; max-width: 150px; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Isi Materi (HTML diperbolehkan)</label>
            <textarea name="content" rows="15" required style="width: 100%; padding: 8px; box-sizing: border-box; font-family: monospace;"><?= htmlspecialchars($materi['content']) ?></textarea>
        </div>
        <button type="submit" style="padding: 10px 15px; background: #35424a; color: white; border: none; border-radius:4px; cursor: pointer;">Simpan</button>
        <a href="materi.php?bab_id=<?= $bab_id ?>" style="margin-left: 10px; color: #555; text-decoration: none;">Batal</a>
    </form>
</section>
<?php include '../includes/footer.php'; ?>
