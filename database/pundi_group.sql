-- ============================================================
-- Database : pundi_group (MySQL / MariaDB)
-- Project  : Company Profile PT Pundi Puri Sejahtera (PUNDI Group)
-- Dibuat   : 2026-12-03 05:57 WIB
-- Login admin: admin@pundigroup.co.id / admin123 (password tersimpan sebagai hash bcrypt)
-- Cara import: buat database `pundi_group` di phpMyAdmin, lalu Import file ini.
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `galleries`;
DROP TABLE IF EXISTS `company_profiles`;
DROP TABLE IF EXISTS `articles`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

-- Struktur tabel
create table `users` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `email` varchar(255) not null, `email_verified_at` timestamp null, `password` varchar(255) not null, `remember_token` varchar(100) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `users` add unique `users_email_unique`(`email`);
create table `password_reset_tokens` (`email` varchar(255) not null, `token` varchar(255) not null, `created_at` timestamp null, primary key (`email`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
create table `sessions` (`id` varchar(255) not null, `user_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `payload` longtext not null, `last_activity` int not null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `sessions` add index `sessions_user_id_index`(`user_id`);
alter table `sessions` add index `sessions_last_activity_index`(`last_activity`);
create table `cache` (`key` varchar(255) not null, `value` mediumtext not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `cache` add index `cache_expiration_index`(`expiration`);
create table `cache_locks` (`key` varchar(255) not null, `owner` varchar(255) not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `cache_locks` add index `cache_locks_expiration_index`(`expiration`);
create table `jobs` (`id` bigint unsigned not null auto_increment primary key, `queue` varchar(255) not null, `payload` longtext not null, `attempts` smallint unsigned not null, `reserved_at` int unsigned null, `available_at` int unsigned not null, `created_at` int unsigned not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `jobs` add index `jobs_queue_index`(`queue`);
create table `job_batches` (`id` varchar(255) not null, `name` varchar(255) not null, `total_jobs` int not null, `pending_jobs` int not null, `failed_jobs` int not null, `failed_job_ids` longtext not null, `options` mediumtext null, `cancelled_at` int null, `created_at` int not null, `finished_at` int null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
create table `failed_jobs` (`id` bigint unsigned not null auto_increment primary key, `uuid` varchar(255) not null, `connection` varchar(255) not null, `queue` varchar(255) not null, `payload` longtext not null, `exception` longtext not null, `failed_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `failed_jobs` add index `failed_jobs_connection_queue_failed_at_index`(`connection`, `queue`, `failed_at`);
alter table `failed_jobs` add unique `failed_jobs_uuid_unique`(`uuid`);
create table `services` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `sector` varchar(255) not null, `short_description` varchar(255) not null, `description` text not null, `location` varchar(255) not null, `image` varchar(255) not null, `is_featured` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `services` add unique `services_slug_unique`(`slug`);
create table `articles` (`id` bigint unsigned not null auto_increment primary key, `title` varchar(255) not null, `slug` varchar(255) not null, `category` varchar(50) not null, `excerpt` varchar(300) not null, `content` longtext not null, `image` varchar(255) null, `is_published` tinyint(1) not null default '1', `published_at` date null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `articles` add unique `articles_slug_unique`(`slug`);
create table `company_profiles` (`id` bigint unsigned not null auto_increment primary key, `company_name` varchar(255) not null, `tagline` varchar(255) null, `description` text not null, `vision` text not null, `mission` text not null, `address` varchar(255) not null, `phone` varchar(30) not null, `email` varchar(255) not null, `founded_year` smallint unsigned null, `logo` varchar(255) null, `is_active` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
create table `galleries` (`id` bigint unsigned not null auto_increment primary key, `title` varchar(255) not null, `category` varchar(50) not null, `description` text null, `image` varchar(255) not null, `taken_at` date null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
create table `migrations` (`id` int unsigned not null auto_increment primary key, `migration` varchar(255) not null, `batch` int not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';

-- Data tabel `migrations`
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_10_000000_create_services_table', 1),
(5, '2026_12_01_000001_create_articles_table', 1),
(6, '2026_12_01_000002_create_company_profiles_table', 1),
(7, '2026_12_01_000003_create_galleries_table', 1);

-- Data tabel `users`
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@pundigroup.co.id', NULL, '$2y$12$lR35Egq2aQo4zjjVF5ekGOd/D.wml8rhVbZcTwBFP.K19QG2Yxn1a', NULL, '2026-12-03 05:57:06', '2026-12-03 05:57:06');

-- Data tabel `company_profiles`
INSERT INTO `company_profiles` (`id`, `company_name`, `tagline`, `description`, `vision`, `mission`, `address`, `phone`, `email`, `founded_year`, `logo`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PT Pundi Puri Sejahtera', 'Solusi Terintegrasi untuk Indonesia yang Berkelanjutan', 'PT Pundi Puri Sejahtera adalah perusahaan induk PUNDI Group yang berbasis di Tangerang. Kami mengelola enam sektor bisnis yang saling terhubung untuk menghadirkan solusi terintegrasi, mulai dari teknologi digital hingga energi terbarukan.', 'Menjadi grup usaha terintegrasi yang mendorong transformasi digital dan energi berkelanjutan di Indonesia.', 'Menghadirkan teknologi tepat guna bagi industri dan UMKM.\nMendukung transisi menuju energi bersih.\nMengembangkan talenta lokal yang kompeten.\nMemberikan layanan yang aman, andal, dan berkelanjutan.', 'Puri Beta, Ciledug, Kota Tangerang, Banten', '(021) 0000-0000', 'info@pundi.group', NULL, NULL, 1, '2026-12-03 05:57:06', '2026-12-03 05:57:06');

-- Data tabel `services`
INSERT INTO `services` (`id`, `name`, `slug`, `sector`, `short_description`, `description`, `location`, `image`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'PUNDI.IO Digital Twin Monitoring', 'pundiio-digital-twin-monitoring', 'PUNDI Technology', 'Pemantauan aset secara real-time melalui model digital twin.', 'PUNDI.IO menghadirkan replika digital dari aset fisik seperti gedung, mesin, dan jaringan utilitas. Data sensor dikirim secara real-time sehingga kondisi aset dapat dipantau, dianalisis, dan diprediksi dari satu dashboard.', 'Seluruh Indonesia', 'images/services/pundi-io.jpg', 1, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(2, 'Solusi Internet of Things (IoT)', 'solusi-internet-of-things-iot', 'PUNDI Technology', 'Integrasi sensor dan perangkat pintar untuk industri dan gedung.', 'Perancangan dan pemasangan sistem IoT end-to-end: pemilihan sensor, gateway, konektivitas, hingga platform cloud untuk otomasi dan efisiensi operasional.', 'Jabodetabek', 'images/services/iot.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(3, 'RFID Traceability & Anti-Counterfeiting', 'rfid-traceability-anti-counterfeiting', 'PUNDI Technology', 'Pelacakan produk dan perlindungan dari pemalsuan berbasis RFID.', 'Bekerja sama dengan PERURI, layanan ini menyediakan tag RFID aman untuk melacak perjalanan produk dari produsen ke konsumen sekaligus memverifikasi keaslian barang.', 'Seluruh Indonesia', 'images/services/rfid.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(4, 'SPBU Pertamina Puri Beta', 'spbu-pertamina-puri-beta', 'PUNDI Energy', 'Stasiun pengisian bahan bakar di Puri Beta, Ciledug.', 'SPBU Pertamina yang dikelola PUNDI Energy melayani kebutuhan bahan bakar kendaraan pribadi dan niaga dengan standar layanan Pertamina Way.', 'Puri Beta, Ciledug, Tangerang', 'images/services/spbu.jpg', 1, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(5, 'Instalasi Panel Surya', 'instalasi-panel-surya', 'PUNDI Energy', 'Pembangkit listrik tenaga surya untuk rumah, kantor, dan pabrik.', 'Survei lokasi, desain sistem, pemasangan, dan perawatan PLTS atap (on-grid maupun off-grid) untuk menekan biaya listrik dan emisi karbon.', 'Jawa & Bali', 'images/services/solar.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(6, 'EV Charging Station', 'ev-charging-station', 'PUNDI Energy', 'Penyediaan dan pengelolaan stasiun pengisian kendaraan listrik.', 'Pemasangan charger AC dan DC fast charging di area komersial, perkantoran, dan perumahan, lengkap dengan sistem pembayaran dan pemantauan jarak jauh.', 'Jabodetabek', 'images/services/ev-charging.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(7, 'Penyediaan Tenaga Kerja (Outsourcing)', 'penyediaan-tenaga-kerja-outsourcing', 'PUNDI Talenta', 'Tenaga kerja terlatih untuk operasional, teknis, dan administrasi.', 'PUNDI Talenta menyediakan SDM yang telah diseleksi dan dilatih, termasuk pengelolaan penggajian, BPJS, dan evaluasi kinerja secara berkala.', 'Seluruh Indonesia', 'images/services/talenta-outsourcing.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(8, 'Rekrutmen & Pelatihan Talenta', 'rekrutmen-pelatihan-talenta', 'PUNDI Talenta', 'Pencarian kandidat dan program pengembangan kompetensi karyawan.', 'Layanan headhunting, asesmen, serta pelatihan teknis dan soft skill yang disesuaikan dengan kebutuhan perusahaan klien.', 'Jabodetabek', 'images/services/talenta-training.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(9, 'Konstruksi Green Building', 'konstruksi-green-building', 'PUNDI Contractor', 'Pembangunan gedung ramah lingkungan dan hemat energi.', 'Konstruksi bangunan dengan prinsip green building: efisiensi energi dan air, material ramah lingkungan, serta kenyamanan penghuni.', 'Jabodetabek', 'images/services/green-building.jpg', 1, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(10, 'Mechanical Engineering & Renovasi', 'mechanical-engineering-renovasi', 'PUNDI Contractor', 'Pekerjaan MEP serta renovasi properti komersial dan hunian.', 'Instalasi mekanikal, elektrikal, dan plumbing (MEP), sistem HVAC, hingga renovasi interior dan eksterior bangunan.', 'Jabodetabek & Banten', 'images/services/renovation.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(11, 'Freight Forwarding & Fulfillment', 'freight-forwarding-fulfillment', 'PUNDI Logistic', 'Pengiriman barang domestik/internasional dan pusat fulfillment.', 'Pengurusan pengiriman via darat, laut, dan udara, termasuk kepabeanan, serta layanan pergudangan, packing, dan pengiriman pesanan e-commerce.', 'Tangerang', 'images/services/logistic.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(12, 'Marketplace & SME Blockchain', 'marketplace-sme-blockchain', 'PUNDI Trading', 'Platform perdagangan digital dan inisiatif blockchain untuk UMKM.', 'Pengembangan marketplace, aplikasi mobile, dan SMEBLOCKCHAIN.AI untuk membantu UMKM bertransaksi secara digital dengan pencatatan yang transparan.', 'Online', 'images/services/trading.jpg', 0, '2026-12-03 05:57:06', '2026-12-03 05:57:06');

-- Data tabel `articles`
INSERT INTO `articles` (`id`, `title`, `slug`, `category`, `excerpt`, `content`, `image`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'PUNDI Group Kembangkan Layanan EV Charging di Jabodetabek', 'pundi-group-kembangkan-layanan-ev-charging-di-jabodetabek', 'Berita', 'PUNDI Energy menyiapkan titik pengisian kendaraan listrik di area perkantoran dan perumahan.', 'PUNDI Energy terus mengembangkan layanan stasiun pengisian kendaraan listrik (EV charging) untuk area komersial, perkantoran, dan perumahan di Jabodetabek.\n\nSetiap titik pengisian dilengkapi sistem pemantauan jarak jauh sehingga status charger dapat dipantau secara real-time oleh tim operasional.', 'images/services/ev-charging.jpg', 1, '2026-11-30 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(2, 'Mengenal PUNDI.IO: Digital Twin untuk Pemantauan Aset', 'mengenal-pundiio-digital-twin-untuk-pemantauan-aset', 'Teknologi', 'Bagaimana model digital twin membantu perusahaan memantau kondisi gedung dan mesin.', 'Digital twin adalah replika digital dari aset fisik. Melalui PUNDI.IO, data sensor dari gedung, mesin, maupun jaringan utilitas dikirim secara berkala ke satu dashboard.\n\nDengan data tersebut, tim pemeliharaan dapat mendeteksi masalah lebih awal dan merencanakan perawatan dengan lebih efisien.', 'images/services/pundi-io.jpg', 1, '2026-11-23 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(3, 'Program Pelatihan Talenta Teknis Angkatan Baru', 'program-pelatihan-talenta-teknis-angkatan-baru', 'Kegiatan', 'PUNDI Talenta membuka program pelatihan keterampilan teknis dan soft skill.', 'PUNDI Talenta kembali menyelenggarakan program pelatihan untuk calon tenaga kerja di bidang teknis dan administrasi.\n\nMateri meliputi keselamatan kerja, keterampilan teknis dasar, komunikasi, dan kerja sama tim.', 'images/services/talenta-training.jpg', 1, '2026-11-16 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(4, 'Panel Surya Atap: Langkah Awal Hemat Energi', 'panel-surya-atap-langkah-awal-hemat-energi', 'Teknologi', 'Tips memilih sistem PLTS atap on-grid atau off-grid untuk rumah dan kantor.', 'Pembangkit listrik tenaga surya (PLTS) atap dapat membantu menekan biaya listrik sekaligus mengurangi emisi karbon.\n\nSebelum pemasangan, tim PUNDI Energy melakukan survei lokasi untuk menentukan kapasitas panel dan jenis sistem yang paling sesuai.', 'images/services/solar.jpg', 1, '2026-11-08 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(5, 'Draf: Rencana Perluasan Layanan Logistik', 'draf-rencana-perluasan-layanan-logistik', 'Pengumuman', 'Contoh berita berstatus draft yang belum tampil di website.', 'Berita ini masih berstatus draft sehingga hanya terlihat di halaman admin.', 'images/services/logistic.jpg', 0, NULL, '2026-12-03 05:57:06', '2026-12-03 05:57:06');

-- Data tabel `galleries`
INSERT INTO `galleries` (`id`, `title`, `category`, `description`, `image`, `taken_at`, `created_at`, `updated_at`) VALUES
(1, 'SPBU Pertamina Puri Beta', 'Fasilitas', 'Fasilitas SPBU yang dikelola PUNDI Energy di Ciledug.', 'images/services/spbu.jpg', '2026-11-26 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(2, 'Proyek Green Building', 'Proyek', 'Konstruksi gedung ramah lingkungan oleh PUNDI Contractor.', 'images/services/green-building.jpg', '2026-11-19 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(3, 'Pemasangan Panel Surya', 'Proyek', 'Instalasi PLTS atap untuk gedung perkantoran.', 'images/services/solar.jpg', '2026-11-12 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(4, 'Gudang Fulfillment', 'Fasilitas', 'Pusat pergudangan dan fulfillment PUNDI Logistic.', 'images/services/logistic.jpg', '2026-11-05 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(5, 'Pelatihan Talenta', 'Kegiatan', 'Sesi pelatihan peserta program PUNDI Talenta.', 'images/services/talenta-training.jpg', '2026-10-29 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06'),
(6, 'Instalasi Sensor IoT', 'Proyek', 'Pemasangan sensor dan gateway IoT di area industri.', 'images/services/iot.jpg', '2026-10-22 05:57:06', '2026-12-03 05:57:06', '2026-12-03 05:57:06');

SET FOREIGN_KEY_CHECKS = 1;
