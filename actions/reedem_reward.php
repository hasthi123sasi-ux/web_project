<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ?route=rewards");
    exit;
}

$user_id   = $_SESSION['user_id'];
$reward_id = (int)($_POST['reward_id'] ?? 0);

if (!$reward_id) {
    die("Invalid reward");
}

/* Fetch reward */
$stmt = $conn->prepare("SELECT * FROM rewards WHERE id = ?");
$stmt->execute([$reward_id]);
$reward = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reward) {
    die("Reward not found");
}

/* Current points */
$stmt = $conn->prepare("
    SELECT COALESCE(SUM(points),0)
    FROM user_points
    WHERE user_id = ?
");
$stmt->execute([$user_id]);
$currentPoints = (int)$stmt->fetchColumn();

if ($currentPoints < $reward['cost']) {
    die("Not enough points");
}

/* Determine suitable theatre */
function getTheatreForReward(PDO $conn, int $rewardCost): ?array
{
    if ($rewardCost <= 500) {
        $maxPrice = 150;
    } elseif ($rewardCost <= 1000) {
        $maxPrice = 250;
    } elseif ($rewardCost <= 1800) {
        $maxPrice = 400;
    } else {
        $maxPrice = 1000;
    }

    $stmt = $conn->prepare("
        SELECT *
        FROM theatres
        WHERE price <= ?
        ORDER BY price DESC
        LIMIT 1
    ");
    $stmt->execute([$maxPrice]);

    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

$theatre = getTheatreForReward($conn, $reward['cost']);

$conn->beginTransaction();

try {
    /* Deduct points */
    $conn->prepare("
        INSERT INTO user_points (user_id, points, booking_id, type)
        VALUES (?, ?, 0, 'redeem')
    ")->execute([$user_id, -$reward['cost']]);

    $newBalance = $currentPoints - $reward['cost'];

    /* History */
    $conn->prepare("
        INSERT INTO points_history 
        (user_id, activity, points_change, balance_after)
        VALUES (?, ?, ?, ?)
    ")->execute([
        $user_id,
        "Redeemed reward: {$reward['title']}",
        -$reward['cost'],
        $newBalance
    ]);

    /* Cache balance */
    $conn->prepare("UPDATE users SET points = ? WHERE id = ?")
         ->execute([$newBalance, $user_id]);

    $conn->commit();

    $_SESSION['success'] = "Reward redeemed! Choose your theatre.";

    if ($theatre) {
        header("Location: ?route=theatres&reward=1&theatre_id=".$theatre['id']);
    } else {
        header("Location: ?route=theatres&reward=1");
    }
    exit;

} catch (Exception $e) {
    $conn->rollBack();
    die("Error: " . $e->getMessage());
}
