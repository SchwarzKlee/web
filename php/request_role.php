<?php
require_once __DIR__ . '/../config.php';

if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? 'гость') !== 'гость') {
    header('Location: /main.php');
    exit;
}
$stmt = mysqli_prepare($conn,
    'SELECT COUNT(*) FROM `запрос_прав` WHERE `ID_клиента` = ? AND `Статус` = "новый"');
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $count);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($count === 0) {
    $stmt = mysqli_prepare($conn,
        'INSERT INTO `запрос_прав` (`ID_клиента`) VALUES (?)');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header('Location: /main.php?request=sent');
exit;
?>