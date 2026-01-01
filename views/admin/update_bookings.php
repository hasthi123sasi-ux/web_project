<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';

/* -----------------------------
   HANDLE POST (UPDATE)
----------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id     = (int)($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $date   = trim($_POST['booking_date'] ?? '');

    if ($id <= 0 || !$status || !$date) {
        header("Location: ?route=bookings&error=invalid_data");
        exit;
    }

    $stmt = $conn->prepare("
        UPDATE bookings 
        SET booking_date = ?, status = ?
        WHERE id = ?
    ");

    $stmt->execute([$date, $status, $id]);

    header("Location: ?route=bookings&success=updated");
    exit;
}

/* -----------------------------
   HANDLE GET (SHOW FORM)
----------------------------- */
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: ?route=bookings&error=not_found");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: ?route=bookings&error=not_found");
    exit;
}
?>

<?php require 'sidebar.php'; ?>

<div class="admin-content">
    <h2 class="admin-title">Edit Booking</h2>

    <form method="POST" class="form-box">
        <input type="hidden" name="id" value="<?= $booking['id'] ?>">

        <label>Booking Date</label>
        <input type="date" name="booking_date"
               value="<?= htmlspecialchars($booking['booking_date']) ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="pending"   <?= $booking['status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="approved"  <?= $booking['status']=='approved'?'selected':'' ?>>Approved</option>
            <option value="cancelled" <?= $booking['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
        </select>

        <button class="btn save" type="submit">Update Booking</button>
        <a href="?route=bookings" class="btn cancel">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
