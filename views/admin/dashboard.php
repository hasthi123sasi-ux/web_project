<?php
require __DIR__ . '/../../includes/db.php';
require __DIR__ . '/../../includes/auth_admin.php';

$base = "/web_project";

$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalBookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalTheatres = $conn->query("SELECT COUNT(*) FROM theatres")->fetchColumn();

$revenue = 0;
$revStmt = $conn->query("SHOW COLUMNS FROM bookings LIKE 'amount'");
if ($revStmt->rowCount() > 0) {
    $revenue = $conn->query("SELECT SUM(amount) FROM bookings")->fetchColumn();
}

$recent = $conn->query("
    SELECT 
        b.id,
        u.name AS user_name,
        t.name AS theatre_name,
        b.booking_date,
        b.status
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN theatres t ON b.theatre_id = t.id
    ORDER BY b.id DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Velvet Screen</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <h2 class="admin-title">Admin Dashboard</h2>
        <p class="admin-subtitle">Manage users, bookings, theatres and analytics</p>

        <div class="admin-stats-grid">
            <div class="admin-card">
                <h3>Total Users</h3>
                <p class="number"><?= $totalUsers ?></p>
            </div>

            <div class="admin-card">
                <h3>Total Bookings</h3>
                <p class="number"><?= $totalBookings ?></p>
            </div>

            <div class="admin-card">
                <h3>Active Theatres</h3>
                <p class="number"><?= $totalTheatres ?></p>
            </div>

            <div class="admin-card">
                <h3>Revenue</h3>
                <p class="number">KES <?= number_format($revenue ?: 0) ?></p>
            </div>
        </div>

        <div class="quick-actions">
            <a href="<?= $base ?>/admin/bookings" class="btn-primary">Manage Bookings</a>
            <a href="<?= $base ?>/admin/users" class="btn-primary">Manage Users</a>
            <a href="<?= $base ?>/admin/theatres" class="btn-primary">Manage Theatres</a>
        </div>

        <div class="recent-bookings-card">
            <h3>Recent Bookings</h3>

            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Theatre</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($recent): ?>
                        <?php foreach ($recent as $row): ?>

                            <?php 
                                $date = date("Y-m-d", strtotime($row['booking_date']));
                                $time = date("H:i", strtotime($row['booking_date']));
                                $statusClass = strtolower($row['status']);
                            ?>

                            <tr>
                                <td><?= htmlspecialchars($row['user_name']) ?></td>
                                <td><?= htmlspecialchars($row['theatre_name']) ?></td>
                                <td><?= $date ?></td>
                                <td><?= $time ?></td>
                                <td><span class="status <?= $statusClass ?>"><?= $row['status'] ?></span></td>
                            </tr>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">No recent bookings</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</body>

<Style>
.admin-sidebar {
    width: 250px;
    height: 100vh;
    background: #111;
    padding: 25px 15px;
    position: fixed;
    top: 0;
    left: 0;
    color: white;
}

.admin-sidebar .logo {
    font-size: 22px;
    margin-bottom: 30px;
}

.admin-nav li {
    list-style: none;
    margin: 18px 0;
}

.admin-nav a {
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    display: block;
    padding: 10px;
    border-radius: 6px;
}

.admin-nav a:hover,
.admin-nav a.active {
    background: #f44336;
}


.admin-content {
    margin-left: 250px;
    padding: 25px;
    background: #f4f4f4;
    min-height: 100vh;
}

.admin-title {
    font-size: 26px;
    margin-bottom: 5px;
}

.admin-subtitle {
    color: #666;
    margin-bottom: 25px;
}


.admin-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.admin-card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.admin-card .number {
    font-size: 2rem;
    color: #f44336;
}


.quick-actions {
    display: flex;
    gap: 15px;
    margin-bottom: 35px;
}

.btn-primary {
    background: #f44336;
    color: white;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 8px;
}

/* =============== TABLE =============== */

.recent-bookings-card {
    background: white;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-table th,
.dashboard-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.status {
    padding: 4px 8px;
    border-radius: 6px;
    color: white;
    font-size: 0.85rem;
}

.status.approved { background: #4caf50; }
.status.pending { background: #ff9800; }
.status.cancelled { background: #f44336; }
</Style>
</html>
