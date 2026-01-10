-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Янв 10 2026 г., 12:49
-- Версия сервера: 8.0.35
-- Версия PHP: 8.1.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `okna`
--

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `window_type_id` int NOT NULL,
  `include_dismantling` tinyint(1) DEFAULT NULL,
  `include_installation` tinyint(1) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `work_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id`, `user_id`, `window_type_id`, `include_dismantling`, `include_installation`, `total_price`, `work_date`, `created_at`) VALUES
(4, 5, 2, 1, 0, 7500.00, '2026-01-04', '2025-12-24 22:54:22'),
(5, 5, 2, 1, 0, 7500.00, '2026-01-03', '2025-12-24 22:54:24'),
(6, 5, 2, 1, 0, 7500.00, '2026-01-03', '2025-12-24 22:54:25'),
(7, 5, 2, 1, 0, 7500.00, '2026-01-03', '2025-12-24 22:54:26'),
(8, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:02'),
(9, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:03'),
(10, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:03'),
(11, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:03'),
(12, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:03'),
(13, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:04'),
(14, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:04'),
(15, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:04'),
(16, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:04'),
(17, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:04'),
(18, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:05'),
(19, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:05'),
(20, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:05'),
(21, 2, 2, 0, 1, 15000.00, '2025-12-07', '2025-12-24 22:55:05'),
(22, 2, 2, 0, 1, 15000.00, '2025-12-12', '2025-12-24 22:55:06'),
(23, 7, 3, 1, 1, 28000.00, '2026-01-10', '2025-12-27 15:45:48');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'Пользователь'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(2, 'fladmertony', 'fladmertony@gmail.com', '$2y$10$Pq4Iv6s306ESVqWgAwTJP.nJrw9kIBR9IX8.C6TpqeCU7QDYeOX/a', '1'),
(5, 'argio', 'arara@gmail.com', '$2y$10$G5znLQ9xCQFBycHK2I5R7u/seAipD0NFwO59MOScDbausFOqTk2XK', 'Пользователь'),
(6, 'Сергей', 'fka@gmail.com', '$2y$10$qSbZASczJ08PWqM2pswvWuM8f0UvfGj8qqhRRKh2NAh0KrHgF/psK', 'Пользователь'),
(7, 'хуй', 'hui@gmail.com', '$2y$10$Gmi7KAaWjTJPIT8wbAevz.8Tn1fFMrH10rUpUQc1/RFAQfIwd.zxW', 'Пользователь');

-- --------------------------------------------------------

--
-- Структура таблицы `window_types`
--

CREATE TABLE `window_types` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `base_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `window_types`
--

INSERT INTO `window_types` (`id`, `name`, `base_price`) VALUES
(1, 'Маленькое', 3000.00),
(2, 'Среднее', 5000.00),
(3, 'Большое', 8000.00);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `window_types`
--
ALTER TABLE `window_types`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `window_types`
--
ALTER TABLE `window_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
