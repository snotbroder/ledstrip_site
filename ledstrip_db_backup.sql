/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.20-MariaDB, for debian-linux-gnu (aarch64)
--
-- Host: localhost    Database: ledstrip_db
-- ------------------------------------------------------
-- Server version	10.6.20-MariaDB-ubu2004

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

--
-- Current Database: `ledstrip_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ledstrip_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `ledstrip_db`;

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `companies` (
  `company_pk` char(32) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `company_cvr` int(8) NOT NULL,
  `company_address` varchar(100) NOT NULL,
  `company_city` varchar(100) NOT NULL,
  `company_postal` varchar(10) NOT NULL,
  `company_created_at` int(25) NOT NULL,
  `company_deleted_at` int(25) NOT NULL,
  PRIMARY KEY (`company_pk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
INSERT INTO `companies` VALUES ('0aabddd8411844f89f938f012964f06b','ten Voorde a/s',12345678,'Durosvej 9, 2 TH','Kongens Lyngby','2800',1796813989,0),('24f333ffdb794a38bdbd1e9ba51ac700','Theaterpixels',12345678,'Vesterbrogade 29A, 4 TV','København V','1620',1796212220,0),('2cebad8e7f394927addaa6071fd0ecc5','Theaterelectronics',32565343,'Vesterbrogade 29A, 4 TV','København V','1620',1796377880,0),('5b2bbbc50da540c591eafe6f275c3327','Mama Knows Best ApS',30005201,'Kongevejen 60','Fredensborg','3480',1796905599,0),('a40811bb5f854ed3a2cf9ced8390d24e','Dansekapellet S/I',46438922,'Bispebjerg Torv 1','København NV','2400',1796979996,0),('c923ea0d2a4646fb82cfb0add0d1ebd4','Foreningen Københavns Lysfestival/Copenhagen Light Festival',40793232,'Toldbodgade 39','København K','1253',1796906671,0),('d0627ab1941b45d3a3143a12e2c17c23','TIVOLI A/S',10404916,'Vesterbrogade 3','København V','1620',1796905807,0);
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `order_pk` char(32) NOT NULL,
  `user_fk` char(32) NOT NULL,
  `company_fk` char(32) NOT NULL,
  `order_status` varchar(10) NOT NULL,
  `order_shipping_method` varchar(20) NOT NULL,
  `order_shipping_price` decimal(10,2) unsigned NOT NULL,
  `order_payment_status` varchar(10) NOT NULL,
  `order_total` decimal(10,2) unsigned NOT NULL,
  `order_created_at` int(25) NOT NULL,
  `order_updated_at` int(25) NOT NULL,
  PRIMARY KEY (`order_pk`),
  KEY `user_fk` (`user_fk`,`company_fk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES ('0f7d99a0f8604906a6f2ae12de595245','40837621ddc94b1ab982fcaba6bdd04f','0aabddd8411844f89f938f012964f06b','received','pickup',0.00,'unpaid',20201.50,1797174210,1797174210),('44674b8cc40b46119beb210367f56cc5','40837621ddc94b1ab982fcaba6bdd04f','0aabddd8411844f89f938f012964f06b','received','gls',99.00,'unpaid',40599.00,1797174398,1797174398);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders_products`
--

DROP TABLE IF EXISTS `orders_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders_products` (
  `order_products_pk` char(32) NOT NULL,
  `order_fk` char(32) NOT NULL,
  `product_fk` char(32) NOT NULL,
  `order_product_name` varchar(100) NOT NULL,
  `order_product_price` decimal(10,2) unsigned NOT NULL,
  `order_product_quantity` int(3) unsigned NOT NULL,
  PRIMARY KEY (`order_products_pk`),
  KEY `product_fk` (`product_fk`),
  KEY `order_fk` (`order_fk`),
  CONSTRAINT `fk_orders_products_order` FOREIGN KEY (`order_fk`) REFERENCES `orders` (`order_pk`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders_products`
--

LOCK TABLES `orders_products` WRITE;
/*!40000 ALTER TABLE `orders_products` DISABLE KEYS */;
INSERT INTO `orders_products` VALUES ('047e1dd0a11c4b2c9fb759e9105fac1d','0f7d99a0f8604906a6f2ae12de595245','e62de5f569624e37abb698cc989df2fb','Rainbow LED',2300.00,2),('6716176d01a0442ca92e07aeb5bb35c7','44674b8cc40b46119beb210367f56cc5','c3d4097d648d4ceda65ee71c1f91b954','Pixl PRO',2700.00,15),('8f4cdf9da14e482586a1287c40303223','0f7d99a0f8604906a6f2ae12de595245','c3d4097d648d4ceda65ee71c1f91b954','Pixl PRO',2700.00,5),('dd48a6595b8145d284b1d87c5633d7cc','0f7d99a0f8604906a6f2ae12de595245','c2108bacd01a49ce8d44c5517476dcd9','Vægbeslag i aluminium',700.50,3);
/*!40000 ALTER TABLE `orders_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `product_pk` char(32) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_sku` varchar(20) NOT NULL,
  `product_price` decimal(10,2) unsigned NOT NULL,
  `product_status` tinyint(1) unsigned NOT NULL,
  `product_type` varchar(30) NOT NULL,
  `product_description` varchar(500) DEFAULT NULL,
  `product_img_path_1` varchar(100) NOT NULL,
  `product_img_desc` varchar(100) DEFAULT NULL,
  `product_storage_amount` int(100) unsigned NOT NULL,
  `product_length` decimal(8,2) unsigned DEFAULT NULL,
  `product_voltage` decimal(8,2) unsigned DEFAULT NULL,
  `product_effect` decimal(8,2) unsigned DEFAULT NULL,
  `product_environment` varchar(30) DEFAULT NULL,
  `product_diode_mount` varchar(20) DEFAULT NULL,
  `product_bit` decimal(8,2) unsigned DEFAULT NULL,
  `product_kelvin` decimal(8,2) unsigned DEFAULT NULL,
  `product_color` varchar(100) DEFAULT NULL,
  `product_ip_class` decimal(8,2) unsigned DEFAULT NULL,
  `product_created_at` int(25) NOT NULL,
  `product_deleted_at` int(25) NOT NULL,
  PRIMARY KEY (`product_pk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES ('4d797460c93f48b190648daf21335142','Rainbow','LED-201',2500.00,1,'ledstrip','10 meter LED-strip med SMD-dioder og varmhvidt lys på 3200 K. Til stemnings- og accentbelysning indendørs.','/static/assets/images/product-default.webp','Lyse dioder monteret parallelt på båndet',20,10.00,16.00,24.00,'Indendørs','SMD',12.00,2300.00,'RGB-W',78.00,1795770893,0),('c2108bacd01a49ce8d44c5517476dcd9','Vægbeslag i aluminium','BES-001',700.50,1,'beslag-og-montering','Dette vægbeslag er perfekt til store monteringer til gips, beton og træ. Beslaget er beregnet til at bære 8kg','/static/assets/images/product-default.webp',NULL,6,6.70,NULL,NULL,'Indendørs og udendørs',NULL,NULL,NULL,'Metal',NULL,1795777089,0),('c3d4097d648d4ceda65ee71c1f91b954','Pixl PRO','CON-001',2700.00,1,'controller','Controller','/static/assets/images/product-default.webp',NULL,30,0.20,20.00,18.00,'Indendørs',NULL,NULL,NULL,'Sort',NULL,1795777930,0),('d490d2adcda547f38d39b8d6043b8aee','sSf','BES-002',34343.00,10,'beslag-og-montering',NULL,'/static/assets/images/product-default.webp',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1795784843,1795784878),('e62de5f569624e37abb698cc989df2fb','Rainbow LED','LED-200',2300.00,1,'ledstrip','Dette er en unik ledstrip med unikke farvespæn','/static/assets/images/product-default.webp','0',8,5.00,16.00,8.00,'Indendørs','SMD',16.00,3200.00,'RGB-W',96.00,1795430275,0);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `test`
--

DROP TABLE IF EXISTS `test`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `test` (
  `test_pk` char(32) NOT NULL,
  `test_name` varchar(50) NOT NULL,
  `test_created_at` int(25) NOT NULL,
  `test_deleted_at` int(25) NOT NULL,
  PRIMARY KEY (`test_pk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `test`
--

LOCK TABLES `test` WRITE;
/*!40000 ALTER TABLE `test` DISABLE KEYS */;
INSERT INTO `test` VALUES ('2a83f0d86c754551b57df47663f5659a','sSf',1795602556,0),('41f0ceabbae1477a90cf39ec691eedb1','sdad',1795602520,0),('65a90e5c039b40288f54cd37a3504772','sdgsd',1795602610,0);
/*!40000 ALTER TABLE `test` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `user_pk` char(32) NOT NULL,
  `user_email` varchar(50) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_phone_prefix` varchar(4) NOT NULL,
  `user_phone` varchar(15) NOT NULL,
  `user_password` varchar(100) NOT NULL,
  `user_avatar_path` varchar(100) NOT NULL,
  `company_fk` char(32) NOT NULL,
  `user_authority` tinyint(1) NOT NULL,
  `user_verify_code` varchar(36) NOT NULL,
  `user_verified_at` int(25) NOT NULL,
  `user_created_at` int(25) NOT NULL,
  `user_deleted_at` int(25) NOT NULL,
  PRIMARY KEY (`user_pk`),
  KEY `company_fk` (`company_fk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES ('3a15df8d068a4fac9c02599c5a321261','lixekap609@bankours.com','Frederik Hougs','54','12345678','$2y$12$i7EarY2OVg5rfY/JaOLHV.kcwim264.J.V/rFiWwsS6uESRh2nsKG','/static/assets/images/avatars/user-avatar-darkened-sea.png','2cebad8e7f394927addaa6071fd0ecc5',1,'813661',1796378348,1796378206,0),('40837621ddc94b1ab982fcaba6bdd04f','tenvoordejoris@gmail.com','Joris ten Voorde','45','30545925','$2y$12$RBlcJwt8.p77UYfUVmFmleTSjee.Q1CxYJ9fi3qIaWfC4xxS9sWTe','/static/assets/images/avatars/user-avatar-pure-sea.png','0aabddd8411844f89f938f012964f06b',3,'551031',1796814008,1796813989,0),('7785dbe50ebe4d53b79d0937156b98ea','vapim53755@costcrown.com','Jesper Kongshaug','45','78475922','$2y$12$QP/8ydg6gTylvxrrFdlbkuRmYDEourA36/f1c7CeHBWKTnZwbbZFC','/static/assets/images/avatars/user-avatar-light-sea.png','c923ea0d2a4646fb82cfb0add0d1ebd4',1,'912187',1796906686,1796906671,0),('7c229f0e0ba449098d7638d8eb7fe184','yogime3401@ertinc.com','Hanne Boel','45','47392243','$2y$12$ya71IkISb5LmjoCjFItP6u93489pP4L5vzqRHbtD/ZLjrLFdm5Mp6','/static/assets/images/avatars/user-avatar-light-sea.png','a40811bb5f854ed3a2cf9ced8390d24e',0,'805086',1796980202,1796979996,0),('bffee98139ef49bda99404e4952fcfca','jorislolking@gmail.com','Claus Boysen','34','12345678','$2y$12$Fkor9V1//da43sWNOaxUVecUAPAg81Bk6daiSb9v5TiFLsxHxFPDi','/static/assets/images/avatars/user-avatar-light-sea.png','24f333ffdb794a38bdbd1e9ba51ac700',0,'952254',1796212281,1796212220,1796901349),('e81318f25fd341fa95d05a47382fbeb5','kakahe5773@costcrown.com','Susanne Mørch Koch','45','58741975','$2y$12$hdqq/n5C6VilIPmS.XjLTeDiQc2agN2M5B5rCWAJEb6GtWmrsp3/G','/static/assets/images/avatars/user-avatar-light-sea.png','d0627ab1941b45d3a3143a12e2c17c23',0,'914808',1796905820,1796905807,0),('f2f85f2f15b0489396a0fa30ac44c792','rowino6262@costcrown.com','Christian Schubert','45','98574923','$2y$12$txu/ZrzDJseJIDVQYf.vLeEMahZDJUH4pqKUyrVM4LGlq0IHwS4Q2','/static/assets/images/avatars/user-avatar-light-sea.png','5b2bbbc50da540c591eafe6f275c3327',1,'208208',1796905615,1796905599,0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ledstrip_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 17:23:03
