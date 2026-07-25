# ************************************************************
# Sequel Ace SQL dump
# Version 20096
#
# https://sequel-ace.com/
# https://github.com/Sequel-Ace/Sequel-Ace
#
# Host: 127.0.0.1 (MySQL 8.0.42)
# Database: web_sekolah
# Generation Time: 2026-07-23 04:33:38 +0000
# ************************************************************


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
SET NAMES utf8mb4;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE='NO_AUTO_VALUE_ON_ZERO', SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


# Dump of table cache
# ------------------------------------------------------------

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table cache_locks
# ------------------------------------------------------------

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table carousels
# ------------------------------------------------------------

CREATE TABLE `carousels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `carousels` WRITE;
/*!40000 ALTER TABLE `carousels` DISABLE KEYS */;

INSERT INTO `carousels` (`id`, `title`, `description`, `image_url`, `order`, `is_active`, `created_at`, `updated_at`)
VALUES
	(2,'Pendaftaran Siswa Baru (PPDB) 2024/2025','Bergabunglah bersama kami dan temukan potensi terbaik putra-putri Anda.','https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=2070&auto=format&fit=crop',2,1,'2026-07-23 03:30:49','2026-07-23 03:30:49');

/*!40000 ALTER TABLE `carousels` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table failed_jobs
# ------------------------------------------------------------

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table featured_programs
# ------------------------------------------------------------

CREATE TABLE `featured_programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `featured_programs` WRITE;
/*!40000 ALTER TABLE `featured_programs` DISABLE KEYS */;

INSERT INTO `featured_programs` (`id`, `title`, `description`, `icon`, `created_at`, `updated_at`)
VALUES
	(1,'Kurikulum Internasional','Mengadopsi standar global (Cambridge/IB) untuk mempersiapkan siswa bersaing di kancah internasional dengan kemampuan bahasa asing yang mumpuni.','language','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(2,'Ekstrakurikuler Beragam','Lebih dari 20 pilihan ekstrakurikuler mulai dari robotik, seni, olahraga, hingga jurnalistik untuk mengembangkan bakat dan minat siswa.','trophy','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(3,'Fasilitas Lengkap','Laboratorium sains modern, perpustakaan digital, smart classroom, dan fasilitas olahraga berstandar nasional untuk menunjang pembelajaran.','menu_book','2026-07-23 03:30:49','2026-07-23 03:30:49');

/*!40000 ALTER TABLE `featured_programs` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table job_batches
# ------------------------------------------------------------

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table jobs
# ------------------------------------------------------------

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table landing_settings
# ------------------------------------------------------------

CREATE TABLE `landing_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accreditation_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci,
  `hero_image_url` text COLLATE utf8mb4_unicode_ci,
  `welcome_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `welcome_message` text COLLATE utf8mb4_unicode_ci,
  `headmaster_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `headmaster_image_url` text COLLATE utf8mb4_unicode_ci,
  `cta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_description` text COLLATE utf8mb4_unicode_ci,
  `cta_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_description` text COLLATE utf8mb4_unicode_ci,
  `login_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_description` text COLLATE utf8mb4_unicode_ci,
  `login_hero_image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_hero_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_hero_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stats_1_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_1_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_2_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_2_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_3_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_3_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_4_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_4_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `landing_settings` WRITE;
/*!40000 ALTER TABLE `landing_settings` DISABLE KEYS */;

INSERT INTO `landing_settings` (`id`, `school_name`, `page_title`, `accreditation_text`, `school_logo`, `hero_title`, `hero_description`, `hero_image_url`, `welcome_title`, `welcome_message`, `headmaster_name`, `headmaster_image_url`, `cta_title`, `cta_description`, `cta_url`, `cta_text`, `footer_description`, `login_title`, `login_description`, `login_hero_image_url`, `login_hero_title`, `login_hero_description`, `created_at`, `updated_at`, `stats_1_value`, `stats_1_label`, `stats_2_value`, `stats_2_label`, `stats_3_value`, `stats_3_label`, `stats_4_value`, `stats_4_label`)
VALUES
	(1,'Sekolah Cendekia','Sekolah Unggul','Terakreditasi A Unggul',NULL,'Sekolah Unggul, Berprestasi, dan Berkarakter','Mewujudkan generasi masa depan yang cerdas dan berakhlak mulia melalui pendidikan holistik yang berpusat pada siswa, didukung teknologi modern dan tenaga pengajar profesional.','uploads/landing/1784777914_hero.jpg','Membangun Karakter, Mengukir Prestasi','\"Selamat datang di website resmi Sekolah Cendekia. Kami berkomitmen untuk menyediakan lingkungan belajar yang aman, inklusif, dan menantang. Visi kami adalah melahirkan pemimpin masa depan yang tidak hanya cerdas secara akademis, tetapi juga memiliki integritas moral yang tinggi dan kepedulian sosial.\"','Dr. Budi Santoso, M.Pd','uploads/landing/1784779165_headmaster.jpeg','Siap Menjadi Bagian dari Keluarga Besar Kami?','Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2024/2025 telah dibuka. Segera daftarkan putra-putri Anda.','#','Daftar Sekarang',NULL,'Selamat Datang Kembali','Silakan masuk ke portal akademik.',NULL,'Pendidikan Berkualitas untuk Masa Depan Cerah','Sistem Informasi Sekolah terpadu memudahkan siswa, guru, dan orang tua dalam mengakses informasi akademik secara real-time.','2026-07-23 03:30:49','2026-07-23 03:59:25','1200+','Siswa Aktif','85+','Guru Berdedikasi','40+','Ekstrakurikuler',NULL,NULL);

/*!40000 ALTER TABLE `landing_settings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table media_galleries
# ------------------------------------------------------------

CREATE TABLE `media_galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('image','video') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` enum('kegiatan','prestasi','fasilitas','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kegiatan',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `media_galleries` WRITE;
/*!40000 ALTER TABLE `media_galleries` DISABLE KEYS */;

INSERT INTO `media_galleries` (`id`, `type`, `video_url`, `title`, `description`, `category`, `image_url`, `event_date`, `created_at`, `updated_at`)
VALUES
	(1,'image',NULL,'Upacara Bendera Senin Pagi','Kegiatan rutin upacara bendera yang dilaksanakan setiap hari Senin untuk menanamkan jiwa nasionalisme.','kegiatan','https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=2070&auto=format&fit=crop','2026-07-16','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(2,'image',NULL,'Perpustakaan Digital Modern','Perpustakaan sekolah yang dilengkapi dengan komputer dan akses buku digital untuk menunjang literasi siswa.','fasilitas','https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=2070&auto=format&fit=crop','2026-06-23','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(3,'image',NULL,'Juara 1 Lomba Futsal Antar Sekolah','Tim futsal sekolah berhasil meraih juara pertama dalam turnamen tingkat kota.','prestasi','https://images.unsplash.com/photo-1575361204480-aadea25e6e68?q=80&w=2071&auto=format&fit=crop','2026-07-09','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(4,'image',NULL,'Taman Sekolah yang Asri','Lingkungan sekolah yang hijau dan nyaman untuk belajar.','lainnya','https://images.unsplash.com/photo-1588072432836-e10032774350?q=80&w=2072&auto=format&fit=crop','2026-04-23','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(5,'image',NULL,'Pentas Seni Tahunan','Ajang kreativitas siswa dalam menampilkan bakat seni tari, musik, dan drama.','kegiatan','https://images.unsplash.com/photo-1514533450685-4493e01d1fdc?q=80&w=1974&auto=format&fit=crop','2026-05-23','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(6,'video','https://www.youtube.com/watch?v=rZ99go_uKIU&list=RDrZ99go_uKIU&start_radio=1','Test',NULL,'kegiatan','https://img.youtube.com/vi/rZ99go_uKIU/hqdefault.jpg','2026-07-23','2026-07-23 04:29:27','2026-07-23 04:29:27');

/*!40000 ALTER TABLE `media_galleries` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table migrations
# ------------------------------------------------------------

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;

INSERT INTO `migrations` (`id`, `migration`, `batch`)
VALUES
	(1,'0001_01_01_000000_create_users_table',1),
	(2,'0001_01_01_000001_create_cache_table',1),
	(3,'0001_01_01_000002_create_jobs_table',1),
	(4,'2026_01_07_011830_create_news_table',1),
	(5,'2026_01_08_221934_create_school_profiles_table',1),
	(6,'2026_01_08_221936_create_school_leaders_table',1),
	(7,'2026_01_08_231932_create_media_galleries_table',1),
	(8,'2026_01_09_014844_create_school_contacts_table',1),
	(9,'2026_01_09_015542_create_landing_settings_table',1),
	(10,'2026_01_09_022036_create_featured_programs_table',1),
	(11,'2026_01_09_024058_add_footer_settings_to_landing_settings_table',1),
	(12,'2026_01_09_084850_add_photo_to_users_table',1),
	(13,'2026_01_09_090512_add_login_settings_to_landing_settings_table',1),
	(14,'2026_01_09_100918_add_generic_text_settings_to_landing_settings_table',1),
	(15,'2026_01_09_101424_add_school_logo_to_landing_settings_table',1),
	(16,'2026_01_09_104715_add_stats_to_landing_settings_table',1),
	(17,'2026_01_20_223140_create_carousels_table',1),
	(18,'2026_07_23_041139_create_portals_table',2),
	(19,'2026_07_23_042443_add_video_fields_to_media_galleries_table',3);

/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table news
# ------------------------------------------------------------

CREATE TABLE `news` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `author_id` bigint unsigned NOT NULL,
  `tags` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_slug_unique` (`slug`),
  KEY `news_author_id_foreign` (`author_id`),
  CONSTRAINT `news_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;

INSERT INTO `news` (`id`, `title`, `slug`, `content`, `thumbnail`, `category`, `status`, `published_at`, `author_id`, `tags`, `created_at`, `updated_at`)
VALUES
	(1,'Siswa Sekolah Cendekia Raih Medali Emas Olimpiade Sains Nasional','siswa-sekolah-cendekia-raih-medali-emas-osn','<p>Prestasi membanggakan kembali ditorehkan oleh siswa Sekolah Cendekia. Ananda Rizky Pratama berhasil meraih medali emas dalam ajang Olimpiade Sains Nasional (OSN) tingkat SMA yang diselenggarakan di Jakarta pekan lalu.</p><p>Keberhasilan ini tidak lepas dari kerja keras Ananda dan bimbingan intensif dari para guru. Kepala Sekolah Cendekia menyampaikan apresiasi setinggi-tingginya atas pencapaian ini.</p>','https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop','prestasi','published','2026-07-23 03:30:49',1,'[\"prestasi\", \"osn\", \"sains\"]','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(2,'Kunjungan Edukasi ke Museum Nasional','kunjungan-edukasi-ke-museum-nasional','<p>Dalam rangka memperkaya wawasan sejarah dan budaya, siswa kelas X mengadakan kunjungan edukasi ke Museum Nasional. Kegiatan ini bertujuan untuk memberikan pengalaman belajar langsung di luar kelas.</p><p>Para siswa tampak antusias mengamati berbagai koleksi bersejarah dan mendengarkan penjelasan dari pemandu museum.</p>','https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop','kegiatan','published','2026-07-21 03:30:49',1,'[\"kegiatan\", \"outing class\", \"sejarah\"]','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(3,'Jadwal Libur Semester Ganjil','jadwal-libur-semester-ganjil','<p>Diberitahukan kepada seluruh siswa dan orang tua wali murid bahwa libur semester ganjil akan dimulai pada tanggal 20 Desember 2023 hingga 2 Januari 2024. Kegiatan belajar mengajar akan kembali efektif pada tanggal 3 Januari 2024.</p>',NULL,'pengumuman','published','2026-07-18 03:30:49',1,'[\"pengumuman\", \"libur\", \"akademik\"]','2026-07-23 03:30:49','2026-07-23 03:30:49'),
	(4,'Penerimaan Peserta Didik Baru (PPDB) Telah Dibuka','ppdb-telah-dibuka','<p>Sekolah Cendekia membuka pendaftaran peserta didik baru untuk tahun ajaran mendatang. Segera daftarkan putra-putri Anda dan dapatkan penawaran menarik untuk pendaftar gelombang pertama.</p>',NULL,'pengumuman','published','2026-07-16 03:30:49',1,'[\"pengumuman\", \"ppdb\", \"pendaftaran\"]','2026-07-23 03:30:49','2026-07-23 03:30:49');

/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table password_reset_tokens
# ------------------------------------------------------------

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table portals
# ------------------------------------------------------------

CREATE TABLE `portals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `portals` WRITE;
/*!40000 ALTER TABLE `portals` DISABLE KEYS */;

INSERT INTO `portals` (`id`, `title`, `description`, `image`, `url`, `is_active`, `sort_order`, `created_at`, `updated_at`)
VALUES
	(1,'Cek PIP','Merupakan bantuan berupa uang tunai, perluasan akses, dan kesempatan belajar dari pemerintah yang diberikan kepada peserta didik yang berasal dari keluarga miskin atau rentan miskin untuk membiayai pendidikan','uploads/portals/1784780460_portal.png','https://pip.kemendikdasmen.go.id/home_v1',1,0,'2026-07-23 04:21:00','2026-07-23 04:21:00');

/*!40000 ALTER TABLE `portals` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table school_contacts
# ------------------------------------------------------------

CREATE TABLE `school_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maps_embed_url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `school_contacts` WRITE;
/*!40000 ALTER TABLE `school_contacts` DISABLE KEYS */;

INSERT INTO `school_contacts` (`id`, `address`, `phone`, `email`, `instagram_url`, `youtube_url`, `facebook_url`, `maps_embed_url`, `created_at`, `updated_at`)
VALUES
	(1,'Jl. Pendidikan No. 123, Jakarta Selatan, 12345','(021) 123-4567 / 0812-3456-7890','info@sekolahcendekia.sch.id','https://instagram.com/sekolahcendekia','https://youtube.com/sekolahcendekia','https://facebook.com/sekolahcendekia','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126915.22153835667!2d106.77258410065096!3d-6.244342419022379!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3c2f94b159d%3A0x6a0d0d885a034292!2sSouth%20Jakarta%2C%20South%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid','2026-07-23 03:30:49','2026-07-23 03:30:49');

/*!40000 ALTER TABLE `school_contacts` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table school_leaders
# ------------------------------------------------------------

CREATE TABLE `school_leaders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table school_profiles
# ------------------------------------------------------------

CREATE TABLE `school_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Profil Sekolah',
  `history` text COLLATE utf8mb4_unicode_ci,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `school_profiles` WRITE;
/*!40000 ALTER TABLE `school_profiles` DISABLE KEYS */;

INSERT INTO `school_profiles` (`id`, `title`, `history`, `vision`, `mission`, `image_url`, `created_at`, `updated_at`)
VALUES
	(1,'Sejarah dan Profil Sekolah Cendekia','Sekolah Cendekia didirikan pada tahun 1990 atas prakarsa para tokoh pendidikan yang peduli terhadap peningkatan kualitas sumber daya manusia di lingkungan sekitar. Berawal dari sebuah bangunan sederhana dengan tiga ruang kelas, sekolah ini terus berkembang seiring dengan kepercayaan masyarakat yang semakin meningkat. Pada tahun 2005, Sekolah Cendekia resmi mendapatkan status akreditasi A dan menjadi salah satu sekolah rujukan di tingkat provinsi. Dengan komitmen yang kuat untuk mencetak generasi yang cerdas dan berkarakter, sekolah ini terus melakukan inovasi dalam metode pembelajaran dan pengembangan fasilitas.','Menjadi lembaga pendidikan terdepan yang menghasilkan lulusan berakhlak mulia, cerdas, kreatif, dan berwawasan global.','Menanamkan nilai-nilai keimanan dan ketakwaan kepada Tuhan Yang Maha Esa.\nMelaksanakan pembelajaran yang aktif, inovatif, kreatif, efektif, dan menyenangkan.\nMengembangkan potensi peserta didik secara optimal, baik akademik maupun non-akademik.\nMembangun kerjasama yang harmonis antar warga sekolah, orang tua, dan masyarakat.','https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop','2026-07-23 03:30:49','2026-07-23 03:30:49');

/*!40000 ALTER TABLE `school_profiles` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table sessions
# ------------------------------------------------------------

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`)
VALUES
	('0i5ZXEBpvCLNEsHIJcWg4RJND55u4NdT02GT3ZrS',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoibjRBNENLcEY3STU4djhrNjlzWVJEd25aNVlMd0JDSnU1dGl2aEtiRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778535),
	('1yXSqcCJ1rC2mMHJY0Ey9LoojnRm3AoZOwaBwUkr',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoidXd6TWpmam83VndGSk54U2NhSFVUZnRLYW51bVhOd3lEM2pBcVJCRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784780987),
	('6RAomWxG6uXofCRwDUew1Do5ghkpHq6X6YTmmund',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYkVuczVzeFJhenZ4OU44cTN6THl2MG1tbk56a3p0ZmZVMEdMRFAyNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2dhbGVyaSI7czo1OiJyb3V0ZSI7czoxNToibGFuZGluZy5nYWxsZXJ5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784781105),
	('7BHlqlREPOdj6KeQkdiLNMvdkdvHZnf77K8Wvl7V',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMDNGQnJwc3hRMUI3bVF1dDZDM2ZFcG9VVk9QMWlvMHFXNEtteWtPOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2dhbGVyaSI7czo1OiJyb3V0ZSI7czoxNToibGFuZGluZy5nYWxsZXJ5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784780989),
	('7BLACpwKezQc6eagfnpVSbhykhZgUek9jmW0EnfD',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUmtoeVNtbVJJVUdiTVhnNlVRWElQYmhuZU5pQlVsTU1yQUdaRnVJQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779097),
	('7cPCQHqlV0Mepj7ShFhrHF6LlYEUjlekWbu0knCL',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiY2JwMGVianFOcGEyWjBYUlJVTU15RlpXN2h3Szc2dWs3U084a2ZIUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778502),
	('9ODGvoUFgWPcecH5326kkr4HcAT7ZfrRuPverwU2',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YToyOntzOjY6Il90b2tlbiI7czo0MDoiclpkQ0ROM2RaVXI3RUFHd2FRdUpTYjd2SDNITHJyUkcxNkZxZ2QyaiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779100),
	('a40hxVpooGhmFvelTzwIJUUPHzUrofNIS8tZyeVO',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUnFFeWx0Z2UwWGF0TUdvZk92a09qTGJycGtqNmVheXplVnJ2SDZ3dyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779054),
	('C90sMCyyp6dSADC5aGKjbV2Qi2aUp5ZAwuRcEpkD',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2lUU2ZOUlhSMFZNcXphbUszdG5SRkM4WGdqUGVTbkt2YUUySHEzMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778990),
	('eKCG3f8CQpcE4SF7qKrzkhHeQ23m17FyIKzFNZzh',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMjRjc2FTek5JZWNwanc2T1g2b1Jtam5NMjFaNVpTUUNIMUtNTDZ5dCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779095),
	('EUFUEcXW1lFMTZDpXSb3JVomkK32z6znEMLQlZLq',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiRGR6alFxaWhxUUpOUk5PYUx5N25veUE0SXRzM1lxTm9TRW84cmZNVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779076),
	('Fc5BnWAb6zlmb2R1sr8BxNDWkbHWPHzEKswqO3IS',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoidmNIekpSVUZNdnRodUppMUFmcXdvclZCUk9tcGRqWDZzV3VQV2VJSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2dhbGVyaSI7czo1OiJyb3V0ZSI7czoxNToibGFuZGluZy5nYWxsZXJ5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784780981),
	('fl2FKCi3U708zMenU7vr5HVDl7fs1JfX2gPbSQKR',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMXVlaElUa3RkdkhXZFp2ODcwdkhoOG9xTU5aYk1ucnV4ODJJUEhsZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779093),
	('GsoFveNvC7UWwcJLoyfDfjp94Xt0j7aUVb46Ah51',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiODBvQlZWdWd3eXR4ZVBEQXgyWVJtT0hmOEpEb01OcE1aeGxhSWRPNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778685),
	('iEr22FZVdKcBb1qSF3fABiQx3cuMP2KEI6GYGVIH',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiRGpsNVVsaFVFcnNuNE5rYzF0dUJBQXdNellTOXZUd2hUNHdid203YSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779064),
	('ITTuzjpXf5kMETl9C4cHd0V5I9XkTHdkF7109mhE',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiajVmSFpUSXdWMjdTU092UFlVUEdwQWM1R2NNNDV1NGxWWXlLd1BxdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778939),
	('jVPvV7QApCexX7HMVj74DbHde4AZDzTpT3fhsiqG',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YToyOntzOjY6Il90b2tlbiI7czo0MDoiYVQzQllQWnc0cGNtN0pDZm8wc2t4T1QyblZnOHpQNEdiakMzWktGMSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779062),
	('KD2zAoOr6EjRwUz0pUaZFFD3ebYaJKN1UchkxH2B',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXFXVktKaktUZ1dLMzQydWhQZlhnRDd3bmtsUjJzWEp6bGFLOHBaYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778989),
	('KOlOKHxb1e4p4O0vRe5IaTqcAWgXufpY2h8FqNHm',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoibXpNTUZ1OTE2UVBsbG5vaVhheUdtVmtpcFRqRlFLNTZpZ1p2ZnpYQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779076),
	('nhp3tEj3iaEZkTABJ0HhjOPq6Jk4xdAPikDRWoa1',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZlRBSXQ2UGhwcE1HZHVwenNYWXN6TjVOR0g5YTltMnVjRmJSZFpJSCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NjoiaHR0cDovL3dlYl9zZWtvbGFoLnRlc3QvYWRtaW4vbGFuZGluZy1zZXR0aW5ncyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ2OiJodHRwOi8vd2ViX3Nla29sYWgudGVzdC9hZG1pbi9sYW5kaW5nLXNldHRpbmdzIjtzOjU6InJvdXRlIjtzOjI3OiJhZG1pbi5sYW5kaW5nLXNldHRpbmdzLmVkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1784779054),
	('NmpvxnIwzsAB17X1DIERZ2t6OtZyNZKnweCOTDWr',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNWsyZklrWWZlM1VVRFJDeW8yMEF2RU02dUliSWc4RWRpYmtoeHZBNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778681),
	('QUis0iwAjtebxdHOkqrN5kpnFOnYeBRxPiAG7BZg',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWlAzN0tXSVhLYUFGSG1FTWphYjEzUjVwb1p3Zk4zOEVzQjU1S29NTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779078),
	('ShFcdpgc5oGWW6SQtKys3tDC8aukrlIN2arp7SHU',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYm41aTgwQVpUNkxUaEN6SG5BUDlEczRJblRzWE9rdGRHNGs2eUo0cSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778977),
	('SYnbJ7Bb6phAwc1snn2k4SRWkQIEyOLHNRVIZWj3',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTzQ0aExXeGFRdTVwS3JYUndadXdzdzFOYVNnRXNQc1RWdGxHUHFHUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778705),
	('TtpmnEUfVqPfPMvUVAKG3RQr3zF1qXNoEgfZPdz4',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTjkzYXdRS01ObmVkZ1ZqemdLYnZxSzRsd2g4bEtGTXFERGhFNHVxYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779074),
	('VeYWiHt27IUz6ka1FjaTE00vvXMIOsIZ3hnnDMk2',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1dXcnNqTnM5dHJEeGxXUm9ZNWRRZElYRkdpaFRpbkZWMDA0Z2ozRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778895),
	('VGXVHuRG1lm0yuztX19JLEMwlwkxwKtxSeOxOMJI',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YToyOntzOjY6Il90b2tlbiI7czo0MDoiVENUZE1OeXZRNXRaQURvcHZ0V3BDanFCR1JFbmxIOHl5TWtMclhaRyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779070),
	('vKJK06viHJ45xdEk7OPhCma27a0Kn2W5qJGJvG8p',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNE5za2NhWE9pc2RDdDByOWdxSnVhWm5WbmxteTdlYWI2WFpTZ2JvUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778988),
	('WkoFTfh0RrGt62HN4taKMiBRpFsv1pzBinMDOeLv',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YToyOntzOjY6Il90b2tlbiI7czo0MDoieW9qMkE0ZzJoZVhkTjhwUWZBMFJ4T1pmU1lQN1NvbGhXMkxvUFpFSiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779087),
	('WlGtZr75YOwMXQPDQlEG8ifGn7K8CSxehq1krZWl',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiM29Lb001Nzlxd0RQWUVhcVJNUGNTcmpOSkpCRFI4QnVkbHY0WExvZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779027),
	('WlLSgMV1iRbYvPzhgY5hkN71wZlTzarbJbK0xCd3',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSHJwOWZRM2QwZlo0a2duOVNQcHpBU1ptajNrV0hlZDJLUjJ3Q2ZkYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779077),
	('WQGsBHF0ImeMCAuUYPCDhBF3gSQvfcb1nUHqTq4r',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiazhyU2tqZURLZXZKR0NoV1JQekM0RUpET0xCVFJDU202YmZybkdCOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784778913),
	('YA23e2k9zxcacB0FDaPjwDJEOY8rpy4DaGBCt5P5',1,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNGhXY1diUDlmRWFlMElIbFVPRlc1OGtGUmNibGw5QURBdEN1S281aSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vd2ViX3Nla29sYWgudGVzdC9nYWxlcmkiO3M6NToicm91dGUiO3M6MTU6ImxhbmRpbmcuZ2FsbGVyeSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==',1784780977),
	('YIOMiYZ7QND7KKT4nD2Kc8F6OBkESSc1JQiZQkTS',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaVZRZ3ZnZ2tMUXJyd1ZkZ2ZxSTdhSnBXcFQ1MXhtV21WcnZXMllDbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0L2dhbGVyaSI7czo1OiJyb3V0ZSI7czoxNToibGFuZGluZy5nYWxsZXJ5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784780984),
	('yIzyIBEi5fS6J9VvWSSpsvoFDpK5wSEVqi912Bfd',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiV2MxaU5kc0R6dFV2VjJQZG5PM3k1Z2xPSmZCa1NSc0M4TndhTk5nNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly93ZWJfc2Vrb2xhaC50ZXN0IjtzOjU6InJvdXRlIjtzOjEzOiJsYW5kaW5nLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1784779077);

/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table users
# ------------------------------------------------------------

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `photo`, `remember_token`, `created_at`, `updated_at`)
VALUES
	(1,'Test User','admin@admin.com',NULL,'$2y$12$xrGvqQ1MQZA/qlUsdOkhm.1ycxFnpY60L6kOWUCIi7c7zoyevo4.a',NULL,NULL,'2026-07-23 03:30:49','2026-07-23 03:30:49');

/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;



/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
