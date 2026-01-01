<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';

$stmt = $conn->prepare("INSERT INTO users (name,email,phone,password,role,created_at)
                        VALUES (?,?,?,?,?,NOW())");

$stmt->execute([
    $_POST['name'],
    $_POST['email'],
    $_POST['phone'],
    password_hash($_POST['password'], PASSWORD_DEFAULT),
    $_POST['role']
]);

header("Location: ?route=users");
exit;
