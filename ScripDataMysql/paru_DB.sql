SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `paru_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `paru_db`;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- 1. TABLA USUARIOS (Login administrativo)
-- --------------------------------------------------------
CREATE TABLE `usuarios` (
  `idusuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL DEFAULT 'Administrador',
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuarios` (`nombre`, `correo`, `password`, `rol`, `estado`) VALUES
('Administrador Parú', 'admin', '1234', 'Administrador', 'Activo');

-- --------------------------------------------------------
-- 2. TABLA CLIENTES
-- --------------------------------------------------------
CREATE TABLE `cliente` (
  `idcliente` int(11) NOT NULL AUTO_INCREMENT,
  `dni` varchar(8) DEFAULT NULL,
  `nombres` varchar(200) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `fechasistema` date NOT NULL DEFAULT (CURRENT_DATE),
  `estadocliente` int(2) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idcliente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 3. TABLA SEDES Y HORARIOS (6 sedes, 12:00 PM a 10:00 PM)
-- --------------------------------------------------------
CREATE TABLE `horarios` (
  `idhorario` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(30) NOT NULL UNIQUE,
  `sede` varchar(100) NOT NULL,
  `apertura` varchar(10) NOT NULL DEFAULT '12:00',
  `cierre` varchar(10) NOT NULL DEFAULT '22:00',
  `abierto` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idhorario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `horarios` (`slug`, `sede`, `apertura`, `cierre`, `abierto`) VALUES
('callao', 'Callao', '12:00', '22:00', 1),
('smp', 'San Martin de Porres', '12:00', '22:00', 1),
('lima', 'Lima', '12:00', '22:00', 1),
('surco', 'Santiago de Surco', '12:00', '22:00', 1),
('san-isidro', 'San Isidro', '12:00', '22:00', 1),
('la-molina', 'La Molina', '12:00', '22:00', 1);

-- --------------------------------------------------------
-- 4. TABLA MESAS (14 mesas por sede = 84 mesas en total)
-- --------------------------------------------------------
CREATE TABLE `mesa` (
  `idmesa` int(11) NOT NULL AUTO_INCREMENT,
  `idhorario` int(11) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `zona` varchar(80) NOT NULL,
  `capacidad` int(2) NOT NULL,
  `detalle_capacidad` varchar(50) DEFAULT '',
  `estado` varchar(30) NOT NULL DEFAULT 'Disponible',
  PRIMARY KEY (`idmesa`),
  FOREIGN KEY (`idhorario`) REFERENCES `horarios`(`idhorario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `mesa` (`idhorario`, `codigo`, `zona`, `capacidad`, `detalle_capacidad`, `estado`)
SELECT h.idhorario, m.codigo, m.zona, m.capacidad, m.detalle_capacidad, m.estado
FROM `horarios` h
CROSS JOIN (
  SELECT 'Mesa 01' AS codigo, 'Salón Principal' AS zona, 2 AS capacidad, '' AS detalle_capacidad, 'Disponible' AS estado UNION ALL
  SELECT 'Mesa 02', 'Salón Principal', 2, '', 'Disponible' UNION ALL
  SELECT 'Mesa 03', 'Salón Principal', 4, '', 'Reservada' UNION ALL
  SELECT 'Mesa 04', 'Salón Principal', 4, '', 'Disponible' UNION ALL
  SELECT 'Mesa 05', 'Salón Principal', 6, '', 'Disponible' UNION ALL
  SELECT 'Mesa 06', 'Salón Principal', 6, '', 'Reservada' UNION ALL
  SELECT 'Mesa 07', 'Terraza', 2, '', 'Disponible' UNION ALL
  SELECT 'Mesa 08', 'Terraza', 2, '', 'Disponible' UNION ALL
  SELECT 'Mesa 09', 'Terraza', 4, '', 'Reservada' UNION ALL
  SELECT 'Mesa 10', 'Terraza', 4, '', 'Disponible' UNION ALL
  SELECT 'Mesa 11', 'Terraza', 8, 'Familiar', 'Disponible' UNION ALL
  SELECT 'Mesa 12', 'Zona VIP', 2, 'Pareja', 'Disponible' UNION ALL
  SELECT 'Mesa 13', 'Zona VIP', 4, '', 'Reservada' UNION ALL
  SELECT 'Mesa 14', 'Zona VIP', 6, 'Lounge', 'Disponible'
) AS m
ORDER BY h.idhorario, m.codigo;

-- --------------------------------------------------------
-- 5. TABLA PLATOS (Los 28 platos iniciales de Parú)
-- --------------------------------------------------------
CREATE TABLE `platos` (
  `idplato` int(11) NOT NULL AUTO_INCREMENT,
  `nombreplato` varchar(150) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `precio` decimal(8,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `estadoplato` int(2) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idplato`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `platos` (`nombreplato`, `categoria`, `precio`, `descripcion`, `imagen`, `estadoplato`) VALUES
('BIFE CHORIZO', 'espadas1', 84.00, '', '/img/bife chorizo.jpg', 1),
('PICAÑA', 'espadas1', 85.00, '', '/img/picaña.jpg', 1),
('CUADRIL', 'espadas1', 66.00, '', '/img/cuadril.jpg', 1),
('RIB EYE', 'espadas1', 138.00, '', '/img/rib eye.jpg', 1),
('PICAÑA + ENTRAÑA', 'espadas2', 162.00, '', '/img/duo 1.jpg', 1),
('PICAÑA + BIFE ANGOSTO', 'espadas2', 166.00, '', '/img/duo 2.jpg', 1),
('CUADRIL + BIFE ANGOSTO', 'espadas2', 142.00, '', '/img/duo 3.jpg', 1),
('BIFE ANCHO + BIFE ANGOSTO', 'espadas2', 166.00, '', '/img/duo 4.jpg', 1),
('+ PICAÑA + ENTRAÑA + BIFE ANGOSTO', 'espadas3', 238.00, '', '/img/trio 1.jpg', 1),
('+ BIFE ANCHO + CUADRIL + BIFE ANGOSTO', 'espadas3', 224.00, '', '/img/trio 2.jpg', 1),
('+ PICAÑA + BIFE ANCHO + BIFE ANGOSTO', 'espadas3', 243.00, '', '/img/trio 3.jpg', 1),
('+ CUADRIL + PICAÑA + BIFE ANGOSTO', 'espadas3', 224.00, '', '/img/trio 4.jpg', 1),
('CHAMPIÑONES RELLENOS', 'piqueos', 30.00, 'Champiñones horneados, rellenos con jamón, perejil y queso parmesano.', '/img/champiñones rellenos.jpg', 1),
('CHAMPIÑONES CON SALSA PARRILLERA', 'piqueos', 25.00, 'Champiñones con salsa parrillera.', '/img/champiñones con salsa parrillera.jpg', 1),
('ANTICUCHO DE LOMO FINO', 'piqueos', 52.00, 'Trozos de Lomo fino marinado en salsa anticuchera a la parrilla.', '/img/lomo fino a la parrilla.jpg', 1),
('ROLL BEEF', 'piqueos', 30.00, 'Trozos de carne salteada envueltos en pasta al huevo.', '/img/trozos salteados.jpg', 1),
('GRILL SALAD', 'ensaladas', 20.00, 'Lechuga americana con tomates, aros de cebolla, rabanito y palta.', '/img/Grill salad.jpg', 1),
('PARÚ CAESAR', 'ensaladas', 34.00, 'Pechuga a la parrilla, pecanas acarameladas, croutones, arúgula, lechuga orgánica, tomate y vinagreta.', '/img/Paru caesar.jpg', 1),
('CARLOTTA GRILL', 'ensaladas', 36.00, 'Pechuga crocante, lechuga americana, tomate, palta, espinaca, queso fresco, aros de cebolla blanca y salsa de la casa.', '/img/carlota grill.jpg', 1),
('CRISPY CHICKEN', 'ensaladas', 30.00, 'Lechuga orgánica, arúgula, espinaca, láminas de palta, jamón inglés, queso dambo, pechuga a la parrilla y vinagreta.', '/img/cryspi chiken.jpg', 1),
('PARÚ PUNCH', 'cocteles', 36.00, 'Atrevida mezcla de piña, maracuyá, naranja y chicha morada, vino tinto, pisco y hielo.', '/img/coctel 1.jpg', 1),
('PUNCH COLORADO', 'cocteles', 36.00, 'Dulce mix de cranberry, piña, maracuyá, base de pisco y hielo.', '/img/coctel 2.jpg', 1),
('PARÚ MORENO', 'cocteles', 36.00, 'Aromática mezcla de cítricos, hierbas y fruto seco, ron, fernet y hielo.', '/img/coctel 3.jpg', 1),
('FERNETCHAYA', 'cocteles', 36.00, 'Amaderada mezcla con zumo de maracuyá, cranberry, naranja, fernet y pisco con hielo.', '/img/coctel 4.jpg', 1),
('LIMONADA DE CAMU CAMU', 'bebidas', 12.00, '', '/img/bebida 1.jpg', 1),
('ZUMOS NATURALES', 'bebidas', 14.00, '', '/img/bebida 2.jpg', 1),
('LIMONADA FROZEN', 'bebidas', 12.00, '', '/img/bebida 3.jpg', 1),
('MARACUYÁ', 'bebidas', 10.00, '', '/img/bebida 4.jpg', 1);

-- --------------------------------------------------------
-- 6. TABLA RESERVAS
-- --------------------------------------------------------
CREATE TABLE `reserva` (
  `idreserva` int(11) NOT NULL AUTO_INCREMENT,
  `idcliente` int(11) NOT NULL,
  `idhorario` int(11) NOT NULL,
  `idmesa` int(11) DEFAULT NULL,
  `fechareserva` date NOT NULL,
  `horainicio` varchar(20) NOT NULL,
  `cantidadpersonas` int(2) NOT NULL,
  `motivo` varchar(200) DEFAULT '',
  `tipopago` varchar(50) DEFAULT 'Por definir',
  `fechasistema` date NOT NULL DEFAULT (CURRENT_DATE),
  `estadoreserva` varchar(30) NOT NULL DEFAULT 'Pendiente',
  PRIMARY KEY (`idreserva`),
  FOREIGN KEY (`idcliente`) REFERENCES `cliente`(`idcliente`),
  FOREIGN KEY (`idhorario`) REFERENCES `horarios`(`idhorario`),
  FOREIGN KEY (`idmesa`) REFERENCES `mesa`(`idmesa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 7. PROCEDIMIENTO ALMACENADO (Estilo clase del profesor)
-- --------------------------------------------------------
DROP PROCEDURE IF EXISTS `Listareservas`;
DELIMITER $$
CREATE PROCEDURE `Listareservas` ()
BEGIN
  SELECT 
    r.idreserva,
    r.fechareserva,
    c.nombres AS cliente,
    c.telefono,
    h.sede,
    m.codigo AS mesa,
    r.horainicio,
    r.cantidadpersonas,
    r.motivo,
    r.tipopago,
    r.estadoreserva
  FROM reserva r
  INNER JOIN cliente c ON r.idcliente = c.idcliente
  INNER JOIN horarios h ON r.idhorario = h.idhorario
  LEFT JOIN mesa m ON r.idmesa = m.idmesa
  ORDER BY r.fechareserva DESC, r.horainicio ASC;
END$$
DELIMITER ;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;