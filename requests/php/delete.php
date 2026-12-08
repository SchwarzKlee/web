<?php
require_once __DIR__ . '/../../config.php';

if (($_SESSION['role'] ?? 'гость') !== 'админ') {
    header('Location: /main.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = mysqli_prepare($conn, 'DELETE FROM `клиенты` WHERE `ID_клиента` = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header('Location: /requests/index.php');
exit;
?>