-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 29-08-2025 a las 14:35:30
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cenachero`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `author`
--

CREATE TABLE `author` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` longtext DEFAULT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `category`
--

INSERT INTO `category` (`id`, `name`, `slug`) VALUES
(1, 'Académicas', 'academica'),
(2, 'Opinión', 'opinion'),
(3, 'Artísticas', 'artistica'),
(4, 'Documentales', 'documental');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `publication_id` int(11) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20250821123400', '2025-08-21 12:36:24', 282);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maquetacion`
--

CREATE TABLE `maquetacion` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `uploaded_by_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `pdf_url` varchar(255) NOT NULL,
  `uploaded_at` datetime NOT NULL,
  `type` varchar(50) NOT NULL,
  `valid_from` datetime DEFAULT NULL,
  `valid_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `newsletter_subscription`
--

CREATE TABLE `newsletter_subscription` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subscribed_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_token`
--

CREATE TABLE `password_reset_token` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publication`
--

CREATE TABLE `publication` (
  `id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `visibility` varchar(30) NOT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `updated_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `category` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publication_academica`
--

CREATE TABLE `publication_academica` (
  `id` int(11) NOT NULL,
  `descripcion_interna` longtext NOT NULL,
  `texto_inicial` longtext NOT NULL,
  `texto1` longtext NOT NULL,
  `texto2` longtext NOT NULL,
  `texto3` longtext NOT NULL,
  `texto4` longtext NOT NULL,
  `texto5` longtext NOT NULL,
  `imagen1` varchar(255) DEFAULT NULL,
  `imagen2` varchar(255) DEFAULT NULL,
  `imagen3` varchar(255) DEFAULT NULL,
  `imagen4` varchar(255) DEFAULT NULL,
  `imagen5` varchar(255) DEFAULT NULL,
  `video_exclusivo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publication_artistica`
--

CREATE TABLE `publication_artistica` (
  `id` int(11) NOT NULL,
  `descripcion_interna` longtext NOT NULL,
  `texto_inicial` longtext NOT NULL,
  `texto1` longtext NOT NULL,
  `imagen1` varchar(255) DEFAULT NULL,
  `video_exclusivo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publication_documental`
--

CREATE TABLE `publication_documental` (
  `id` int(11) NOT NULL,
  `descripcion_interna` longtext NOT NULL,
  `texto_inicial` longtext NOT NULL,
  `texto1` longtext NOT NULL,
  `imagen1` varchar(255) DEFAULT NULL,
  `video_exclusivo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publication_opinion`
--

CREATE TABLE `publication_opinion` (
  `id` int(11) NOT NULL,
  `descripcion_interna` longtext NOT NULL,
  `texto_inicial` longtext NOT NULL,
  `texto1` longtext NOT NULL,
  `texto2` longtext NOT NULL,
  `texto3` longtext NOT NULL,
  `imagen1` varchar(255) DEFAULT NULL,
  `imagen2` varchar(255) DEFAULT NULL,
  `imagen3` varchar(255) DEFAULT NULL,
  `video_exclusivo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `refresh_tokens`
--

CREATE TABLE `refresh_tokens` (
  `refresh_token` varchar(255) NOT NULL,
  `username` varchar(180) NOT NULL,
  `valid` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subscription_plan`
--

CREATE TABLE `subscription_plan` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_percent` int(11) NOT NULL,
  `subscription_interval` varchar(20) NOT NULL,
  `description` longtext DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `duration_in_days` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `subscription_plan`
--

INSERT INTO `subscription_plan` (`id`, `category_id`, `name`, `price`, `discount_percent`, `subscription_interval`, `description`, `type`, `duration_in_days`, `is_active`) VALUES
(1, 1, 'Académicas', 14.99, 0, 'MONTHLY', NULL, 'CATEGORY', 30, 1),
(2, 2, 'Opinión', 6.99, 0, 'MONTHLY', NULL, 'CATEGORY', 30, 1),
(3, 3, 'Artísticas', 6.99, 0, 'MONTHLY', NULL, 'CATEGORY', 30, 1),
(4, 4, 'Documentales', 17.99, 0, 'MONTHLY', NULL, 'CATEGORY', 30, 1),
(5, NULL, 'Plan Único', 5.00, 0, 'MONTHLY', NULL, 'TRIAL', 30, 1),
(6, NULL, 'Plan Total', 110.00, 30, 'MONTHLY', NULL, 'PREMIUM', 30, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`roles`)),
  `is_active` tinyint(1) NOT NULL,
  `token_version` int(11) NOT NULL,
  `last_login` datetime DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `updated_at` datetime DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`, `roles`, `is_active`, `token_version`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Normalito', 'normal@correo.com', '$2y$13$1Hs8G0J7CJOeHLRd.6UBXedj2rn3V2zz6x0cwDcea/YioYilu9lha', '[\"ROLE_USER\"]', 1, 1, NULL, '2025-08-21 12:36:33', NULL),
(2, 'AdminMaster', 'admin@correo.com', '$2y$13$P7sJMl3RN/lvNatal9jBT.7qGqi/Dk7u7/UZyuLDCmtVuVoAI8YCK', '[\"ROLE_ADMIN\"]', 1, 1, NULL, '2025-08-21 12:36:33', NULL),
(3, 'Pro1', 'pro1@correo.com', '$2y$13$VqvKSvKHfmZR0L5ndC7qeeDcVM8XAr1qMeLrx54aqCLqRvZwmERHK', '[\"ROLE_PRO\"]', 1, 1, NULL, '2025-08-21 12:36:33', NULL),
(4, 'Pro2', 'pro2@correo.com', '$2y$13$.Nyr9HOqUsOo2hMiq4DX8OZapyEsWNGdL/aAYQ2hls.BYWiEU2B3C', '[\"ROLE_PRO\"]', 1, 1, NULL, '2025-08-21 12:36:34', NULL),
(5, 'Pro3', 'pro3@correo.com', '$2y$13$aplN0YzIWgW.9x8ljbXaQuerU8lhlZs5UZR/ihnLBmyYHMu06f1vK', '[\"ROLE_PRO\"]', 1, 1, NULL, '2025-08-21 12:36:34', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_subscription`
--

CREATE TABLE `user_subscription` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `started_at` datetime NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `video`
--

CREATE TABLE `video` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `youtube_url` longtext NOT NULL,
  `description` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `video`
--

INSERT INTO `video` (`id`, `title`, `youtube_url`, `description`, `created_at`) VALUES
(1, 'Cómo funciona la energía solar', 'https://www.youtube.com/watch?v=Ejzj3zGvJxY', 'Este video explica de forma sencilla cómo se genera electricidad a partir del sol.', '2025-08-27 06:54:36'),
(2, 'Huella de carbono: todo lo que necesitas saber', 'https://www.youtube.com/watch?v=_S39mSQliY0', 'Explora cómo el gas natural puede ayudar a reducir la huella de carbono y qué alternativas existen.', '2025-08-27 06:56:52'),
(3, 'HUELLA DE CARBONO: Qué es y cómo REDUCIRLA', 'https://www.youtube.com/watch?v=KJgGfY5PACM', 'Consejos prácticos para reducir tu impacto ambiental en el día a día.', '2025-08-27 06:57:00'),
(4, 'Huella de carbono: mito y realidad', 'https://www.youtube.com/watch?v=FzOBEVPtejY', 'Una mirada crítica sobre cómo se ha popularizado el concepto de huella de carbono.', '2025-08-27 06:57:08'),
(5, 'Nono te explica qué es la Huella de Carbono', 'https://www.youtube.com/watch?v=sq4_3xFXbKQ', 'Un video animado y accesible para entender la huella de carbono desde una perspectiva familiar.', '2025-08-27 06:57:16');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_64C19C1989D9B62` (`slug`);

--
-- Indices de la tabla `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_9474526CA76ED395` (`user_id`),
  ADD KEY `IDX_9474526C38B217A7` (`publication_id`);

--
-- Indices de la tabla `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Indices de la tabla `maquetacion`
--
ALTER TABLE `maquetacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_61FACE212469DE2` (`category_id`),
  ADD KEY `IDX_61FACE2A2B28FE8` (`uploaded_by_id`);

--
-- Indices de la tabla `newsletter_subscription`
--
ALTER TABLE `newsletter_subscription`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_A82B55ADA76ED395` (`user_id`),
  ADD KEY `IDX_A82B55AD12469DE2` (`category_id`);

--
-- Indices de la tabla `password_reset_token`
--
ALTER TABLE `password_reset_token`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_6B7BA4B65F37A13B` (`token`),
  ADD KEY `IDX_6B7BA4B6A76ED395` (`user_id`);

--
-- Indices de la tabla `publication`
--
ALTER TABLE `publication`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_AF3C6779989D9B62` (`slug`),
  ADD KEY `IDX_AF3C6779F675F31B` (`author_id`),
  ADD KEY `IDX_AF3C677912469DE2` (`category_id`);

--
-- Indices de la tabla `publication_academica`
--
ALTER TABLE `publication_academica`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `publication_artistica`
--
ALTER TABLE `publication_artistica`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `publication_documental`
--
ALTER TABLE `publication_documental`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `publication_opinion`
--
ALTER TABLE `publication_opinion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  ADD PRIMARY KEY (`refresh_token`);

--
-- Indices de la tabla `subscription_plan`
--
ALTER TABLE `subscription_plan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_EA664B6312469DE2` (`category_id`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_8D93D649E7927C74` (`email`);

--
-- Indices de la tabla `user_subscription`
--
ALTER TABLE `user_subscription`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_230A18D1A76ED395` (`user_id`),
  ADD KEY `IDX_230A18D1E899029B` (`plan_id`);

--
-- Indices de la tabla `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `author`
--
ALTER TABLE `author`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `maquetacion`
--
ALTER TABLE `maquetacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `newsletter_subscription`
--
ALTER TABLE `newsletter_subscription`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `password_reset_token`
--
ALTER TABLE `password_reset_token`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `publication`
--
ALTER TABLE `publication`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `subscription_plan`
--
ALTER TABLE `subscription_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `user_subscription`
--
ALTER TABLE `user_subscription`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `video`
--
ALTER TABLE `video`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `FK_9474526CA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `FK_comment_publication` FOREIGN KEY (`publication_id`) REFERENCES `publication` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `maquetacion`
--
ALTER TABLE `maquetacion`
  ADD CONSTRAINT `FK_61FACE212469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`),
  ADD CONSTRAINT `FK_61FACE2A2B28FE8` FOREIGN KEY (`uploaded_by_id`) REFERENCES `user` (`id`);

--
-- Filtros para la tabla `newsletter_subscription`
--
ALTER TABLE `newsletter_subscription`
  ADD CONSTRAINT `FK_A82B55AD12469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`),
  ADD CONSTRAINT `FK_A82B55ADA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Filtros para la tabla `password_reset_token`
--
ALTER TABLE `password_reset_token`
  ADD CONSTRAINT `FK_6B7BA4B6A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `publication`
--
ALTER TABLE `publication`
  ADD CONSTRAINT `FK_AF3C677912469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`),
  ADD CONSTRAINT `FK_AF3C6779F675F31B` FOREIGN KEY (`author_id`) REFERENCES `author` (`id`);

--
-- Filtros para la tabla `publication_academica`
--
ALTER TABLE `publication_academica`
  ADD CONSTRAINT `FK_FA6F647DBF396750` FOREIGN KEY (`id`) REFERENCES `publication` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `publication_artistica`
--
ALTER TABLE `publication_artistica`
  ADD CONSTRAINT `FK_1B78F48BF396750` FOREIGN KEY (`id`) REFERENCES `publication` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `publication_documental`
--
ALTER TABLE `publication_documental`
  ADD CONSTRAINT `FK_63444CACBF396750` FOREIGN KEY (`id`) REFERENCES `publication` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `publication_opinion`
--
ALTER TABLE `publication_opinion`
  ADD CONSTRAINT `FK_A38B661BBF396750` FOREIGN KEY (`id`) REFERENCES `publication` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `subscription_plan`
--
ALTER TABLE `subscription_plan`
  ADD CONSTRAINT `FK_EA664B6312469DE2` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`);

--
-- Filtros para la tabla `user_subscription`
--
ALTER TABLE `user_subscription`
  ADD CONSTRAINT `FK_230A18D1A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `FK_230A18D1E899029B` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
