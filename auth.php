<?php
require_once __DIR__ . '/functions.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = db()->prepare('SELECT id, password FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    flash('success', 'Login berhasil.');
    header('Location: dashboard.php');
    exit;
}

flash('error', 'Username atau password salah.');
header('Location: Login.php');
exit;
