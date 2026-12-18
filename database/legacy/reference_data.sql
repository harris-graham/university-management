/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `niveau` WRITE;
/*!40000 ALTER TABLE `niveau` DISABLE KEYS */;
INSERT INTO `niveau` (`NumNiveau`, `CodeNiveau`, `NomNiveau`, `NomCycle`) VALUES (1,'L1','Première année Licence','Licence'),
(2,'L2','Deuxième année Licence','Licence'),
(3,'L3','Troisième année Licence','Licence'),
(4,'M1','Première année Master','Master'),
(5,'M2','Deuxième année Master','Master');
/*!40000 ALTER TABLE `niveau` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `mention` WRITE;
/*!40000 ALTER TABLE `mention` DISABLE KEYS */;
INSERT INTO `mention` (`CodeMention`, `NomMention`) VALUES ('GB','Gestion des Entreprises et du Commerce'),
('GF','Gestion Financière et Comptable'),
('IG','Informatique de Gestion');
/*!40000 ALTER TABLE `mention` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `classe` WRITE;
/*!40000 ALTER TABLE `classe` DISABLE KEYS */;
INSERT INTO `classe` (`CodeNiveau`, `CodeMention`) VALUES ('L1','GB'),
('L1','GF'),
('L1','IG'),
('L2','GB'),
('L2','GF'),
('L2','IG'),
('L3','GB'),
('L3','GF'),
('L3','IG'),
('M1','GB'),
('M1','GF'),
('M1','IG'),
('M2','GB'),
('M2','GF'),
('M2','IG');
/*!40000 ALTER TABLE `classe` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `anneeuniv` WRITE;
/*!40000 ALTER TABLE `anneeuniv` DISABLE KEYS */;
INSERT INTO `anneeuniv` (`AnneeUniv`) VALUES ('2023-2024'),
('2024-2025'),
('2025-2026');
/*!40000 ALTER TABLE `anneeuniv` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

