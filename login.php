<?php
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';
$action = $_GET['action'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];

    if (isset($_POST['register'])) {
        $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
        if ($check->num_rows > 0) {
            $error = 'Користувач з таким логіном вже існує!';
        } elseif (strlen($password) < 4) {
            $error = 'Пароль має містити мінімум 4 символи!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$hash', 'client')");
            $success = 'Реєстрація успішна! Тепер ви можете увійти.';
            $action = 'login';
        }
    } elseif (isset($_POST['login'])) {
        $result = $conn->query("SELECT * FROM users WHERE username = '$username'");
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header("Location: index.php");
                exit;
            } else {
                $error = 'Невірний пароль!';
            }
        } else {
            $error = 'Користувача не знайдено!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <title>Вхід та Реєстрація | Make3D</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #1a1d20 !important;
            background: url('img/background/back1.png') no-repeat center center fixed !important;
            background-size: cover !important;
        }

        .auth-card {
            background: rgba(175, 182, 190, 0.95) !important;
            backdrop-filter: blur(8px);
        }
    </style>
</head>

<body class="d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card shadow-lg border-0 rounded-4 p-4">

                    <div class="d-flex justify-content-center mb-4">
                        <div class="btn-group w-100 shadow-sm">
                            <a href="?action=login" class="btn <?= $action == 'login' ? 'btn-primary' : 'btn-light border' ?>">Вхід</a>
                            <a href="?action=register" class="btn <?= $action == 'register' ? 'btn-primary' : 'btn-light border' ?>">Реєстрація</a>
                        </div>
                    </div>

                    <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success py-2"><?= $success ?></div><?php endif; ?>

                    <?php if ($action == 'login'): ?>
                        <h4 class="text-center mb-4 fw-bold text-dark">Авторизація</h4>
                        <form method="POST">
                            <div class="mb-3"><label class="form-label text-dark small fw-bold">Логін</label><input type="text" name="username" class="form-control" required></div>
                            <div class="mb-4"><label class="form-label text-dark small fw-bold">Пароль</label><input type="password" name="password" class="form-control" required></div>
                            <button type="submit" name="login" class="btn btn-primary w-100 mb-3 fw-bold shadow-sm">Увійти</button>
                        </form>
                    <?php else: ?>
                        <h4 class="text-center mb-4 fw-bold text-dark">Створити акаунт</h4>
                        <form method="POST">
                            <div class="mb-3"><label class="form-label text-dark small fw-bold">Придумайте логін</label><input type="text" name="username" class="form-control" required></div>
                            <div class="mb-4"><label class="form-label text-dark small fw-bold">Придумайте пароль (мін. 4 символи)</label><input type="password" name="password" class="form-control" required></div>
                            <button type="submit" name="register" class="btn btn-success w-100 mb-3 fw-bold shadow-sm">Зареєструватися</button>
                        </form>
                    <?php endif; ?>

                    <a href="index.php" class="btn btn-outline-secondary w-100 bg-white">← Повернутися в магазин</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>