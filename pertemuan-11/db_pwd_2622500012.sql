-- Database: `db_pwd_2622500012` 
 
CREATE TABLE `tbl_kontak_2622` ( 
  `id` int NOT NULL, 
  `nama` varchar(50) NOT NULL, 
  `email` varchar(255) NOT NULL, 
  `semester` tinyint NOT NULL, 
  `tanggal` date NOT NULL, 
  `jenis_pesan` varchar(20) NOT NULL, 
  `minat` varchar(50) NOT NULL, 
  `prodi` varchar(2) NOT NULL, 
  `pesan` varchar(300) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci; 
 
INSERT INTO `tbl_kontak_2622500012` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, 
`prodi`, `pesan`) VALUES 
(1, 'Stella Lindi Adeviani ', '2622500012@atmaluhur.ac.id', 2, '2026-11-15', 'saran', 'HTML, CSS', 
'TI', 'rajin-rajin lah belajar, jangan sampai menyesal kemudian atau ngeribetin dosen'), 
(2, 'Andi', 'andi@example.com', 2, '2026-11-15', 'pertanyaan', 'HTML, CSS', 'TI', 'Saya ingin belajar 
pemrograman web.'); 
 
ALTER TABLE `tbl_kontak_2622500012` 
  ADD PRIMARY KEY (`id`); 
 
ALTER TABLE `tbl_kontak_2622500011` 
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3; 
COMMIT;