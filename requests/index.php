<?php
require_once __DIR__ . '/../config.php';

if (($_SESSION['role'] ?? 'гость') !== 'админ') {
    header('Location: /main.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профили пользователей</title>
    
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
                    <li><a class="in">Доступы и профили</a></li>
                    <li>|</li>
                    <li><a href="/report/index.php">Ведомость</a></li>
                    <li>|</li>
                    <li><a href="/php/logout.php">Выход</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="addButton">
            <h1>Запросы на повышение роли</h1>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Логин</th>
                    <th>Дата</th>
                    <th>Роль</th>
                    <th>Статус</th>
                    <th>Повысить</th>
                    <th>Отказать</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = 'SELECT
                        z.`ID_запроса`,
                        k.`Логин`,
                        z.`Дата`,
                        k.`Роль`,
                        z.`Статус`
                    FROM `запрос_прав` z
                    JOIN `клиенты` k ON k.`ID_клиента` = z.`ID_клиента`
                    ORDER BY
                        (z.`Статус` = "новый") DESC,
                        z.`Дата` DESC
                ';
                $result = mysqli_query($conn, $sql);

                if ($result) {
                    $counter = 0;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $counter++;
                        $id = $row['ID_запроса'];
                        
                        if ($row['Статус'] === 'новый') {
                            $actions = "
                                <td><a href='php/request_action.php?id=$id&action=approve'>Повысить</a></td>
                                <td><a href='php/request_action.php?id=$id&action=reject'>Отказать</a></td>";
                        } else {
                            $actions = '<td></td><td></td>';
                        }
                        echo "
                        <tr>
                            <td>$counter</td>
                            <td>".htmlspecialchars($row['Логин'])."</td>
                            <td>".date('d.m.Y', strtotime($row['Дата']))."</td>
                            <td>".htmlspecialchars($row['Роль'])."</td>
                            <td>".htmlspecialchars($row['Статус'])."</td>
                            $actions
                        </tr>
                        ";
                    }

                    if ($counter === 0) {
                        echo '<tr><td colspan="7" style="text-align:center">Запросов нет</td></tr>';
                    }
                } else {
                    echo '<tr><td colspan="7">Ошибка запроса: ' . htmlspecialchars(mysqli_error($conn)) . '</td></tr>';
                }
                ?>
            </tbody>
        </table>
        <div class="addButton">
            <h1>Профили пользователей</h1>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Логин</th>
                    <th>Роль</th>
                    <th>Редактировать</th>
                    <th>Удалить</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once __DIR__ . '/../config.php';
                $sql = 'SELECT `ID_клиента`, `Логин`, `Роль` FROM `клиенты`';
                $stmt = mysqli_prepare($conn, $sql);
                if ($stmt) {
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    if ($result) {
                        $counter = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $counter++;
                            $id = $row['ID_клиента'];
                            echo "
                            <tr>
                                <td>$counter</td>
                                <td>".$row['Логин']."</td>
                                <td>".$row['Роль']."</td>
                                <td><a href='createAndEdit.php?id=".$id."'>Редактировать</a></td>
                                <td><a href='php/delete.php?id=".$id."'>Удалить</a></td>
                            </tr>
                            ";
                        }
                    } else {
                        $errorMessage = mysqli_error($conn);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $errorMessage = mysqli_error($conn);
                }
                ?>
            </tbody>
        </table>
    </main>
</body>
</html>