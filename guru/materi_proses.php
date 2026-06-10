<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

checkRole('guru');

$action = $_POST['action'] ?? '';
$bab_id = (int)($_POST['bab_id'] ?? 0);
$guru_id = $_SESSION['user_id'];

// Keamanan: Cek apakah bab ini milik kelas yang diajar oleh guru ini
$stmt = $pdo->prepare("SELECT b.id FROM bab b JOIN kelas k ON b.kelas_id = k.id WHERE b.id = ? AND k.guru_id = ?");
$stmt->execute([$bab_id, $guru_id]);
if (!$stmt->fetch()) {
    $_SESSION['error'] = 'Akses ditolak.';
    header("Location: kelas.php");
    exit;
}

if ($action === 'create') {
    $title = trim($_POST['title'] ?? '');
    $tipe = $_POST['tipe'] ?? 'teks';
    $order = (int)($_POST['order'] ?? 0);
    
    $konten_teks = null;
    $link_video = null;
    $file_path = null;

    if ($tipe === 'teks') {
        $konten_teks = $_POST['konten_teks'] ?? '';
    } elseif ($tipe === 'video') {
        $link_video = $_POST['link_video'] ?? '';
    } elseif ($tipe === 'pdf') {
        // Handle upload dengan keamanan
        if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['file_upload']['tmp_name'];
            $name = basename($_FILES['file_upload']['name']);
            
            // Validasi Ekstensi File
            $allowed_extensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'];
            $file_extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            
            if (!in_array($file_extension, $allowed_extensions)) {
                $_SESSION['error'] = 'Ekstensi file tidak diizinkan! Harap upload dokumen saja.';
                header("Location: materi.php?bab_id=" . $bab_id);
                exit;
            }

            // Generate unique filename to avoid overriding
            $unique_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $name);
            $upload_dir = __DIR__ . '/../uploads/materi/';
            
            // Buat direktori jika belum ada
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $destination = $upload_dir . $unique_name;
            
            if (move_uploaded_file($tmp_name, $destination)) {
                $file_path = 'uploads/materi/' . $unique_name;
            } else {
                $_SESSION['error'] = 'Gagal mengupload file.';
                header("Location: materi.php?bab_id=" . $bab_id);
                exit;
            }
        }
    }

    if (!empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO materi (bab_id, title, tipe, konten_teks, link_video, file_path, `order`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$bab_id, $title, $tipe, $konten_teks, $link_video, $file_path, $order]);
        $_SESSION['success'] = 'Materi berhasil dibuat!';
    } else {
        $_SESSION['error'] = 'Judul materi wajib diisi!';
    }
} elseif ($action === 'delete') {
    $id = (int)$_POST['id'];
    
    // Opsional: Hapus file dari server jika tipenya pdf
    $stmt = $pdo->prepare("SELECT file_path FROM materi WHERE id = ? AND bab_id = ?");
    $stmt->execute([$id, $bab_id]);
    $materi = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($materi && $materi['file_path']) {
        $full_path = __DIR__ . '/../' . $materi['file_path'];
        if (file_exists($full_path)) {
            unlink($full_path);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM materi WHERE id = ? AND bab_id = ?");
    $stmt->execute([$id, $bab_id]);
    $_SESSION['success'] = 'Materi berhasil dihapus!';
}

header("Location: materi.php?bab_id=" . $bab_id);
exit;
?>
