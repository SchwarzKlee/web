<?php
require_once __DIR__ . '/../config.php';

if (($_SESSION['role'] ?? 'гость') !== 'админ') {
    header('Location: /main.php');
    exit;
}

$goodsRow = null;
if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = mysqli_prepare($conn, 'SELECT * FROM `товар` WHERE `ID_товара` = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $goodsRow = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if (!$goodsRow) {
    $goodsRow = ['ID_товара' => -1, 'Наименование' => '', 'Описание' => '', 'Цена' => '', 'Размер' => ''];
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
    <title>Товары</title>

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
            <form action="/products/php/edit.php" method="post">
                <h2><?= $isEdit ? 'Редактировать товар' : 'Новый товар' ?></h2>
                <input type="hidden" name="id" value="<?= (int)$goodsRow['ID_товара'] ?>">

                <label for="name">Наименование</label>
                <input type="text" name="name" id="name" placeholder="Наименование" required
                       value="<?= htmlspecialchars($goodsRow['Наименование']) ?>">

                <label for="opisanie">Описание</label>
                <textarea name="opisanie" id="opisanie" cols="30" rows="5" placeholder="Описание" required><?= htmlspecialchars($goodsRow['Описание']) ?></textarea>

                <label for="price">Цена</label>
                <input type="number" name="price" id="price" placeholder="Цена" required step="0.01"
                       value="<?= htmlspecialchars($goodsRow['Цена']) ?>">

                <label for="value">Размер</label>
                <input type="number" name="value" id="value" placeholder="Размер" required
                       value="<?= htmlspecialchars($goodsRow['Размер']) ?>">

                <input type="submit" value="Сохранить">
            </form>
        </div>
    </main>
</body>
</html>
