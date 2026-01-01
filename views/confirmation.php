<?php
// Protect route — redirect if no confirmation data
session_start();
if (!isset($_SESSION['confirmationData'])) {
    header("Location: index.php");
    exit();
}

$data = $_SESSION['confirmationData'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - Velvet Screen</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<section class="booking-section">
    <div class="container">
        <div class="booking-container text-center">

            <div style="font-size: 5rem; color: var(--success-color);">✓</div>
            <h2 class="section-title" style="color: var(--success-color);">Booking Confirmed!</h2>

            <p style="font-size: 1.2rem; margin-bottom: 2rem;">
                Thank you for choosing Velvet Screen. Your booking has been confirmed.
            </p>

            <!-- Booking Details -->
            <div class="booking-summary">
                <h3>Booking Details</h3>

                <div class="summary-item">
                    <span>Booking ID:</span>
                    <span style="font-weight: 700; color: var(--primary-color);">
                        <?= htmlspecialchars($data['bookingId']) ?>
                    </span>
                </div>

                <div class="summary-item">
                    <span>Name:</span>
                    <span><?= htmlspecialchars($data['name']) ?></span>
                </div>

                <div class="summary-item">
                    <span>Email:</span>
                    <span><?= htmlspecialchars($data['email']) ?></span>
                </div>

                <div class="summary-item">
                    <span>Theatre:</span>
                    <span><?= htmlspecialchars($data['theatre']) ?></span>
                </div>

                <div class="summary-item">
                    <span>Date & Time:</span>
                    <span><?= htmlspecialchars($data['date']) ?> at <?= htmlspecialchars($data['time']) ?></span>
                </div>

                <div class="summary-item">
                    <span>Guests:</span>
                    <span><?= htmlspecialchars($data['guests']) ?></span>
                </div>

                <div class="summary-item">
                    <span>Theme Package:</span>
                    <span><?= htmlspecialchars(ucfirst($data['theme'])) ?></span>
                </div>

                <div class="summary-item summary-total">
                    <span>Amount Paid:</span>
                    <span>€<?= htmlspecialchars($data['total']) ?></span>
                </div>
            </div>

            <!-- Points Earned -->
            <div class="success-message mt-3">
                <h3>🎉 You've earned <?= htmlspecialchars($data['pointsEarned']) ?> reward points!</h3>
                <p>Use your points for discounts on future bookings</p>
            </div>

            <!-- Next Steps -->
            <div style="background: var(--light-bg); padding: 2rem; border-radius: 10px; margin-top: 2rem; text-align: left;">
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">What's Next?</h3>
                <ul style="line-height: 2;">
                    <li>✉️ A confirmation email has been sent to your email address</li>
                    <li>📱 You will receive an SMS reminder 24 hours before your event</li>
                    <li>🎫 Bring a valid ID on the day of your event</li>
                    <li>📞 Contact us 48 hours in advance for any changes</li>
                </ul>
            </div>

            <!-- Actions -->
            <div class="btn-group mt-3">
                <a href="index.php" class="btn-secondary">Back to Home</a>
                <a href="rewards.php" class="btn-primary">View Rewards</a>
                <button class="btn-primary" onclick="window.print()">Download Receipt</button>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
