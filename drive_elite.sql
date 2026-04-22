-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 22 2026 г., 03:09
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `drive_elite`
--

-- --------------------------------------------------------

--
-- Структура таблицы `body`
--

CREATE TABLE `body` (
  `id` int NOT NULL,
  `name` varchar(256) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `body`
--

INSERT INTO `body` (`id`, `name`) VALUES
(1, 'Седан'),
(2, 'Лифтбек'),
(3, 'Внедорожник'),
(5, 'Купе');

-- --------------------------------------------------------

--
-- Структура таблицы `brend`
--

CREATE TABLE `brend` (
  `id` int NOT NULL,
  `name` varchar(256) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `brend`
--

INSERT INTO `brend` (`id`, `name`) VALUES
(1, 'Mersedes-Benz'),
(2, 'BMW'),
(3, 'Audi'),
(4, 'Bentley'),
(5, 'Ferrari'),
(6, 'Tesla'),
(7, 'Porsche');

-- --------------------------------------------------------

--
-- Структура таблицы `cars`
--

CREATE TABLE `cars` (
  `id` int NOT NULL,
  `model_id` int DEFAULT NULL,
  `body_id` int DEFAULT NULL,
  `date` int NOT NULL,
  `color` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `power` int NOT NULL,
  `volume` decimal(3,1) NOT NULL,
  `fuel_id` int DEFAULT NULL,
  `price` bigint NOT NULL,
  `image` varchar(256) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cars`
--

INSERT INTO `cars` (`id`, `model_id`, `body_id`, `date`, `color`, `power`, `volume`, `fuel_id`, `price`, `image`) VALUES
(1, 1, 1, 2022, 'Серый', 730, '4.0', 1, 50500000, 'assets/image/catalog/id_1/'),
(6, 10, 1, 2025, 'Черный', 727, '4.4', 4, 22500000, 'assets/image/catalog/id_6/'),
(7, 11, 1, 2024, 'Серый', 571, '4.0', 1, 21800000, 'assets/image/catalog/id_7/'),
(8, 17, 5, 2025, 'Оранжевый', 782, '4.0', 4, 44500000, 'assets/image/catalog/id_8/'),
(9, 18, 1, 2023, 'Красный', 1024, '0.0', 3, 10700000, 'assets/image/catalog/id_9/'),
(10, 19, 5, 2024, 'Красный', 830, '6.5', 1, 79000000, 'assets/image/catalog/id_10/'),
(11, 43, 5, 2023, 'Черный', 620, '5.2', 1, 22000000, 'assets/image/catalog/id_11/'),
(12, 50, 3, 2024, 'Черный', 585, '4.0', 1, 31900000, 'assets/image/catalog/id_12/'),
(13, 51, 1, 2025, 'Черный', 449, '3.0', 1, 14590000, 'assets/image/catalog/id_13/'),
(14, 52, 5, 2024, 'Черный', 530, '3.0', 1, 14350000, 'assets/image/catalog/id_14/'),
(15, 53, 3, 2024, 'Серый', 530, '4.4', 1, 14000000, 'assets/image/catalog/id_15/'),
(16, 54, 3, 2024, 'Серый', 640, '4.0', 1, 21500000, 'assets/image/catalog/id_16/'),
(17, 55, 2, 2024, 'Серый', 843, '4.0', 4, 29990000, 'assets/image/catalog/id_17/'),
(18, 56, 5, 2023, 'Белый', 480, '3.0', 1, 42685000, 'assets/image/catalog/id_18/'),
(19, 57, 2, 2022, 'Чёрный', 600, '4.0', 1, 15000000, 'assets/image/catalog/id_19/'),
(20, 58, 2, 2025, 'Чёрный', 500, '4.0', 1, 24900000, 'assets/image/catalog/id_20/'),
(21, 59, 5, 2023, 'Серебристый', 900, '3.8', 1, 79999900, 'assets/image/catalog/id_21/'),
(22, 60, 1, 2025, 'Зелёный', 802, '4.0', 1, 32500000, 'assets/image/catalog/id_22/'),
(23, 61, 3, 2024, 'Красный', 550, '4.0', 1, 33450000, 'assets/image/catalog/id_23/'),
(24, 62, 5, 2025, 'Серый', 1000, '4.0', 4, 67900000, 'assets/image/catalog/id_24/'),
(25, 63, 3, 2024, 'Серебристый', 845, '0.0', 3, 22000000, 'assets/image/catalog/id_25/');

-- --------------------------------------------------------

--
-- Структура таблицы `drive`
--

CREATE TABLE `drive` (
  `id` int NOT NULL,
  `name` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `date` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `model_id` int NOT NULL,
  `user_id` int NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `drive`
--

INSERT INTO `drive` (`id`, `name`, `phone`, `date`, `model_id`, `user_id`, `status`) VALUES
(11, 'Иван', '+7 (908) 338-40-11', '2025-05-31T18:45', 1, 3, 2),
(12, 'Иван', '+7 (908) 338-40-11', '2025-07-04T14:45', 50, 3, 2),
(13, 'Алмаз', '+7 (800) 555-35-35', '2026-10-13T13:00', 10, 3, 3),
(14, 'Иван', '+7 (908) 338-40-11', '2025-10-16T17:30', 10, 3, 2),
(15, 'Иван', '+7 (908) 338-40-11', '2025-10-16T17:30', 10, 3, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `favorite`
--

CREATE TABLE `favorite` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `favorite`
--

INSERT INTO `favorite` (`id`, `product_id`, `user_id`) VALUES
(71, 6, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `fuel`
--

CREATE TABLE `fuel` (
  `id` int NOT NULL,
  `name` varchar(256) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `fuel`
--

INSERT INTO `fuel` (`id`, `name`) VALUES
(1, 'Бензин'),
(2, 'Дизель'),
(3, 'Электро'),
(4, 'Гибрид');

-- --------------------------------------------------------

--
-- Структура таблицы `model`
--

CREATE TABLE `model` (
  `id` int NOT NULL,
  `brend_id` int DEFAULT NULL,
  `model` varchar(256) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `model`
--

INSERT INTO `model` (`id`, `brend_id`, `model`) VALUES
(1, 1, 'AMG GT Black Series'),
(10, 2, 'M5 VII (G90)'),
(11, 3, 'S8 IV (D5) Рестайлинг'),
(17, 4, 'Continental GT Speed'),
(18, 6, 'Model S Plaid I Рестайлинг 2'),
(19, 5, '12Cilindri'),
(43, 3, 'R8 V10 performance'),
(50, 1, 'G-Класс AMG 63 AMG'),
(51, 1, 'S-Класс 500 Long 4MATIC'),
(52, 2, 'M4 Competition Packpage'),
(53, 2, 'X6 M60i'),
(54, 3, 'RS Q8 I Рестайлинг'),
(55, 1, 'AMG GT 63 S E Performance'),
(56, 7, '911 Dakar'),
(57, 3, 'RS 7'),
(58, 7, 'Panamera GTS'),
(59, 7, '911 Brabus 900 Rocket R'),
(60, 1, 'S-Класс AMG 63 e Long'),
(61, 4, 'Bentayga'),
(62, 5, 'SF90 Stradale'),
(63, 6, 'Cybertruck Cyberbeast');

-- --------------------------------------------------------

--
-- Структура таблицы `request`
--

CREATE TABLE `request` (
  `id` int NOT NULL,
  `name` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `model_id` int NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `request`
--

INSERT INTO `request` (`id`, `name`, `phone`, `model_id`, `status`) VALUES
(1, ' Иван', '+7 (908) 338-40-11', 1, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `surname` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `role` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `phone`, `email`, `password`, `role`) VALUES
(1, 'Алмаз', 'Ясавиев', '+7 (908) 338-40-11', 'admin@gmail.com', '$2y$10$wSX4KYJnffttNK/RLj7UzOXbWaRsXPF/c7juh9C7Mt.3gzXEDyr1q', 2),
(3, 'Иван', 'Иванов', '+7 (908) 338-40-11', 'user@gmail.com', '$2y$10$PkzYC4uirupMY.WK0.3WCOYXqxAPQR9vFiNNe14NDFcwbr3MiGVFe', 1),
(4, NULL, NULL, NULL, 'w@w.w', '$2y$10$wSX4KYJnffttNK/RLj7UzOXbWaRsXPF/c7juh9C7Mt.3gzXEDyr1q', 1),
(6, NULL, NULL, NULL, 'u1@gmail.com', '$2y$10$qlxV4KbZ.EPmLp.E/Ktx7ezeF.YFWt1oLJM7c0vYGwFtwPM7PePkq', 1);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `body`
--
ALTER TABLE `body`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `brend`
--
ALTER TABLE `brend`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `model_id` (`model_id`,`body_id`,`fuel_id`),
  ADD KEY `cars_ibfk_1` (`fuel_id`),
  ADD KEY `cars_ibfk_2` (`body_id`);

--
-- Индексы таблицы `drive`
--
ALTER TABLE `drive`
  ADD PRIMARY KEY (`id`),
  ADD KEY `model_id` (`model_id`,`user_id`),
  ADD KEY `drive_ibfk_1` (`user_id`);

--
-- Индексы таблицы `favorite`
--
ALTER TABLE `favorite`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`,`user_id`),
  ADD KEY `favorite_ibfk_3` (`user_id`);

--
-- Индексы таблицы `fuel`
--
ALTER TABLE `fuel`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `model`
--
ALTER TABLE `model`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brend_id` (`brend_id`);

--
-- Индексы таблицы `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `model_id` (`model_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `body`
--
ALTER TABLE `body`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `brend`
--
ALTER TABLE `brend`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT для таблицы `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT для таблицы `drive`
--
ALTER TABLE `drive`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `favorite`
--
ALTER TABLE `favorite`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT для таблицы `fuel`
--
ALTER TABLE `fuel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `model`
--
ALTER TABLE `model`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT для таблицы `request`
--
ALTER TABLE `request`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_ibfk_1` FOREIGN KEY (`fuel_id`) REFERENCES `fuel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cars_ibfk_2` FOREIGN KEY (`body_id`) REFERENCES `body` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cars_ibfk_3` FOREIGN KEY (`model_id`) REFERENCES `model` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `drive`
--
ALTER TABLE `drive`
  ADD CONSTRAINT `drive_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `drive_ibfk_2` FOREIGN KEY (`model_id`) REFERENCES `model` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `favorite`
--
ALTER TABLE `favorite`
  ADD CONSTRAINT `favorite_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `favorite_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `model`
--
ALTER TABLE `model`
  ADD CONSTRAINT `model_ibfk_1` FOREIGN KEY (`brend_id`) REFERENCES `brend` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `request`
--
ALTER TABLE `request`
  ADD CONSTRAINT `request_ibfk_1` FOREIGN KEY (`model_id`) REFERENCES `model` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
