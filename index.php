<?php
require_once __DIR__ . '/config.php';

session_start();
if (!empty($_SESSION['user_id'])) {
    header('Location: /main.php');
    exit;
}

$tab = ($_GET['tab'] ?? 'register') === 'login' ? 'login' : 'register';
$error = '';
if (!empty($_GET['error'])) {
    $errors = [
        'empty' => 'Заполните все поля.',
        'pass'  => 'Пароли не совпадают.',
        'short' => 'Пароль должен быть не короче 5 символов.',
        'login' => 'Такой логин уже занят.',
        'auth'  => 'Неверный логин или пароль.',
    ];
    $error = $errors[$_GET['error']] ?? 'Ошибка. Проверьте данные.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tab === 'register' ? 'Регистрация' : 'Авторизация' ?> — Завод "Прогресс"</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="assets/img/factory.png" alt="">
                <h1><a>Завод Прогресс</a></h1>
            </div>
        </div>
    </header>
    <main class="main">
        <div class="auth-box">
            <div class="auth-tabs">
                <a href="index.php?tab=login" class="<?= $tab === 'login' ? 'active' : '' ?>">Авторизация</a>
                <a href="index.php?tab=register" class="<?= $tab === 'register' ? 'active' : '' ?>">Регистрация</a>
            </div>

            <?php if ($error): ?>
                <p class="auth-error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <?php if ($tab === 'login'): ?>
                <form action="php/login.php" method="post" class="auth-form">
                    <input type="text" name="login" placeholder="Логин" required>
                    <input type="password" name="password" placeholder="Пароль" required>
                    <label class="auth-remember">
                        <input type="checkbox" name="remember" value="1"> Запомнить меня
                    </label>
                    <button type="submit">Войти</button>
                    <p class="auth-switch">Нет аккаунта? <a href="index.php?tab=register">Зарегистрируйтесь</a></p>
                </form>
            <?php else: ?>
                <form action="php/reg.php" method="post" class="auth-form">
                    <input type="text" name="login" placeholder="Логин" required>
                    <input type="password" name="password" placeholder="Пароль" required>
                    <input type="password" name="password_confirm" placeholder="Подтверждение пароля" required>
                    <label class="auth-remember">
                        <input type="checkbox" name="remember" value="1"> Запомнить меня
                    </label>
                    <button type="submit">Зарегистрироваться</button>
                    <p class="auth-switch">Уже есть аккаунт? <a href="index.php?tab=login">Авторизуйтесь</a></p>
                </form>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <p>Разраотчик: студентка группы ВОЗПИ41 Бельченкова Диана Проект: Разработка web-приложения для завода "Прогресс"</p>
    </footer>
</body>
</html>
