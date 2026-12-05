-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 05 2026 г., 12:48
-- Версия сервера: 8.0.19
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `velorent`
--

-- --------------------------------------------------------

--
-- Структура таблицы `bike`
--

CREATE TABLE `bike` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `type_id` int NOT NULL,
  `status_id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `bike`
--

INSERT INTO `bike` (`id`, `name`, `type_id`, `status_id`, `image`) VALUES
(1, 'Городской Classic', 1, 1, 'images/bike-city-black.jpg'),
(2, 'Горный Trail', 2, 2, 'images/bike-mountain.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `bike_status`
--

CREATE TABLE `bike_status` (
  `id` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `bike_status`
--

INSERT INTO `bike_status` (`id`, `status`) VALUES
(1, 'Свободен'),
(2, 'В аренде'),
(3, 'На обслуживании');

-- --------------------------------------------------------

--
-- Структура таблицы `bike_type`
--

CREATE TABLE `bike_type` (
  `id` int NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `bike_type`
--

INSERT INTO `bike_type` (`id`, `type`, `description`) VALUES
(1, 'Городской', 'Комфортный электровелосипед с низкой рамой для парков и набережных'),
(2, 'Горный', 'Внедорожный электровелосипед с амортизацией для лесных эко-троп');

-- --------------------------------------------------------

--
-- Структура таблицы `migration`
--

CREATE TABLE `migration` (
  `version` varchar(180) COLLATE utf8mb4_general_ci NOT NULL,
  `apply_time` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `migration`
--

INSERT INTO `migration` (`version`, `apply_time`) VALUES
('m000000_000000_base', 1796463571),
('m261205_093533_create_role_table', 1796463595),
('m261205_093559_create_bike_type_table', 1796463595),
('m261205_093605_create_bike_status_table', 1796463595),
('m261205_093611_create_rental_status_table', 1796463595),
('m261205_093618_create_user_table', 1796463595),
('m261205_093623_create_bike_table', 1796463595),
('m261205_093628_create_rental_table', 1796463595);

-- --------------------------------------------------------

--
-- Структура таблицы `rental`
--

CREATE TABLE `rental` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `bike_id` int NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `status_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `rental`
--

INSERT INTO `rental` (`id`, `user_id`, `bike_id`, `start_time`, `end_time`, `status_id`) VALUES
(1, 1, 2, '2026-12-05 12:00:00', '2026-12-05 14:00:00', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `rental_status`
--

CREATE TABLE `rental_status` (
  `id` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `rental_status`
--

INSERT INTO `rental_status` (`id`, `status`) VALUES
(1, 'Активна'),
(2, 'Завершена'),
(3, 'Отменена');

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `role`
--

INSERT INTO `role` (`id`, `name`) VALUES
(1, 'Клиент'),
(2, 'Администратор');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `role_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `email`, `password_hash`, `phone`, `role_id`) VALUES
(1, 'client@ecobike.ru', '$2y$13$demoHashStringForTesting1234567890', '+79991234567', 1);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `bike`
--
ALTER TABLE `bike`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bike_type_id` (`type_id`),
  ADD KEY `idx_bike_status_id` (`status_id`);

--
-- Индексы таблицы `bike_status`
--
ALTER TABLE `bike_status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `bike_type`
--
ALTER TABLE `bike_type`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `migration`
--
ALTER TABLE `migration`
  ADD PRIMARY KEY (`version`);

--
-- Индексы таблицы `rental`
--
ALTER TABLE `rental`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_rental_user_id` (`user_id`),
  ADD KEY `idx_rental_bike_id` (`bike_id`),
  ADD KEY `idx_rental_status_id` (`status_id`);

--
-- Индексы таблицы `rental_status`
--
ALTER TABLE `rental_status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_email` (`email`),
  ADD KEY `idx_user_role_id` (`role_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `bike`
--
ALTER TABLE `bike`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `bike_status`
--
ALTER TABLE `bike_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `bike_type`
--
ALTER TABLE `bike_type`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `rental`
--
ALTER TABLE `rental`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `rental_status`
--
ALTER TABLE `rental_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `bike`
--
ALTER TABLE `bike`
  ADD CONSTRAINT `fk_bike_status` FOREIGN KEY (`status_id`) REFERENCES `bike_status` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bike_type` FOREIGN KEY (`type_id`) REFERENCES `bike_type` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `rental`
--
ALTER TABLE `rental`
  ADD CONSTRAINT `fk_rental_bike` FOREIGN KEY (`bike_id`) REFERENCES `bike` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rental_status` FOREIGN KEY (`status_id`) REFERENCES `rental_status` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rental_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
