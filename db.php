<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Помилка: " . $conn->connect_error);

// Оновлена база даних v8 (З великим асортиментом на 42 товари)
$conn->query("CREATE DATABASE IF NOT EXISTS shop_make3d_v8");
$conn->select_db("shop_make3d_v8");
$conn->set_charset("utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('admin', 'client') DEFAULT 'client')");

$conn->query("CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, category VARCHAR(50), name VARCHAR(255), description TEXT, price DECIMAL(10,2), image_url VARCHAR(255))");

$conn->query("CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, last_name VARCHAR(100), first_name VARCHAR(100), middle_name VARCHAR(100), phone VARCHAR(20), delivery VARCHAR(50), city VARCHAR(100), post_branch VARCHAR(100), payment VARCHAR(50), comment TEXT, needs_call TINYINT(1), total_price DECIMAL(10,2), status VARCHAR(50) DEFAULT 'В обробці', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL)");

// Автозаповнення акаунтів (пароль 1234)
if ($conn->query("SELECT COUNT(*) AS cnt FROM users")->fetch_assoc()['cnt'] == 0) {
    $h = password_hash('1234', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password, role) VALUES ('admin', '$h', 'admin'), ('user', '$h', 'client')");
}

// ВЕЛИКИЙ КАТАЛОГ ТОВАРІВ (42 позиції)
if ($conn->query("SELECT COUNT(*) AS cnt FROM products")->fetch_assoc()['cnt'] == 0) {
    $products = [
        // ----------------- ПРИНТЕРИ (14 шт) -----------------
        ['printers', 'Bambu Lab X1 Carbon Combo', 'Флагманський принтер закритого типу з системою AMS (зміна 4 кольорів) та лідаром.', 75000],
        ['printers', 'Bambu Lab P1S', 'Ідеальний вибір для дому. Закритий корпус, швидкість до 500 мм/с.', 42000],
        ['printers', 'Bambu Lab P1P', 'Відкрита версія P1S з можливістю кастомізації корпусу.', 33000],
        ['printers', 'Bambu Lab A1', 'Сучасний "дригостіл" з ідеальною якістю друку та калібруванням потоку.', 21000],
        ['printers', 'Bambu Lab A1 Mini', 'Компактний і неймовірно швидкий принтер для початківців.', 15000],
        ['printers', 'Creality K1 Max', 'Велика закрита камера 300x300x300 мм, Klipper, ШІ-камера.', 39000],
        ['printers', 'Creality K1', 'Високошвидкісний CoreXY принтер закритого типу.', 26000],
        ['printers', 'Creality Ender 3 V3 KE', 'Надійний принтер нового покоління на прошивці Klipper.', 14500],
        ['printers', 'Creality Ender 3 V3 SE', 'Найкращий бюджетний принтер з автокалібруванням CR-Touch.', 9500],
        ['printers', 'Prusa i3 MK4', 'Легендарна надійність, ідеальний перший шар та відкритий код.', 48000],
        ['printers', 'Prusa MINI+', 'Компактна робоча конячка для ферм 3D-друку.', 22000],
        ['printers', 'Prusa XL (5 Toolheads)', 'Професійний принтер з 5 незалежними екструдерами для друку без відходів.', 165000],
        ['printers', 'Elegoo Neptune 4 Pro', 'Бюджетний та дуже швидкий принтер на металевих направляючих.', 13000],
        ['printers', 'Anycubic Kobra 2 Max', 'Велетенська область друку 420x420x500 мм для великогабаритних деталей.', 22000],

        // ----------------- ФІЛАМЕНТИ (16 шт) -----------------
        ['filaments', 'PLA Basic White 1кг', 'Базовий білий філамент, ідеально для фігурок та літофаній.', 650],
        ['filaments', 'PLA Basic Black 1кг', 'Стандартний чорний пластик для більшості задач.', 650],
        ['filaments', 'PLA Matte Grey 1кг', 'Матовий сірий пластик, що чудово приховує шари друку.', 700],
        ['filaments', 'PLA Silk Gold 1кг', 'Пластик з неймовірним шовковистим золотим блиском.', 850],
        ['filaments', 'PLA Silk Silver 1кг', 'Блискучий срібний філамент для декоративних виробів.', 850],
        ['filaments', 'PLA Wood 1кг', 'Містить 20% справжнього дерева, пахне при друці та піддається шліфовці.', 950],
        ['filaments', 'PLA Glow-in-the-Dark 1кг', 'Світиться в темряві зеленим кольором після зарядки від світла.', 900],
        ['filaments', 'PETG Clear 1кг', 'Міцний пластик, стійкий до вологи. Добре пропускає світло.', 650],
        ['filaments', 'PETG Black 1кг', 'Технічний пластик для міцних деталей, що не бояться сонця.', 650],
        ['filaments', 'PETG Red 1кг', 'Насичений червоний PETG для технічних виробів.', 650],
        ['filaments', 'ABS+ Black 1кг', 'Покращений ABS, менша усадка, висока термостійкість.', 600],
        ['filaments', 'ASA UV-Resistant White 1кг', 'Ідеально для вулиці, не вигоряє на сонці та не боїться дощу.', 800],
        ['filaments', 'TPU 95A Гнучкий Чорний 1кг', 'Еластичний пластик для друку чохлів, прокладок та шин.', 950],
        ['filaments', 'TPU 95A Прозорий 1кг', 'Гнучкий прозорий поліуретан.', 950],
        ['filaments', 'PA12-CF (Нейлон з карбоном) 1кг', 'Надміцний інженерний пластик з вуглецевим волокном.', 2500],
        ['filaments', 'PC (Полікарбонат) Прозорий 1кг', 'Один з найміцніших пластиків для 3D-друку, тримає до 110°C.', 1400],

        // ----------------- ЗАПЧАСТИНИ ТА АПГРЕЙДИ (12 шт) -----------------
        ['parts', 'Латунне сопло V6 0.4 мм', 'Стандартне змінне сопло для більшості хотендів.', 50],
        ['parts', 'Сопло із загартованої сталі Bambu Lab 0.4 мм', 'Оригінальне сопло, необхідне для друку карбоном та пластиком, що світиться.', 650],
        ['parts', 'Сопло CHT High Flow 0.6 мм', 'Спеціальна геометрія з розсікачем для збільшення швидкості плавлення пластику.', 400],
        ['parts', 'Двостороння PEI пластина 235x235 мм', 'Магнітна основа столу (з одного боку текстурована, з іншого гладка).', 850],
        ['parts', 'Оригінальний ремінь Gates 2GT (1 метр)', 'Високоякісний ремінь армований скловолокном.', 200],
        ['parts', 'Вентилятор охолодження 5015 (24V)', 'Потужний "равлик" для швидкого охолодження моделі під час друку.', 150],
        ['parts', 'Вентилятор хотенду 4010 (24V)', 'Тихий кулер для охолодження радіатора.', 100],
        ['parts', 'Кроковий двигун NEMA 17', 'Оригінальний мотор 0.9 градусів для точного позиціонування осей.', 450],
        ['parts', 'Тефлонова трубка Capricorn PTFE (1 м)', 'Оригінальна синя трубка з мінімальним тертям та високою термостійкістю.', 450],
        ['parts', 'Материнська плата BTT SKR Mini E3 V3.0', 'Популярна тиха плата для апгрейду принтерів серії Ender.', 1800],
        ['parts', 'Екструдер BMG Dual Drive (Клон)', 'Редукторний екструдер з подвійним зачепом для стабільної подачі.', 600],
        ['parts', 'Хотенд Phaetus Dragon HF', 'Професійний суцільнометалевий хотенд для високошвидкісного друку.', 2700]
    ];

    foreach ($products as $p) {
        $conn->query("INSERT INTO products (category, name, description, price, image_url) VALUES ('{$p[0]}', '{$p[1]}', '{$p[2]}', {$p[3]}, '')");
    }
}
?>