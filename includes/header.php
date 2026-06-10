<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS PHP Native</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 text-gray-900 font-sans antialiased">
    <div class="min-h-screen">
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <a href="/index.php" class="text-2xl font-extrabold text-indigo-600 tracking-tight">LMS</a>
                        </div>
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <a href="/index.php" class="inline-flex items-center px-1 pt-1 border-b-2 <?= strpos($_SERVER['REQUEST_URI'], '/index.php') !== false || $_SERVER['REQUEST_URI'] == '/' ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> text-sm font-medium transition">Beranda</a>
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <?php if($_SESSION['role'] === 'guru'): ?>
                                    <a href="/guru/kelas.php" class="inline-flex items-center px-1 pt-1 border-b-2 <?= strpos($_SERVER['REQUEST_URI'], '/guru/kelas') !== false ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> text-sm font-medium transition">Manajemen Kelas</a>
                                <?php else: ?>
                                    <a href="/siswa/gabung_kelas.php" class="inline-flex items-center px-1 pt-1 border-b-2 <?= strpos($_SERVER['REQUEST_URI'], '/siswa/gabung_kelas') !== false ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> text-sm font-medium transition">Gabung Kelas</a>
                                    <a href="/siswa/kelas.php" class="inline-flex items-center px-1 pt-1 border-b-2 <?= (strpos($_SERVER['REQUEST_URI'], '/siswa/kelas') !== false && strpos($_SERVER['REQUEST_URI'], '/siswa/gabung_kelas') === false) ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> text-sm font-medium transition">Kelas Saya</a>
                                    <a href="/siswa/riwayat.php" class="inline-flex items-center px-1 pt-1 border-b-2 <?= strpos($_SERVER['REQUEST_URI'], '/siswa/riwayat') !== false ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> text-sm font-medium transition">Riwayat Ujian</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-500 mr-4"><?= htmlspecialchars($_SESSION['user_name']) ?> <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs ml-1"><?= ucfirst($_SESSION['role']) ?></span></span>
                                <a href="/logout.php" class="text-sm font-medium text-red-600 hover:text-red-900 transition">Logout</a>
                            </div>
                        <?php else: ?>
                            <a href="/login.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">Login</a>
                            <a href="/register.php" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-900">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
