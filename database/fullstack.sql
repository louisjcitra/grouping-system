-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: fullstack
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `akun`
--

DROP TABLE IF EXISTS `akun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `akun` (
  `username` varchar(20) NOT NULL,
  `password` varchar(100) DEFAULT NULL,
  `nrp_mahasiswa` char(9) DEFAULT NULL,
  `npk_dosen` char(6) DEFAULT NULL,
  `isadmin` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`username`),
  KEY `fk_akun_mahasiswa_idx` (`nrp_mahasiswa`),
  KEY `fk_akun_dosen1_idx` (`npk_dosen`),
  CONSTRAINT `fk_akun_dosen1` FOREIGN KEY (`npk_dosen`) REFERENCES `dosen` (`npk`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_akun_mahasiswa` FOREIGN KEY (`nrp_mahasiswa`) REFERENCES `mahasiswa` (`nrp`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `akun`
--

LOCK TABLES `akun` WRITE;
/*!40000 ALTER TABLE `akun` DISABLE KEYS */;
INSERT INTO `akun` VALUES ('admin','$2y$10$.eszz7qpP32gBy1Wpi7KbO9JoZghrmW.ANJQ55wDtGeyctYpv6oKa',NULL,NULL,1),('alex','$2y$10$77ptzojBWd8e4b.ELyWvmej7q4K1j0B63UXKB6NBHT.r/bs1RnYkm',NULL,'505001',0),('arteta','$2y$10$pVCcsu80RGvFdgMmLH1hdeXDRjs.kRfwO5eDBSQz29djBOt0ZXFL2',NULL,'502007',0),('calvin','$2y$10$EFCNVLbwFT8ntkCGJrYR7.RpqVgvRffGJcuSSGFb0mke.IOCFEWBC','550321014',NULL,0),('carlo','$2y$10$.v2scEBuDRzYLA7orOSrsOKNcPt0JCvgP8iozgVNTCsSPrcjezQ4e',NULL,'500100',0),('cristiano','$2y$10$dZlH7y1kPB9ghM3QHWtrYeslPDeDI0fq9aaZeKa7T8wmjlMk2.14G','560522019',NULL,0),('herdman','$2y$10$gjCRpwJTTiXUO7xM/faX4.TqUceJbCwX2qgMWlknb4aeyNECHJ0WK',NULL,'506085',0),('jay','$2y$10$10BSwP0sq.2DcWM0sXrZ3.k3CGSrWfauR7Xui2ecY0mN4ZmEx7Gby','520222154',NULL,0),('kevin','$2y$10$djscju2nw5/fjHWmYxd1bOq8gTbpEGr6.Yb3viwzoDGx6E1TMOGpi','530923011',NULL,0),('lamine','$2y$10$/rEVIEuzdPmJV.DhDGXrCOYxtb8XMvD1J4WtQgdeX5cyWYCOgLCGu','510125178',NULL,0),('luis','$2y$10$U.URCOBlPCh4lufWxllrTeGVvDbccv29K3yPIvC8oEMP4Yd1Ih6sK',NULL,'503003',0),('mbappe','$2y$10$5J6OJBjEBYEXSkFcOnt.lu2cLMlLWKSyuKT603feA5/2HD/CNLBSe','520120013',NULL,0),('mitoma','$2y$10$q9mvEwkVqTsP9I40BeD6euxa479Fy0o0plD8Hj1UeBW/cv2i8TFyO','560524190',NULL,0),('mourinho','$2y$10$ndnE5k8yuD/sfWHusC7SNuTlkhZFCGYPsUnMqUVrcpoiZRn/ja7v2',NULL,'506173',0),('nathalie','$2y$10$rpP.uUN4frk.z7LzlmDrfexndD.4BOFwFfz40ytX/BCNIxrGiIEWq','550723001',NULL,0),('pep','$2y$10$eFQMI7WSB6ZeRH/PJ5UlBe.PIu09ZKyUHwbO8qOGeJlSreU9tItn.',NULL,'500001',0),('rice','$2y$10$MkjsA4R1/y38bRKQoy6s8OiMFbOgtCdPRSOpNzFZpVHB/qaGWOwYy','560421297',NULL,0),('saka','$2y$10$FRvSLnPPh3QSdqPgVERyXelKahAEGFbNJJD6HN.AlPpEQZmRKpwei','570423001',NULL,0),('scaloni','$2y$10$a5ke7fO1dv5lSwJtlScTE.H9v8AmkVtviXJjU3jSU1CZrn.0viFy2',NULL,'503068',0),('shin','$2y$10$YEZjyTVXJh6pJcbq2mSPYeAOEXTj8Mw5zSPWplwW0CvxzIOdDXAT6',NULL,'504006',0),('xabi','$2y$10$T.7yRpa1BEdDO9oQ0Td6R.as9COUSq04pFa1DiW5Lx4hMnLWC6LwS',NULL,'502056',0);
/*!40000 ALTER TABLE `akun` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat`
--

DROP TABLE IF EXISTS `chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat` (
  `idchat` int NOT NULL AUTO_INCREMENT,
  `idthread` int NOT NULL,
  `username_pembuat` varchar(20) NOT NULL,
  `isi` text,
  `tanggal_pembuatan` datetime DEFAULT NULL,
  PRIMARY KEY (`idchat`),
  KEY `fk_chat_thread1_idx` (`idthread`),
  KEY `fk_chat_akun1_idx` (`username_pembuat`),
  CONSTRAINT `fk_chat_akun1` FOREIGN KEY (`username_pembuat`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_chat_thread1` FOREIGN KEY (`idthread`) REFERENCES `thread` (`idthread`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat`
--

LOCK TABLES `chat` WRITE;
/*!40000 ALTER TABLE `chat` DISABLE KEYS */;
INSERT INTO `chat` VALUES (2,2,'rice','Permisi Pak, untuk dataset tugas cleansing besok apakah menggunakan format CSV atau JSON ya? Supaya saya siapkan script load datanya.','2026-06-11 15:26:01'),(3,3,'alex','Selamat pagi semua, pastikan kalian sudah install Composer dan Node.js di laptop masing-masing sebelum sesi praktek Laravel besok ya.','2026-06-11 15:44:01'),(4,4,'jay','Ada yang punya referensi paper IEEE tentang optimasi algoritma genetika tahun 2024 ke atas tidak? Saya stuck nulis state of the art di Bab 2 nih.','2026-06-11 15:48:42'),(5,5,'arteta','Halo semuanya, silakan kumpulkan link prototype Figma kelompok kalian di thread ini untuk saya review sebelum kelas dimulai.','2026-06-11 15:54:00'),(6,2,'alex','Formatnya CSV ya','2026-06-11 15:55:18'),(7,3,'saka','Siap Pak','2026-06-11 15:55:54'),(8,4,'arteta','https://ieeexplore.ieee.org/document/10828809\nhttps://ieeexplore.ieee.org/document/10835470\nhttps://ieeexplore.ieee.org/document/10823848\nhttps://ieeexplore.ieee.org/document/10866630\n\nBisa di baca-baca untuk referensi ini ya Jay. Tetap semangat ya.','2026-06-11 15:58:34'),(9,5,'kevin','Baik Pak, akan saya kumpulkan besok. Terima kasih remindernya.','2026-06-11 16:00:49'),(10,6,'lamine','Saya coba inject payload SQLi basic di lab DVWA tapi kok selalu ter-block sama WAF bawaannya ya? Ada yang tahu cara bypass-nya?','2026-06-11 16:06:03'),(11,6,'carlo','1. Pahami Filter WAF (Web Application Firewall)\nWAF biasanya memblokir signature atau pola tertentu seperti \' OR 1=1 -- atau UNION SELECT. Analisis respons WAF untuk melihat keyword apa yang ditolak.\n\n2. Gunakan Teknik Obfuscation (Pengaburan)\nUntuk mengecoh aturan WAF yang kaku, Anda bisa memanipulasi payload tanpa mengubah logika kueri SQL.Ganti Spasi dengan Komentar Inline: WAF sering memblokir SQLi jika melihat spasi di antara keyword. \n- Ganti spasi dengan /**/ (contoh: \'/**/OR/**/1=1/**/--).\n- URL Encoding: Enkode payload Anda menjadi URL encode. Karakter seperti \' menjadi %27 atau spasi menjadi %20.\n- Upper/Lower Case: Ubah kombinasi huruf untuk menghindari case-sensitive matching (contoh: UnIoN SeLeCt).\n\n3. Eksploitasi Tanpa Keyword Terlarang\nJika WAF memblokir kata kunci tertentu, Anda bisa memanfaatkan fitur numerik atau bypass login sederhana:\n- Payload Login Bypass Basic: \' OR \'1\'=\'1 (Coba ubah menjadi \' OR 1=1 # atau variasi dengan spasi kosong).\n- Bypass via Parameter: Jika menggunakan sqlmap, gunakan tamper script seperti space2comment untuk secara otomatis mengaburkan payload guna melewati WAF.','2026-06-11 16:08:59'),(12,7,'cristiano','Menurut kalian untuk project akhir mending pakai Riverpod atau BLoC ya? Kayaknya BLoC terlalu banyak boilerplate code-nya.','2026-06-11 16:13:05'),(13,7,'saka','Setuju banget, BLoC emang kerasa lumayan banyak boilerplate-nya kalau buat kejar deadline project akhir. Menurutku mending pakai Riverpod aja. Lebih modern, ga butuh BuildContext buat akses state, dan kodenya jauh lebih ringkas. Jadi kamu bisa lebih fokus kelarin fitur utama aplikasi daripada pusing bikin banyak file event dan state.','2026-06-11 16:14:53'),(14,8,'herdman','Materi tentang fungsi aktivasi ReLU dan Sigmoid sudah saya upload ke modul. Tolong dipelajari dengan baik untuk bahan kuis minggu depan.','2026-06-12 06:51:11'),(15,8,'calvin','Baik Pak, terima kasih infonya.','2026-06-12 06:51:48'),(16,9,'kevin','Pak, saya masih bingung kenapa algoritma Quick Sort bisa memakan waktu O(N^2) di worst case padahal biasanya O(N log N). Bisa tolong dijelaskan ulang?','2026-06-12 06:58:09'),(17,9,'herdman','Quick Sort menjadi O(N²) pada worst case jika pemilihan pivot selalu menghasilkan pembagian array yang sangat tidak seimbang, misalnya selalu memilih elemen terkecil atau terbesar. Kondisi ini sering terjadi jika array sudah terurut dan kita selalu memilih elemen pertama sebagai pivot. Akibatnya, algoritma tidak membagi array menjadi dua sisi, melainkan hanya mengurangi satu elemen di setiap tahap secara linear. Proses pembagian sebanyak N kali ini menciptakan deret perbandingan yang secara matematis menghasilkan kompleksitas O(N²). Untuk mencegahnya, kita bisa menggunakan teknik random pivot atau median-of-three.','2026-06-12 07:00:25'),(18,10,'mitoma','Error pas mau build Docker image: npm ERR! code ERESOLVE. Ini karena beda versi Node JS di container-nya ya Pak?','2026-06-12 07:04:09'),(19,10,'luis','Betul sekali, perbedaan versi Node.js secara tidak langsung memicu error npm ERR! code ERESOLVE karena memuat versi npm yang berbeda. Pada Node.js baru (yang membawa npm versi 7 ke atas), sistem melakukan validasi peer dependencies secara jauh lebih ketat dibandingkan versi lama, sehingga mendeteksi adanya konflik versi antar package yang Anda gunakan. Solusi akademis terbaik adalah memeriksa log error untuk menyamakan versi package yang bentrok di package.json, atau Anda bisa menambahkan flag --legacy-peer-deps pada perintah npm install di dalam Dockerfile sebagai langkah cepat untuk mengabaikan batasan ketat tersebut.','2026-06-12 07:05:41'),(20,11,'luis','Asset 3D karakter dan environment sudah saya bagikan di Google Drive. Tolong import ke Unity dan pastikan tidak ada material yang warnanya pink (missing).','2026-06-12 07:09:14'),(21,11,'lamine','Baik, siap Pak.','2026-06-12 07:10:07'),(22,12,'nathalie','Untuk backlog di Trello, apakah tugas testing QA juga harus dibuatkan card terpisah, atau digabung saja dengan card development-nya?','2026-06-12 10:47:53'),(23,12,'mourinho','Dari perspektif akademis dan metodologi rekayasa perangkat lunak (Agile/Scrum), tugas QA testing sebaiknya digabung dalam card development yang sama, bukan dibuatkan card terpisah. Dari sisi dosen, sebuah card di Trello idealnya merepresentasikan satu User Story atau fitur utuh yang memberikan nilai bagi pengguna (value-driven). Proses pengujian (QA) adalah bagian dari kriteria penyelesaian (Definition of Done) untuk memastikan fitur tersebut benar-benar selesai dan bebas bug. Jika Anda memisahkan card QA, hal tersebut akan memecah akuntabilitas fitur, menyulitkan pelacakan ketergantungan antar-tugas, serta memicu bias Waterfall di mana pengujian dianggap sebagai fase terpisah yang terisolasi. Sebagai solusinya, gunakan alur kerja visual di mana card fitur bergerak ke kolom khusus seperti \"Ready for QA\" atau \"In Testing\", dan manfaatkan fitur Advanced Checklists di dalam card.','2026-06-12 10:49:58'),(24,13,'cristiano','Sensor DHT11 saya output-nya terbaca NaN terus nih di Serial Monitor. Padahal kabel jumper sudah sesuai pin. Ada yang pernah ngalamin?','2026-06-12 10:53:40'),(25,13,'jay','Masalah output NaN (Not a Number) pada sensor DHT11 biasanya disebabkan oleh kabel jumper yang kurang kencang, kerusakan pada sensor, atau tidak adanya resistor pull-up. Solusi terbaik untuk mengatasi hal ini adalah dengan memeriksa ulang skematik rangkaian, memastikan kabel terhubung ke pin yang benar, menambahkan resistor 10k Ω antara pin VCC dan Data jika modul tidak memiliki resistor internal, serta mengecek apakah baud rate pada kode program sesuai dengan setting Serial Monitor (biasanya 9600).','2026-06-12 10:54:57'),(26,14,'pep','Jangan lupa untuk selalu mengaktifkan virtual environment (venv) setiap kali mengerjakan project agar dependency library kalian tidak bentrok.','2026-06-12 10:59:00'),(27,14,'rice','Baik Pak. Terima kasih remindernya.','2026-06-12 10:59:47'),(28,15,'kevin','Soal nomor 3 di Codeforces semalam itu pakai pendekatan Greedy atau Dynamic Programming ya? Jawaban saya Time Limit Exceeded terus pas test case ke-15.','2026-06-12 11:03:56'),(29,15,'pep','Pakai pendekatan Dynamic Programming ya Kevin.','2026-06-12 11:04:27'),(30,16,'scaloni','Validasi masalah itu jauh lebih penting dari solusi aplikasinya. Pastikan kelompok kalian sudah wawancara minimal 5 calon target user sebelum coding MVP!','2026-06-12 11:09:33'),(31,16,'mbappe','Baik Pak','2026-06-12 11:11:18'),(32,16,'mbappe','Nathalie, kamu mau sekelompok sama aku nggak?','2026-06-12 11:11:51'),(33,16,'nathalie','Nggak mau, soalnya kemarin waktu final pildun kamu kalah sama Argentina.','2026-06-12 11:16:51'),(34,17,'saka','Pak, kalau tabel kita punya jutaan baris data, lebih baik pakai B-Tree Index atau Hash Index ya untuk mempercepat proses pencarian string?','2026-06-12 11:23:09'),(35,17,'scaloni','Bebas ya Saka, pokoknya jangan pakai metode LIFO (Last In First Out). Ini data string, bukan stok mi instan di gudang Alfamart. Mending pakai B-Tree Index biar query-nya secepat kilat!','2026-06-12 11:28:05'),(36,18,'calvin','Berdasarkan 10 Heuristik Nielsen, apakah kita wajib menyediakan fitur undo/redo di setiap form input, atau hanya di form transaksi yang kompleks saja?','2026-06-12 11:31:33'),(37,18,'shin','Pertanyaan yang bagus, Calvin. Dalam Rekayasa Antarmuka Pengguna, prinsip User Control and Freedom memang mengharuskan adanya emergency exit. Ingat, heuristik adalah pedoman umum (guidelines), bukan hukum mutlak yang harus diterapkan kaku di segala tempat. Anda tidak perlu membuat history undo/redo untuk form input seperti \'Nama Lengkap\' atau \'Nomor Telepon\'. Tapi, pastikan pengguna tidak merasa terjebak. Cukup sediakan tombol \'Cancel\' atau panah \'Back\' untuk keluar dari proses tersebut.','2026-06-12 11:33:09'),(38,19,'shin','Tolong pastikan commit message kalian rapi dan deskriptif. Jangan cuma menulis \"fix bug\" atau \"update file\". Gunakan standar Conventional Commits.','2026-06-12 11:35:33'),(39,19,'cristiano','Siap Pak.','2026-06-12 11:35:58'),(40,20,'rice','Apakah uji reliabilitas Cronbach\'s Alpha di SPSS wajib dilakukan lagi kalau kita pakai kuesioner yang 100% adopsi dari jurnal internasional yang sudah valid?','2026-06-12 11:38:39'),(41,20,'xabi','Uji reliabilitas Cronbach\'s Alpha di SPSS tetap wajib dilakukan. Walaupun Anda mengadopsi (100%) dari jurnal internasional yang sudah valid, konteks penelitian, karakteristik responden (seperti budaya atau demografi), dan waktu pengambilan data di Indonesia bisa sangat berbeda. Oleh karena itu, pengujian ulang diperlukan untuk memastikan kuesioner tetap konsisten dan andal ketika digunakan pada sampel Anda saat ini.','2026-06-12 11:40:13'),(42,21,'mitoma','Tolong bantu cek topologi dong, Router A saya tidak mau saling neighboring OSPF sama Router B. Padahal konfigurasi subnet mask dan Area ID-nya udah sama persis.','2026-06-12 11:43:57'),(43,21,'xabi','Jika subnet mask dan Area ID sudah sama namun OSPF tetap tidak mau neighboring, coba periksa kesesuaian Hello/Dead Timer, pastikan MTU (Maximum Transmission Unit) pada kedua interface cocok, dan pastikan apakah ada Router ID yang bentrok (keduanya memakai IP yang sama). Terakhir, pastikan tipe network-nya sudah sama (misalnya Broadcast atau Point-to-Point).','2026-06-12 11:45:42');
/*!40000 ALTER TABLE `chat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dosen`
--

DROP TABLE IF EXISTS `dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dosen` (
  `npk` char(6) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `foto_extension` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`npk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dosen`
--

LOCK TABLES `dosen` WRITE;
/*!40000 ALTER TABLE `dosen` DISABLE KEYS */;
INSERT INTO `dosen` VALUES ('500001','Pep Guardiola','jpg'),('500100','Carlo Ancelotti','jpg'),('502007','Mikel Arteta','jpg'),('502056','Xabi Alonso','jpg'),('503003','Luis Enrique','jpg'),('503068','Lionel Scaloni','jpg'),('504006','Shin Tae-Yong','jpg'),('505001','Alex Ferguson','jpg'),('506085','John Herdman','jpg'),('506173','José Mourinho','jpg');
/*!40000 ALTER TABLE `dosen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event`
--

DROP TABLE IF EXISTS `event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event` (
  `idevent` int NOT NULL AUTO_INCREMENT,
  `idgrup` int NOT NULL,
  `judul` varchar(45) DEFAULT NULL,
  `judul-slug` varchar(45) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `keterangan` text,
  `jenis` enum('Privat','Publik') DEFAULT NULL,
  `poster_extension` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`idevent`),
  KEY `fk_event_grup1_idx` (`idgrup`),
  CONSTRAINT `fk_event_grup1` FOREIGN KEY (`idgrup`) REFERENCES `grup` (`idgrup`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event`
--

LOCK TABLES `event` WRITE;
/*!40000 ALTER TABLE `event` DISABLE KEYS */;
INSERT INTO `event` VALUES (1,2,'Pengenalan Machine Learning','intro-machine-learning','2026-06-25 15:00:00','Membahas konsep dasar Supervised dan Unsupervised Learning menggunakan bahasa Python.','Publik','jpg'),(2,1,'Intro to Laravel 11 & React','intro-laravel-react','2026-06-15 18:30:00','Sesi pengenalan cara integrasi Laravel 11 sebagai backend API dan React JS di frontend.','Publik','png'),(3,3,'Bedah Jurnal & State of The Art','bedah-jurnal-sota','2026-06-18 15:00:00','Diskusi kelompok mencari gap penelitian dan menyusun State of the Art untuk Bab 2.','Privat','png'),(4,4,'Wireframing Masterclass Figma','wireframing-masterclass','2026-06-20 12:00:00','Praktik langsung membuat wireframe dan interaktif prototipe menggunakan Figma.','Publik','jpg'),(5,5,'Analisis Kerentanan SQL Injection','analisis-sql-injection','2026-06-22 14:00:00','Simulasi serangan dan cara melakukan patch keamanan pada query database.','Privat','png'),(6,6,'State Management di Flutter','state-management-flutter','2026-06-24 19:20:00','Membandingkan Provider, Riverpod, dan BLoC untuk manajemen state aplikasi mobile.','Publik','jpg'),(7,7,'Implementasi Neural Network Dasar','neural-network-dasar','2026-06-26 14:00:00','Pengenalan konsep jaringan saraf tiruan dan implementasi sederhana menggunakan TensorFlow.','Publik','jpg'),(8,8,'Latihan Big O Notation','latihan-big-o-notation','2026-06-28 09:00:00','Sesi latihan menghitung kompleksitas waktu dan ruang dari berbagai algoritma sorting.','Privat','jpg'),(9,9,'Deploy App dengan Docker & AWS','deploy-docker-aws','2026-06-30 20:00:00','Live demo containerization aplikasi web dan deployment ke layanan AWS EC2.','Publik','png'),(10,10,'Unity 3D: Animasi Karakter','unity-animasi-karakter','2026-07-02 15:30:00','Membahas rigging dasar dan implementasi Animator Controller di Unity 3D.','Publik','jpg'),(11,11,'Penerapan Agile Scrum Pipeline','penerapan-agile-scrum','2026-07-05 19:00:00','Simulasi sprint planning, daily standup, dan retrospective menggunakan Trello.','Publik','jpg'),(12,12,'Interfacing Sensor Suhu ESP32','interfacing-sensor-esp32','2026-07-07 13:00:00','Hands-on membaca data sensor suhu (DHT11) dan mengirimkannya ke Firebase.','Privat','jpg'),(13,13,'Web Scraping dengan BeautifulSoup','web-scraping-python','2026-07-10 20:00:00','Belajar teknik ekstraksi data dari halaman web HTML secara otomatis menggunakan Python.','Publik','png'),(14,14,'Dynamic Programming Hack Session','dynamic-programming-hack','2026-07-12 10:00:00','Latihan intensif memecahkan studi kasus optimasi menggunakan teknik DP.','Privat','jpg'),(15,15,'Validasi Ide MVP Minimum','validasi-ide-mvp','2026-07-15 16:30:00','Diskusi tentang cara membangun Minimum Viable Product (MVP) yang tepat sasaran.','Publik','png'),(16,16,'Optimasi Query RDBMS Lanjut','optimasi-query-rdbms','2026-07-18 14:00:00','Analisis EXPLAIN plan dan indexing untuk mempercepat query SQL skala besar.','Privat','jpg'),(17,17,'Analisis Heuristik pada E-Commerce','analisis-heuristik','2026-07-20 19:00:00','Evaluasi antarmuka pengguna menggunakan 10 prinsip Heuristik Nielsen.','Publik','png'),(18,18,'Git Flow & Pull Request Etiquette','git-flow-pr-etiquette','2026-07-22 20:00:00','Panduan standar berkontribusi di repositori publik, dari fork hingga merge.','Publik','png'),(19,19,'Menyusun Kuesioner Skala Likert','kuesioner-skala-likert','2026-07-25 15:00:00','Cara mendesain dan menguji validitas kuesioner untuk riset penerimaan teknologi.','Privat','png'),(20,20,'Konfigurasi OSPF Packet Tracer','konfigurasi-ospf-cisco','2026-07-28 09:30:00','Simulasi routing dinamis menggunakan protokol OSPF skala enterprise.','Privat','png');
/*!40000 ALTER TABLE `event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grup`
--

DROP TABLE IF EXISTS `grup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grup` (
  `idgrup` int NOT NULL AUTO_INCREMENT,
  `username_pembuat` varchar(20) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `deskripsi` text,
  `tanggal_pembentukan` datetime DEFAULT NULL,
  `jenis` enum('Privat','Publik') DEFAULT NULL,
  `kode_pendaftaran` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idgrup`),
  KEY `fk_grup_akun1_idx` (`username_pembuat`),
  CONSTRAINT `fk_grup_akun1` FOREIGN KEY (`username_pembuat`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grup`
--

LOCK TABLES `grup` WRITE;
/*!40000 ALTER TABLE `grup` DISABLE KEYS */;
INSERT INTO `grup` VALUES (1,'alex','Web Development Bootcamp','Ruang diskusi interaktif untuk pengembangan aplikasi web berbasis framework modern. Mari ngoding bersama!','2026-06-11 15:13:47','Publik','D87GX6I8'),(2,'alex','Data Science & Analytics','Eksplorasi teknik analisis data, machine learning, dan pemrosesan informasi skala besar.','2026-06-11 15:15:01','Publik','91X2TDMS'),(3,'arteta','Pejuang Skripsi Informatika','Grup saling dukung dan bedah metodologi penelitian khusus untuk mahasiswa tingkat akhir.','2026-06-11 15:45:16','Privat','ZPVTAW4U'),(4,'arteta','UI/UX Design Workshop','Wadah kreatif untuk membahas prinsip desain antarmuka, riset pengguna, dan pembuatan prototipe.','2026-06-11 15:50:38','Publik','CQYP4RBN'),(5,'carlo','Cybersecurity Research','Kajian mendalam mengenai keamanan siber, kriptografi, dan mitigasi celah keamanan sistem.','2026-06-11 16:02:00','Privat','1VPIV4WL'),(6,'carlo','Mobile App Dev (Android/iOS)','Forum diskusi pengembangan aplikasi mobile native maupun cross-platform.','2026-06-11 16:09:37','Publik','MQHMFZTR'),(7,'herdman','Kecerdasan Buatan (AI)','Forum akademik untuk membahas perkembangan AI, neural networks, dan deep learning.','2026-06-12 06:36:42','Publik','P39OHF3L'),(8,'herdman','Logika dan Algoritma','Kelas diskusi khusus untuk pemecahan masalah komputasi dan optimasi struktur data.','2026-06-12 06:53:11','Privat','2JGXTZ80'),(9,'luis','Cloud Computing & DevOps','Belajar merancang arsitektur server, manajemen container, dan otomatisasi deployment.','2026-06-12 07:01:38','Publik','SZHMA80Z'),(10,'luis','Game Development Studio','Komunitas mahasiswa pengembang game. Bahas mekanik, aset visual, hingga rilis produk.','2026-06-12 07:06:13','Publik','VEZAAFZ3'),(11,'mourinho','Software Engineering Society','Berbagi praktik terbaik dalam rekayasa perangkat lunak, arsitektur sistem, dan Agile/Scrum.','2026-06-12 10:43:55','Publik','0D345WY8'),(12,'mourinho','Internet of Things (IoT) Lab','Eksplorasi perangkat keras, mikrokontroler, dan integrasi sensor dengan aplikasi digital.','2026-06-12 10:50:44','Privat','WS44U36H'),(13,'pep','Python Enthusiast Club','Forum diskusi santai khusus untuk bedah syntax, tips, dan library ekosistem Python.','2026-06-12 10:56:28','Publik','UZL6NXB8'),(14,'pep','Competitive Programming','Ruang latihan dan bedah soal untuk persiapan kompetisi pemrograman tingkat nasional.','2026-06-12 11:00:19','Privat','283KLE57'),(15,'scaloni','Startup & Technopreneurship','Diskusi ide bisnis digital, validasi pasar, dan strategi peluncuran startup teknologi.','2026-06-12 11:05:54','Publik','0SB4A4ZZ'),(16,'scaloni','Manajemen Basis Data','Forum teknis mengenai perancangan relasi tabel, optimasi query, dan arsitektur sistem basis data.','2026-06-12 11:18:53','Privat','PZ0T439S'),(17,'shin','Human-Computer Interaction','Kajian akademis tentang interaksi antara manusia dan komputer dari perspektif psikologi dan ergonomi.','2026-06-12 11:29:00','Publik','D9K111VK'),(18,'shin','Open Source Contributor','Wadah kumpul bagi mahasiswa yang aktif berkontribusi pada proyek sumber terbuka global.','2026-06-12 11:33:30','Publik','GPUEDLVO'),(19,'xabi','Riset Sistem Informasi','Diskusi mengenai penerapan teknologi informasi dalam proses bisnis dan manajemen organisasi.','2026-06-12 11:36:37','Privat','H6MM364C'),(20,'xabi','Jaringan Komputer Lanjut','Kelas privat untuk simulasi topologi, routing, dan pemecahan masalah jaringan skala enterprise.','2026-06-12 11:40:37','Privat','FIBNXDS2');
/*!40000 ALTER TABLE `grup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mahasiswa` (
  `nrp` char(9) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `gender` enum('Pria','Wanita') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `angkatan` year DEFAULT NULL,
  `foto_extention` varchar(4) DEFAULT NULL,
  PRIMARY KEY (`nrp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mahasiswa`
--

LOCK TABLES `mahasiswa` WRITE;
/*!40000 ALTER TABLE `mahasiswa` DISABLE KEYS */;
INSERT INTO `mahasiswa` VALUES ('510125178','Lamine Yamal','Pria','2007-07-13',2025,'jpg'),('520120013','Kylian Mbappé','Pria','1998-12-20',2020,'jpg'),('520222154','Jay Idzes','Pria','2000-06-02',2022,'jpg'),('530923011','Kevin Diks','Pria','1996-10-06',2023,'jpg'),('550321014','Calvin Verdonk','Pria','1997-04-26',2021,'jpg'),('550723001','Nathalie Bjorn','Wanita','1997-05-04',2023,'jpg'),('560421297','Declan Rice','Pria','1999-01-14',2021,'jpg'),('560522019','Cristiano Ronaldo','Pria','1985-02-05',2022,'jpg'),('560524190','Kaoru Mitoma','Pria','1997-05-20',2024,'jpg'),('570423001','Bukayo Saka ','Pria','2001-09-05',2023,'jpg');
/*!40000 ALTER TABLE `mahasiswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `member_grup`
--

DROP TABLE IF EXISTS `member_grup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_grup` (
  `idgrup` int NOT NULL,
  `username` varchar(20) NOT NULL,
  PRIMARY KEY (`idgrup`,`username`),
  KEY `fk_grup_has_akun_akun1_idx` (`username`),
  KEY `fk_grup_has_akun_grup1_idx` (`idgrup`),
  CONSTRAINT `fk_grup_has_akun_akun1` FOREIGN KEY (`username`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_grup_has_akun_grup1` FOREIGN KEY (`idgrup`) REFERENCES `grup` (`idgrup`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_grup`
--

LOCK TABLES `member_grup` WRITE;
/*!40000 ALTER TABLE `member_grup` DISABLE KEYS */;
INSERT INTO `member_grup` VALUES (1,'calvin'),(1,'carlo'),(1,'saka'),(2,'cristiano'),(2,'herdman'),(2,'rice'),(3,'jay'),(3,'mitoma'),(3,'mourinho'),(4,'kevin'),(4,'mbappe'),(4,'scaloni'),(5,'lamine'),(5,'luis'),(5,'nathalie'),(6,'arteta'),(6,'cristiano'),(6,'saka'),(7,'calvin'),(7,'pep'),(7,'rice'),(8,'jay'),(8,'kevin'),(8,'shin'),(9,'mbappe'),(9,'mitoma'),(9,'xabi'),(10,'alex'),(10,'lamine'),(10,'saka'),(11,'calvin'),(11,'carlo'),(11,'nathalie'),(12,'cristiano'),(12,'herdman'),(12,'jay'),(13,'mitoma'),(13,'mourinho'),(13,'rice'),(14,'kevin'),(14,'lamine'),(14,'scaloni'),(15,'luis'),(15,'mbappe'),(15,'nathalie'),(16,'arteta'),(16,'nathalie'),(16,'saka'),(17,'calvin'),(17,'lamine'),(17,'pep'),(18,'cristiano'),(18,'mbappe'),(18,'xabi'),(19,'alex'),(19,'kevin'),(19,'rice'),(20,'carlo'),(20,'jay'),(20,'mitoma');
/*!40000 ALTER TABLE `member_grup` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `thread`
--

DROP TABLE IF EXISTS `thread`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `thread` (
  `idthread` int NOT NULL AUTO_INCREMENT,
  `username_pembuat` varchar(20) NOT NULL,
  `idgrup` int NOT NULL,
  `tanggal_pembuatan` datetime DEFAULT NULL,
  `status` enum('Open','Close') DEFAULT 'Open',
  PRIMARY KEY (`idthread`),
  KEY `fk_thread_akun1_idx` (`username_pembuat`),
  KEY `fk_thread_grup1_idx` (`idgrup`),
  CONSTRAINT `fk_thread_akun1` FOREIGN KEY (`username_pembuat`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_thread_grup1` FOREIGN KEY (`idgrup`) REFERENCES `grup` (`idgrup`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `thread`
--

LOCK TABLES `thread` WRITE;
/*!40000 ALTER TABLE `thread` DISABLE KEYS */;
INSERT INTO `thread` VALUES (2,'rice',2,'2026-06-11 15:26:01','Open'),(3,'alex',1,'2026-06-11 15:44:01','Open'),(4,'jay',3,'2026-06-11 15:48:42','Open'),(5,'arteta',4,'2026-06-11 15:54:00','Open'),(6,'lamine',5,'2026-06-11 16:06:03','Open'),(7,'cristiano',6,'2026-06-11 16:13:05','Open'),(8,'herdman',7,'2026-06-12 06:51:11','Open'),(9,'kevin',8,'2026-06-12 06:58:09','Open'),(10,'mitoma',9,'2026-06-12 07:04:09','Open'),(11,'luis',10,'2026-06-12 07:09:14','Open'),(12,'nathalie',11,'2026-06-12 10:47:53','Open'),(13,'cristiano',12,'2026-06-12 10:53:40','Open'),(14,'pep',13,'2026-06-12 10:59:00','Open'),(15,'kevin',14,'2026-06-12 11:03:56','Open'),(16,'scaloni',15,'2026-06-12 11:09:33','Open'),(17,'saka',16,'2026-06-12 11:23:09','Open'),(18,'calvin',17,'2026-06-12 11:31:33','Open'),(19,'shin',18,'2026-06-12 11:35:33','Open'),(20,'rice',19,'2026-06-12 11:38:39','Open'),(21,'mitoma',20,'2026-06-12 11:43:57','Open');
/*!40000 ALTER TABLE `thread` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-12 18:47:25
