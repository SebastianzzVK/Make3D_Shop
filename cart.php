<?php
require 'db.php';

if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

$success = false;
$will_call = false;

if (isset($_POST['checkout'])) {
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 'NULL';
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $middle_name = $conn->real_escape_string($_POST['middle_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $deliv = $conn->real_escape_string($_POST['delivery']);
    $city = $conn->real_escape_string($_POST['city']);
    $branch = $conn->real_escape_string($_POST['post_branch']);
    $pay = $conn->real_escape_string($_POST['payment']);
    $comment = $conn->real_escape_string($_POST['comment']);
    $call = isset($_POST['needs_call']) ? 1 : 0;
    $total = (float)$_POST['total_price'];

    // НОВЕ: Збираємо список товарів з кошика
    $products_arr = [];
    foreach ($_SESSION['cart'] as $id => $qty) {
        $res = $conn->query("SELECT name FROM products WHERE id = " . (int)$id);
        if ($p = $res->fetch_assoc()) {
            $products_arr[] = "• " . $p['name'] . " (" . $qty . " шт.)";
        }
    }
    // Об'єднуємо їх текстом з перенесенням рядків
    $products_info = $conn->real_escape_string(implode("\n", $products_arr));

    // Додали products_info у запит до БД
    $conn->query("INSERT INTO orders (user_id, last_name, first_name, middle_name, phone, delivery, city, post_branch, payment, comment, needs_call, total_price, products_info) 
                  VALUES ($user_id, '$last_name', '$first_name', '$middle_name', '$phone', '$deliv', '$city', '$branch', '$pay', '$comment', $call, $total, '$products_info')");

    unset($_SESSION['cart']);
    $success = true;
    $will_call = ($call == 1);
}
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <title>Кошик | Оформлення</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: url('img/background/back1.png') no-repeat center center fixed;
            background-size: cover;
        }

        .content-card {
            background: rgba(175, 182, 190, 0.95) !important;
            backdrop-filter: blur(8px);
        }

        .bg-white {
            background-color: rgba(175, 182, 190, 0.95) !important;
        }

        .table {
            --bs-table-bg: transparent;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">← Повернутися до магазину</a>
        </div>
    </nav>

    <div class="container mb-5">
        <?php if ($success): ?>
            <div class="alert alert-success content-card text-center p-5 shadow-lg rounded-4">
                <h2 class="fw-bold">Дякуємо за замовлення!</h2>
                <?php if ($will_call): ?>
                    <p class="lead">Наш менеджер зв'яжеться з вами найближчим часом для підтвердження деталей.</p>
                <?php else: ?>
                    <p class="lead">Ваше замовлення успішно прийнято в обробку. Очікуйте на SMS із номером ТТН.</p>
                <?php endif; ?>
                <a href="index.php" class="btn btn-success mt-3 px-4 shadow">На головну</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php?page=profile" class="btn btn-outline-success mt-3 px-4 ms-2 shadow-sm">В історію покупок</a>
                <?php endif; ?>
            </div>
        <?php elseif (empty($_SESSION['cart'])): ?>
            <div class="text-center p-5 content-card shadow-lg rounded-4">
                <h3 class="fw-bold">Ваш кошик порожній</h3>
                <p class="text-muted">Додайте товари, щоб оформити замовлення.</p>
                <a href="index.php" class="btn btn-primary mt-3 px-4 shadow">Перейти до покупок</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card content-card shadow-lg border-0 p-4 h-100 rounded-4">
                        <h4 class="mb-4 fw-bold">Ваше замовлення</h4>
                        <table class="table align-middle">
                            <thead class="text-muted small">
                                <tr>
                                    <th>Товар</th>
                                    <th class="text-center">К-сть</th>
                                    <th class="text-end">Сума</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total = 0;
                                // Проходимось по масиву де $id - це ID товару, а $qty - вибрана кількість
                                foreach ($_SESSION['cart'] as $id => $qty):
                                    $res = $conn->query("SELECT * FROM products WHERE id = " . (int)$id);
                                    if ($p = $res->fetch_assoc()):
                                        $subtotal = $p['price'] * $qty;
                                        $total += $subtotal;
                                ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($p['name']) ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary fs-6 rounded-pill px-3 shadow-sm"><?= $qty ?> шт.</span>
                                            </td>
                                            <td class="text-success text-end fw-bold fs-6"><?= number_format($subtotal, 0, '', ' ') ?> ₴</td>
                                            <td class="text-end" width="40"><a href="?remove=<?= $id ?>" class="text-danger fs-5 text-decoration-none">✖</a></td>
                                        </tr>
                                <?php endif;
                                endforeach; ?>
                            </tbody>
                        </table>
                        <h4 class="text-end mt-4 border-top border-secondary pt-3 fw-bold">Разом до оплати: <span class="text-primary"><?= number_format($total, 0, '', ' ') ?> ₴</span></h4>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card content-card shadow-lg border-0 p-4 rounded-4">
                        <h4 class="mb-4 fw-bold">Дані для доставки</h4>
                        <form method="POST">
                            <input type="hidden" name="total_price" value="<?= $total ?>">

                            <div class="row g-2 mb-3">
                                <div class="col-md-4"><label class="small text-muted fw-bold">Прізвище</label><input type="text" name="last_name" class="form-control" required></div>
                                <div class="col-md-4"><label class="small text-muted fw-bold">Ім'я</label><input type="text" name="first_name" class="form-control" required></div>
                                <div class="col-md-4"><label class="small text-muted fw-bold">По батькові</label><input type="text" name="middle_name" class="form-control" required></div>
                            </div>

                            <div class="mb-3"><label class="small text-muted fw-bold">Номер телефону</label><input type="tel" name="phone" class="form-control" placeholder="+380..." required></div>

                            <div class="mb-3">
                                <label class="small text-muted fw-bold">Спосіб доставки</label>
                                <select name="delivery" class="form-select">
                                    <option value="Нова Пошта">Нова Пошта</option>
                                    <option value="Укрпошта">Укрпошта</option>
                                </select>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-6"><label class="small text-muted fw-bold">Населений пункт</label><input type="text" name="city" class="form-control" placeholder="Напр: м. Хмельницький" required></div>
                                <div class="col-md-6"><label class="small text-muted fw-bold">Відділення</label><input type="text" name="post_branch" class="form-control" placeholder="Напр: Відділення №1" required></div>
                            </div>

                            <div class="mb-3">
                                <label class="small text-muted fw-bold">Спосіб оплати</label>
                                <select name="payment" class="form-select">
                                    <option value="Картою на сайті">Картою онлайн</option>
                                    <option value="При отриманні">При отриманні (Накладений платіж)</option>
                                </select>
                            </div>

                            <div class="mb-4"><label class="small text-muted fw-bold">Коментар до замовлення</label><textarea name="comment" class="form-control" rows="2"></textarea></div>

                            <div class="form-check mb-4">
                                <input class="form-check-input border-secondary" type="checkbox" name="needs_call" id="call">
                                <label class="form-check-label small fw-bold text-dark" for="call">Передзвонити для підтвердження?</label>
                            </div>

                            <button type="submit" name="checkout" class="btn btn-success w-100 py-3 fw-bold fs-5 shadow-sm">ПІДТВЕРДИТИ ЗАМОВЛЕННЯ</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>