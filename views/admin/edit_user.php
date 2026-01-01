<?php
require __DIR__ . '/../includes/auth_admin.php';
require __DIR__ . '/../includes/db.php';

$id    = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role  = trim($_POST['role'] ?? '');

if (!$id || $name === '' || $email === '' || $role === '') {
    header("Location: ?route=users&error=invalid_input");
    exit;
}

$stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
$stmt->execute([$id]);
if (!$stmt->fetch()) {
    header("Location: ?route=users&error=not_found");
    exit;
}

$update = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
$update->execute([$name, $email, $role, $id]);

header("Location: ?route=users&success=updated");
exit;
