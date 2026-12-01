/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for osx10.20 (arm64)
--
-- Host: localhost    Database: pharmacy_portal_db
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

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
-- Temporary table structure for view `lowinventory`
--

DROP TABLE IF EXISTS `lowinventory`;
/*!50001 DROP VIEW IF EXISTS `lowinventory`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `lowinventory` AS SELECT
 NULL AS `medicationId`,
 NULL AS `medicationName`,
 NULL AS `dosage`,
 NULL AS `quantityAvailable` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `medicationinventoryview`
--

DROP TABLE IF EXISTS `medicationinventoryview`;
/*!50001 DROP VIEW IF EXISTS `medicationinventoryview`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `medicationinventoryview` AS SELECT
 NULL AS `medicationId`,
 NULL AS `medicationName`,
 NULL AS `dosage`,
 NULL AS `manufacturer`,
 NULL AS `price`,
 NULL AS `quantityAvailable`,
 NULL AS `lastUpdated` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `patientprescriptionsummaryview`
--

DROP TABLE IF EXISTS `patientprescriptionsummaryview`;
/*!50001 DROP VIEW IF EXISTS `patientprescriptionsummaryview`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `patientprescriptionsummaryview` AS SELECT
 NULL AS `userId`,
 NULL AS `userName`,
 NULL AS `prescriptionId`,
 NULL AS `medicationName`,
 NULL AS `prescribedDate`,
 NULL AS `dosageInstructions`,
 NULL AS `quantity`,
 NULL AS `refillCount` */;
SET character_set_client = @saved_cs_client;

--
-- Final view structure for view `lowinventory`
--

/*!50001 DROP VIEW IF EXISTS `lowinventory`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013  SQL SECURITY DEFINER */
/*!50001 VIEW `lowinventory` AS select `m`.`medicationId` AS `medicationId`,`m`.`medicationName` AS `medicationName`,`m`.`dosage` AS `dosage`,`i`.`quantityAvailable` AS `quantityAvailable` from (`medications` `m` join `inventory` `i` on(`m`.`medicationId` = `i`.`medicationId`)) where `i`.`quantityAvailable` < 10 */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `medicationinventoryview`
--

/*!50001 DROP VIEW IF EXISTS `medicationinventoryview`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013  SQL SECURITY DEFINER */
/*!50001 VIEW `medicationinventoryview` AS select `m`.`medicationId` AS `medicationId`,`m`.`medicationName` AS `medicationName`,`m`.`dosage` AS `dosage`,`m`.`manufacturer` AS `manufacturer`,`m`.`price` AS `price`,`i`.`quantityAvailable` AS `quantityAvailable`,`i`.`lastUpdated` AS `lastUpdated` from (`medications` `m` join `inventory` `i` on(`m`.`medicationId` = `i`.`medicationId`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `patientprescriptionsummaryview`
--

/*!50001 DROP VIEW IF EXISTS `patientprescriptionsummaryview`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013  SQL SECURITY DEFINER */
/*!50001 VIEW `patientprescriptionsummaryview` AS select `u`.`userId` AS `userId`,`u`.`userName` AS `userName`,`p`.`prescriptionId` AS `prescriptionId`,`m`.`medicationName` AS `medicationName`,`p`.`prescribedDate` AS `prescribedDate`,`p`.`dosageInstructions` AS `dosageInstructions`,`p`.`quantity` AS `quantity`,`p`.`refillCount` AS `refillCount` from ((`users` `u` join `prescriptions` `p` on(`u`.`userId` = `p`.`userId`)) join `medications` `m` on(`p`.`medicationId` = `m`.`medicationId`)) where `u`.`userType` = 'patient' */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30 19:17:45
