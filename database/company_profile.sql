-- MySQL dump 10.13  Distrib 8.4.13, for Linux (aarch64)
--
-- Host: localhost    Database: laravel
-- ------------------------------------------------------
-- Server version	8.4.13

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `published_at` date DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'GIOI Ocean Gourmet Bali Hadirkan Pengalaman Bersantap Tepi Pantai Kuta','gioi-ocean-gourmet-bali-tepi-pantai-kuta','Berita','Destinasi kuliner terbaru GIOI Group di Discovery Mall Bali memadukan sajian Southeast Asian fusion dengan panorama matahari terbenam Kuta.','GIOI Group resmi memperluas jangkauan kulinernya ke Pulau Dewata melalui pembukaan GIOI Ocean Gourmet di kawasan Beach Front Discovery Mall, Kuta, Bali.\n\nDengan kapasitas hingga 224 tamu, outlet ini dirancang untuk menghadirkan suasana tropis yang elegan sekaligus hangat. Para tamu dapat menikmati hidangan laut segar dan menu signature GIOI sambil menyaksikan pertunjukan tari budaya Bali serta atraksi fire dance di akhir pekan.\n\nKehadiran GIOI Ocean Gourmet menjadi tonggak penting visi Anthony Sadeli untuk membawa kehangatan hospitality Indonesia ke destinasi wisata kelas dunia.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80','Tim Redaksi GIOI','2026-10-10',1,'2026-12-06 10:29:05','2026-12-06 10:29:05'),(2,'Merayakan Perjalanan Kuliner Asia Tenggara Sejak 2016 di Senopati','perjalanan-kuliner-asia-tenggara-sejak-2016','Kuliner','Mengenal filosofi di balik hidangan comfort food GIOI yang berawal dari satu outlet intim di Jakarta Selatan hingga berkembang menjadi enam brand.','Berawal dari satu restoran di Jalan Senopati pada tahun 2016, GIOI lahir dari keinginan sederhana: mengangkat cita rasa masakan rumahan Asia Tenggara ke panggung fine casual dining.\n\nSetiap menu di GIOI diracik menggunakan rempah segar pilihan yang dipadukan dengan teknik memasak modern. Mulai dari kecombrang, serai, hingga sambal Nusantara menjadi bintang utama yang memikat pelanggan lintas generasi.\n\nKini, perjalanan tersebut terus berlanjut melalui berbagai konsep brand seperti GIOI Cafe, The Brassey, Shabu Baru, dan pelestarian kuliner legendaris Sinar Mandala.','https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1200&q=80','Anthony Sadeli','2026-09-25',1,'2026-12-06 10:29:05','2026-12-06 10:29:05'),(3,'Panduan Memilih Venue Private Event dan Corporate Gathering di Jakarta','panduan-venue-private-event-corporate-gathering','Event','Dari taman indoor tropis di Menteng hingga panorama padang golf di The Brassey PIK, temukan ruang acara terbaik untuk momen penting Anda.','Menyelenggarakan acara perusahaan maupun perayaan keluarga membutuhkan perpaduan antara lokasi strategis, tata ruang fleksibel, dan sajian kuliner yang berkesan.\n\nGIOI Menteng menawarkan area dining luas berkapasitas 200 pax dengan nuansa taman tropis yang asri. Sementara itu, The Brassey di Sedayu Indo Golf PIK menghadirkan kemegahan plafon tinggi dan pemandangan hijau padang golf untuk jamuan eksklusif hingga 300 tamu.\n\nTim banquet dan event specialist kami siap membantu merancang susunan menu khusus sesuai kebutuhan acara Anda.','https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80','GIOI Event Team','2026-09-12',1,'2026-12-06 10:29:05','2026-12-06 10:29:05');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_profiles`
--

DROP TABLE IF EXISTS `company_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `founded_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `founder_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `founder_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_subtitle` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `about_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mission` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_profiles`
--

LOCK TABLES `company_profiles` WRITE;
/*!40000 ALTER TABLE `company_profiles` DISABLE KEYS */;
INSERT INTO `company_profiles` VALUES (1,'GIOI GROUP','Restaurant & Lifestyle Group • Est. 2016','2016','Anthony Sadeli','Founder & CEO, GIOI Group','A Symphony of Taste, Where Every Bite Tells a Story.','Menghadirkan kehangatan cita rasa Asia Tenggara dan eksplorasi kuliner global melalui pengalaman bersantap istimewa di Jakarta, Surabaya, dan Bali.','Pada tahun 2016, Anthony Sadeli menyalakan percikan kuliner baru di Indonesia dengan mendirikan GIOI. Berawal dari kecintaan terhadap keanekaragaman rempah dan tradisi memasak Asia Tenggara, GIOI dirancang untuk membawa hidangan rumahan menjadi pengalaman bersantap kelas dunia.\n\nHingga kini, GIOI Group telah berkembang pesat membawahi koleksi merek kuliner ternama seperti GIOI Bistro & Cafe, GIOI Cafe, GIOI Ocean Gourmet, The Brassey, Shabu Baru, dan Sinar Mandala (Est. 1980).','Menu kami memadukan tradisi dan inovasi, menawarkan perjalanan unik melintasi lanskap kuliner Asia yang beragam di mana setiap suapan menceritakan kisahnya masing-masing.','Merancang ruang bersantap berkonsep hangat, ramah, dan estetik—mulai dari kafe produktif hingga dining tepi pantai dengan pelayanan berstandar internasional.','partnership@gioigroup.com','+62 21 5088 6100','Jl. Senopati Raya No. 88, Kebayoran Baru, Jakarta Selatan','https://images.unsplash.com/photo-1578474846511-04ba529f0b88?auto=format&fit=crop&w=1000&q=80',1,'2026-12-06 10:29:05','2026-12-06 10:29:05');
/*!40000 ALTER TABLE `company_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Taman Indoor Tropis GIOI Menteng','Interior','Suasana dining hangat dengan pencahayaan alami dan sentuhan arsitektur kolonial modern di Menteng.','https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80','2026-12-06 10:29:05','2026-12-06 10:29:05'),(2,'Bar Koktail Modern GIOI Senopati','Ambience','Sudut bar kontemporer di outlet perdana Senopati untuk bersantai selepas jam kerja.','https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1200&q=80','2026-12-06 10:29:05','2026-12-06 10:29:05'),(3,'Sajian Signature Asian Fusion','Culinary','Perpaduan daging pilihan dan bumbu rempah khas Asia Tenggara yang disajikan hangat.','https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80','2026-12-06 10:29:05','2026-12-06 10:29:05'),(4,'Sunset Dining Kuta Bali','Ambience','Pemandangan pantai Kuta langsung dari area makan GIOI Ocean Gourmet.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80','2026-12-06 10:29:05','2026-12-06 10:29:05'),(5,'Arsitektur Ruang Kopi GIOI Cafe IDD','Interior','Desain minimalis estetik di Indonesia Design District PIK 2 untuk bekerja dan bertemu klien.','https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1200&q=80','2026-12-06 10:29:05','2026-12-06 10:29:05'),(6,'Private Banquet & Celebration','Events','Penataan meja jamuan malam privat untuk perayaan ulang tahun dan gala dinner.','https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80','2026-12-06 10:29:05','2026-12-06 10:29:05');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_13_000000_create_outlets_table',1),(5,'2026_12_06_095018_create_company_profiles_table',2),(6,'2026_12_06_095019_create_services_table',2),(7,'2026_12_06_095020_create_articles_table',2),(8,'2026_12_06_095021_create_galleries_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `outlets`
--

DROP TABLE IF EXISTS `outlets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `outlets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rsvp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `outlets_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `outlets`
--

LOCK TABLES `outlets` WRITE;
/*!40000 ALTER TABLE `outlets` DISABLE KEYS */;
INSERT INTO `outlets` VALUES (1,'GIOI Menteng','gioi-menteng','GIOI Bistro & Cafe','Jakarta Pusat','Jl. Dr. Kusuma Atmaja No. 85, Menteng, Jakarta Pusat','200 Pax','+62 852 8181 6101','https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80','Restoran bistro elegan berkonsep Southeast Asian Comfort Food dengan suasana asri, taman indoor tropis, dan area dining luas yang cocok untuk jamuan keluarga maupun acara privat skala besar.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(2,'GIOI Senopati','gioi-senopati','GIOI Bistro & Cafe','Jakarta Selatan','Jl. Senopati Raya No. 88, Kebayoran Baru, Jakarta Selatan','80 Pax','+62 878 8000 6101','https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1200&q=80','Outlet ikonis pertama yang mengawali perjalanan GIOI Group sejak 2016. Hadir dengan ambience intim, bar koktail modern, dan desain kontemporer hangat di pusat gaya hidup Senopati.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(3,'GIOI By The Farm','gioi-by-the-farm','GIOI Bistro & Cafe','Jakarta Utara','Jl. Orchestra Beach X, Pantai Indah Kapuk (PIK), Jakarta Utara','152 Pax','+62 813 8899 6101','https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80','Menghadirkan konsep santap segar terbuka di pesisir Pantai Indah Kapuk dengan nuansa alam hijau. Suasana santai outdoor dan indoor yang memanjakan para pencinta kuliner tropis.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(4,'GIOI Cafe IDD','gioi-cafe-idd','GIOI Cafe','Jakarta Utara','Indonesia Design District (IDD), PIK 2, Jakarta Utara','60 Pax','+62 821 1889 9730','https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1200&q=80','Kafe berarsitektur modern estetik di kawasan kreatif Indonesia Design District. Tempat sempurna untuk menikmati kopi berkualitas, mocktail signature, dan camilan sepanjang hari sambil berdiskusi santai.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(5,'GIOI Cafe Setiabudi One','gioi-cafe-setiabudi-one','GIOI Cafe','Jakarta Selatan','Setiabudi One Building, Jl. H.R. Rasuna Said Kav. 62, Kuningan, Jakarta Selatan','75 Pax','+62 819 2888 2853','https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1200&q=80','Ruang kafe yang nyaman dan produktif di pusat bisnis Kuningan. Pilihan utama para profesional untuk work from cafe, rapat kasual, serta pertemuan makan siang korporat.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(6,'GIOI Cafe Agora Mall, Tank Studio','gioi-cafe-agora-mall','GIOI Cafe','Jakarta Pusat','Agora Mall, Lantai B3, Jl. M.H. Thamrin No. 10, Jakarta Pusat','70 Pax','+62 812 9008 8775','https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=1200&q=80','Kolaborasi kafe dan ruang kreatif fleksibel yang sering digunakan sebagai venue peluncuran produk, perayaan ulang tahun, dan gathering eksklusif di jantung ibu kota.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(7,'GIOI Ocean Gourmet Bali','gioi-ocean-gourmet-bali','GIOI Ocean Gourmet','Bali','Discovery Mall Bali, Ground Floor Beach Front, Kuta, Bali','224 Pax','+62 852 8181 6101','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80','Destinasi kuliner tepi pantai spektakuler di Kuta Bali dengan pemandangan laut lepas. Dilengkapi pertunjukan tari budaya Bali, atraksi api (fire dance), dan alunan live music di setiap akhir pekan.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(8,'The Brassey Sedayu Indo Golf','the-brassey-sedayu-indo-golf','The Brassey','Jakarta Utara','Marina Raya, Jl. Pantai Indah Kapuk No. 1, Jakarta Utara','Seating 200 Pax / Standing 300 Pax','+62 812 1118 6101','https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1200&q=80','Pengalaman bersantap prestisius dengan panorama padang golf hijau Sedayu Indo Golf. Mengusung arsitektur megah berplafon tinggi serta sajian fusion Asia dan Western kelas dunia.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(9,'Shabu Baru Carstensz Mall','shabu-baru-carstensz-mall','Shabu Baru','Tangerang','Carstensz Mall, Ground Floor, Gading Serpong, Tangerang','90 Pax','+62 821 8888 6101','https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80','Konsep fusion shabu-shabu modern yang menyajikan aneka kuah internasional pilihan dalam satu pot personal. Daging impor premium disajikan dengan harga yang tetap terjangkau.','2026-10-13 14:54:50','2026-10-13 14:54:50'),(10,'Sinar Mandala Wolter Monginsidi','sinar-mandala-wolter-monginsidi','Sinar Mandala','Jakarta Selatan','Jl. Wolter Monginsidi No. 42, Senopati, Kebayoran Baru, Jakarta Selatan','120 Pax','+62 811 7107 788','https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=1200&q=80','Restoran legendaris masakan Chinese otentik dan halal yang telah memikat lidah pelanggan sejak tahun 1980. Suasana klasik oriental yang hangat untuk nostalgia jamuan makan bersama keluarga.','2026-10-13 14:54:50','2026-10-13 14:54:50');
/*!40000 ALTER TABLE `outlets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Cakes and Hampers','cakes-and-hampers','Cakes & Hampers','Mulai Rp 350.000','Kreasi kue premium dan hampers musiman elegan yang dikurasi khusus untuk hadiah korporat, perayaan hari raya, dan momen spesial keluarga.','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=80',1,'2026-12-06 10:29:05','2026-12-06 10:29:05'),(2,'Banquet and Catering','banquet-and-catering','Catering & Banquet','Mulai Rp 275.000 / Pax','Layanan jamuan makan prasmanan dan katering berstandar bintang lima untuk rapat direksi, konferensi, hingga acara keluarga berskala besar.','https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80',1,'2026-12-06 10:29:05','2026-12-06 10:29:05'),(3,'Live Events & Cultural Performance','live-events-cultural-performance','Event & Hiburan','Paket Custom','Kurasi hiburan musik akustik, DJ set, hingga pertunjukan tari budaya dan fire dance eksklusif di outlet pilihan GIOI Group.','https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1200&q=80',1,'2026-12-06 10:29:05','2026-12-06 10:29:05'),(4,'Private Event Space & Venue','private-event-space-venue','Event Space','Mulai Rp 15.000.000','Penyewaan ruang privat dan venue multifungsi untuk intimate wedding, ulang tahun, product launch, dan gathering perusahaan.','https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',1,'2026-12-06 10:29:05','2026-12-06 10:29:05'),(5,'GIOI Signature Crispy Duck','gioi-signature-crispy-duck','Signature Menu','Rp 295.000','Hidangan ikonis GIOI berupa bebek goreng renyah berpadu bumbu rempah khas Asia Tenggara, disajikan dengan sambal matah dan nasi kecombrang.','https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',0,'2026-12-06 10:29:05','2026-12-06 10:29:05');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('3AhNvs3HYkkf49KvJZT1j1V3iG1nH83evdgxW128',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJEbWt5VDlnZUY2cXJEdTVvWG9KOGNpVEU5MWpPeEJCSGlyeHo5MnVDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792207093),('3wZyDuUqPh8KLYFEoiS1gMHzx6RpTsDy9hRcbz2W',NULL,'172.19.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI1ZVhyelBIWlY4SGc2SnN3YTJteWJKWmdyZlAyUW1IdVplMWVzc0lLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9hYm91dCIsInJvdXRlIjoiYWJvdXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1792769306),('9evHtp0ZK0hnRtrYlzc0yCYTnZuTBEy4tuDTmgXc',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJabEtDZ21BVjU0MGphRVFIc093U2hqVG5OZFg2WjFXVVcxV2ZBNmREIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9vdXRsZXRzIiwicm91dGUiOiJvdXRsZXRzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792203322),('eDcSDirsEF8gPqclC7w2T7m9tnvRAmtBE4Ub9riQ',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.0.1 Safari/605.1.15','eyJfdG9rZW4iOiI1TW9zYkZLN1dHb0w5aGhKTEpPdWlabFc3eGc0aGtTS21TNnowYUs3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792205582),('hcVzU9vKXfIKDF8j80Jj7HEKTXISEgTupZFuJ7pe',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJtWkt4SXpzZGFMNWxXTnRXQ3JxcGZteTZZb0p6Q09ZR2VIV3VseE1FIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792243684),('iyKKxkbPRjXNe2Ig7HpFIIz8plB0BQAcEIY3dvm1',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.0.1 Safari/605.1.15','eyJfdG9rZW4iOiJPc3h5ZENDMkJGSUszWmo1WXJrVDY2dUxVY1YxalBoWGJ0SUVuRHpNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9vdXRsZXRzIiwicm91dGUiOiJvdXRsZXRzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792205354),('nkC5Gfe2k5DO9uifB6WpZ29PbkR5megEgAkTl1YP',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ5VHF5clB3NzNrOVFMbzlYZnY0OXVjNDVrWkVpcnFRRXp2Q0pjTzFEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9jb250YWN0Iiwicm91dGUiOiJjb250YWN0In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792205627),('pNzqcgvInLvdDm6o1rTQD8967InV36inSUkogiiC',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJRMWhWbzl5WmtmcUswNEhBMjl1bnhTblRmQ2ZLaTVkc2RFUWpyT1ZIIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9hYm91dCIsInJvdXRlIjoiYWJvdXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1792206911),('PzPyLvQ5CeKDjsksIej78a2qXKuVkcjxVNgAQxUj',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJmZ1hjTUFmbThMYXg2TzdjRUFzOWpvUENtdnpTTHpIUXZicEVhSDAyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxXC9vdXRsZXRzIiwicm91dGUiOiJvdXRsZXRzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792206961),('w5VgDvqvyLF9Q9FlbBFsAh9adCbdXsyPoN5MK29M',NULL,'192.168.65.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJhRHRCYkdORTZDVzI4U2Y1clAzakFDVDF0RVEydE9sQU00cEhCQW1zIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792205995),('XpdEYmB2PzCM6sqTq4aBTlRhmSwLtrfApXvk3ZEO',NULL,'172.19.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJnaDgxYjBuNmZrSlVGeHByYXJUZHBxUFJMcUpzcW16Z3FIR3lQWkJqIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792809583),('ZAgJHhuIKiPx1jH0WmBrsIAYmVnEQYMy5Pim5CVP',NULL,'172.19.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJoWjhvazljcGpSbTA3cjdvbkh5UUdQMWJqb3JqOXoxM3JyMERuQjFHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1792744667);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator GIOI','admin@gioigroup.com','2026-12-06 10:29:05','$2y$12$A7qipL1FecdcbcZX0JQfU.X5tbQPcptHWp.3u.rcaM.V1V.RbE3SC',NULL,'2026-12-06 10:29:05','2026-12-06 10:29:05');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 10:51:15
