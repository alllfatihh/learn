-- Struktur tabel untuk LMS PHP Native

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('siswa', 'guru') NOT NULL DEFAULT 'siswa',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `kelas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `guru_id` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`guru_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `kelas_user` (
  `kelas_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  PRIMARY KEY (`kelas_id`, `user_id`),
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `bab` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kelas_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `materi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bab_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `tipe` ENUM('teks', 'video', 'pdf') NOT NULL DEFAULT 'teks',
  `konten_teks` LONGTEXT,
  `link_video` VARCHAR(255),
  `file_path` VARCHAR(255),
  `order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`bab_id`) REFERENCES `bab`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `soal` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bab_id` INT NOT NULL,
  `question` TEXT NOT NULL,
  `options` JSON NOT NULL,
  `correct_answer` CHAR(1) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`bab_id`) REFERENCES `bab`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `sesi_ujian` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `bab_id` INT NOT NULL,
  `skor` DECIMAL(5,2) DEFAULT NULL,
  `finished_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`bab_id`) REFERENCES `bab`(`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `jawaban` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sesi_ujian_id` INT NOT NULL,
  `soal_id` INT NOT NULL,
  `jawaban_user` CHAR(1) NOT NULL,
  `is_correct` BOOLEAN NOT NULL,
  FOREIGN KEY (`sesi_ujian_id`) REFERENCES `sesi_ujian`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`soal_id`) REFERENCES `soal`(`id`) ON DELETE CASCADE
);
