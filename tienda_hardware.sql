-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-01-2026 a las 20:56:55
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `tienda_hardware`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `imagen` varchar(255) NOT NULL,
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `categoria`, `imagen`, `stock`) VALUES
(1, 'Procesador Intel Core i9-14900K', 1300000.00, 'cpu', 'assets/img/uploads/1768425080_intel-core-i9-14900k.png', 0),
(2, 'Placa de Video ASUS ROG Strix RTX 4080', 3800000.00, 'gpu', 'assets/img/uploads/1768425184_asus-rog-strix-rtx-4080.png', 0),
(3, 'Motherboard MSI MAG Z790 Tomahawk', 540000.00, 'mother', 'assets/img/uploads/1768425263_msi-mag-z790-tomahawk.png', 0),
(4, 'Memoria RAM Kingston Fury 32GB DDR5', 1000000.00, 'ram', 'assets/img/uploads/1768425337_kingston-fury-32-gb-ddr5.png', 0),
(5, 'Disco SSD Samsung 990 Pro 1TB NVMe', 400000.00, 'ssd', 'assets/img/uploads/1768425425_ssd-samsung-990-pro-1tb-nvme.png', 0),
(6, 'Fuente Corsair RM850e 80 Plus Gold', 220000.00, 'fuente', 'assets/img/uploads/1768425562_corsair-rm850-80-plus-gold.avif', 0),
(7, 'Gabinete NZXT H7 Flow', 470000.00, 'gabinete', 'assets/img/uploads/1768425686_nzxt-h7-flow.png', 0),
(8, 'Water Cooling Cooler Master MasterLiquid 360', 180000.00, 'cooling', 'assets/img/uploads/1768425788_watercooler-master-master-liquid-360.png', 0),
(9, 'Monitor Gamer LG UltraGear - 24\" FHD 1ms 144Hz', 220000.00, 'monitores', 'assets/img/uploads/1768426096_Monitor-Gamer-LG-UltraGear-24-1ms-144Hz.png', 0),
(10, 'Teclado Mecánico Razer BlackWidow V4', 320000.00, 'perifericos', 'assets/img/uploads/1768426206_teclado-mecanico-razer-blackwidow-v4.png', 0),
(11, 'Mouse Logitech G Pro X Superlight', 140000.00, 'perifericos', 'assets/img/uploads/1768426291_pro-x-superlight.png', 0),
(12, 'Auriculares HyperX Cloud II Wireless', 270000.00, 'perifericos', 'assets/img/uploads/1768426469_HyperX-Cloud-Wireless.png', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
