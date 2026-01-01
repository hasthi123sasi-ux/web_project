<?php
session_start();
require __DIR__ . '/../../includes/db.php';

$email = $_POST['email'];
$pass  = $_POST['password'];

$stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($pass, $user['password']) && $user['role'] === 'admin') {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role']    = 'admin';
    $_SESSION['name']    = $user['name'];

    header("Location: /web_project/admin/?route=dashboard");
    exit;

} else {
    header("Location: /web_project/admin/?route=login&error=invalid");
    exit;
}
