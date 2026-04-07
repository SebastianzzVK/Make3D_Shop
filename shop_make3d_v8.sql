-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Час створення: Квт 07 2026 р., 08:47
-- Версія сервера: 10.4.32-MariaDB
-- Версія PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `shop_make3d_v8`
--

-- --------------------------------------------------------

--
-- Структура таблиці `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `delivery` varchar(50) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `post_branch` varchar(100) DEFAULT NULL,
  `payment` varchar(50) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `needs_call` tinyint(1) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'В обробці',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `products_info` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `last_name`, `first_name`, `middle_name`, `phone`, `delivery`, `city`, `post_branch`, `payment`, `comment`, `needs_call`, `total_price`, `status`, `created_at`, `products_info`) VALUES
(3, 4, 'СТепанюк', 'Вова', 'Стьопа', '+380970518810', 'Нова Пошта', 'Хмельницький', '123123454', 'При отриманні', '2133125435546576', 1, 478300.00, 'Скасовано', '2026-04-06 16:16:51', '• Bambu Lab X1 Carbon Combo (5 шт.)\n• Bambu Lab P1P (1 шт.)\n• Creality K1 (1 шт.)\n• Creality K1 Max (1 шт.)\n• Вентилятор хотенду 4010 (24V) (51 шт.)\n• Оригінальний ремінь Gates 2GT (1 метр) (1 шт.)'),
(4, 5, 'Коваль', 'Віталій', 'Дмитрович', '+380970518810', 'Укрпошта', 'Хмельницький', '31231', 'При отриманні', ')))))', 1, 44200.00, 'Виконано', '2026-04-07 06:33:28', '• Creality K1 Max (1 шт.)\n• PLA Silk Gold 1кг (2 шт.)\n• PLA Matte Grey 1кг (1 шт.)\n• TPU 95A Black 1кг (2 шт.)\n• Тефлонова трубка Capricorn PTFE (1 м) (2 шт.)'),
(5, 5, 'Віталій', 'Koval', 'Koval', '+380970518810', 'Нова Пошта', 'Хмельницький', '31231', 'При отриманні', '', 0, 2800.00, 'Відправлено', '2026-04-07 06:33:49', '• PETG Clear 1кг (1 шт.)\n• PETG Black 1кг (1 шт.)\n• PLA Silk Silver 1кг (1 шт.)\n• PETG Red 1кг (1 шт.)'),
(6, 5, 'Vitalii', 'Koval', 'Koval', '+380970518810', 'Укрпошта', 'Хмельницький', '12334', 'При отриманні', '(((', 0, 2700.00, 'В обробці', '2026-04-07 06:34:14', '• Хотенд Phaetus Dragon HF (1 шт.)');

-- --------------------------------------------------------

--
-- Структура таблиці `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `products`
--

INSERT INTO `products` (`id`, `category`, `name`, `description`, `price`, `image_url`) VALUES
(1, 'printers', 'Bambu Lab X1 Carbon Combo', 'Флагманський принтер закритого типу з системою AMS (зміна 4 кольорів) та лідаром.', 75000.00, 'uploads/1775541307_Bambu Lab X1 Carbon Combo.png'),
(2, 'printers', 'Bambu Lab P1S', 'Ідеальний вибір для дому. Закритий корпус, швидкість до 500 мм/с.', 42000.00, 'uploads/1775541344_Bambu Lab P1S.png'),
(3, 'printers', 'Bambu Lab P1P', 'Відкрита версія P1S з можливістю кастомізації корпусу.', 33000.00, 'uploads/1775541389_Bambu Lab P1P.png'),
(4, 'printers', 'Bambu Lab A1', 'Сучасний \"дригостіл\" з ідеальною якістю друку та калібруванням потоку.', 21000.00, 'uploads/1775541424_Bambu Lab A1.png'),
(5, 'printers', 'Bambu Lab A1 Mini', 'Компактний і неймовірно швидкий принтер для початківців.', 15000.00, 'uploads/1775541500_Bambu Lab A1 mini.png'),
(6, 'printers', 'Creality K1 Max', 'Велика закрита камера 300x300x300 мм, Klipper, ШІ-камера.', 39000.00, 'uploads/1775541576_Creality K1 Max.png'),
(7, 'printers', 'Creality K1 SE', 'Високошвидкісний CoreXY принтер закритого типу.', 26000.00, 'uploads/1775541635_Creality K1 SE.png'),
(8, 'printers', 'Creality Ender 3 V3 KE', 'Надійний принтер нового покоління на прошивці Klipper.', 14500.00, 'uploads/1775541673_Creality Ender 3 V3 KE.png'),
(9, 'printers', 'Creality Ender 3 V3 SE', 'Найкращий бюджетний принтер з автокалібруванням CR-Touch.', 9500.00, 'uploads/1775541728_Creality Ender 3 V3 SE.png'),
(10, 'printers', 'Prusa i3 MK4', 'Легендарна надійність, ідеальний перший шар та відкритий код.', 48000.00, 'uploads/1775541769_Prusa i3 MK4.png'),
(11, 'printers', 'Prusa MINI+', 'Компактна робоча конячка для ферм 3D-друку.', 22000.00, 'uploads/1775541809_Prusa MINI+.png'),
(12, 'printers', 'Prusa XL (5 Toolheads)', 'Професійний принтер з 5 незалежними екструдерами для друку без відходів.', 165000.00, 'uploads/1775541838_Prusa XL (5 Toolheads).png'),
(13, 'printers', 'Elegoo Neptune 4 Pro', 'Бюджетний та дуже швидкий принтер на металевих направляючих.', 13000.00, 'uploads/1775541906_Elegoo Neptune 4 Pro.png'),
(14, 'printers', 'Anycubic Kobra 2 Max', 'Велетенська область друку 420x420x500 мм для великогабаритних деталей.', 22000.00, 'uploads/1775541937_Anycubic Kobra 2 Max.png'),
(15, 'filaments', 'PLA Basic White 1кг', 'Базовий білий філамент, ідеально для фігурок та літофаній.', 650.00, 'uploads/1775541988_PLA Basic White 1кг.png'),
(16, 'filaments', 'PLA Basic Black 1кг', 'Стандартний чорний пластик для більшості задач.', 650.00, 'uploads/1775542016_PLA Basic Black 1кг.png'),
(17, 'filaments', 'PLA Matte Grey 1кг', 'Матовий сірий пластик, що чудово приховує шари друку.', 700.00, 'uploads/1775542055_PLA Matte Grey 1кг.png'),
(18, 'filaments', 'PLA Silk Gold 1кг', 'Пластик з неймовірним шовковистим золотим блиском.', 850.00, 'uploads/1775542088_PLA Silk Gold 1кг.png'),
(19, 'filaments', 'PLA Silk Silver 1кг', 'Блискучий срібний філамент для декоративних виробів.', 850.00, 'uploads/1775542121_PLA Silk Silver 1кг.png'),
(20, 'filaments', 'PLA Wood 1кг', 'Містить 20% справжнього дерева, пахне при друці та піддається шліфовці.', 950.00, 'uploads/1775542256_PLA Wood (Дерево) 1кг.png'),
(21, 'filaments', 'PLA Glow-in-the-Dark 1кг', 'Світиться в темряві зеленим кольором після зарядки від світла.', 900.00, 'uploads/1775542317_PLA Glow-in-the-Dark 1кг.png'),
(22, 'filaments', 'PETG Clear 1кг', 'Міцний пластик, стійкий до вологи. Добре пропускає світло.', 650.00, 'uploads/1775542359_PETG Clear Прозорий 1кг.png'),
(23, 'filaments', 'PETG Black 1кг', 'Технічний пластик для міцних деталей, що не бояться сонця.', 650.00, 'uploads/1775542392_PETG Black 1кг.png'),
(24, 'filaments', 'PETG Red 1кг', 'Насичений червоний PETG для технічних виробів.', 650.00, 'uploads/1775542433_PETG Red 1кг.png'),
(25, 'filaments', 'ABS+ Black 1кг', 'Покращений ABS, менша усадка, висока термостійкість.', 600.00, 'uploads/1775542551_ABS+ Black 1кг.png'),
(26, 'filaments', 'ASA UV-Resistant White 1кг', 'Ідеально для вулиці, не вигоряє на сонці та не боїться дощу.', 800.00, 'uploads/1775542582_ASA UV-Resistant White 1кг.png'),
(27, 'filaments', 'TPU 95A Black 1кг', 'Еластичний пластик для друку чохлів, прокладок та шин.', 950.00, 'uploads/1775542716_TPU 95A Гнучкий Чорний 1кг.png'),
(28, 'filaments', 'TPU 95A Clear 1кг', 'Гнучкий прозорий поліуретан.', 950.00, 'uploads/1775542781_TPU 95A Clear 1кг.png'),
(29, 'filaments', 'PA12-CF (Нейлон з карбоном) 1кг', 'Надміцний інженерний пластик з вуглецевим волокном.', 2500.00, 'uploads/1775542819_PA12-CF (Нейлон з карбоном) 1кг.png'),
(30, 'filaments', 'PC (Полікарбонат) Clear 1кг', 'Один з найміцніших пластиків для 3D-друку, тримає до 110°C.', 1400.00, 'uploads/1775542858_PC (Полікарбонат) Clear 1кг.png'),
(31, 'parts', 'Латунне сопло V6 0.4 мм', 'Стандартне змінне сопло для більшості хотендів.', 50.00, 'uploads/1775541268_Латунне сопло V6 0.4 мм.png'),
(32, 'parts', 'Сопло із загартованої сталі Bambu Lab 0.4 мм', 'Оригінальне сопло, необхідне для друку карбоном та пластиком, що світиться.', 650.00, 'uploads/1775542893_Сопло із загартованої сталі Bambu Lab 0.4 мм.png'),
(33, 'parts', 'Сопло CHT High Flow 0.4 мм', 'Спеціальна геометрія з розсікачем для збільшення швидкості плавлення пластику.', 400.00, 'uploads/1775542965_Сопло CHT High Flow 0.4 мм.png'),
(34, 'parts', 'Двостороння PEI пластина 235x235 мм', 'Магнітна основа столу (з одного боку текстурована, з іншого гладка).', 850.00, 'uploads/1775543004_Двостороння PEI пластина 235x235 мм.png'),
(35, 'parts', 'Оригінальний ремінь Gates 2GT (1 метр)', 'Високоякісний ремінь армований скловолокном.', 200.00, 'uploads/1775543043_Оригінальний ремінь Gates 2GT (1 метр).png'),
(36, 'parts', 'Вентилятор охолодження 5015 (24V)', 'Потужний \"равлик\" для швидкого охолодження моделі під час друку.', 150.00, 'uploads/1775543078_Вентилятор охолодження 5015 (24V).png'),
(37, 'parts', 'Вентилятор хотенду 4010 (24V)', 'Тихий кулер для охолодження радіатора.', 100.00, 'uploads/1775477844_Вентилятор хотенду 4010 (24V).png'),
(38, 'parts', 'Кроковий двигун NEMA 17', 'Оригінальний мотор 0.9 градусів для точного позиціонування осей.', 450.00, 'uploads/1775543121_Кроковий двигун NEMA 17.png'),
(39, 'parts', 'Тефлонова трубка Capricorn PTFE (1 м)', 'Оригінальна синя трубка з мінімальним тертям та високою термостійкістю.', 450.00, 'uploads/1775543166_Тефлонова трубка Capricorn PTFE (1 м).png'),
(40, 'parts', 'Материнська плата BTT SKR Mini E3 V3.0', 'Популярна тиха плата для апгрейду принтерів серії Ender.', 1800.00, 'uploads/1775543198_Материнська плата BTT SKR Mini E3 V3.0.png'),
(41, 'parts', 'Екструдер BMG Dual Drive (Клон)', 'Редукторний екструдер з подвійним зачепом для стабільної подачі.', 600.00, 'uploads/1775543243_Екструдер BMG Dual Drive (Клон).png'),
(42, 'parts', 'Хотенд Phaetus Dragon HF', 'Професійний суцільнометалевий хотенд для високошвидкісного друку.', 2700.00, 'uploads/1775543278_Хотенд Phaetus Dragon HF.png');

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client') DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$NMb5vRuImW6sNM984jm1pen/GzNxJxLLzjbbq0VZ3cBLqKjV0pTOK', 'admin'),
(2, 'user', '$2y$10$NMb5vRuImW6sNM984jm1pen/GzNxJxLLzjbbq0VZ3cBLqKjV0pTOK', 'client'),
(3, 'SebastianzzVK', '$2y$10$DxRQ38tGLKxtWvDZaLURxORSzV/iZv29s03LSK01EPdN1NpmgMzg.', 'client'),
(4, 'sebastianzzvk1234', '$2y$10$AUhZhqVL7Ej64jC/KVvrTOL1M6rCC68Sjd3JwQ0wbaxqwRMW/r/9e', 'client'),
(5, 'user123', '$2y$10$28QOLHyH1J2A5fUK2qrEPO1UoesT3jIiyT.slI2U2WXDeIuFxb6VS', 'client');

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Індекси таблиці `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблиці `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT для таблиці `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
