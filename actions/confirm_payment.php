<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

define('POINT_VALUE', 0.1); // 1 point = €0.1
define('MIN_REDEEMABLE_POINTS', 500); // minimum points to redeem

try {

    $data = json_decode(file_get_contents("php://input"), true);
    if (!$data || empty($data['booking_id']) || !isset($data['amount'])) {
        throw new Exception("Invalid payload");
    }

    $booking_id = (int)$data['booking_id'];
    $paid_amount = (float)$data['amount']; // amount after applying points

    // Fetch booking
    $stmt = $conn->prepare("
        SELECT id, user_id, total_price, payment_status
        FROM bookings
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) throw new Exception("Booking not found");

    if ($booking['payment_status'] === 'paid') {
        echo json_encode(['success' => true, 'already_paid' => true]);
        exit;
    }

    $conn->beginTransaction();

    // Calculate discount applied
    $discount_applied = max(0, $booking['total_price'] - $paid_amount);
    $points_to_deduct = (int) round($discount_applied / POINT_VALUE);

    // Fetch current user points balance
    $balance_before = (int)$conn->query("
        SELECT COALESCE(SUM(points),0)
        FROM user_points
        WHERE user_id = {$booking['user_id']}
    ")->fetchColumn();

    // Deduct points only if balance >= MIN_REDEEMABLE_POINTS
    if ($points_to_deduct >= MIN_REDEEMABLE_POINTS && $balance_before >= MIN_REDEEMABLE_POINTS) {
        // Cap points_to_deduct to the available balance
        $points_to_deduct = min($points_to_deduct, $balance_before);

        $stmt = $conn->prepare("
            INSERT INTO user_points (user_id, points, booking_id, type)
            VALUES (?, ?, ?, 'redeem')
        ");
        $stmt->execute([$booking['user_id'], -$points_to_deduct, $booking_id]);

        $balance_after = $balance_before - $points_to_deduct;

        $conn->prepare("
            INSERT INTO points_history
            (user_id, activity, points_change, balance_after)
            VALUES (?, ?, ?, ?)
        ")->execute([
            $booking['user_id'],
            "Redeemed points for booking #{$booking_id}",
            -$points_to_deduct,
            $balance_after
        ]);

        $conn->prepare("UPDATE users SET points=? WHERE id=?")
             ->execute([$balance_after, $booking['user_id']]);
    } else {
        $points_to_deduct = 0; // No points deducted
        $balance_after = $balance_before;
    }

    // Mark booking as paid
    $conn->prepare("
        UPDATE bookings
        SET payment_status='paid', status='paid', payment_method='paypal', paid_at=NOW()
        WHERE id=?
    ")->execute([$booking_id]);

    // Add transaction
    $conn->prepare("
        INSERT INTO transactions (booking_id, user_id, amount, method, status)
        VALUES (?, ?, ?, 'paypal', 'success')
    ")->execute([$booking_id, $booking['user_id'], $paid_amount]);

    // Earn points only on actual cash paid
    $points_earned = (int) floor($paid_amount / 10); // 1 point per €10

    if ($points_earned > 0) {
        $conn->prepare("
            INSERT INTO user_points (user_id, points, booking_id, type)
            VALUES (?, ?, ?, 'earned')
        ")->execute([$booking['user_id'], $points_earned, $booking_id]);

        // Update balance
        $balance_after += $points_earned;

        $conn->prepare("
            INSERT INTO points_history
            (user_id, activity, points_change, balance_after)
            VALUES (?, ?, ?, ?)
        ")->execute([
            $booking['user_id'],
            "Earned points from booking #{$booking_id}",
            $points_earned,
            $balance_after
        ]);

        $conn->prepare("UPDATE users SET points=? WHERE id=?")
             ->execute([$balance_after, $booking['user_id']]);
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'points_earned' => $points_earned,
        'points_deducted' => $points_to_deduct,
        'final_balance' => $balance_after
    ]);
    exit;

} catch (Throwable $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
