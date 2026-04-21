-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Apr 2026 pada 20.34
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cinextix`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(10) UNSIGNED NOT NULL,
  `slug` varchar(200) NOT NULL,
  `title` varchar(300) NOT NULL,
  `category` enum('review','tips','berita','rekomendasi') DEFAULT 'berita',
  `thumbnail` varchar(500) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `author` varchar(100) DEFAULT 'Tim CineXtix',
  `reading_time` tinyint(3) UNSIGNED DEFAULT 5,
  `views` int(10) UNSIGNED DEFAULT 0,
  `movie_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `slug`, `title`, `category`, `thumbnail`, `excerpt`, `content`, `author`, `reading_time`, `views`, `movie_id`, `created_at`) VALUES
(1, 'review-ghost-in-the-cell', 'Review: Ghost in the Cell — Joko Anwar Makin Berani, Makin Menggila', 'review', 'https://i.ytimg.com/vi/n-a5iJhvZO0/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLB59qpYEy-gfLUYvNKS5dxiFX_FBg', 'Joko Anwar kembali dengan horor-komedi yang lebih gila dari yang bisa kamu bayangkan. Film Indonesia pertama yang tayang di 86 negara — dan ini alasannya.', '<p>Joko Anwar kembali membuktikan dirinya sebagai sutradara paling berani dan konsisten di Indonesia. <em>Ghost in the Cell</em> adalah karya yang memadukan horor visceral dengan komedi hitam paling absurd yang pernah ada di layar lebar Indonesia.</p><h3>Premis yang Brilian</h3><p>Dua geng yang bermusuhan terpaksa bersatu menghadapi makhluk gaib di lapas. Di tangan Joko Anwar, premis ini berkembang menjadi satir tentang persatuan, sistem penjara, dan manusia yang lebih menakutkan dari hantu manapun.</p><h3>Ensemble Cast yang Luar Biasa</h3><p>Abimana Aryasatya, Tora Sudiro, Lukman Sardi, dan Aming menciptakan dinamika yang mengejutkan. Chemistry mereka terasa natural bahkan di situasi paling kacau sekalipun.</p><h3>Nilai: 9/10</h3><p>Wajib tonton. Film Indonesia pertama yang tayang di 86 negara — dan setelah menontonnya, kamu akan mengerti kenapa.</p>', 'Tim CineXtix', 7, 4823, 1, '2026-04-20 12:52:48'),
(2, 'review-para-perasuk', 'Review: Para Perasuk — Sundance ke Bioskop, Wregas Memukau Dunia', 'review', 'https://memorandum.disway.id/upload/79591d99d77b00d5f91a86083c92edae.jpeg', 'Setelah debut memukau di Sundance 2026, Para Perasuk kini hadir di bioskop Indonesia. Visual puitis, cerita mendalam, dan akting luar biasa dari Maudy Ayunda.', '<p>Wregas Bhanuteja membawa sinema Indonesia ke level yang berbeda. <em>Para Perasuk</em> adalah film yang akan membuat kamu berpikir jauh setelah keluar dari bioskop.</p><h3>Visual yang Puitis</h3><p>Setiap frame diperlakukan seperti lukisan. Sinematografi film ini adalah yang terbaik dari produksi Indonesia tahun ini.</p><h3>Maudy Ayunda dan Angga Yunanda</h3><p>Dua bintang utama ini memberikan performa terbaik karir mereka. Anggun C. Sasmi sebagai tokoh pendukung juga mencuri perhatian.</p><h3>Nilai: 8.5/10</h3><p>Film terbaik Indonesia 2026 sejauh ini. Jangan lewatkan.</p>', 'Maya Putri', 8, 3654, 2, '2026-04-20 12:52:48'),
(3, 'tips-pilih-kursi-bioskop-terbaik', '5 Tips Memilih Kursi Bioskop Terbaik untuk Pengalaman Optimal', 'tips', 'https://i.ytimg.com/vi/bXcE0t4Ytug/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLDve7xH3TCkDqcBZRwUl5d3E5yHFA', 'Posisi kursi menentukan apakah kamu menikmati film atau justru pegal dan pusing. Panduan lengkap memilih kursi terbaik di setiap jenis studio.', '<p>Banyak penonton asal pilih kursi tanpa tahu dampaknya pada kenyamanan menonton. Padahal, kursi yang tepat bisa membuat pengalaman bioskop jauh lebih baik.</p><h3>1. Untuk Studio Reguler (2D/3D)</h3><p>Kursi terbaik ada di 2/3 bagian belakang studio, di baris tengah. Hindari baris pertama.</p><h3>2. Untuk Studio IMAX</h3><p>Kursi IMAX terbaik ada di tengah-tengah, bukan belakang. Layar IMAX sangat besar.</p><h3>3. Untuk Studio 4DX</h3><p>Semua kursi bergerak, tapi baris tengah memberikan getaran yang paling teratur.</p><h3>4. Pertimbangkan Aisle Seat</h3><p>Jika mudah gelisah atau sering ke kamar kecil, pilih kursi di pinggir lorong.</p><h3>5. Kursi Premium di CineXtix</h3><p>Baris G-H adalah kursi premium dengan sudut pandang terbaik, surcharge Rp 20.000.</p>', 'Tim CineXtix', 5, 2301, NULL, '2026-04-20 12:52:48'),
(4, 'film-indonesia-wajib-tonton-april-2026', 'Film Indonesia Wajib Tonton April 2026: Ghost in the Cell vs Para Perasuk', 'rekomendasi', 'https://dorangadget.com/wp-content/uploads/2026/02/Film-Indonesia-Terbaru-Apri-2026.jpg', 'Bulan April 2026 jadi bulan emas sinema Indonesia. Dua film lokal berkualitas internasional tayang bersamaan — mana yang harus kamu tonton duluan?', '<p>April 2026 adalah momen bersejarah bagi perfilman Indonesia. Dalam satu bulan, dua film lokal dengan kualitas internasional hadir berbarengan.</p><h3>Ghost in the Cell (Joko Anwar)</h3><p>Tontonlah ini jika kamu menyukai horor yang tidak hanya menakutkan tapi juga mengocok perut.</p><h3>Para Perasuk (Wregas Bhanuteja)</h3><p>Pilih ini jika kamu menginginkan sinema yang lebih artsy, penuh metafora, dan meninggalkan kesan mendalam.</p><h3>Kalau Bisa, Tonton Keduanya</h3><p>Kedua film ini adalah bukti bahwa sinema Indonesia sudah sejajar dengan produksi internasional.</p>', 'Budi Santoso', 6, 5103, 1, '2026-04-20 12:52:48'),
(5, 'kenapa-nonton-bioskop-vs-streaming', 'Bioskop vs Streaming: Kenapa Kamu Tetap Harus Ke Bioskop di 2026', 'berita', 'https://rricoid-assets.obs.ap-southeast-4.myhuaweicloud.com/berita/Malang/o/1767658274493-group-young-people-cinema/g4ca4bj3swlx1s3.jpeg', 'Di era Netflix dan Disney+, banyak yang bertanya apakah bioskop masih relevan. Jawabannya jauh lebih dalam dari sekadar layar yang lebih besar.', '<p>Dengan maraknya platform streaming, pertanyaan tentang relevansi bioskop semakin sering muncul. Tapi ada alasan kuat mengapa pengalaman bioskop tidak tergantikan.</p><h3>Immersion yang Tidak Tertandingi</h3><p>Layar 4K di rumah tidak bisa menyaingi layar bioskop. Ditambah audio Dolby Atmos, otak benar-benar percaya kamu ada di dalam film.</p><h3>Pengalaman Sosial</h3><p>Tertawa bersama, terkejut bersama — reaksi kolektif penonton adalah magic bioskop yang tidak bisa direplikasi di rumah.</p><h3>Dukung Sineas Indonesia</h3><p>Pendapatan box office langsung menentukan apakah film berkualitas seperti Ghost in the Cell dan Para Perasuk akan terus diproduksi.</p>', 'Tim CineXtix', 5, 1987, NULL, '2026-04-20 12:52:48'),
(6, 'cara-hemat-tiket-bioskop-2026', 'Cara Hemat Beli Tiket Bioskop 2026: Promo, Cashback & Trik Jitu', 'tips', 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=1280&qhttps://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSWFswuuagfchXff4tPiNC7t68Xb8L-pMRBcQ&s=80', 'Harga tiket bioskop semakin naik, tapi ada banyak cara cerdas untuk tetap nonton tanpa menguras dompet. Simak trik lengkapnya!', '<p>Nonton bioskop itu pengalaman yang berharga, tapi bukan berarti harus mahal. Dengan strategi yang tepat, kamu bisa hemat hingga 40%.</p><h3>1. Manfaatkan GoPay dan OVO Cashback</h3><p>GoPay dan OVO sering menawarkan cashback 20-30% untuk pembelian tiket bioskop di hari tertentu.</p><h3>2. Nonton Sesi Pagi (Matinee)</h3><p>Sesi sebelum jam 12 siang biasanya 20-30% lebih murah dari sesi malam.</p><h3>3. Beli Tiket Online Lebih Awal</h3><p>Pesan H-3 hingga H-7 sebelum tanggal tayang untuk memilih kursi terbaik tanpa biaya tambahan.</p><h3>4. Gabung Program Loyalitas</h3><p>CGV, XXI, dan Cinepolis punya membership yang memberikan poin reward untuk ditukar tiket gratis.</p><h3>5. Hari Selasa Spesial</h3><p>Beberapa bioskop menawarkan harga spesial di hari Selasa.</p>', 'Sari Dewi', 4, 3428, NULL, '2026-04-20 12:52:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `ticket_code` varchar(20) NOT NULL,
  `movie_id` int(10) UNSIGNED NOT NULL,
  `cinema_id` varchar(50) NOT NULL,
  `show_date` date DEFAULT NULL,
  `show_time` varchar(10) DEFAULT NULL,
  `show_format` enum('2D','3D','IMAX','4DX') DEFAULT '2D',
  `seats` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`seats`)),
  `customer_name` varchar(150) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_phone` varchar(30) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `base_price` int(10) UNSIGNED DEFAULT 0,
  `format_surcharge` int(10) UNSIGNED DEFAULT 0,
  `premium_surcharge` int(10) UNSIGNED DEFAULT 0,
  `total_price` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'paid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `ticket_code`, `movie_id`, `cinema_id`, `show_date`, `show_time`, `show_format`, `seats`, `customer_name`, `customer_email`, `customer_phone`, `payment_method`, `base_price`, `format_surcharge`, `premium_surcharge`, `total_price`, `status`, `created_at`) VALUES
(6, 2, 'CXT-C70E0CA5-1776709', 21, 'cgv-gi', '2026-04-20', '13:30', 'IMAX', '[\"C8\",\"G9\"]', 'isalTampan', 'azhar@gmail.com', '088210355259', 'bca', 100000, 60000, 20000, 180000, 'paid', '2026-04-20 18:27:02'),
(7, 2, 'CXT-96FF691C-1776709', 21, 'cgv-gi', '2026-04-20', '10:30', 'IMAX', '[\"E8\",\"F8\"]', 'isalTampan', 'azhar@gmail.com', '088210355259', 'gopay', 100000, 60000, 0, 160000, 'paid', '2026-04-20 18:30:25'),
(8, 2, 'CXT-7C3C0AB4-1776709', 8, 'cgv-depok', '2026-04-20', '19:30', '2D', '[\"B8\",\"C8\"]', 'isalTampan', 'azhar@gmail.com', '088210355259', 'gopay', 90000, 0, 0, 90000, 'paid', '2026-04-20 18:32:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cinemas`
--

CREATE TABLE `cinemas` (
  `id` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `address` varchar(300) DEFAULT NULL,
  `formats` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`formats`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cinemas`
--

INSERT INTO `cinemas` (`id`, `name`, `city`, `address`, `formats`, `created_at`) VALUES
('cgv-depok', 'CGV Depok Town Square', 'Depok', 'Depok Town Square, Lt. 3, Jl. Margonda Raya No.1', '[\"2D\",\"3D\"]', '2026-04-20 12:52:48'),
('cgv-gi', 'CGV Grand Indonesia', 'Jakarta Pusat', 'Grand Indonesia Mall, Lt. 8, Jl. M.H. Thamrin No.1', '[\"2D\",\"3D\",\"IMAX\",\"4DX\"]', '2026-04-20 12:52:48'),
('cinepolis-bks', 'Cinepolis Bekasi Cyber Park', 'Bekasi', 'Bekasi Cyber Park, Jl. Cut Meutia No.12', '[\"2D\",\"3D\"]', '2026-04-20 12:52:48'),
('xxi-senayan', 'XXI Senayan City', 'Jakarta Selatan', 'Senayan City, Lt. 5, Jl. Asia Afrika Lot 19', '[\"2D\",\"3D\"]', '2026-04-20 12:52:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `movies`
--

CREATE TABLE `movies` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `original_title` varchar(200) DEFAULT NULL,
  `poster` varchar(500) DEFAULT NULL,
  `backdrop` varchar(500) DEFAULT NULL,
  `tagline` varchar(300) DEFAULT NULL,
  `genres` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`genres`)),
  `rating` decimal(3,1) DEFAULT 0.0,
  `duration` smallint(5) UNSIGNED NOT NULL DEFAULT 100,
  `age` varchar(20) DEFAULT 'Semua',
  `year` year(4) DEFAULT NULL,
  `director` varchar(150) DEFAULT NULL,
  `cast_members` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`cast_members`)),
  `synopsis` text DEFAULT NULL,
  `price` int(10) UNSIGNED DEFAULT 50000,
  `badge` enum('hot','new','') DEFAULT '',
  `status` enum('now','upcoming') DEFAULT 'now',
  `release_date` varchar(30) DEFAULT NULL COMMENT 'Diisi hanya jika status=upcoming',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `movies`
--

INSERT INTO `movies` (`id`, `title`, `original_title`, `poster`, `backdrop`, `tagline`, `genres`, `rating`, `duration`, `age`, `year`, `director`, `cast_members`, `synopsis`, `price`, `badge`, `status`, `release_date`, `created_at`, `updated_at`) VALUES
(1, 'Ghost in the Cell', 'Ghost in the Cell', 'https://blog.amikom.ac.id/wp-content/uploads/2025/12/Sinopsis-Film-Ghost-in-The-Cell-Lengkap-Dengan-Jadwal-Tayang-Pemain-dan-Trailernya.jpg', 'https://www.gramedia.com/blog/content/images/2026/04/Heaber-Dlog--31-.jpg', 'Penjara ini punya penghuni yang tak kasat mata.', '[\"Horor\",\"Komedi\",\"Thriller\"]', 7.9, 112, '17+', '2026', 'Joko Anwar', '[\"Abimana Aryasatya\",\"Tora Sudiro\",\"Lukman Sardi\",\"Aming Sugandhi\",\"Endy Arfian\",\"Morgan Oey\"]', 'Dua kelompok geng yang bermusuhan di dalam lapas terpaksa bersatu menghadapi teror makhluk gaib mematikan. Karya terbaru Joko Anwar yang diputar di 86 negara, memadukan horor visceral dengan komedi hitam paling brilian.', 55000, 'hot', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:48:31'),
(2, 'Para Perasuk', 'Para Perasuk', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSwzNjEYTwkJsiC9mBDwfBokUxjnazYU-ocCg&s', 'https://kaltengtoday.com/wp-content/uploads/2025/12/poster.jpg', 'Antara iman, tradisi, dan ambisi manusia.', '[\"Drama\",\"Misteri\",\"Budaya\"]', 8.1, 125, '13+', '2026', 'Wregas Bhanuteja', '[\"Angga Yunanda\",\"Maudy Ayunda\",\"Anggun C. Sasmi\",\"Bryan Domani\",\"Chicco Kurniawan\"]', 'Di Desa Latas, tradisi kerasukan roh dirayakan sebagai identitas budaya. Bayu, pemuda ambisius yang ingin menjadi perasuk terbaik, menghadapi persaingan sengit dan dilema batin yang menguji segalanya. Debut Sundance 2026.', 55000, 'hot', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 14:03:09'),
(3, 'Project Hail Mary', 'Project Hail Mary', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTrozkkGaffOtA3fCwFX-4S4pynQ9Sl7HkyWA&s', 'https://i.ytimg.com/vi/m08TxIsFTRI/maxresdefault.jpg', 'One man. One mission. Save humanity.', '[\"Sci-Fi\",\"Petualangan\",\"Drama\"]', 8.5, 144, '13+', '2026', 'Phil Lord & Chris Miller', '[\"Ryan Gosling\",\"Sandra Huller\"]', 'Ryland Grace terbangun sendirian di pesawat luar angkasa tanpa ingatan tentang siapa dirinya. Saat memori kembali, ia sadar sedang menjalankan misi mustahil menyelamatkan Bumi dari ancaman yang bisa memadamkan Matahari.', 70000, 'hot', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:48:04'),
(4, 'The Drama', 'The Drama', 'https://nos.jkt-1.neo.id/media.cinema21.co.id/movie-images/26DRAA.jpg', 'https://i.ytimg.com/vi/MkJYSkaygi4/maxresdefault.jpg', 'Pernikahan impian mereka menyimpan satu rahasia.', '[\"Drama\",\"Romantis\",\"Thriller\"]', 7.6, 108, '17+', '2026', 'Luca Guadagnino', '[\"Zendaya\",\"Robert Pattinson\"]', 'Emma dan Charlie bersiap menikah saat sebuah rahasia terungkap beberapa hari sebelum pernikahan. Setiap keputusan yang mereka ambil mempertaruhkan segalanya — cinta, kepercayaan, dan masa depan bersama.', 65000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:49:21'),
(5, 'Ready or Not 2', 'Ready or Not 2', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSbda1JBmwOas03Sg3TcKO-EhVUAkN3tZCoIg&s', 'https://i.ytimg.com/vi/7K3sNRm8J0w/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLBMkcJ2GsGL81TPH5BWmLZCzHBaiA', 'The hunt begins again.', '[\"Horor\",\"Thriller\",\"Aksi\"]', 7.3, 105, '17+', '2026', 'Matt Bettinelli-Olpin', '[\"Samara Weaving\",\"Adam Brody\",\"Mark O\'Brien\"]', 'Grace kembali — dan kali ini ia yang memburu. Sekuel dari film kultus Ready or Not menghadirkan lebih banyak aksi menegangkan, kejutan gelap, dan humor hitam yang semakin tajam.', 60000, 'hot', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 14:01:20'),
(6, 'Aku Harus Mati', 'Aku Harus Mati', 'https://blog.amikom.ac.id/wp-content/uploads/2026/04/Sinopsis-Film-Aku-Harus-Mati-Dengan-Jadwal-Tayang-Pemain-dan-Trailernya1-819x1024.jpg', 'https://i.ytimg.com/vi/MvtN37FdRBE/maxresdefault.jpg', 'Gaya hidup impian bisa berujung mimpi buruk.', '[\"Horor\",\"Thriller\"]', 6.8, 98, '17+', '2026', 'Hestu Saputra', '[\"Hana Saraswati\",\"Amara Sophie\",\"Prasetya Agni\",\"Bambang Paningron\"]', 'Mala, perempuan kota yang terjebak gaya hidup hedon dan terlilit utang, mencoba menenangkan diri ke panti asuhan tempat ia dibesarkan. Namun perjalanan itu justru membawanya ke teror yang tidak bisa dijelaskan logika.', 45000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:46:45'),
(7, 'The Hostage\'s Hero', 'The Hostage\'s Hero', 'https://awsimages.detik.net.id/community/media/visual/2026/03/30/poster-film-the-hostages-hero-yang-angkat-kisah-tni-al-sumber-foto-instagramcomthehostageshero-1774885472619_11.jpeg?w=600&q=90', 'https://i.ytimg.com/vi/CUQgNgeUYGE/maxresdefault.jpg', 'Antara negara dan keluarga, prajurit sejati memilih keduanya.', '[\"Aksi\",\"Drama\",\"Thriller\"]', 7.2, 120, '13+', '2026', 'Angga Dwimas Sasongko', '[\"Farel Alvarez\",\"Alif Anwar\",\"Rifky Balweel\"]', 'Letkol Taufiq memimpin misi patroli di Selat Malaka saat sebuah kapal tanker dibajak oleh perompak bersenjata. Di tengah operasi penyelamatan penuh tekanan, ia harus memilih antara tanggung jawab pada negara dan keluarga.', 50000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:57:13'),
(8, 'Ayah, Ini Arahnya ke Mana?', 'Ayah, Ini Arahnya ke Mana?', 'https://nos.jkt-1.neo.id/media.cinema21.co.id/movie-images/16AIAK.jpg', 'https://i.ytimg.com/vi/Cr9EOETsDuU/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLBxxp5v0PinwAJeSQaRZXlbW74mUw', 'Hadir secara fisik belum tentu hadir seutuhnya.', '[\"Drama\",\"Keluarga\"]', 7.5, 114, 'Semua', '2026', 'Kuntz Agus', '[\"Mawar de Jongh\",\"Rey Bong\",\"Dwi Sasono\"]', 'Keluarga kecil yang dari luar terlihat harmonis menyimpan luka yang tidak pernah sembuh. Sang ayah hadir secara fisik namun absen secara emosional, sementara seluruh keluarga berjuang menemukan arah mereka masing-masing.', 45000, '', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:56:17'),
(9, 'Dune: Part Two', 'Dune: Part Two', 'https://image.tmdb.org/t/p/w500/1pdfLvkbY9ohJlCjQH2CZjjYVvJ.jpg', 'https://image.tmdb.org/t/p/w1280/xOMo8BRK7PfcJv9JCnx7s5hj0PX.jpg', 'Long live the fighters.', '[\"Sci-Fi\",\"Petualangan\",\"Drama\"]', 8.4, 166, '13+', '2024', 'Denis Villeneuve', '[\"Timothee Chalamet\",\"Zendaya\",\"Rebecca Ferguson\",\"Austin Butler\"]', 'Paul Atreides bersatu dengan suku Fremen untuk berperang melawan House Harkonnen. Ia harus memilih antara cintanya kepada Chani dan takdir besar yang sudah tersurat untuknya.', 65000, 'hot', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 12:52:48'),
(10, 'Deadpool & Wolverine', 'Deadpool & Wolverine', 'https://image.tmdb.org/t/p/w500/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg', 'https://image.tmdb.org/t/p/w1280/yDHYTfA3R0jFYba16jBB1ef8oIt.jpg', 'Come together.', '[\"Aksi\",\"Komedi\",\"Superhero\"]', 7.7, 128, '17+', '2024', 'Shawn Levy', '[\"Ryan Reynolds\",\"Hugh Jackman\",\"Emma Corrin\",\"Morena Baccarin\"]', 'Wade Wilson merekrut Wolverine yang enggan untuk misi lintas semesta yang sangat penting bagi kelangsungan Marvel Cinematic Universe.', 65000, '', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 12:52:48'),
(11, 'Wicked', 'Wicked', 'https://i.pinimg.com/1200x/42/37/ad/4237add79064f8a5b60006e6deffee12.jpg', 'https://i.pinimg.com/736x/8b/ba/ed/8bbaed61cb0f2e83d4f2123cbb1ac1ed.jpg', 'Everyone deserves the chance to fly.', '[\"Musikal\",\"Fantasi\",\"Drama\"]', 7.6, 160, 'Semua', '2024', 'Jon M. Chu', '[\"Cynthia Erivo\",\"Ariana Grande\",\"Jonathan Bailey\",\"Jeff Goldblum\"]', 'Kisah persahabatan antara Glinda yang populer dan Elphaba si penyihir hijau sebelum menjadi musuh abadi. Adaptasi Broadway paling ditunggu-tunggu yang memukau dengan vokal dan visual spektakuler.', 60000, '', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:32:13'),
(12, 'Songko', 'Songko', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSS9YgIrclLs1ET1ffCkawtqoXb3OHXB0gg8A&s', 'https://asset.kompas.com/crops/m357UhbbSxrX8kDVsDSrc5pwYrU=/0x0:0x0/1200x675/filters:watermark(data/photo/2026/01/30/697c81706c5a3.png,0,-0,1)/data/photo/2026/04/10/69d8deb600465.jpg', 'Legenda itu nyata.', '[\"Horor\",\"Thriller\"]', 6.5, 95, '17+', '2026', 'Gerald Mamahit', '[\"Annette Edoarda\",\"Imelda Therinne\",\"Khiva Iskak\"]', 'Sebuah keluarga mengalami kejadian aneh setelah mengunjungi desa terpencil di Sulawesi Utara. Legenda urban makhluk pengisap darah bernama Songko ternyata bukan sekadar mitos belaka.', 45000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:58:05'),
(13, 'The Super Mario Galaxy Movie', 'The Super Mario Galaxy Movie', 'https://image.tmdb.org/t/p/w500/qhb1qOilapbapxWQn9jtRCMwXJF.jpg', 'https://image.tmdb.org/t/p/w1280/9gCMkBHCn7JJWm7O5aGYrWCVCZK.jpg', 'To infinity and beyond the Mushroom Kingdom!', '[\"Animasi\",\"Petualangan\",\"Komedi\"]', 0.0, 100, 'Semua', '2026', 'Aaron Horvath & Michael Jelenic', '[\"Chris Pratt\",\"Charlie Day\",\"Anya Taylor-Joy\",\"Jack Black\"]', 'Mario, Luigi, dan Putri Peach menjelajahi galaksi untuk menyelamatkan para Luma dari ancaman Bowser Jr. yang ingin menguasai seluruh semesta dengan kekuatan bintang.', 50000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:50:18'),
(14, 'Mortal Kombat II', 'Mortal Kombat II', 'https://upload.wikimedia.org/wikipedia/en/5/50/Mortal_Kombat_II_Poster_2026.jpg', 'https://image.idntimes.com/post/20260226/upload_1f130a8af02cfa170e86466d33be9216_0175f44f-02fe-4543-9187-89d9f1889623.png', 'Fight or die.', '[\"Aksi\",\"Fantasi\",\"Petualangan\"]', 0.0, 115, '17+', '2026', 'Simon McQuoid', '[\"Lewis Tan\",\"Jessica McNamee\",\"Josh Lawson\",\"Tadanobu Asano\"]', 'Cole Young dan para pejuang Earthrealm kembali menghadapi ancaman lebih besar dari Outworld. Turnamen berdarah yang menentukan nasib dunia dimulai kembali dengan skala yang jauh lebih epik.', 65000, 'hot', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 14:01:56'),
(15, 'Dilan ITB 1997', 'Dilan ITB 1997', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT7hdbYOpl_pq3q6RPJW9N-rooLBWpNsugwNA&s', 'https://i.ytimg.com/vi/xzues7Sn_44/maxresdefault.jpg', 'Cinta itu rumit, apalagi di kampus teknik.', '[\"Drama\",\"Romantis\"]', 0.0, 120, '13+', '2026', 'Fajar Bustomi', '[\"Iqbaal Ramadhan\",\"Vanesha Prescilla\"]', 'Melanjutkan kisah Dilan dan Milea di bangku kuliah ITB pada 1997. Di antara tugas-tugas teknik dan gejolak reformasi, cinta mereka diuji oleh jarak, ambisi, dan perubahan zaman.', 50000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:52:25'),
(16, 'Into The Wild', 'Into The Wild', 'https://i.pinimg.com/736x/3d/d3/05/3dd30595ad63f266620f692250153ccb.jpg', 'https://i.pinimg.com/736x/39/4c/b7/394cb72537213f7354a4731647e88f15.jpg', 'Your life is your life.', '[\"Adventure\",\"Drama\"]', 0.0, 120, '13+', '2026', 'Sean Penn', '[\"Emile Hirsch\",\"Marcia Gay Harden\",\"William Hurt\",\"Jena Malone\",\"Catherine Keener\",\"Vince Vaughn\",\"Kristen Stewart\",\"Hal Holbrook\"]', 'Christopher McCandless, seorang lulusan muda yang cerdas, meninggalkan kehidupan nyaman dan keluarganya untuk menjelajahi alam liar Amerika. Ia menyumbangkan seluruh tabungannya dan hidup sederhana tanpa identitas baru dengan nama “Alexander Supertramp”. Dalam perjalanannya, ia bertemu berbagai orang yang mengubah cara pandangnya tentang kehidupan, kebebasan, dan hubungan manusia. Perjalanan itu akhirnya membawanya ke Alaska, di mana ia menghadapi kerasnya alam liar dan menemukan makna sejati dari kebahagiaan.', 50000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:43:40'),
(17, 'Insidious', 'Insidious', 'https://i.pinimg.com/736x/38/11/69/3811698624d9a3e8ee6664d72d93b02c.jpg', 'https://i.pinimg.com/736x/a3/c4/17/a3c41787c3fd44304e23774fc9bcef2a.jpg', 'It\'s not the house that\'s haunted.', '[\"Horor\",\"Thiller\"]', 8.4, 103, '21+', '2010', 'James Wan', '[\"Patrick Wilson\",\"Rose Byrne\",\"Ty Simpkins\",\"Lin Shaye\",\"Leigh Whannell\",\"Angus Sampson\"]', 'Keluarga Lambert menghadapi teror ketika anak mereka, Dalton, mengalami koma misterius akibat jiwanya terjebak di dunia astral “The Further”. Orang tuanya harus mencari cara untuk menyelamatkannya dari roh jahat yang ingin mengambil alih tubuhnya.', 50000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:44:05'),
(18, 'Insidious: Chapter 2', 'Insidious: Chapter 2', 'https://i.pinimg.com/736x/3c/53/28/3c5328bc0f54dbc9bb9526ff75f270c2.jpg', 'https://i.pinimg.com/736x/66/4e/60/664e608bd49f4dd905ffab799afaa90d.jpg', 'It will take what you love most.', '[\"Horor\",\"Thiller\"]', 9.1, 106, '21+', '2013', 'James Wan', '[\"Patrick Wilson\",\"Rose Byrne\",\"Ty Simpkins\",\"Lin Shaye\",\"Leigh Whannell\",\"Angus Sampson\"]', 'Teror berlanjut saat keluarga Lambert mencoba mengungkap masa lalu Josh yang memiliki hubungan dengan dunia roh, sementara kekuatan jahat berusaha menguasai dirinya.', 50000, 'new', 'upcoming', 'Mei 2026', '2026-04-20 12:52:48', '2026-04-20 13:38:41'),
(19, 'Insidious: Chapter 3', 'Insidious: Chapter 3', 'https://i.pinimg.com/1200x/26/de/0b/26de0bc2dac7e8dd97e4161fe5bc5cf0.jpg', 'https://i.pinimg.com/736x/61/20/61/61206111c39a8538127168af3445cf22.jpg', 'This is how you die.', '[\"Horor\",\"Thiller\"]', 8.7, 97, '21+', '2015', 'Fajar BustomiLeigh Whannell', '[\"Lin Shaye\",\"Stefanie Scott\",\"Dermot Mulroney\",\"Leigh Whannell\",\"Angus Sampson\"]', 'Seorang paranormal membantu remaja yang menjadi target roh jahat setelah mencoba menghubungi arwah ibunya, membuka kembali pintu ke dunia “The Further”.', 50000, 'new', 'upcoming', 'Mei 2026', '2026-04-20 12:52:48', '2026-04-20 13:41:46'),
(20, 'Insidious: The Last Key', 'Insidious: The Last Key', 'https://i.pinimg.com/1200x/64/19/92/641992a668ef2ee62badf2e297721949.jpg', 'https://i.pinimg.com/1200x/c7/c2/23/c7c2234205dc380b4a9e248f50b43227.jpg', 'Fear comes home.', '[\"Horor\",\"Thiller\"]', 9.1, 103, '21+', '2018', 'Adam Robitel', '[\"Lin Shaye\",\"Leigh Whannell\",\"Angus Sampson\",\"Spencer Locke\",\"Caitlin Gerard\"]', 'Elise kembali ke rumah masa kecilnya untuk menghadapi roh jahat yang berhubungan dengan masa lalunya dan mengancam nyawa orang lain.', 50000, 'new', 'upcoming', 'Mei 2026', '2026-04-20 12:52:48', '2026-04-20 13:42:36'),
(21, 'Midsommar', 'Midsommar', 'https://i.pinimg.com/1200x/67/04/70/670470b112274a0f2d9083b670c9e67f.jpg', 'https://i.pinimg.com/1200x/89/2d/d9/892dd9b97105fcb2f8bf050899b0cbf4.jpg', 'Let the festivities begin.', '[\"Horor\",\"Drama\",\"Thiller\"]', 9.0, 146, '17+', '2019', 'Ari Aster', '[\"Florence Pugh\",\"Jack Reynor\",\"William Jackson Harper\",\"Vilhelm Blomgren\",\"Will Poulter\"]', 'Seorang wanita yang sedang berduka, Dani, ikut bersama pacarnya dan teman-temannya ke festival musim panas di desa terpencil Swedia. Awalnya terlihat seperti perayaan budaya yang unik dan damai, namun perlahan berubah menjadi ritual aneh dan mengerikan. Dani terjebak dalam tradisi pagan yang ekstrem, di mana batas antara realitas, emosi, dan teror psikologis semakin kabur.', 50000, 'new', 'now', NULL, '2026-04-20 12:52:48', '2026-04-20 13:44:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `taken_seats`
--

CREATE TABLE `taken_seats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cinema_id` varchar(50) NOT NULL,
  `movie_id` int(10) UNSIGNED NOT NULL,
  `show_date` date NOT NULL,
  `show_time` varchar(10) NOT NULL,
  `show_format` varchar(10) NOT NULL,
  `seat_code` varchar(5) NOT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `taken_seats`
--

INSERT INTO `taken_seats` (`id`, `cinema_id`, `movie_id`, `show_date`, `show_time`, `show_format`, `seat_code`, `booking_id`) VALUES
(11, 'cgv-gi', 21, '2026-04-20', '13:30', 'IMAX', 'C8', 6),
(12, 'cgv-gi', 21, '2026-04-20', '13:30', 'IMAX', 'G9', 6),
(13, 'cgv-gi', 21, '2026-04-20', '10:30', 'IMAX', 'E8', 7),
(14, 'cgv-gi', 21, '2026-04-20', '10:30', 'IMAX', 'F8', 7),
(15, 'cgv-depok', 8, '2026-04-20', '19:30', '2D', 'B8', 8),
(16, 'cgv-depok', 8, '2026-04-20', '19:30', '2D', 'C8', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `phone`, `created_at`) VALUES
(1, 'isal', 'isal@gmail.com', '$2y$10$Xyd19GIPfFQRizFixn4ooeoknzEe2A7HekYPXcOWTmOSEAgi/9SzG', NULL, '2026-04-20 14:15:20'),
(2, 'isalTampan', 'azhar@gmail.com', '$2y$10$mUxd3lkdk4MjbC08tJoRgubJng65Xz3Gd.v/VivZYu.g1XVkSOCgm', '088210355259', '2026-04-20 18:16:49');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_code` (`ticket_code`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `cinema_id` (`cinema_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `cinemas`
--
ALTER TABLE `cinemas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `taken_seats`
--
ALTER TABLE `taken_seats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_seat` (`cinema_id`,`movie_id`,`show_date`,`show_time`,`show_format`,`seat_code`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `taken_seats`
--
ALTER TABLE `taken_seats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `taken_seats`
--
ALTER TABLE `taken_seats`
  ADD CONSTRAINT `taken_seats_ibfk_1` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `taken_seats_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `taken_seats_ibfk_3` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
