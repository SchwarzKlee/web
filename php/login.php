<?php
if (empty($_POST)) {
    header('Location: /index.php');
    exit;
}

$login    = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';
$remember = !empty($_POST['remember']);

if ($remember) {
    session_set_cookie_params(['lifetime' => 60 * 60 * 24 * 30]);
    $_SESSION_EXPIRES = time() + 60 * 60 * 24 * 30;
} else {
    session_set_cookie_params(['lifetime' => 0]);
    $_SESSION_EXPIRES = time() + 60 * 60;
}
session_start();
require_once __DIR__ . '/../config.php';

$stmt = mysqli_prepare($conn, 'SELECT `ID_клиента`, `Пароль`, `Роль` FROM `клиенты` WHERE `Логин` = ?');
mysqli_stmt_bind_param($stmt, 's', $login);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user['Пароль'])) {
    $_SESSION['user_id'] = $user['ID_клиента'];
    $_SESSION['role']    = $user['Роль'] ?? 'гость';
    $_SESSION['expires'] = $_SESSION_EXPIRES;
    $stmt = mysqli_prepare($conn, 'UPDATE `клиенты` SET `Входов` = `Входов` + 1, `Последнее_посещение` = NOW() WHERE `ID_клиента` = ?');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: /main.php');
    exit;
}

header('Location: /index.php?tab=login&error=auth');
exit;
?>