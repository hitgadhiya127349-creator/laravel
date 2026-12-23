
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

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `workout_plan_management_system` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `workout_plan_management_system`;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000001_create_workout_plans_table',1),(5,'2024_01_01_000002_create_plan_exercises_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `plan_exercises`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plan_exercises` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `plan_id` bigint unsigned NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `day_label` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `exercise_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sets` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reps` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rest_period` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `notes` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `plan_exercises_plan_id_sort_order_index` (`plan_id`,`sort_order`),
  CONSTRAINT `plan_exercises_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `workout_plans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `plan_exercises` WRITE;
/*!40000 ALTER TABLE `plan_exercises` DISABLE KEYS */;
INSERT INTO `plan_exercises` VALUES (1,1,1,'Upper A','Incline Dumbbell Press','4','8-10','90s','2s controlled eccentric'),(2,1,2,'Upper A','Chest-Supported Row','4','10-12','90s','Pause 1s at peak contraction'),(3,1,3,'Lower A','Barbell Back Squat','4','6-8','150s','RPE 8 working sets'),(4,1,4,'Lower A','Romanian Deadlift','3','8-10','120s','Keep bar close to shins'),(5,1,5,'Accessory','Cable Lateral Raise','3','12-15','60s','Slow tempo, avoid momentum'),(6,2,1,'Session A','Goblet Squat','3','10-12','75s','Elbows inside knees at bottom'),(7,2,2,'Session A','Machine Chest Press','3','10-12','75s','Scapula retracted on pad'),(8,2,3,'Session A','Lat Pulldown','3','10-12','75s','Pull to upper clavicle'),(9,2,4,'Session B','Dumbbell Step-Up','3','10 / leg','60s','Drive through front heel'),(10,2,5,'Core','Front Plank Hold','3','35-45 sec','45s','Ribs tucked, glutes engaged'),(11,3,1,'Circuit 1','Kettlebell Swing','4','15-20','45s','Crisp hip hinge snap'),(12,3,2,'Circuit 1','Push-Up to Renegade Row','4','10 total','60s','Minimize hip rotation'),(13,3,3,'Circuit 2','Walking Dumbbell Lunge','3','20 steps','60s','Upright torso'),(14,3,4,'Finisher','Assault Bike Sprints','8','20s on / 40s off','40s','85-90% max effort'),(15,4,1,'Day 1 - Squat','Competition Back Squat','5','3-5','180s','80-87% 1RM'),(16,4,2,'Day 2 - Bench','Paused Barbell Bench Press','5','3-4','180s','1s competition pause on chest'),(17,4,3,'Day 3 - Pull','Sumo Deadlift','4','2-4','210s','Wedge hips tight before pull'),(18,4,4,'Accessory','Weighted Chin-Up','4','6-8','120s','Full dead-hang bottom'),(19,5,1,'Track Day','800m Tempo Intervals','6','800m','90s jog','Target 10K pace'),(20,5,2,'Strength','Bulgarian Split Squat','3','10 / leg','75s','Improves running economy'),(21,5,3,'Strength','Single-Leg Calf Raise','4','15 / side','45s','Full stretch at bottom'),(22,5,4,'Long Run','Zone 2 Aerobic Run','1','60-75 min','0s','Conversational heart rate 140-152 bpm'),(23,6,1,'Warm-Up','Thoracic Open-Book Rotation','3','10 / side','30s','Exhale into end range'),(24,6,2,'Mobility','90/90 Hip Switch Flow','3','8 / side','30s','Keep chest tall'),(25,6,3,'Stability','Dead Bug Control','3','12 alternating','45s','Press lower back gently to floor'),(26,6,4,'Posterior','Face Pull with External Rotation','3','15','45s','Light band, thumbs back'),(27,7,1,'Power','Trap Bar Vertical Jump','4','5','120s','Maximal intent every rep'),(28,7,2,'Plyometrics','Single-Leg Lateral Bound','4','6 / side','90s','Stick landing for 2s'),(29,7,3,'Speed','Heavy Sled Push Sprint','6','20 meters','120s','45-degree shin drive angle'),(30,7,4,'Core','Rotational Med-Ball Slam','3','8 / side','60s','Explosive hip rotation');
/*!40000 ALTER TABLE `plan_exercises` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `workout_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `workout_plans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `plan_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_name` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `fitness_goal` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty_level` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_value` int unsigned NOT NULL,
  `duration_unit` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'weeks',
  `duration_days` int unsigned NOT NULL,
  `assigned_trainer` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `workout_plans_fitness_goal_index` (`fitness_goal`),
  KEY `workout_plans_difficulty_level_index` (`difficulty_level`),
  KEY `workout_plans_assigned_trainer_index` (`assigned_trainer`),
  KEY `workout_plans_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `workout_plans` WRITE;
/*!40000 ALTER TABLE `workout_plans` DISABLE KEYS */;
INSERT INTO `workout_plans` VALUES (1,'12-Week Lean Hypertrophy','Jordan Alvarez','Muscle Gain','Intermediate',12,'weeks',84,'Marcus Vance','Active','Upper/Lower 4-day split. Add 2.5 kg when hitting top of rep range across all working sets.','2026-12-22 21:51:41','2026-12-22 21:51:41'),(2,'Beginner Full-Body Foundation','Priya Nair','General Fitness','Beginner',6,'weeks',42,'Elena Rostova','Active','3 non-consecutive days per week (Mon/Wed/Fri). Prioritize technique and full range of motion.','2026-12-22 21:51:41','2026-12-22 21:51:41'),(3,'Metabolic Fat-Loss Conditioning','Devon Brooks','Weight Loss','Intermediate',8,'weeks',56,'Tariq Hassan','Active','Combine compound strength supersets with Zone 2 & HIIT intervals. Track weekly waist & step avg.','2026-12-22 21:51:41','2026-12-22 21:51:41'),(4,'Powerlifting Peak Block','Kieran Patel','Strength','Advanced',10,'weeks',70,'Marcus Vance','Active','Competition prep wave loading. Deload scheduled on Week 5 and Week 9 prior to opener testing.','2026-12-22 21:51:41','2026-12-22 21:51:41'),(5,'Half-Marathon Endurance Prep','Maya Chen','Endurance','Intermediate',16,'weeks',112,'Elena Rostova','Paused','Paused for 1 week during travel. Resume at Week 7 mileage progression with single-leg stability work.','2026-12-22 21:51:41','2026-12-22 21:51:41'),(6,'Desk-Worker Mobility & Core Reset','Liam O\'Connor','Flexibility & Mobility','Beginner',4,'weeks',28,'Sofia Lindqvist','Completed','Member completed all 4 weeks pain-free and improved overhead reach by 15 degrees.','2026-12-22 21:51:41','2026-12-22 21:51:41'),(7,'Athletic Explosiveness & Agility','Member Template','Athletic Performance','Advanced',21,'days',21,'Tariq Hassan','Draft','3-week court & turf speed microcycle. Ready for review before assigning to preseason athletes.','2026-12-22 21:51:41','2026-12-22 21:51:41');
/*!40000 ALTER TABLE `workout_plans` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

