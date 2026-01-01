<?php
require '../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* MUST BE LOGGED IN */
if (!isset($_SESSION['user_id'])) {
    header("Location: /web_project/?route=login&error=login_required");
    exit;
}

/* ONLY POST */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /web_project/?route=theatres");
    exit;
}

/* INPUTS */
$user_id       = $_SESSION['user_id'];
$theatre_id    = (int)($_POST['theatre_id'] ?? 0);
$booking_date  = $_POST['date'] ?? null;
$booking_time  = $_POST['time'] ?? null;
$event_type    = $_POST['event_type'] ?? '';
$guests        = (int)($_POST['guests'] ?? 0);
$requirements  = trim($_POST['requirements'] ?? '');
$redeem_points = (int)($_POST['redeem_points'] ?? 0);

/* THEME */
$theme        = $_POST['theme'] ?? 'Standard';
$theme_price  = (float)($_POST['theme_price'] ?? 0);

/* FETCH USER CURRENT POINTS FROM user_points */
$stmt = $conn->prepare("SELECT COALESCE(SUM(points),0) AS total_points FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$current_points = (int)$stmt->fetchColumn();

/* VALIDATE REDEEM POINTS */
$redeem_points = min($redeem_points, $current_points);

/* FETCH THEATRE */
$stmt = $conn->prepare("SELECT price, capacity FROM theatres WHERE id = ?");
$stmt->execute([$theatre_id]);
$theatre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$theatre) {
    header("Location: /web_project/?route=theatres&error=invalid_theatre");
    exit;
}

/* CAPACITY CHECK */
if ($guests > $theatre['capacity']) {
    header("Location: /web_project/?route=booking&theatre_id=$theatre_id&error=capacity_exceeded");
    exit;
}

/* ===== PRICE CALCULATION ===== */
$theatre_fee_total = $theatre['price'] * $guests;
$subtotal          = $theatre_fee_total + $theme_price;
$final_price       = max(0, $subtotal - $redeem_points);

/* INSERT BOOKING */
$stmt = $conn->prepare("
    INSERT INTO bookings (
        user_id, theatre_id, booking_date, booking_time,
        guests, event_type, requirements,
        theme, theme_price, total_price, status, points_used, discount_amount
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?)
");

$stmt->execute([
    $user_id,
    $theatre_id,
    $booking_date,
    $booking_time,
    $guests,
    $event_type,
    $requirements,
    $theme,
    $theme_price,
    $final_price,
    $redeem_points,
    $redeem_points // store discount_amount same as redeemed points
]);

$booking_id = $conn->lastInsertId();

/* DEDUCT REDEEMED POINTS AND RECORD HISTORY */
if ($redeem_points > 0) {
    $conn->beginTransaction();
    try {
        // Deduct points
        $stmt = $conn->prepare("INSERT INTO user_points (user_id, points, created_at, type) VALUES (?, ?, NOW(), 'redeem')");
        $stmt->execute([$user_id, -$redeem_points]);

        // Record history
        $stmt = $conn->prepare("
            INSERT INTO points_history (user_id, activity, points_change, balance_after, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$user_id, "Redeemed for booking #$booking_id", -$redeem_points, $current_points - $redeem_points]);

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollBack();
        die("Error deducting points: " . $e->getMessage());
    }
}

/* REDIRECT TO PAYMENT */
header("Location: /web_project/payment?booking_id=$booking_id");
exit;
