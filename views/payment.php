<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/../includes/db.php';
$base = "/web_project";

if (!isset($_SESSION['user_id'])) {
    header("Location: $base/?route=login&error=login_required");
    exit;
}

// POINT VALUE
define('POINT_VALUE', 0.1); // 1 point = €0.1
define('MIN_REDEEMABLE_POINTS', 500);

// Get booking ID
$booking_id = filter_input(INPUT_GET, 'booking_id', FILTER_VALIDATE_INT);
if (!$booking_id) {
    header("Location: $base/?route=profile&error=no_booking");
    exit;
}

// Fetch booking data
$stmt = $conn->prepare("
    SELECT 
        b.id,
        b.name,
        b.email,
        b.phone,
        b.booking_date,
        b.booking_time,
        b.guests,
        b.event_type,
        b.requirements,
        b.theme,
        b.theme_price,
        t.name AS theatre_name,
        t.price AS theatre_fee
    FROM bookings b
    JOIN theatres t ON b.theatre_id = t.id
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: $base/?route=profile&error=no_booking");
    exit;
}

// Fetch user points
$stmt = $conn->prepare("SELECT COALESCE(SUM(points),0) AS total_points FROM user_points WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$userPoints = (int)$stmt->fetchColumn();

// Fill missing customer info with defaults
$booking['name'] = $booking['name'] ?: "Not provided";
$booking['email'] = $booking['email'] ?: "Not provided";
$booking['phone'] = $booking['phone'] ?: "Not provided";
$booking['event_type'] = !empty($booking['event_type']) ? ucwords($booking['event_type']) : "Not provided";
$booking['theme'] = $booking['theme'] ?: "Standard";
$booking['theme_price'] = $booking['theme_price'] ?? 0;
$booking['theatre_fee'] = $booking['theatre_fee'] ?? 0;

// Calculate total
$guests = $booking['guests'] ?? 0;
$themeFee = $booking['theme_price'];
$theatreFeeTotal = $guests * $booking['theatre_fee'];
$total = $theatreFeeTotal + $themeFee;

// Max discount the user can use (converted points)
$maxDiscount = min($userPoints * POINT_VALUE, floor($total));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment - Velvet Screen</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="payment-section" style="padding-top: 2rem;">
<div class="container">
<div class="booking-container">

<h2 class="section-title">Complete Your Payment</h2>

<div class="booking-summary">
<h3>Booking Summary</h3>

<div class="summary-item"><span>Theatre:</span><span><?= htmlspecialchars($booking['theatre_name']) ?></span></div>
<div class="summary-item"><span>Date & Time:</span>
    <span><?= htmlspecialchars($booking['booking_date']) ?> at <?= htmlspecialchars(substr($booking['booking_time'],0,5)) ?></span></div>
<div class="summary-item"><span>Guests:</span><span><?= $guests ?></span></div>
<div class="summary-item"><span>Event Type:</span><span><?= htmlspecialchars($booking['event_type']) ?></span></div>
<div class="summary-item"><span>Requirements:</span><span><?= htmlspecialchars($booking['requirements'] ?: "None") ?></span></div>
<div class="summary-item"><span>Theatre Fee per Guest:</span><span>€<?= number_format($booking['theatre_fee'], 2) ?></span></div>
<div class="summary-item"><span>Theme Package:</span><span><?= htmlspecialchars($booking['theme']) ?></span></div>
<div class="summary-item"><span>Theme Fee:</span><span>€<?= number_format($themeFee, 2) ?></span></div>
<div class="summary-item">
  <span>Your Reward Points:</span>
  <span><?= $userPoints ?> pts (€<?= number_format($userPoints * POINT_VALUE,2) ?>)</span>
</div>

<div class="summary-item">
  <label>
    <input type="checkbox" id="usePoints" onchange="applyPoints()">
    Use points for discount
  </label>
  <?php if ($userPoints < MIN_REDEEMABLE_POINTS): ?>
    <small style="color:red;">You need at least <?= MIN_REDEEMABLE_POINTS ?> points to redeem</small>
  <?php endif; ?>
</div>

<div class="summary-item">
  <span>Discount:</span>
  <span>€<span id="discountAmount">0.00</span></span>
</div>

<div class="summary-item summary-total">
  <span>Final Amount:</span>
  <span>€<span id="finalAmount"><?= number_format($total,2) ?></span></span>
</div>
</div>

<h3 class="mt-3">Select Payment Method</h3>
<div class="payment-methods">
<div class="payment-method" onclick="selectPayment('card')">
<div class="payment-icon">💳</div>
<h4>Credit / Debit Card</h4>
</div>
<div class="payment-method" onclick="selectPayment('paypal')">
<div class="payment-icon">🅿️</div>
<h4>PayPal</h4>
</div>
</div>

<div id="cardPayment" class="card-details">
<h3>Card Details</h3>
<form id="cardForm" onsubmit="return processCardPayment(event)">
<div class="form-group">
<label>Cardholder Name *</label>
<input type="text" required>
</div>
<div class="form-group">
<label>Card Number *</label>
<input type="text" maxlength="19" placeholder="1234 5678 9012 3456" oninput="formatCardNumber(this)" required>
</div>
<div class="form-row">
<div class="form-group">
<label>Expiry *</label>
<input type="text" maxlength="5" placeholder="MM/YY" oninput="formatExpiry(this)" required>
</div>
<div class="form-group">
<label>CVV *</label>
<input type="text" maxlength="3" required>
</div>
</div>
<div class="btn-group">
<a href="booking.php" class="btn-secondary">Cancel</a>
<button type="submit" class="btn-primary">Pay Now</button>
</div>
</form>
</div>

<div id="paypalPayment" class="card-details">
<h3>PayPal Payment</h3>
<p>You will be redirected to PayPal to complete your payment securely.</p>
<div id="paypalMessage" class="info-box">
<p>By clicking continue, you agree to proceed with PayPal payment.</p>
</div>
<button class="btn-primary" onclick="processPayPal()">Continue with PayPal</button>
</div>

</div>
</div>
</section>

<?php include 'footer.php'; ?>

<script>
// Debug booking data
const bookingData = <?= json_encode($booking) ?>;
const originalTotal = <?= $total ?>;
const userPoints = <?= $userPoints ?>;
const pointValue = <?= POINT_VALUE ?>;
const MIN_REDEEMABLE_POINTS = <?= MIN_REDEEMABLE_POINTS ?>;
let paymentLocked = false;

// Disable checkbox if points < minimum
const usePointsCheckbox = document.getElementById('usePoints');
usePointsCheckbox.disabled = userPoints < MIN_REDEEMABLE_POINTS;

function selectPayment(method) {
    document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    document.querySelectorAll('.card-details').forEach(d => d.classList.remove('active'));
    if (method === 'card') document.getElementById('cardPayment').classList.add('active');
    if (method === 'paypal') document.getElementById('paypalPayment').classList.add('active');
}

function formatCardNumber(input) {
    let value = input.value.replace(/\D/g, '').substring(0,16);
    input.value = value.match(/.{1,4}/g)?.join(' ') || value;
}

function formatExpiry(input) {
    let v = input.value.replace(/\D/g,'');
    if(v.length >= 3) v = v.substring(0,2)+'/'+v.substring(2,4);
    input.value = v;
}

function processCardPayment(e) {
    e.preventDefault();
    if(paymentLocked) return false;
    paymentLocked = true;
    alert("Card payment successful!");
    finalizeBooking();
}

let paypalLocked = false;
function processPayPal() {
    if (paypalLocked) return;
    paypalLocked = true;

    const btn = document.querySelector('#paypalPayment button');
    const msg = document.getElementById('paypalMessage');

    btn.disabled = true;
    btn.innerText = "Processing...";
    msg.innerHTML = `<p>🔐 Redirecting to PayPal...</p><p>Please wait...</p>`;

    setTimeout(() => {
        msg.innerHTML = `<p>✅ Payment authorized.</p><p>Finalizing booking...</p>`;

        fetch("actions/confirm_payment.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                booking_id: <?= (int)$booking_id ?>,
                method: "paypal",
                amount: parseFloat(document.getElementById('finalAmount').innerText)
            })
        })
        .then(async res => {
            const text = await res.text();
            try { return JSON.parse(text); } catch(e){ throw new Error("Invalid server response"); }
        })
        .then(data => {
            if (!data.success) throw new Error(data.error || "Payment failed");
            msg.innerHTML = `<p>🎉 Payment successful!</p><p><span class="badge-paid">Paid via PayPal</span></p>`;
            setTimeout(() => { window.location.href = "profile?tab=bookings"; }, 1500);
        })
        .catch(err => {
            paypalLocked = false;
            btn.disabled = false;
            btn.innerText = "Try Again";
            msg.innerHTML = `<p style="color:red;">❌ ${err.message}</p>`;
        });

    }, 1200);
}

function applyPoints() {
    const checkbox = document.getElementById('usePoints');
    let discount = 0;

    if (checkbox.checked && userPoints >= MIN_REDEEMABLE_POINTS) {
        discount = Math.min(userPoints * pointValue, originalTotal);
    }

    document.getElementById('discountAmount').innerText = discount.toFixed(2);
    document.getElementById('finalAmount').innerText = (originalTotal - discount).toFixed(2);
}

function finalizeBooking() {
    window.location.href = "confirmation?booking_id=<?= $booking_id ?>";
}
</script>

<style>
.badge-paid { display:inline-block; padding:0.2rem 0.5rem; background:#28a745; color:#fff; font-weight:bold; border-radius:5px; margin-left:0.5rem; }
.summary-item span:first-child { font-weight:bold; }
.summary-item { display:flex; justify-content:space-between; padding:0.3rem 0; }
.summary-total { border-top:1px solid #ccc; margin-top:0.5rem; padding-top:0.5rem; }
</style>

</body>
</html>
