<?php
require_once __DIR__ . '/config.php';
$dbStatus = mysqli_ping($conn) ? 'Соединение с БД успешно.' : 'Проблема с подключением к БД.';

session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

$role = $_SESSION['role'] ?? 'гость';
$isAdmin = ($role === 'админ');
$isOperator = ($role === 'оператор');

$hasRequest = false;
if ($role === 'гость') {
    $stmt = mysqli_prepare($conn,
        'SELECT COUNT(*) FROM `запрос_прав` WHERE `ID_клиента` = ? AND `Статус` = "новый"');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $hasRequest);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}

$visits = 0;
$lastVisit = null;
if ($isOperator) {
    $stmt = mysqli_prepare($conn,
        'SELECT `Входов`, `Последнее_посещение` FROM `клиенты` WHERE `ID_клиента` = ?');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $visits, $lastVisit);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завод "Прогресс"</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="assets/img/factory.png" alt="">
                <h1><a href="/main.php">Завод Прогресс</a></h1>
            </div>
            <nav>
                <ul>
                    <?php if ($isAdmin): ?>
                    <li><a href="/products/index.php">Товары</a></li>
                    <li>|</li>
                    <li><a href="/orders/index.php">Заказы</a></li>
                    <li>|</li>
                    <li><a href="/consumers/index.php">Заказчики</a></li>
                    <li>|</li>
                    <li><a href="/shipment/index.php">Отгрузка</a></li>
                    <li>|</li>
                    <li><a href="/requests/index.php">Доступы и профили</a></li>
                    <li>|</li>
                    <li><a href="/report/index.php">Ведомость</a></li>
                    <li>|</li>
                    <?php elseif ($isOperator): ?>
                    <li><a href="/report/index.php">Ведомость</a></li>
                    <li>|</li>
                    <?php endif; ?>
                    <li><a href="/php/logout.php">Выход</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main">
    <div class="center-panel">
        <h2>Завод "Прогресс"</h2>
        <?php if ($isOperator): ?>
            <?php if ($visits <= 1): ?>
                <div class="panel panel-green">
                    <p>Добро пожаловать!</p>
                </div>
            <?php else: ?>
                <div class="panel panel-green">
                    <p>Вы зашли в <?= $visits ?> раз. Последнее посещение: <?= date('d.m.Y H:i:s', strtotime($lastVisit)) ?>.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="panel">
            <p><? echo $dbStatus; ?></p>
        </div>
        <div class="panel-table">
            <?php if ($isAdmin): ?>
            <div class="panel">
                <img src="assets/img/Товары.png">
                <a href="/products/index.php">Товары</a>
            </div>
            <div class="panel">
                <img src="assets/img/Заказы.png">
                <a href="/orders/index.php">Заказы</a>
            </div>
            <div class="panel">
                <img src="assets/img/Заказчики.png">
                <a href="/consumers/index.php">Заказчики</a>
            </div>
            <div class="panel">
                <img src="assets/img/Отгрузка.png">
                <a href="/shipment/index.php">Отгрузка</a>
            </div>
            <div class="panel">
                <img src="assets/img/Доступ.svg">
                <a href="/requests/index.php">Доступы и профили</a>
            </div>
            <div class="panel">
                <img src="assets/img/Ведомость.svg">
                <a href="/report/index.php">Ведомость</a>
            </div>

            <?php elseif ($isOperator): ?>
            <div class="panel">
                <img src="assets/img/Ведомость.svg">
                <a href="/report/index.php">Ведомость</a>
            </div>
            <?php endif; ?>
            </div>

            <?php if ($role === 'гость'): ?>
                <div class="request-block">
                    <?php if ($hasRequest): ?>
                        <p>Запрос на права оператора отправлен. Ожидайте решения администратора.</p>
                    <?php else: ?>
                        <form method="post" action="/php/request_role.php">
                            <button type="submit">Запросить права оператора</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>