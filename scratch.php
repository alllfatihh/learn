<?php
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['id'] = 1;

require_once __DIR__ . '/config/database.php';

// force student 2 into class 1
$pdo->exec("INSERT IGNORE INTO kelas_user (kelas_id, user_id) VALUES (1, 2)");

$_SESSION['user_id'] = 2;
$_SESSION['role'] = 'siswa';

ob_start();
include 'siswa/materi.php';
$html = ob_get_clean();
echo strpos($html, '<iframe') !== false ? "IFRAME FOUND\n" : "NO IFRAME\n";
echo "HTML OUTPUT:\n";
$start = strpos($html, '<div class="px-4 py-6 sm:px-6 prose max-w-none text-gray-800">');
if ($start !== false) {
    echo substr($html, $start, 500);
} else {
    echo "NO CONTENT FOUND\n";
    echo substr($html, 0, 500);
}
