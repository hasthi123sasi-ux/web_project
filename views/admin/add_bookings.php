<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id      = trim($_POST['user_id']);
    $theatre_id   = trim($_POST['theatre_id']);
    $booking_date = trim($_POST['booking_date']);
    $status       = trim($_POST['status']);
    $total_price  = trim($_POST['total_price']);

    if (!$user_id || !$theatre_id || !$booking_date || !$status) {
        echo "<script>alert('All fields are required'); history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO bookings (user_id, theatre_id, booking_date, status, total_price, created_at)
        VALUES (:user_id, :theatre_id, :booking_date, :status, :total_price, NOW())
    ");

    $stmt->execute([
        ':user_id' => $user_id,
        ':theatre_id' => $theatre_id,
        ':booking_date' => $booking_date,
        ':status' => $status,
        ':total_price' => $total_price
    ]);

    echo "<script>alert('Booking added successfully!'); window.location='?route=bookings';</script>";
    exit;
}
?>
