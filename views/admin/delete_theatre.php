<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM theatres WHERE id = ?");
$stmt->execute([$id]);

header("Location: ?route=theatres&success=deleted");
exit;
