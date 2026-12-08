<?php
require_once __DIR__ . '/../config.php';

if (($_SESSION['role'] ?? 'гость') !== 'админ') {
    header('Location: /main.php');
    exit;
}

$userRow = null;
if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = mysqli_prepare($conn, 'SELECT `ID_клиента`, `Логин`, `Роль` FROM `клиенты` WHERE `ID_клиента` = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $userRow = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if (!$userRow) {
    header('Location: /requests/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль пользователя</title>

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
            <form action="/requests/php/edit.php" method="post">
                <h2>Профиль пользователя</h2>

                <label for="login">Логин</label>
                <input type="text" id="login" name="login"
                       value="<?= htmlspecialchars($userRow['Логин']) ?>" readonly>

                <label for="role">Роль</label>
                <select id="role" name="role">
                    <?php
                    $roles = ['гость', 'оператор', 'админ'];
                    foreach ($roles as $r) {
                        $selected = ($r === $userRow['Роль']) ? 'selected' : '';
                        echo "<option value=\"$r\" $selected>" . htmlspecialchars($r) . "</option>";
                    }
                    ?>
                </select>

                <input type="hidden" name="id" value="<?= (int)$userRow['ID_клиента'] ?>">

                <button type="submit">Сохранить</button>
            </form>
        </div>
    </main>
</body>
</html>