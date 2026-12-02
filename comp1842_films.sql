
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `comp1842_films` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `comp1842_films`;
DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` (`id`, `name`) VALUES (2,'Action'),(10,'Biography'),(4,'Comedy'),(3,'Drama'),(8,'Family'),(5,'Horror'),(12,'Musical'),(7,'Romance'),(6,'Sci-Fi');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `contact`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `contact` WRITE;
/*!40000 ALTER TABLE `contact` DISABLE KEYS */;
INSERT INTO `contact` (`id`, `name`, `email`, `message`, `created_at`) VALUES (3,'Khánh','khanh@gmail.com','12edasfdgbfgbsdawd','2026-04-03 09:04:47'),(4,'Tan','tan@gmail.com','sgdgfbesdfesdf!','2026-04-03 09:05:14'),(5,'Phúc','phuc@gmail.com','ădsdvdtghfngfbdc!dscdsc','2026-04-03 09:05:28'),(6,'Tan','tan@gmail.com','ădasgdfhdfvfsdff','2026-04-24 07:05:36'),(17,'Pat Visitor','pat@filmreview.test','Could you add more Vietnamese comedies from 2026, please?','2026-12-02 15:31:39'),(18,'sđáádsađa','dsads@gmail.com','2aaaaaaaaaaaaaaaaaaâád','2026-12-02 15:45:47');
/*!40000 ALTER TABLE `contact` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `film`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `film` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `film` WRITE;
/*!40000 ALTER TABLE `film` DISABLE KEYS */;
INSERT INTO `film` (`id`, `title`, `description`, `image`) VALUES (2,'Thỏ Ơi','Inspired by true stories, \"Little Rabbit!!\" exposes the dark side of love and marriage, where the \"masks\" of truth are gradually removed.','69c640011bf97thỏ ơi.jpg'),(3,'Bố Già','The Godfather revolves around the daily life of a poor working-class neighborhood, where the four brothers Giau, Sang, Phu, and Quy are present. Ba Sang is the main character, a busybody who meddles in other people\'s affairs but deeply loves his children. The story focuses on Ba Sang and his son, Quan. Despite their love for each other, the generation gap creates significant disagreements between father and son. Will they be able to give each other a chance to understand one another, bridge the gap, and create happiness from their differences?','69c63ec76992ebố già.jpg'),(4,'Báu Vật Trời Cho','This emotionally rich and heartwarming film, filled with love and family bonding, is perfect for Tet 2026. Ngoc (Phuong Anh Dao) is a single mother who conceived through artificial insemination using donated sperm. During a beach trip to escape her past, she and To encounter Hong (Tuan Tran), a free-spirited fisherman who also contributed to To\'s birth. This unexpected encounter draws three strangers into a series of hilarious, tense, and heartbreaking situations as things begin to spiral out of control. Is this \"heaven-sent\" father a genuine gift from fate, or merely a cruel twist of fate?','69c63eecdc195báu vật trời cho.jpg'),(5,' Mùi Phở','The story revolves around generational conflict and the clash between old values ​​and modern lifestyles, centered around Pho – an iconic Vietnamese dish. Behind these conflicts and controversies, secrets are gradually revealed, opening up a journey to rediscover the warmth of family bonds through humorous, witty, and charming plot points.','69c63ff602461mùi phở.jpg'),(6,'Tài','Tài unexpectedly finds himself caught in a dangerous spiral due to a massive debt. Cornered, Tài is forced to make wrong choices that put his family at risk. Behind these reckless actions lies the haunting memory of his mother, whom he desperately wants to protect and compensate for at all costs. As the line between right and wrong becomes increasingly blurred, Tài must confront the biggest question of his life: is filial piety enough to justify the path he is taking?','69c640b22990dtài.jpg'),(7,'Con Kể Ba Nghe','\"My Son Tells His Father\" follows a tightrope walker and his withdrawn son on a journey to rediscover a lost connection. Amidst the dazzling yet fragile lights of the circus stage, the father and son gradually open up and heal old wounds. The film both celebrates Vietnamese circus art and reminds us of the importance of family in modern life.','69c6411ec60f1con kể ba nghe.jpg'),(8,'Mai','Tran Thanh\'s film \"Mai\" will be released on the first day of Tet 2024 - February 10, 2024. \"Mai\" revolves around the bittersweet sisterly relationship between Mai (Phuong Anh Dao) and Duong (Tuan Tran), along with the mysterious interplay between past and future stories that are constantly mentioned.','69c651f714b1amai.jpg'),(9,'Gặp Lại Chị Bầu','\"Meeting the Pregnant Woman Again\" revolves around Phuc, a young man with a passion for acting but who faces countless hardships in life. He accidentally ends up at Mrs. Le\'s boarding house and, along with his friends there, experiences some of the most memorable days of his youth.','69c65237b2370gặp lại vợ bầu.png'),(10,'Hẹn Em Ngày Nhật Thực','In 1995, while facing a crucial life decision, An is unexpectedly pulled back in time by unspoken love letters. Her journey to find Thien – her first love, deeply etched in her heart – takes her back to the village of Tra May, where sweet and painful memories still linger. In a fateful moment when they unexpectedly meet, secrets hidden for years gradually unfold, forcing An to confront the truth and choose her own path. \"Meeting You on the Day of the Eclipse\" is an emotionally charged love story about unspoken words, eternal love, and the haunting question: if given another chance, would we dare to trust our hearts once more?','69c6607183ac8hẹn em ngày nhật thực.jpg'),(11,'Nhà Mình Đi Thôi','Phuong, an ambitious young startup founder, is forced to stage a lavish vacation for her troubled family in order to secure investment for her startup. Can she overcome the challenge, mend her family relationships, and seize the opportunity for success?','69c660b2adac4nhà mình đi thôi.jpg'),(12,'Quỷ Nhập Tràng 2','The Corpse Possession 2 is a prequel to the story of Minh Như, who returns to her family\'s dyeing workshop after years of being ostracized. There, she must confront paranormal phenomena and the brutal truth about her mother\'s death and a bloody pact from the past. Will Minh Như escape the clutches of evil?','69c660ef3bd7bQuỷ Nhập Tràng 2.jpg'),(13,'Cảm Ơn Người Đã Thức Cùng Tôi','\"Thank You for Staying Awake With Me\" is an emotional journey of young people searching for the answer to the question \"What is your dream?\", only to gradually realize, as they enter adulthood, the most important question: \"Who do I want to pursue that dream with?\"','69c66166173b2Cảm Ơn Người Đã Thức Cùng Tôi.jpg'),(14,'Nhà Ba Tôi Một Phòng','Set in an old apartment building with a single-room apartment, \"My Dad\'s One-Room House\" portrays the mismatched relationship between a conservative father and his ambitious Gen Z daughter. As generational differences clash in this cramped space, family bonds are tested and healed. The film offers a relatable glimpse into a modern Vietnamese family, where love sometimes begins with understanding.','69c662f292be1nhà ba tôi một phòng.jpg'),(15,'Công Tử Bạc Liêu','Inspired by the famous anecdote of the character known as the most extravagant playboy in the world, \"The Prince of Bac Lieu\" is a humorous psychological film set in the old Southern provinces of Vietnam. BA HON – the beloved son of Councilman Linh, the first banker in Vietnam – after studying in France, squandered his entire fortune on frivolous entertainment and debauchery, earning him the nickname \"The Prince of Bac Lieu.\"','69c6637b92803Công Tử Bạc Liêu.jpg'),(16,'Cám','The film\'s story is a bloody horror adaptation inspired by the famous fairy tale of Tam Cam. The main plot revolves around Cam, Tam\'s half-sister, and will feature many creative characters and details, evoking a feeling that is both familiar and new.','69c663d49f6cfCÁM.jpg');
/*!40000 ALTER TABLE `film` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `film_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `film_category` (
  `film_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`film_id`,`category_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `fk_fc_category` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fc_film` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `film_category` WRITE;
/*!40000 ALTER TABLE `film_category` DISABLE KEYS */;
INSERT INTO `film_category` (`film_id`, `category_id`) VALUES (2,3),(2,7),(3,4),(3,8),(4,3),(4,4),(4,8),(5,4),(5,8),(6,2),(6,3),(6,8),(7,3),(7,8),(8,3),(9,8),(10,7),(11,3),(11,8),(12,3),(12,5),(13,7),(13,8),(14,3),(14,8),(15,3),(15,4),(15,10),(16,3);
/*!40000 ALTER TABLE `film_category` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `review`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `review` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `film_id` int(11) NOT NULL,
  `reviewer_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `one_review_per_film` (`film_id`,`reviewer_id`),
  KEY `film_id` (`film_id`),
  KEY `reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_review_film` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `reviewer` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_rating` CHECK (`rating` between 1 and 5)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `review` WRITE;
/*!40000 ALTER TABLE `review` DISABLE KEYS */;
INSERT INTO `review` (`id`, `film_id`, `reviewer_id`, `content`, `rating`, `created_at`, `updated_at`) VALUES (8,8,8,'Not what I expected, but still a decent watch.',5,'2026-03-27 09:57:37',NULL),(10,6,10,'Great storyline and strong performances from the cast.',5,'2026-03-27 09:58:30',NULL),(13,5,13,'This film really touched my heart and stayed with me long after it ended.',5,'2026-03-27 10:04:58',NULL),(14,3,14,'I was completely immersed in the story from beginning to end.',5,'2026-03-27 10:05:59',NULL),(16,7,16,'sđfhdfhjdfghsdfgdrgsdfsdfsdgsfjrtfh!',5,'2026-03-27 10:46:09',NULL),(17,13,17,'It’s a good movie to watch with friends or family.',4,'2026-03-27 10:53:37',NULL),(21,4,21,'The cinematography is beautiful and visually impressive.',3,'2026-03-27 10:56:36',NULL),(26,10,27,'This film was absolutely amazing! The storyline was engaging, and the acting was outstanding. I was hooked from beginning to end. The visuals and soundtrack also added a lot to the overall experience. Highly recommended!',2,'2026-04-03 05:51:55',NULL),(27,15,28,'This film offers a compelling storyline with well-developed characters. The director did a great job creating emotional moments, and the cinematography was beautiful. However, the movie could have been shorter, as some scenes felt unnecessary. Overall, it’s still a solid and enjoyable film.',4,'2026-04-03 05:54:05',NULL),(28,8,101,'<p>A moving drama with a brave central performance. The second half drags a little, but the ending stays with you.sss</p>',4,'2026-11-10 20:15:00','2026-12-02 14:34:33'),(29,3,101,'Funny, loud and surprisingly emotional. A great choice to watch with the whole family.',5,'2026-11-12 18:40:00',NULL),(30,6,102,'Stylish and well acted, although the plot twists are easy to predict.',3,'2026-11-14 21:05:00',NULL),(31,13,104,'rất thích!!!!!!!!!!',5,'2026-11-18 03:46:20',NULL),(61,4,101,'<p>Great film  click me <strong>bold text kept</strong></p>',4,'2026-12-02 14:23:51',NULL),(62,2,101,'<p>Great film  click me <strong>bold text kept</strong></p>',4,'2026-12-02 14:27:07','2026-12-02 14:28:51');
/*!40000 ALTER TABLE `review` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `review_report`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `review_report` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `review_id` int(11) NOT NULL,
  `reviewer_id` int(11) NOT NULL,
  `reason` enum('spam','offensive','spoiler','other') NOT NULL,
  `details` varchar(500) DEFAULT NULL,
  `status` enum('open','dismissed') NOT NULL DEFAULT 'open',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `one_report_per_user` (`review_id`,`reviewer_id`),
  KEY `reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_report_review` FOREIGN KEY (`review_id`) REFERENCES `review` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_report_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `reviewer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `review_report` WRITE;
/*!40000 ALTER TABLE `review_report` DISABLE KEYS */;
INSERT INTO `review_report` (`id`, `review_id`, `reviewer_id`, `reason`, `details`, `status`, `created_at`) VALUES (16,8,101,'spam','aaaaaaaaaaaaaaaa','open','2026-12-02 14:37:43');
/*!40000 ALTER TABLE `review_report` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `reviewer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviewer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('reviewer','admin') NOT NULL DEFAULT 'reviewer',
  `is_banned` tinyint(1) NOT NULL DEFAULT 0,
  `session_version` int(11) NOT NULL DEFAULT 0,
  `email_verified_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `reviewer` WRITE;
/*!40000 ALTER TABLE `reviewer` DISABLE KEYS */;
INSERT INTO `reviewer` (`id`, `name`, `email`, `password`, `role`, `is_banned`, `session_version`, `email_verified_at`, `created_at`) VALUES (8,'Nguyên','nguyen@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(9,'Phúc','phuc@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(10,'Hưng','hung@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(11,'Thân','than@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(13,'Huy','huy@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(14,'Hoàng','hoang@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(16,'Khánh','khanh@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(17,'Phát','phat@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(18,'Tuấn','tuan@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(19,'Tâm','tam@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(20,'Việt','viet@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(21,'Đăng','dang@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(22,'dă','anh@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(23,'Bảo','bao@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(27,'Hải','hai@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(28,'Tú','tu@gmail.com',NULL,'reviewer',0,0,NULL,'2026-11-18 10:35:20'),(100,'Site Admin','admin@filmreview.test','$2y$10$/0OySoiZ8KNYENQL6lcJF.q6pzu/8jJudaaXuKgPZmw7oKxeByFvm','admin',0,0,'2026-11-01 09:05:00','2026-11-01 09:00:00'),(101,'Alice Reviewer','alice@filmreview.test','$2y$10$pHqbT5NNEoYgNdh6WhUAKuH/vQ7IQaefL40gMjoBM9dJqQDVgc6eW','reviewer',0,0,'2026-11-02 09:05:00','2026-11-02 09:00:00'),(102,'Bob Reviewer','bob@filmreview.test','$2y$10$VxSQrxplLuKybOi9jUDN9eL3YoLWukBmwkJ4RDdtbfi16H8.6lIvS','reviewer',0,0,'2026-11-02 10:05:00','2026-11-02 10:00:00'),(104,'tan','tan@filmreview.test','$2y$10$Ts5FHECTev/N77og5oVFIOyeK/z9JTV7Io/DC2JfVAhqMBRb6FJxu','reviewer',1,0,'2026-11-18 03:38:47','2026-11-18 03:38:19'),(125,'tannnnn','tannnnn@gmail.com','$2y$10$oAVgCyB424sALhP6/RYHP.CF01wdMkELaiOfjACOEBLY6BwvH.jHC','reviewer',0,0,NULL,'2026-12-02 15:49:45');
/*!40000 ALTER TABLE `reviewer` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;



/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `login_attempt`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_attempt` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `attempted_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `email_time` (`email`,`attempted_at`),
  KEY `ip_time` (`ip`,`attempted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=130 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reviewer_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token_hash`),
  KEY `reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_reset_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `reviewer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `email_verification`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_verification` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reviewer_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `new_email` varchar(255) DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_token` (`token_hash`),
  KEY `reviewer_id` (`reviewer_id`),
  CONSTRAINT `fk_verify_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `reviewer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

