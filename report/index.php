<?php
require_once __DIR__ . '/../config.php';
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

$role = $_SESSION['role'] ?? 'оператор';
$isAdmin = ($role === 'админ');

$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
if ($year < 2000 || $year > 2100) $year = (int)date('Y');

$from = sprintf('%04d-01-01', $year);
$to   = sprintf('%04d-01-01', $year + 1);

$sql = '
    SELECT
        t.Наименование AS Товар,
        t.Цена         AS Цена,
        c.Наименование AS Заказчик,
        z.Количество   AS Факт,
        z.Плановая     AS План
    FROM `отгрузка` z
    JOIN `заказ`    o ON o.ID_заказа    = z.ID_заказа
    JOIN `заказчик` c ON c.ID_заказчика = o.ID_заказчика
    JOIN `товар`    t ON t.ID_товара    = z.ID_товара
    WHERE z.`Дата отгрузки` >= ? AND z.`Дата отгрузки` < ?
    ORDER BY t.Наименование, c.Наименование
';

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ss', $from, $to);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$groups = [];
$grand  = ['plan' => 0, 'fact' => 0];

while ($row = mysqli_fetch_assoc($result)) {
    $plan = (int)$row['План'];
    $fact = (int)$row['Факт'];

    $name = $row['Товар'];
    if (!isset($groups[$name])) {
        $groups[$name] = ['price' => (float)$row['Цена'], 'rows' => [], 'plan' => 0, 'fact' => 0];
    }
    $groups[$name]['rows'][] = [
        'customer' => $row['Заказчик'] ?: 'Не указан',
        'plan'     => $plan,
        'fact'     => $fact,
        'dev'      => $fact - $plan,
    ];
    $groups[$name]['plan'] += $plan;
    $groups[$name]['fact'] += $fact;
    $grand['plan'] += $plan;
    $grand['fact'] += $fact;
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ведомость поставок — Завод "Прогресс"</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="/assets/img/factory.png" alt="Логотип завода Прогресс">
                <h1><a href="/index.php">Завод Прогресс</a></h1>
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
                    <?php endif; ?>
                    <li><a class="in">Ведомость</a></li>
                    <li>|</li>
                    <li><a href="/php/logout.php">Выход</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="doc-toolbar">
            <div class="doc-toolbar-year">
                <a href="?year=<?= $year - 1 ?>">&lt;</a>
                <span><?= $year ?> год</span>
                <a href="?year=<?= $year + 1 ?>">&gt;</a>
            </div>
            <a class="doc-download" href="download_docx.php?year=<?= $year ?>">Скачать документ (.docx)</a>
        </div>

        <div class="document">
            <p class="doc-title">
                Ведомость поставок товаров заказчикам<br>заводом "Прогресс" за <?= $year ?> год
            </p>

            <table class="doc-table">
                <thead>
                    <tr>
                        <th>Наименование<br>заказчика</th>
                        <th>Цена товара,<br>тыс. руб.</th>
                        <th>Плановая<br>поставка, шт.</th>
                        <th>Фактически<br>отгружено, шт.</th>
                        <th>Отклонение,<br>шт.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$groups): ?>
                        <tr><td colspan="5" class="doc-empty">Данных за <?= $year ?> год нет</td></tr>
                    <?php endif; ?>

                    <?php foreach ($groups as $productName => $g): ?>
                        <tr>
                            <td colspan="5" class="doc-group">Товар: <?= htmlspecialchars($productName) ?></td>
                        </tr>
                        <?php foreach ($g['rows'] as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['customer']) ?></td>
                            <td><?= number_format($g['price'] / 1000, 3, ',', ' ') ?></td>
                            <td><?= $r['plan'] ?></td>
                            <td><?= $r['fact'] ?></td>
                            <td><?= $r['dev'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="doc-total">
                            <td>Итого по товару:</td>
                            <td></td>
                            <td><?= $g['plan'] ?></td>
                            <td><?= $g['fact'] ?></td>
                            <td><?= $g['fact'] - $g['plan'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="doc-total">
                        <td>ИТОГО:</td>
                        <td></td>
                        <td><?= $grand['plan'] ?></td>
                        <td><?= $grand['fact'] ?></td>
                        <td><?= $grand['fact'] - $grand['plan'] ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </main>
</body>
</html>