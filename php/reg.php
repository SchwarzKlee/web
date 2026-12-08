<?php
if (empty($_POST)) {
    header('Location: /index.php?tab=register');
    exit;
}
require_once __DIR__ . '/../config.php';

$login    = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['password_confirm'] ?? '';
$remember = !empty($_POST['remember']);
$role = 'гость';

$back = fn(string $e) => 'Location: /index.php?tab=register&error=' . $e;

if ($login === '' || $password === '' || $confirm === '') { header($back('empty')); exit; }
if ($password !== $confirm)                               { header($back('pass'));  exit; }
if (mb_strlen($password) < 5)                             { header($back('short')); exit; }

$stmt = mysqli_prepare($conn, 'SELECT `ID_клиента` FROM `клиенты` WHERE `Логин` = ?');
mysqli_stmt_bind_param($stmt, 's', $login);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header($back('login'));
    exit;
}
mysqli_stmt_close($stmt);


$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, 'INSERT INTO `клиенты` (`Логин`, `Пароль`, `Роль`) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sss', $login, $hash, $role);
mysqli_stmt_execute($stmt);
$userId = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

if ($remember) {
    session_set_cookie_params(['lifetime' => 60 * 60 * 24 * 30]);
}
session_start();
$_SESSION['user_id'] = $userId;
$_SESSION['role']   = $role;

header('Location: /main.php');
exit;
?>