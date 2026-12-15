SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `edudata_db`;
USE `edudata_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `students`, `users`, `study_programs`, `academic_years`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `academic_years` (
  `id` int(11) NOT NULL,
  `year_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `academic_years` (`id`, `year_name`) VALUES
(1, '2024/2025'),
(2, '2025/2026'),
(3, '2026/2027');

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` enum('Laki-laki','Perempuan') NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `program_id` int(11) NOT NULL,
  `academic_year_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `students` (`id`, `nim`, `full_name`, `email`, `gender`, `phone`, `address`, `program_id`, `academic_year_id`, `created_at`, `updated_at`) VALUES
(1, '2024001001', 'Nadia Putri Ramadhan', 'nadia.ramadhan@kampus.ac.id', 'Perempuan', '081234567801', 'Jl. Melati No. 12, Bandung', 1, 1, '2026-12-14 03:57:04', '2026-12-14 03:57:04'),
(2, '2024001002', 'Rizky Pratama', 'rizky.pratama@kampus.ac.id', 'Laki-laki', '081234567802', 'Jl. Cendana No. 8, Jakarta', 2, 1, '2026-12-14 03:57:04', '2026-12-14 03:57:04'),
(3, '2025001001', 'Alya Maharani', 'alya.maharani@kampus.ac.id', 'Perempuan', '081234567803', 'Jl. Anggrek No. 5, Yogyakarta', 3, 2, '2026-12-14 03:57:04', '2026-12-14 03:57:04'),
(4, '2025001002', 'Fajar Aditya Nugraha', 'fajar.nugraha@kampus.ac.id', 'Laki-laki', '081234567804', 'Jl. Kenanga No. 21, Surabaya', 1, 2, '2026-12-14 03:57:04', '2026-12-14 03:57:04'),
(5, '2025001003', 'Dinda Ayu Lestari', 'dinda.lestari@kampus.ac.id', 'Perempuan', '081234567805', 'Jl. Mawar No. 3, Semarang', 2, 2, '2026-12-14 03:57:04', '2026-12-14 03:57:04'),
(6, '2026001001', 'Bagas Wicaksono', 'bagas.wicaksono@kampus.ac.id', 'Laki-laki', '081234567806', 'Jl. Pahlawan No. 18, Malang', 3, 3, '2026-12-14 03:57:04', '2026-12-14 03:57:04'),
(7, '2026001002', 'Salsabila Nurfadila', 'salsabila.n@kampus.ac.id', 'Perempuan', '081234567807', 'Jl. Diponegoro No. 7, Bogor', 1, 3, '2026-12-14 03:57:04', '2026-12-14 03:57:04'),
(8, '2026001003', 'Arif Setiawan', 'arif.setiawan@kampus.ac.id', 'Laki-laki', '081234567808', 'Jl. Merdeka No. 10, Depok', 2, 3, '2026-12-14 03:57:04', '2026-12-14 03:57:04');

CREATE TABLE `study_programs` (
  `id` int(11) NOT NULL,
  `program_code` varchar(20) NOT NULL,
  `program_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `study_programs` (`id`, `program_code`, `program_name`) VALUES
(1, 'IF', 'Informatika'),
(2, 'SI', 'Sistem Informasi'),
(3, 'TI', 'Teknologi Informasi');

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@edudata.com', '$2y$10$N3QFUERLxBlFoQJc6gHnMu.zk4eGBgMAmXJICZcF41VgMfYi4EBDq');

ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `year_name` (`year_name`);

ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD KEY `fk_program` (`program_id`),
  ADD KEY `fk_academic_year` (`academic_year_id`);

ALTER TABLE `study_programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_code` (`program_code`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `academic_years`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `study_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `students`
  ADD CONSTRAINT `fk_academic_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_program` FOREIGN KEY (`program_id`) REFERENCES `study_programs` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
