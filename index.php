<?php
require 'db.php';

// AJAX Логіка додавання в кошик з урахуванням кількості
if (isset($_POST['ajax_add_to_cart'])) {
    $p_id = (int)$_POST['product_id'];
    $qty = (int)$_POST['quantity'];
    if ($qty < 1) $qty = 1;

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    // Захист від старого формату кошика (якщо залишився в пам'яті браузера)
    if (!empty($_SESSION['cart']) && isset($_SESSION['cart'][0])) {
        $_SESSION['cart'] = [];
    }

    // Якщо товар вже є в кошику, просто додаємо кількість. Якщо ні - створюємо.
    if (isset($_SESSION['cart'][$p_id])) {
        $_SESSION['cart'][$p_id] += $qty;
    } else {
        $_SESSION['cart'][$p_id] = $qty;
    }

    // Повертаємо загальну кількість всіх товарів
    echo array_sum($_SESSION['cart']);
    exit;
}

$page = $_GET['page'] ?? 'shop';
$current_cat = $_GET['cat'] ?? 'all';
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make3D | Магазин 3D обладнання</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #1a1d20 !important;
            background: url('img/background/back1.png') no-repeat center center fixed !important;
            background-size: cover !important;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('img/background/back2.png') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 80px 0;
            border-bottom: 5px solid #0d6efd;
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.8);
        }

        .product-card {
            border: 2px solid #495057 !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            border-radius: 15px;
            transition: all 0.3s ease;
            height: 100%;
            background: rgba(175, 182, 190, 0.95) !important;
            backdrop-filter: blur(8px);
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-6px);
            border-color: #0d6efd !important;
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.5);
        }

        .badge-cart {
            position: absolute;
            top: -5px;
            right: -10px;
            border-radius: 50%;
            padding: 4px 7px;
            font-size: 10px;
        }

        .nav-pills .nav-link {
            background-color: rgba(175, 182, 190, 0.8);
            color: #333;
            font-weight: bold;
            margin: 0 5px;
            border-radius: 8px;
        }

        .nav-pills .nav-link:hover {
            background-color: rgba(195, 200, 206, 1);
        }

        .nav-pills .nav-link.active {
            background-color: #0d6efd;
            color: white;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }

        .bg-white {
            background-color: rgba(175, 182, 190, 0.95) !important;
        }

        .table {
            --bs-table-bg: transparent;
        }

        .footer-info {
            background: transparent;
            padding: 40px 0;
            margin-top: 50px;
        }

        .footer-text {
            color: rgba(255, 255, 255, 0.85);
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.9);
            letter-spacing: 0.5px;
        }

        /* Ховаємо стрілочки в інпуті кількості для краси */
        input[type="number"]::-webkit-inner-spin-button {
            opacity: 1;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="index.php">Make3D</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto ms-4">
                    <li class="nav-item"><a class="nav-link <?= $page == 'shop' ? 'active text-white' : '' ?>" href="index.php?page=shop">Магазин</a></li>
                    <li class="nav-item"><a class="nav-link <?= $page == 'about' ? 'active text-white' : '' ?>" href="index.php?page=about">Про нас</a></li>
                    <li class="nav-item"><a class="nav-link <?= $page == 'contacts' ? 'active text-white' : '' ?>" href="index.php?page=contacts">Контакти</a></li>
                </ul>
                <div class="d-flex align-items-center">

                    <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
                        <a href="cart.php" class="btn btn-outline-info btn-sm me-3 position-relative" id="cart-btn">
                            🛒 Кошик
                            <?php if (!empty($_SESSION['cart'])): ?>
                                <span class="badge bg-danger badge-cart"><?= array_sum($_SESSION['cart']) ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] == 'client'): ?>
                            <a href="index.php?page=profile" class="btn btn-outline-light btn-sm me-2 fw-bold">
                                👤 <?= htmlspecialchars($_SESSION['username']) ?> (Кабінет)
                            </a>
                        <?php else: ?>
                            <span class="text-white small me-3">👤 Адмін: <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
                            <a href="admin.php" class="btn btn-warning btn-sm me-2 fw-bold">⚙️ Адмінка</a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn btn-danger btn-sm">Вихід</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary btn-sm px-3">Вхід / Реєстрація</a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </nav>

    <?php if ($page == 'shop'): ?>
        <div class="hero text-center mb-4">
            <h1 class="fw-bold display-4" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.9); letter-spacing: 1px;">Світ 3D Друку</h1>
            <p class="lead" style="color: #e0e0e0; text-shadow: 1px 1px 5px rgba(0,0,0,0.9); font-weight: 500;">Офіційний магазин 3D-принтерів, філаментів та комплектуючих</p>
        </div>

        <div class="container mb-5">
            <ul class="nav nav-pills justify-content-center mb-5">
                <li class="nav-item"><a class="nav-link <?= $current_cat == 'all' ? 'active' : '' ?>" href="index.php?cat=all">Усі товари</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_cat == 'printers' ? 'active' : '' ?>" href="index.php?cat=printers">3D Принтери</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_cat == 'filaments' ? 'active' : '' ?>" href="index.php?cat=filaments">Філаменти (Пластик)</a></li>
                <li class="nav-item"><a class="nav-link <?= $current_cat == 'parts' ? 'active' : '' ?>" href="index.php?cat=parts">Запчастини</a></li>
            </ul>

            <div class="row g-4">
                <?php
                $query = "SELECT * FROM products";
                if ($current_cat !== 'all') {
                    $safe_cat = $conn->real_escape_string($current_cat);
                    $query .= " WHERE category = '$safe_cat'";
                }
                $query .= " ORDER BY id ASC";
                $res = $conn->query($query);

                while ($p = $res->fetch_assoc()):
                    $default_img = "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='400' fill='%239ca3af'%3E%3Crect width='100%25' height='100%25' fill='%239ca3af'/%3E%3Ctext x='50%25' y='50%25' fill='%234b5563' font-size='20' font-family='Arial' font-weight='bold' text-anchor='middle'%3EФото очікується%3C/text%3E%3C/svg%3E";
                    $img_src = !empty($p['image_url']) ? htmlspecialchars($p['image_url']) : $default_img;
                ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card product-card">
                            <img src="<?= $img_src ?>" class="card-img-top" style="height:200px; object-fit:cover; border-radius: 15px 15px 0 0;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="fw-bold text-dark mb-2"><?= htmlspecialchars($p['name']) ?></h6>
                                <p class="text-secondary small flex-grow-1"><?= htmlspecialchars($p['description']) ?></p>

                                <div class="d-flex justify-content-between align-items-center mt-3 border-top border-secondary border-opacity-25 pt-3">
                                    <span class="text-success fw-bold fs-5"><?= number_format($p['price'], 0, '', ' ') ?> ₴</span>

                                    <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
                                        <form onsubmit="addToCart(event, this)" class="d-flex align-items-center gap-1">
                                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                            <input type="number" name="quantity" value="1" min="1" max="50" class="form-control form-control-sm text-center fw-bold" style="width: 50px; background: rgba(255,255,255,0.7); border: 1px solid #6c757d;">
                                            <button type="submit" class="btn btn-primary btn-sm px-2 shadow-sm text-nowrap">В кошик</button>
                                        </form>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

    <?php elseif ($page == 'profile'): ?>
        <div class="container mt-5 mb-5">
            <h2 class="fw-bold mb-4 text-white" style="text-shadow: 0 2px 4px rgba(0,0,0,0.8);">👤 Особистий кабінет: Історія покупок</h2>
            <div class="card shadow-lg border-0 rounded-4 p-4 bg-white">
                <?php
                $u_id = (int)$_SESSION['user_id'];
                $orders = $conn->query("SELECT * FROM orders WHERE user_id = $u_id ORDER BY id DESC");
                if ($orders->num_rows == 0): ?>
                    <div class="text-center py-5">
                        <h5>У вас ще немає замовлень</h5><a href="index.php" class="btn btn-primary mt-3">До покупок</a>
                    </div>
                <?php else: ?>
                    <table class="table align-middle">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>№</th>
                                    <th>Дата</th>
                                    <th>Товари</th>
                                    <th>Сума</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($o = $orders->fetch_assoc()):
                                    $badge = ['В обробці' => 'bg-info', 'Відправлено' => 'bg-primary', 'Виконано' => 'bg-success', 'Скасовано' => 'bg-danger'];
                                ?>
                                    <tr>
                                        <td class="fw-bold">#<?= $o['id'] ?></td>
                                        <td class="text-nowrap"><?= date('d.m.Y', strtotime($o['created_at'])) ?></td>

                                        <td class="small" style="color: #495057; min-width: 200px;">
                                            <?= !empty($o['products_info']) ? nl2br(htmlspecialchars($o['products_info'])) : '<span class="text-muted">Старе замовлення</span>' ?>
                                        </td>

                                        <td class="fw-bold text-success text-nowrap"><?= $o['total_price'] ?> ₴</td>
                                        <td><span class="badge <?= $badge[$o['status']] ?? 'bg-secondary' ?>"><?= $o['status'] ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </table>
                <?php endif; ?>
            </div>
        </div>

    <?php elseif ($page == 'about'): ?>
        <div class="container mt-5 mb-5">
            <div class="card p-5 border-0 bg-transparent shadow-none">
                <h2 class="fw-bold mb-4 border-bottom pb-2" style="color: #6ea8fe; text-shadow: 0 2px 6px rgba(0,0,0,0.9); border-color: rgba(255,255,255,0.2) !important;">Про магазин "Make3D"</h2>
                <p class="lead" style="color: #ffffff; text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Ми — лідери ринку дистрибуції 3D обладнання в Україні.</p>
                <p style="color: rgba(255,255,255,0.85); text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Наша компанія спеціалізується на роздрібній та гуртовій торгівлі сучасними FDM та SLA принтерами. Ми не просто продаємо "коробку", ми забезпечуємо повний цикл підтримки для наших клієнтів.</p>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5 class="fw-bold" style="color: #ffffff; text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Наш асортимент:</h5>
                        <ul style="color: rgba(255,255,255,0.85); text-shadow: 0 2px 5px rgba(0,0,0,0.9);">
                            <li>Персональні та промислові 3D-принтери.</li>
                            <li>Широкий вибір філаментів (PLA, PETG, ASA, PA-CF).</li>
                            <li>Оригінальні запчастини для Bambu Lab, Creality та Prusa.</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold" style="color: #ffffff; text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Наші переваги:</h5>
                        <ul style="color: rgba(255,255,255,0.85); text-shadow: 0 2px 5px rgba(0,0,0,0.9);">
                            <li>Прямі поставки від виробників.</li>
                            <li>Власний склад комплектуючих.</li>
                            <li>Гарантійна підтримка та консультації.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif ($page == 'contacts'): ?>
        <div class="container mt-5 mb-5 text-center">
            <h2 class="fw-bold mb-5" style="color: #ffffff; text-shadow: 0 2px 6px rgba(0,0,0,0.9);">Наші контакти</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 p-4 h-100 rounded-4 bg-transparent shadow-none">
                        <div class="display-4 mb-3" style="text-shadow: 0 2px 5px rgba(0,0,0,0.9);">🏢</div>
                        <h5 class="fw-bold" style="color: #ffffff; text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Головний офіс</h5>
                        <p style="color: rgba(255,255,255,0.85); text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Україна, м. Хмельницький<br>вул. Зарічанська, 11/4<br>БЦ "Майстер", оф. 302</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 p-4 h-100 rounded-4 bg-transparent shadow-none">
                        <div class="display-4 mb-3" style="text-shadow: 0 2px 5px rgba(0,0,0,0.9);">📱</div>
                        <h5 class="fw-bold" style="color: #ffffff; text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Телефони</h5>
                        <p style="color: rgba(255,255,255,0.85); text-shadow: 0 2px 5px rgba(0,0,0,0.9);">+380 (97) 123-45-67<br>+380 (50) 987-65-43<br>Пн-Пт: 09:00 - 18:00</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 p-4 h-100 rounded-4 bg-transparent shadow-none">
                        <div class="display-4 mb-3" style="text-shadow: 0 2px 5px rgba(0,0,0,0.9);">📧</div>
                        <h5 class="fw-bold" style="color: #ffffff; text-shadow: 0 2px 5px rgba(0,0,0,0.9);">E-mail</h5>
                        <p style="color: rgba(255,255,255,0.85); text-shadow: 0 2px 5px rgba(0,0,0,0.9);">Продаж: sales@make3d.ua<br>Тех. підтримка: support@make3d.ua</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <footer class="footer-info text-center">
        <div class="container">
            <p class="footer-text mb-0">© 2026 Інтернет-магазин Make3D. Всі права захищені.</p>
        </div>
    </footer>

    <script>
        function addToCart(event, form) {
            event.preventDefault(); // Зупиняємо перезавантаження сторінки

            let formData = new FormData(form);
            formData.append('ajax_add_to_cart', '1');

            let btn = form.querySelector('button');
            let originalText = btn.innerHTML;
            btn.innerHTML = '⏳...'; // Анімація завантаження
            btn.disabled = true;

            fetch('index.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(totalItems => {
                    let cartBtn = document.getElementById('cart-btn');
                    if (cartBtn) {
                        cartBtn.innerHTML = `🛒 Кошик <span class="badge bg-danger badge-cart">${totalItems}</span>`;
                    }

                    btn.innerHTML = '✅ Додано';
                    btn.classList.replace('btn-primary', 'btn-success');

                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.classList.replace('btn-success', 'btn-primary');
                        btn.disabled = false;
                    }, 1000);
                });
        }
    </script>

</body>

</html>