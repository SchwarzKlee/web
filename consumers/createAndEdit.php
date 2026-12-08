<?php
require_once __DIR__ . '/../config.php';

if (($_SESSION['role'] ?? 'гость') !== 'админ') {
    header('Location: /main.php');
    exit;
}

$clientRow = null;
if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = mysqli_prepare($conn, 'SELECT * FROM `заказчик` WHERE `ID_заказчика` = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $clientRow = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if (!$clientRow) {
    // не передан id или заказчик не найден — показываем пустую форму «создать»
    $clientRow = ['ID_заказчика' => -1, 'Наименование' => '', 'ИНН' => '', 'Юридический адрес' => '', 'Контактное лицо' => '', 'Телефон' => '', 'Email' => ''];
    $isEdit = false;
} else {
    $isEdit = true;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказчики</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="/assets/img/factory.png" alt="">
                <h1><a href="/main.php">Завод Прогресс</a></h1>
            </div>
            <nav>
                <ul>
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
                    <li><a href="/php/logout.php">Выход</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main">
        <div class="form">
            <form action="/consumers/php/edit.php" method="post">
                <h2><?= $isEdit ? 'Редактировать заказчика' : 'Новый заказчик' ?></h2>
                <input type="hidden" name="id" value="<?= (int)$clientRow['ID_заказчика'] ?>">

                <label for="name">Наименование</label>
                <input type="text" name="name" id="name" placeholder="Наименование" required
                       value="<?= htmlspecialchars($clientRow['Наименование']) ?>">

                <label for="inn">ИНН</label>
                <input type="text" name="inn" id="inn" placeholder="ИНН" required
                       value="<?= htmlspecialchars($clientRow['ИНН']) ?>">

                <label for="address">Юридический адрес</label>
                <input type="text" name="address" id="address" placeholder="Юридический адрес" required
                       value="<?= htmlspecialchars($clientRow['Юридический адрес']) ?>">

                <label for="contact">Контактное лицо</label>
                <input type="text" name="contact" id="contact" placeholder="Контактное лицо" required
                       value="<?= htmlspecialchars($clientRow['Контактное лицо']) ?>">

                <label for="number">Номер телефона</label>
                <input type="text" name="number" id="number" placeholder="Телефон" required
                       value="<?= htmlspecialchars($clientRow['Телефон']) ?>">

                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Email" required
                       value="<?= htmlspecialchars($clientRow['Email']) ?>">

                <input type="submit" value="Сохранить">
            </form>
        </div>
    </main>
</body>
</html>
