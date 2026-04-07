<?php
require 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$tab = $_GET['tab'] ?? 'products';
$edit_p = null;

if (isset($_GET['edit']) && $tab == 'products') {
    $id = (int)$_GET['edit'];
    $edit_p = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Оновлення статусу замовлення
    if (isset($_POST['update_status'])) {
        $order_id = (int)$_POST['order_id'];
        $new_status = $conn->real_escape_string($_POST['status']);
        $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");
        header("Location: admin.php?tab=orders&msg=status_updated");
        exit;
    }

    // Видалення замовлення
    if (isset($_POST['delete_order'])) {
        $order_id = (int)$_POST['order_id'];
        $conn->query("DELETE FROM orders WHERE id = $order_id");
        header("Location: admin.php?tab=orders&msg=order_deleted");
        exit;
    }

    // Додавання або редагування товару
    if (isset($_POST['add']) || isset($_POST['save_edit'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $price = $_POST['price'];
        $cat = $_POST['category'];
        $desc = $conn->real_escape_string($_POST['description']);

        $image_url = $edit_p['image_url'] ?? '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $file_name = time() . "_" . basename($_FILES["image_file"]["name"]);
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
                $image_url = $target_file;
            }
        }

        if (isset($_POST['save_edit'])) {
            $id = (int)$_POST['product_id'];
            $conn->query("UPDATE products SET name='$name', price=$price, category='$cat', image_url='$image_url', description='$desc' WHERE id=$id");
        } else {
            $conn->query("INSERT INTO products (name, price, category, image_url, description) VALUES ('$name', $price, '$cat', '$image_url', '$desc')");
        }
        header("Location: admin.php?tab=products");
        exit;
    }

    // Видалення товару
    elseif (isset($_POST['delete_product'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM products WHERE id=$id");
        header("Location: admin.php?tab=products");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <title>Адмінка | Make3D</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #1a1d20 !important;
            background: url('img/background/back1.png') no-repeat center center fixed !important;
            background-size: cover !important;
        }

        .admin-title {
            color: white;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.8);
        }

        .content-card {
            background: rgba(175, 182, 190, 0.95) !important;
            backdrop-filter: blur(8px);
        }

        .nav-tabs {
            background: rgba(175, 182, 190, 0.95);
            border-radius: 8px 8px 0 0;
            border-bottom: none;
        }

        .nav-tabs .nav-link.active {
            background: rgba(195, 200, 206, 1) !important;
            border-color: rgba(0, 0, 0, 0.1);
        }

        .bg-white {
            background-color: rgba(175, 182, 190, 0.95) !important;
        }

        .table {
            --bs-table-bg: transparent;
        }
    </style>
</head>

<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold admin-title">⚙️ Панель Адміністратора</h3>
            <a href="index.php" class="btn btn-light shadow-sm">← На сайт</a>
        </div>

        <ul class="nav nav-tabs mb-4 pt-2 px-2 shadow-sm">
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'products' ? 'active fw-bold text-primary' : 'text-secondary fw-bold' ?>" href="?tab=products">📦 Товари</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'orders' ? 'active fw-bold text-primary' : 'text-secondary fw-bold' ?>" href="?tab=orders">🧾 Замовлення</a>
            </li>
        </ul>

        <?php if ($tab == 'products'): ?>
            <div class="card content-card shadow-lg border-0 mb-5 p-4 rounded-bottom-4">
                <h5 class="mb-3 fw-bold text-dark"><?= $edit_p ? '📝 Редагувати товар' : '➕ Додати новий товар' ?></h5>
                <form method="POST" enctype="multipart/form-data">
                    <?php if ($edit_p): ?><input type="hidden" name="product_id" value="<?= $edit_p['id'] ?>"><?php endif; ?>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="small text-dark fw-bold">Назва</label><input type="text" name="name" class="form-control" value="<?= $edit_p['name'] ?? '' ?>" required></div>
                        <div class="col-md-2"><label class="small text-dark fw-bold">Ціна (₴)</label><input type="number" name="price" class="form-control" value="<?= $edit_p['price'] ?? '' ?>" required></div>
                        <div class="col-md-2">
                            <label class="small text-dark fw-bold">Категорія</label>
                            <select name="category" class="form-select">
                                <option value="printers" <?= ($edit_p['category'] ?? '') == 'printers' ? 'selected' : '' ?>>Принтери</option>
                                <option value="filaments" <?= ($edit_p['category'] ?? '') == 'filaments' ? 'selected' : '' ?>>Філаменти</option>
                                <option value="parts" <?= ($edit_p['category'] ?? '') == 'parts' ? 'selected' : '' ?>>Запчастини</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-dark fw-bold">Фотографія товару</label>
                            <input type="file" name="image_file" class="form-control bg-white" accept="image/*" <?= $edit_p ? '' : 'required' ?>>
                        </div>
                        <div class="col-12"><label class="small text-dark fw-bold">Опис</label><textarea name="description" class="form-control" rows="2" required><?= $edit_p['description'] ?? '' ?></textarea></div>
                        <div class="col-12 mt-3">
                            <?php if ($edit_p): ?>
                                <button name="save_edit" class="btn btn-warning shadow-sm fw-bold">Зберегти зміни</button>
                                <a href="admin.php?tab=products" class="btn btn-secondary shadow-sm fw-bold">Скасувати</a>
                            <?php else: ?>
                                <button name="add" class="btn btn-success px-5 shadow-sm fw-bold">Додати товар</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive content-card rounded-4 shadow-lg p-2">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark rounded-top">
                        <tr>
                            <th>ID</th>
                            <th>Фото</th>
                            <th>Назва</th>
                            <th>Ціна</th>
                            <th>Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
                        while ($p = $res->fetch_assoc()): ?>
                            <tr>
                                <td class="text-dark fw-bold"><?= $p['id'] ?></td>
                                <td><?php if ($p['image_url']): ?><img src="<?= htmlspecialchars($p['image_url']) ?>" width="40" height="40" style="object-fit:cover; border-radius:5px;"><?php else: ?><span class="badge bg-secondary">Немає</span><?php endif; ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($p['name']) ?></td>
                                <td class="text-success fw-bold"><?= $p['price'] ?> ₴</td>
                                <td>
                                    <a href="admin.php?tab=products&edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary bg-white">Редагувати</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Видалити цей товар назавжди?');">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <button name="delete_product" class="btn btn-sm btn-outline-danger bg-white">Видалити</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($tab == 'orders'): ?>
            <div class="card content-card shadow-lg border-0 p-4 rounded-bottom-4">
                <h5 class="mb-4 fw-bold text-dark">Список усіх замовлень</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center bg-white border-secondary">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Клієнт</th>
                                <th>Товари</th>
                                <th>Доставка</th>
                                <th>Сума</th>
                                <th>Статус</th>
                                <th>Дія</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
                            while ($o = $orders->fetch_assoc()):
                                $status_colors = ['В обробці' => 'bg-info text-dark', 'Відправлено' => 'bg-primary', 'Виконано' => 'bg-success', 'Скасовано' => 'bg-danger'];
                                $badge_class = $status_colors[$o['status']] ?? 'bg-secondary';
                            ?>
                                <tr>
                                    <td class="fw-bold text-dark"><?= $o['id'] ?></td>
                                    <td class="text-start small text-dark">
                                        <b><?= htmlspecialchars($o['last_name'] . ' ' . $o['first_name']) ?></b><br>
                                        📞 <?= htmlspecialchars($o['phone']) ?>
                                        <?php if ($o['needs_call']): ?><br><span class="badge bg-warning text-dark mt-1">Потребує дзвінка</span><?php endif; ?>
                                    </td>

                                    <td class="text-start small" style="color: #212529; max-width: 250px;">
                                        <?php if (isset($o['products_info']) && !empty($o['products_info'])): ?>
                                            <?= nl2br(htmlspecialchars($o['products_info'])) ?>
                                        <?php else: ?>
                                            <i class="text-muted">Старе замовлення</i>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-start small text-dark">
                                        🚚 <?= htmlspecialchars($o['delivery']) ?> (<?= htmlspecialchars($o['city']) ?>)<br>
                                        💳 <?= htmlspecialchars($o['payment']) ?>
                                    </td>
                                    <td class="fw-bold text-success text-nowrap"><?= $o['total_price'] ?> ₴</td>
                                    <td><span class="badge <?= $badge_class ?>"><?= $o['status'] ?></span></td>
                                    <td>
                                        <div class="d-flex flex-column align-items-center gap-2">
                                            <form method="POST" class="d-flex justify-content-center w-100">
                                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                                <select name="status" class="form-select form-select-sm me-1 bg-light text-dark" style="width: 110px;">
                                                    <option value="В обробці" <?= $o['status'] == 'В обробці' ? 'selected' : '' ?>>В обробці</option>
                                                    <option value="Відправлено" <?= $o['status'] == 'Відправлено' ? 'selected' : '' ?>>Відправлено</option>
                                                    <option value="Виконано" <?= $o['status'] == 'Виконано' ? 'selected' : '' ?>>Виконано</option>
                                                    <option value="Скасовано" <?= $o['status'] == 'Скасовано' ? 'selected' : '' ?>>Скасовано</option>
                                                </select>
                                                <button type="submit" name="update_status" class="btn btn-sm btn-success fw-bold">ОК</button>
                                            </form>

                                            <form method="POST" class="w-100" onsubmit="return confirm('УВАГА! Ви дійсно хочете безповоротно видалити це замовлення?');">
                                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                                <button type="submit" name="delete_order" class="btn btn-sm btn-outline-danger w-100 bg-white fw-bold">🗑️ Видалити</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>