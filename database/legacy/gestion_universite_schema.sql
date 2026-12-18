/*M!999999\- enable the sandbox mode */ 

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
DROP TABLE IF EXISTS `anneeuniv`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `anneeuniv` (
  `AnneeUniv` varchar(9) NOT NULL,
  PRIMARY KEY (`AnneeUniv`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_log` (
  `IdLog` int(11) NOT NULL AUTO_INCREMENT,
  `IdUGU` int(11) DEFAULT NULL,
  `Action` varchar(50) NOT NULL,
  `Cible` varchar(100) DEFAULT NULL,
  `Details` text DEFAULT NULL,
  `IpAddress` varchar(45) DEFAULT NULL,
  `DateLog` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`IdLog`),
  KEY `idx_audit_user` (`IdUGU`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`IdUGU`) REFERENCES `utilisateur` (`IdUGU`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `classe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `classe` (
  `CodeNiveau` varchar(5) NOT NULL,
  `CodeMention` varchar(5) NOT NULL,
  PRIMARY KEY (`CodeNiveau`,`CodeMention`),
  KEY `fk_classe_mention` (`CodeMention`),
  CONSTRAINT `fk_classe_mention` FOREIGN KEY (`CodeMention`) REFERENCES `mention` (`CodeMention`) ON UPDATE CASCADE,
  CONSTRAINT `fk_classe_niveau` FOREIGN KEY (`CodeNiveau`) REFERENCES `niveau` (`CodeNiveau`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `controle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `controle` (
  `CodeExam` varchar(50) NOT NULL,
  `NumEtu` int(11) NOT NULL,
  `Note` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`CodeExam`,`NumEtu`),
  KEY `idx_controle_etu` (`NumEtu`),
  CONSTRAINT `fk_controle_etu` FOREIGN KEY (`NumEtu`) REFERENCES `etudiant` (`NumEtu`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_controle_exam` FOREIGN KEY (`CodeExam`) REFERENCES `examen` (`CodeExam`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `emploi_du_temps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `emploi_du_temps` (
  `IdSeance` int(11) NOT NULL AUTO_INCREMENT,
  `CodeNiveau` varchar(5) NOT NULL,
  `CodeMention` varchar(5) NOT NULL,
  `CodeMatiere` varchar(10) NOT NULL,
  `IdProf` int(11) DEFAULT NULL,
  `JourSemaine` enum('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi') NOT NULL,
  `HeureDebut` time NOT NULL,
  `HeureFin` time NOT NULL,
  `Salle` varchar(30) DEFAULT NULL,
  `AnneeUniv` varchar(9) NOT NULL,
  PRIMARY KEY (`IdSeance`),
  KEY `idx_edt_classe` (`CodeNiveau`,`CodeMention`),
  KEY `fk_edt_matiere` (`CodeMatiere`),
  KEY `fk_edt_prof` (`IdProf`),
  KEY `fk_edt_annee` (`AnneeUniv`),
  CONSTRAINT `fk_edt_annee` FOREIGN KEY (`AnneeUniv`) REFERENCES `anneeuniv` (`AnneeUniv`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_edt_classe` FOREIGN KEY (`CodeNiveau`, `CodeMention`) REFERENCES `classe` (`CodeNiveau`, `CodeMention`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_edt_matiere` FOREIGN KEY (`CodeMatiere`) REFERENCES `matiere` (`CodeMatiere`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_edt_prof` FOREIGN KEY (`IdProf`) REFERENCES `professeur` (`IdProf`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `enseigner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `enseigner` (
  `IdProf` int(11) NOT NULL,
  `CodeMatiere` varchar(10) NOT NULL,
  `AnneeUniv` varchar(9) NOT NULL,
  PRIMARY KEY (`IdProf`,`CodeMatiere`,`AnneeUniv`),
  KEY `fk_ens_mat` (`CodeMatiere`),
  KEY `fk_ens_annee` (`AnneeUniv`),
  CONSTRAINT `fk_ens_annee` FOREIGN KEY (`AnneeUniv`) REFERENCES `anneeuniv` (`AnneeUniv`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ens_mat` FOREIGN KEY (`CodeMatiere`) REFERENCES `matiere` (`CodeMatiere`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ens_prof` FOREIGN KEY (`IdProf`) REFERENCES `professeur` (`IdProf`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `etudiant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `etudiant` (
  `NumEtu` int(11) NOT NULL AUTO_INCREMENT,
  `NomEtu` varchar(50) NOT NULL,
  `PrenomEtu` varchar(60) NOT NULL,
  `DateNaiss` date DEFAULT NULL,
  `CinEtu` varchar(20) DEFAULT NULL,
  `SexeEtu` enum('Masculin','Feminin') NOT NULL,
  `NationEtu` varchar(30) NOT NULL DEFAULT 'Malagasy',
  `TelEtu` varchar(20) DEFAULT NULL,
  `AdresseEtu` varchar(100) DEFAULT NULL,
  `EmailEtu` varchar(100) DEFAULT NULL,
  `DateInscr` date DEFAULT NULL,
  `AnneeUniv` varchar(9) DEFAULT NULL,
  `CodeNiveau` varchar(5) NOT NULL,
  `CodeMention` varchar(5) NOT NULL,
  PRIMARY KEY (`NumEtu`),
  KEY `idx_etudiant_classe` (`CodeNiveau`,`CodeMention`),
  KEY `idx_etudiant_annee` (`AnneeUniv`),
  CONSTRAINT `fk_etudiant_annee` FOREIGN KEY (`AnneeUniv`) REFERENCES `anneeuniv` (`AnneeUniv`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_etudiant_classe` FOREIGN KEY (`CodeNiveau`, `CodeMention`) REFERENCES `classe` (`CodeNiveau`, `CodeMention`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `examen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `examen` (
  `CodeExam` varchar(50) NOT NULL,
  `CodeNiveau` varchar(5) NOT NULL,
  `CodeMention` varchar(5) NOT NULL,
  `CodeMatiere` varchar(10) NOT NULL,
  `DateExam` date NOT NULL,
  PRIMARY KEY (`CodeExam`),
  KEY `idx_exam_matiere` (`CodeMatiere`),
  KEY `idx_exam_classe` (`CodeNiveau`,`CodeMention`),
  CONSTRAINT `fk_exam_classe` FOREIGN KEY (`CodeNiveau`, `CodeMention`) REFERENCES `classe` (`CodeNiveau`, `CodeMention`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_exam_matiere` FOREIGN KEY (`CodeMatiere`) REFERENCES `matiere` (`CodeMatiere`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `matiere`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `matiere` (
  `CodeMatiere` varchar(10) NOT NULL,
  `NomMatiere` varchar(100) NOT NULL,
  `CoeffMatiere` int(11) NOT NULL DEFAULT 1,
  `CodeNiveau` varchar(5) NOT NULL,
  `CodeMention` varchar(5) NOT NULL,
  PRIMARY KEY (`CodeMatiere`),
  KEY `idx_matiere_classe` (`CodeNiveau`,`CodeMention`),
  CONSTRAINT `fk_matiere_classe` FOREIGN KEY (`CodeNiveau`, `CodeMention`) REFERENCES `classe` (`CodeNiveau`, `CodeMention`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mention`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mention` (
  `CodeMention` varchar(5) NOT NULL,
  `NomMention` varchar(100) NOT NULL,
  PRIMARY KEY (`CodeMention`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `niveau`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `niveau` (
  `NumNiveau` int(11) NOT NULL,
  `CodeNiveau` varchar(5) NOT NULL,
  `NomNiveau` varchar(50) NOT NULL,
  `NomCycle` varchar(50) NOT NULL,
  PRIMARY KEY (`NumNiveau`),
  UNIQUE KEY `uk_code_niveau` (`CodeNiveau`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notification`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification` (
  `IdNotif` int(11) NOT NULL AUTO_INCREMENT,
  `IdUGU` int(11) NOT NULL,
  `Message` varchar(255) NOT NULL,
  `TypeNotif` enum('info','warning','success','danger') NOT NULL DEFAULT 'info',
  `Lu` tinyint(1) NOT NULL DEFAULT 0,
  `DateCreation` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`IdNotif`),
  KEY `idx_notif_user` (`IdUGU`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`IdUGU`) REFERENCES `utilisateur` (`IdUGU`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `presence`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presence` (
  `IdPresence` int(11) NOT NULL AUTO_INCREMENT,
  `NumEtu` int(11) NOT NULL,
  `IdSeance` int(11) NOT NULL,
  `DatePresence` date NOT NULL,
  `Statut` enum('Present','Absent','Excuse') NOT NULL DEFAULT 'Present',
  `Motif` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`IdPresence`),
  KEY `idx_presence_seance` (`IdSeance`,`DatePresence`),
  KEY `fk_presence_etu` (`NumEtu`),
  CONSTRAINT `fk_presence_etu` FOREIGN KEY (`NumEtu`) REFERENCES `etudiant` (`NumEtu`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_presence_seance` FOREIGN KEY (`IdSeance`) REFERENCES `emploi_du_temps` (`IdSeance`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `professeur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `professeur` (
  `IdProf` int(11) NOT NULL AUTO_INCREMENT,
  `NomProf` varchar(50) NOT NULL,
  `PrenomProf` varchar(60) NOT NULL,
  `EmailProf` varchar(100) DEFAULT NULL,
  `TelProf` varchar(20) DEFAULT NULL,
  `GradeProf` varchar(50) DEFAULT 'Enseignant',
  `SpecialiteProf` varchar(100) DEFAULT NULL,
  `DateRecrutement` date DEFAULT NULL,
  PRIMARY KEY (`IdProf`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `utilisateur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilisateur` (
  `IdUGU` int(11) NOT NULL AUTO_INCREMENT,
  `NomCGU` varchar(30) NOT NULL,
  `MdpCGU` varchar(255) NOT NULL,
  `RoleUGU` varchar(50) NOT NULL,
  `AbrRole` varchar(10) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `DateCreation` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`IdUGU`),
  UNIQUE KEY `uk_nom_cgu` (`NomCGU`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

