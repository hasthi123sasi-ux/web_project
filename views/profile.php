<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$base = "/web_project";

$user_id = $_SESSION['user_id'];

/* =====================
   FETCH PROFILE USER
===================== */
$stmt = $conn->prepare("SELECT id, name, email, phone, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$profileUser = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profileUser) {
    die("User not found");
}

/* =====================
   FETCH USER BOOKINGS
===================== */
$bookingStmt = $conn->prepare("
    SELECT 
        b.id,
        b.booking_date,
        b.status,
        b.total_price,
        t.name AS theatre_name
    FROM bookings b
    JOIN theatres t ON b.theatre_id = t.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
");
$bookingStmt->execute([$user_id]);
$bookings = $bookingStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Velvet Screen</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'header.php'; ?>

<section class="profile-section">
    <div class="profile-container">

        <div class="profile-header">
            <h2>Your Profile</h2>
            <p>Manage your account & bookings</p>
        </div>

        <!-- PROFILE CARD -->
        <div class="profile-card">

            <div class="profile-avatar">
                <div class="avatar-circle">
                    <?= strtoupper(substr($profileUser['name'], 0, 1)) ?>
                </div>
            </div>

            <div class="profile-info">
                <h3><?= htmlspecialchars($profileUser['name']) ?></h3>

                <p><strong>Email:</strong>
                    <?= !empty($profileUser['email']) ? htmlspecialchars($profileUser['email']) : 'Not set' ?>
                </p>

                <p><strong>Phone:</strong>
                    <?= !empty($profileUser['phone']) ? htmlspecialchars($profileUser['phone']) : 'Not set' ?>
                </p>

                <p><strong>Member Since:</strong>
                    <?= date('F j, Y', strtotime($profileUser['created_at'])) ?>
                </p>

                <div class="profile-actions">
                    <a href="<?= $base ?>/booking" class="btn-primary">Book a Theatre</a>
                    <a href="<?= $base ?>/logout" class="btn-secondary">Logout</a>
                </div>
            </div>
        </div>

        <!-- BOOKINGS -->
        <div class="profile-card" style="margin-top:30px;">
            <h3 style="margin-bottom:15px;">My Bookings</h3>

            <?php if (!$bookings): ?>
                <p style="text-align:center; color:#777;">You have no bookings yet.</p>
            <?php else: ?>
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Theatre</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['theatre_name']) ?></td>
                            <td><?= date('M j, Y', strtotime($b['booking_date'])) ?></td>
                            <td>€<?= number_format($b['total_price'], 2) ?></td>
                            <td>
                                <span class="status <?= htmlspecialchars($b['status']) ?>">
                                    <?= ucfirst($b['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>

<style>
.profile-section {
    padding: 4rem 0;
    background: #f9f9f9;
}

.profile-container {
    width: 90%;
    max-width: 900px;
    margin: auto;
}

.profile-header {
    text-align: center;
    margin-bottom: 2rem;
}

.profile-card {
    background: white;
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.avatar-circle {
    width: 120px;
    height: 120px;
    background: #f44336;
    color: white;
    font-size: 3rem;
    font-weight: bold;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
}

.profile-info h3 {
    text-align: center;
    margin-bottom: 1rem;
}

.profile-info p {
    margin: .4rem 0;
}

.profile-actions {
    margin-top: 1.5rem;
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.btn-primary {
    padding: .8rem 1.5rem;
    background: #f44336;
    color: white;
    text-decoration: none;
    border-radius: 10px;
}

.btn-secondary {
    padding: .8rem 1.5rem;
    background: #333;
    color: white;
    text-decoration: none;
    border-radius: 10px;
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

.status.pending { background: #ff9800; }
.status.approved { background: #4caf50; }
.status.cancelled { background: #f44336; }

@media (max-width: 768px) {
    .profile-card {
        padding: 1.5rem;
    }
}
</style>

</body>
</html>
