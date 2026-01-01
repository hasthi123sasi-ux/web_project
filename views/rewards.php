<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: /?route=login&error=login_required");
    exit;
}

// Current points
$stmt = $conn->prepare("SELECT COALESCE(SUM(points),0) FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$currentPoints = (int)$stmt->fetchColumn();

// Rewards
$rewards = $conn->query("
    SELECT id, title, description, cost 
    FROM rewards 
    ORDER BY cost ASC
")->fetchAll();

// Points history
$historyStmt = $conn->prepare("
    SELECT activity, points_change, balance_after, created_at 
    FROM points_history 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$historyStmt->execute([$user_id]);
$history = $historyStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rewards Program - Velvet Screen</title>
<link rel="stylesheet" href="style.css">
<style>
/* --- General Styles --- */
body {
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    margin: 0;
    padding: 0;
    color: #333;
}
.container {
    max-width: 1200px;
    margin: auto;
    padding: 2rem;
}

/* --- Rewards Header --- */
.rewards-header {
    text-align: center;
    margin-bottom: 2rem;
}
.rewards-header h2 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}
.points-display {
    font-size: 2.5rem;
    font-weight: bold;
    color: #28a745;
}
.rewards-header p {
    margin-top: 0.3rem;
    font-size: 0.9rem;
    color: #666;
}

/* --- Section Titles --- */
.section-title {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #444;
}

/* --- Rewards Grid --- */
.rewards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}
.reward-card {
    background: #fff;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.reward-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
.reward-card h3 {
    margin-top: 0;
    margin-bottom: 0.5rem;
    color: #333;
}
.reward-points {
    font-weight: bold;
    color: #007bff;
    margin-bottom: 0.5rem;
}
.reward-card p {
    flex-grow: 1;
    font-size: 0.9rem;
    margin-bottom: 1rem;
}
.reward-card button {
    background: #007bff;
    color: #fff;
    border: none;
    padding: 0.5rem 0.8rem;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.2s;
}
.reward-card button:hover:not(:disabled) {
    background: #0056b3;
}
.reward-card button:disabled {
    background: #ccc;
    cursor: not-allowed;
}

/* --- Points History Table --- */
.points-history h2 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: #444;
}
.points-history table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.points-history th, .points-history td {
    padding: 0.8rem 1rem;
    text-align: left;
}
.points-history th {
    background: #007bff;
    color: #fff;
    font-weight: normal;
}
.points-history tr:nth-child(even) {
    background: #f1f1f1;
}
.points-earned {
    color: #28a745;
    font-weight: bold;
}
.points-redeemed {
    color: #dc3545;
    font-weight: bold;
}
.points-history tr:hover {
    background: #e9f5ff;
}

@media(max-width:768px){
    .reward-card {
        padding: 1rem;
    }
    .reward-card h3 {
        font-size: 1.1rem;
    }
    .points-history th, .points-history td {
        padding: 0.5rem;
        font-size: 0.85rem;
    }
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="rewards-section">
<div class="container">

    <!-- Rewards Header -->
    <div class="rewards-header">
        <h2>Your Rewards Balance</h2>
        <div class="points-display"><?= number_format($currentPoints) ?></div>
        <p>Points available for redemption</p>
    </div>

    <!-- Available Rewards -->
    <h2 class="section-title mt-3">Redeem Your Points</h2>
    <div class="rewards-grid">
        <?php foreach ($rewards as $r): ?>
            <div class="reward-card">
                <h3><?= htmlspecialchars($r['title']) ?></h3>
                <div class="reward-points"><?= number_format($r['cost']) ?> Points</div>
                <p><?= htmlspecialchars($r['description']) ?></p>

                <form method="POST" action="?route=redeem_reward">
                    <input type="hidden" name="reward_id" value="<?= $r['id'] ?>">
                    <?php if ($currentPoints >= $r['cost']): ?>
                        <button class="btn-primary">Redeem Now</button>
                    <?php else: ?>
                        <button class="btn-primary" disabled>Not Enough Points</button>
                    <?php endif; ?>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Points History -->
    <div class="points-history">
        <h2 class="section-title">Points History</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Activity</th>
                    <th>Points</th>
                    <th>Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($history): ?>
                    <?php foreach ($history as $h): ?>
                        <tr>
                            <td><?= date("d M Y", strtotime($h['created_at'])) ?></td>
                            <td><?= htmlspecialchars($h['activity']) ?></td>
                            <td class="<?= $h['points_change'] >=0 ? 'points-earned' : 'points-redeemed' ?>">
                                <?= $h['points_change'] > 0 ? '+' : '' ?><?= $h['points_change'] ?>
                            </td>
                            <td><?= number_format($h['balance_after']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">No points activity yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</section>

<?php include 'footer.php'; ?>

<script>
function selectReward(id, cost){
    alert(`Selected reward: ${id} (${cost} points)\nYou can use it for your next booking.`);
    window.location.href = "booking?reward_id="+id+"&reward_cost="+cost;
}
</script>

</body>
</html>
