-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 29-11-2026 a las 18:44:56
-- Versión del servidor: 8.4.13-0ubuntu0.26.04.2
-- Versión de PHP: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `primitiva`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `blog`
--

CREATE TABLE `blog` (
  `id` int NOT NULL,
  `titulo` text NOT NULL,
  `descripcion` text NOT NULL,
  `palabras_claves` text NOT NULL,
  `logo` text NOT NULL,
  `icono` text NOT NULL,
  `dominio` text NOT NULL,
  `servidor` text NOT NULL,
  `redes_sociales` text NOT NULL,
  `sobre_mi` text NOT NULL,
  `sobre_mi_completo` text NOT NULL,
  `saldominimo` int NOT NULL,
  `rangoanoini` int NOT NULL,
  `rangoanofin` int NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `blog`
--

INSERT INTO `blog` (`id`, `titulo`, `descripcion`, `palabras_claves`, `logo`, `icono`, `dominio`, `servidor`, `redes_sociales`, `sobre_mi`, `sobre_mi_completo`, `saldominimo`, `rangoanoini`, `rangoanofin`, `fecha`, `created_at`, `updated_at`) VALUES
(1, 'Nuestras Apuestas BETA New4', 'Bienvenidos a Nuestras Apuestas: web dedicada al control del grupo de apostantes.', '[\"primitiva\",\"euromillones\"]', 'vistas/img/nuestrasapuestas-logo.svg', 'vistas/img/favicon.ico', 'http://primi_desa_lara/', 'http://primi_desa_lara/cms/public/', '[{\"url\":\"https://www.facebook.com\",\"icono\":\"bi bi-facebook\",\"background\":\"#1475E0\"},{\"url\":\"https://www.instagram.com\",\"icono\":\"bi bi-instagram\",\"background\":\"#B18768\"},{\"url\":\"https://www.twitter.com\",\"icono\":\"bi bi-twitter\",\"background\":\"#00A6FF\"},{\"url\":\"https://www.youtube.com\",\"icono\":\"bi bi-youtube\",\"background\":\"#F95F62\"},{\"url\":\"https://www.linkedin.com\",\"icono\":\"bi bi-linkedin\",\"background\":\"#0077B5\"}]', '<div class=\\\"sobreMi\\\">\\r\\n					\\r\\n					<h4><a href=\\\"http://primi_desa_lara/sobre-mi\\\">Sobre Mi</a></h4><p><img src=\\\"http://primi_desa_lara/cms/public/img/blog/3988c7f88ebcb58c6ce932b957b6f332.jpg\\\" style=\\\"width: 128px;\\\"><br></p>\\r\\n\\r\\n					\\r\\n\\r\\n					<p class=\\\"small\\\">Esto&nbsp; habla sobre mi, cuando escribo en este blog.</p>\\r\\n\\r\\n				</div>', '<div> <h1>Sobre Mi</h1><p><img src=\\\"http://primi_desa_lara/cms/public/img/blog/ec5decca5ed3d6b8079e2e7e7bacc9f2.png\\\" style=\\\"width: 444.5px;\\\"><br></p>  	<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Rerum odio, eos architecto atque numquam alias laboriosam minima beatae consectetur.  	Lorem ipsum dolor sit amet, consectetur adipisicing elit. Reprehenderit culpa mollitia cupiditate natus iusto! Commodi odio ipsum modi nesciunt pariatur quod aut aliquid sint repellendus, deleniti, possimus, expedita qui ad.</p>  	<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Rerum odio, eos architecto atque numquam alias laboriosam minima beatae consectetur.  	Lorem ipsum dolor sit amet, consectetur adipisicing elit. Reprehenderit culpa mollitia cupiditate natus iusto! Commodi odio ipsum modi nesciunt pariatur quod aut aliquid sint repellendus, deleniti, possimus, expedita qui ad.</p>  </div>', 3, 2003, 2026, '2026-11-29 11:52:23', '0000-00-00 00:00:00', '2026-11-29 11:52:23');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
