-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.32-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.6.0.6765
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para wordle_game
CREATE DATABASE IF NOT EXISTS `wordle_game` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `wordle_game`;

-- Volcando estructura para tabla wordle_game.palabras
CREATE TABLE IF NOT EXISTS `palabras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `palabra` varchar(5) NOT NULL,
  `usada` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla wordle_game.palabras: ~41 rows (aproximadamente)
INSERT INTO `palabras` (`id`, `palabra`, `usada`) VALUES
	(1, 'perro', 0),
	(2, 'gatos', 1),
	(3, 'luzco', 1),
	(4, 'moler', 0),
	(5, 'techo', 0),
	(6, 'salta', 0),
	(7, 'freno', 0),
	(8, 'lapiz', 1),
	(9, 'bajar', 0),
	(10, 'nieve', 0),
	(11, 'corro', 1),
	(12, 'mares', 0),
	(13, 'fluir', 1),
	(14, 'campe', 0),
	(15, 'ojera', 0),
	(16, 'tigre', 0),
	(17, 'zorro', 0),
	(18, 'huevo', 1),
	(19, 'llama', 0),
	(20, 'avena', 0),
	(21, 'banco', 0),
	(22, 'corte', 0),
	(23, 'fuego', 0),
	(24, 'piano', 0),
	(25, 'raton', 0),
	(26, 'mujer', 0),
	(27, 'silla', 0),
	(28, 'cielo', 0),
	(29, 'tinta', 0),
	(30, 'quien', 1),
	(31, 'perla', 0),
	(32, 'sonar', 0),
	(33, 'juego', 0),
	(34, 'luzca', 0),
	(36, 'hojas', 1),
	(37, 'marzo', 0),
	(38, 'sueño', 0),
	(39, 'carta', 0),
	(40, 'plato', 0),
	(41, 'donde', 0);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
