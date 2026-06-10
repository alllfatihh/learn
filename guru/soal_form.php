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

// Validasi
$stmt = $pdo->prepare("SELECT b.id FROM bab b JOIN kelas k ON b.kelas_id = k.id WHERE b.id = ? AND k.guru_id = ?");
$stmt->execute([$bab_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) die("Akses ditolak.");

$soal = ['question' => '', 'options' => '{"a":"","b":"","c":"","d":""}', 'correct_answer' => 'a'];
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM soal WHERE id = ? AND bab_id = ?");
    $stmt->execute([$id, $bab_id]);
    $soal = $stmt->fetch(PDO::FETCH_ASSOC);
}
$options = json_decode($soal['options'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = $_POST['question'];
    $opt = [
        'a' => $_POST['opt_a'],
        'b' => $_POST['opt_b'],
        'c' => $_POST['opt_c'],
        'd' => $_POST['opt_d']
    ];
    $correct_answer = $_POST['correct_answer'];
    
    $options_json = json_encode($opt);

    if ($id) {
        $stmt = $pdo->prepare("UPDATE soal SET question = ?, options = ?, correct_answer = ? WHERE id = ?");
        $stmt->execute([$question, $options_json, $correct_answer, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO soal (bab_id, question, options, correct_answer) VALUES (?, ?, ?, ?)");
        $stmt->execute([$bab_id, $question, $options_json, $correct_answer]);
    }
    header("Location: soal.php?bab_id=$bab_id");
    exit;
}

include '../includes/header.php';
?>
<section>
    <h2><?= $id ? 'Edit' : 'Tambah' ?> Soal</h2>
    <form method="POST" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px;">Pertanyaan</label>
            <textarea name="question" rows="4" required style="width: 100%; padding: 8px; box-sizing: border-box;"><?= htmlspecialchars($soal['question']) ?></textarea>
        </div>
        
        <h4>Pilihan Jawaban</h4>
        <?php foreach (['a', 'b', 'c', 'd'] as $key): ?>
        <div style="margin-bottom: 10px;">
            <label style="display:inline-block; width: 30px; text-transform:uppercase;"><?= $key ?>.</label>
            <input type="text" name="opt_<?= $key ?>" value="<?= htmlspecialchars($options[$key] ?? '') ?>" required style="width: 80%; padding: 8px; box-sizing: border-box;">
        </div>
        <?php endforeach; ?>
        
        <div style="margin-bottom: 20px; margin-top: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Kunci Jawaban yang Benar:</label>
            <select name="correct_answer" style="padding: 8px; width: 100%; max-width:200px;">
                <?php foreach (['a', 'b', 'c', 'd'] as $key): ?>
                    <option value="<?= $key ?>" <?= $soal['correct_answer'] === $key ? 'selected' : '' ?>>Pilihan <?= strtoupper($key) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" style="padding: 10px 15px; background: #35424a; color: white; border: none; border-radius:4px; cursor: pointer;">Simpan Soal</button>
        <a href="soal.php?bab_id=<?= $bab_id ?>" style="margin-left: 10px; color: #555; text-decoration: none;">Batal</a>
    </form>
</section>
<?php include '../includes/footer.php'; ?>
