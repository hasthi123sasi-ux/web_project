<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';


$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: ?route=bookings&error=invalid_id");
    exit;
}

$check = $conn->prepare("SELECT id FROM bookings WHERE id = ?");
$check->execute([$id]);

if (!$check->fetch()) {
    header("Location: ?route=bookings&error=not_found");
    exit;
}


$del = $conn->prepare("DELETE FROM bookings WHERE id = ?");
$del->execute([$id]);

header("Location: ?route=bookings&success=deleted");
exit;
