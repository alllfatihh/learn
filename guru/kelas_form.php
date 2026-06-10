<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/database.php';

$id = $_GET['id'] ?? null;
$kelas = ['name' => '', 'description' => ''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM kelas WHERE id = ? AND guru_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $kelas = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$kelas) {
        die("Kelas tidak ditemukan atau Anda tidak memiliki akses.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE kelas SET name = ?, description = ? WHERE id = ? AND guru_id = ?");
        $stmt->execute([$name, $description, $id, $_SESSION['user_id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO kelas (guru_id, name, description) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $name, $description]);
    }
    header('Location: kelas.php');
    exit;
}

include '../includes/header.php';
?>
<section>
    <h2><?= $id ? 'Edit' : 'Buat' ?> Kelas</h2>
    <form method="POST" style="max-width: 500px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Nama Kelas</label>
            <input type="text" name="name" value="<?= htmlspecialchars($kelas['name']) ?>" required style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Deskripsi</label>
            <textarea name="description" rows="4" style="width: 100%; padding: 8px; box-sizing: border-box;"><?= htmlspecialchars($kelas['description']) ?></textarea>
        </div>
        <button type="submit" style="padding: 10px 15px; background: #35424a; color: white; border: none; border-radius:4px; cursor: pointer;">Simpan</button>
        <a href="kelas.php" style="margin-left: 10px; color: #555; text-decoration: none;">Batal</a>
    </form>
</section>
<?php include '../includes/footer.php'; ?>
