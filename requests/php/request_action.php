<?php
require_once __DIR__ . '/../../config.php';
if (($_SESSION['role'] ?? 'гость') !== 'админ') {
    header('Location: /main.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if ($id > 0 && in_array($action, ['approve', 'reject'], true)) {
    $status = ($action === 'approve') ? 'одобрен' : 'отклонён';

    $stmt = mysqli_prepare($conn,
        'UPDATE `запрос_прав` SET `Статус` = ? WHERE `ID_запроса` = ? AND `Статус` = "новый"');
    mysqli_stmt_bind_param($stmt, 'si', $status, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($action === 'approve') {
        $stmt = mysqli_prepare($conn,
            'UPDATE `клиенты` SET `Роль` = "оператор"
             WHERE `ID_клиента` = (SELECT `ID_клиента` FROM `запрос_прав` WHERE `ID_запроса` = ?)');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

header('Location: /requests/index.php');
exit;
?>