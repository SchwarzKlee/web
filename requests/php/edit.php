<?php
require_once __DIR__ . '/../../config.php';

if (($_SESSION['role'] ?? 'гость') !== 'админ') {
    header('Location: /main.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$role = $_POST['role'] ?? '';

if ($id > 0 && in_array($role, ['админ', 'оператор', 'гость'], true)) {
    $stmt = mysqli_prepare($conn,
        'UPDATE `клиенты` SET `Роль` = ? WHERE `ID_клиента` = ?');
    mysqli_stmt_bind_param($stmt, 'si', $role, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header('Location: /requests/index.php');
exit;
?>