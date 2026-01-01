<?php
require 'includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = "/web_project";

/* LOGIN REQUIRED */
if (!isset($_SESSION['user_id'])) {
    header("Location: $base/?route=login&error=login_required");
    exit;
}

/* Validate theatre_id */
$theatre_id = filter_input(INPUT_GET, 'theatre_id', FILTER_VALIDATE_INT);
if (!$theatre_id) {
    header("Location: $base/?route=theatres&error=invalid_theatre");
    exit;
}

/* Fetch theatre */
$stmt = $conn->prepare("SELECT * FROM theatres WHERE id = ?");
$stmt->execute([$theatre_id]);
$theatre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$theatre) {
    header("Location: $base/?route=theatres&error=not_found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book <?= htmlspecialchars($theatre['name']) ?> - Velvet Screen</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="booking-section">
<div class="container">
<div class="booking-container">

<h2 class="section-title">Book Your Private Theatre</h2>

<!-- STEPS -->
<div class="booking-steps">
    <div class="step active"><div class="step-number">1</div>Event</div>
    <div class="step"><div class="step-number">2</div>Theme</div>
    <div class="step"><div class="step-number">3</div>Review</div>
    <div class="step"><div class="step-number">4</div>Payment</div>
</div>

<form method="POST" action="actions/process_booking.php" id="bookingForm">

<input type="hidden" name="theatre_id" value="<?= $theatre['id'] ?>">
<input type="hidden" name="theme" id="theme">
<input type="hidden" name="theme_price" id="theme_price" value="0">
<input type="hidden" name="total_amount" id="total_amount">

<!-- STEP 1 -->
<div class="booking-step" id="step1">
<h3>Event Information</h3>

<div class="form-group">
<label>Full Name *</label>
<input type="text" name="name" required>
</div>

<div class="form-row">
<div class="form-group">
<label>Email *</label>
<input type="email" name="email" required>
</div>
<div class="form-group">
<label>Phone *</label>
<input type="tel" name="phone" required>
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>Date *</label>
<input type="date" name="date" required>
</div>
<div class="form-group">
<label>Time *</label>
<input type="time" name="time" required>
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>Guests *</label>
<input type="number" id="guests" name="guests" min="1" max="<?= $theatre['capacity'] ?>" value="1" required>
</div>
<div class="form-group">
<label>Event Type *</label>
<select name="event_type" required>
<option value="">Select</option>
<option value="birthday">Birthday</option>
<option value="corporate">Corporate</option>
<option value="movie">Movie Screening</option>
<option value="wedding">Wedding</option>
<option value="other">Other</option>
</select>
</div>
</div>

<div class="form-group">
<label>Special Requirements</label>
<textarea name="requirements"></textarea>
</div>

<button type="button" class="btn-primary" onclick="nextStep(2)">Continue</button>
</div>

<!-- STEP 2 -->
<div class="booking-step hidden" id="step2">
<h3>Select Theme</h3>

<div class="theme-grid">
    <div class="theme-option" onclick="selectTheme(this,'Classic',50)">🎭 Classic (+€50)</div>
    <div class="theme-option" onclick="selectTheme(this,'Birthday',75)">🎂 Birthday (+€75)</div>
    <div class="theme-option" onclick="selectTheme(this,'Romantic',100)">💕 Romantic (+€100)</div>
    <div class="theme-option" onclick="selectTheme(this,'Corporate',80)">💼 Corporate (+€80)</div>
    <div class="theme-option" onclick="selectTheme(this,'Christmas',120)">🎄 Christmas (+€120)</div>
</div>

<div class="btn-group">
<button type="button" class="btn-secondary" onclick="nextStep(1)">Back</button>
<button type="button" class="btn-primary" onclick="nextStep(3)">Continue</button>
</div>
</div>

<!-- STEP 3 -->
<div class="booking-step hidden" id="step3">
<h3>Booking Summary</h3>
<p>Please review your booking details before proceeding to payment</p>

<div class="booking-summary">
    <div class="summary-item"><span>Name:</span><span id="summaryName"></span></div>
    <div class="summary-item"><span>Email:</span><span id="summaryEmail"></span></div>
    <div class="summary-item"><span>Phone:</span><span id="summaryPhone"></span></div>
    <div class="summary-item"><span>Theatre:</span><span id="summaryTheatre"></span></div>
    <div class="summary-item"><span>Date & Time:</span><span id="summaryDateTime"></span></div>
    <div class="summary-item"><span>Guests:</span><span id="summaryGuests"></span></div>
    <div class="summary-item"><span>Event Type:</span><span id="summaryEventType"></span></div>
    <div class="summary-item"><span>Theme Package:</span><span id="summaryTheme"></span></div>
    <div class="summary-item"><span>Theatre Fee:</span><span id="summaryTheatreFee"></span></div>
    <div class="summary-item"><span>Theme Fee:</span><span id="summaryThemeFee"></span></div>
    <div class="summary-item summary-total"><span>Total Amount:</span><span id="summaryTotal"></span></div>
</div>

<div class="btn-group mt-2">
<button type="button" class="btn-secondary" onclick="nextStep(2)">Back</button>
<button type="button" class="btn-primary" onclick="nextStep(4)">Proceed to Payment</button>
</div>
</div>

<!-- STEP 4 -->
<div class="booking-step hidden" id="step4">
<h3>Payment</h3>
<div class="payment-box">
<p><strong>Total Amount:</strong> €<span id="paymentTotal"></span></p>
</div>
<button type="submit" class="btn-primary">Confirm & Pay</button>
</div>

</form>
</div>
</div>
</section>

<?php include 'footer.php'; ?>

<script>
const pricePerGuest = <?= (float)$theatre['price'] ?>;
let selectedThemePrice = 0;
let selectedTheme = 'None';

function nextStep(step) {
    document.querySelectorAll('.booking-step').forEach(s => s.classList.add('hidden'));
    document.getElementById('step' + step).classList.remove('hidden');

    document.querySelectorAll('.step').forEach((s, i) => {
        s.classList.toggle('active', i < step);
    });

    updateTotals();
}

function selectTheme(el, theme, price) {
    document.querySelectorAll('.theme-option').forEach(t => t.classList.remove('selected'));
    el.classList.add('selected');

    selectedTheme = theme;
    selectedThemePrice = price;

    document.getElementById('theme').value = theme;
    document.getElementById('theme_price').value = price;

    updateTotals();
}

function updateTotals() {
    const guests = parseInt(document.getElementById('guests').value) || 1;
    const theatreTotal = pricePerGuest * guests;
    const total = theatreTotal + selectedThemePrice;

    document.getElementById('summaryName').textContent = document.querySelector('[name="name"]').value;
    document.getElementById('summaryEmail').textContent = document.querySelector('[name="email"]').value;
    document.getElementById('summaryPhone').textContent = document.querySelector('[name="phone"]').value;
    document.getElementById('summaryTheatre').textContent = "<?= htmlspecialchars($theatre['name']) ?>";
    document.getElementById('summaryDateTime').textContent =
        document.querySelector('[name="date"]').value + " at " + document.querySelector('[name="time"]').value;
    document.getElementById('summaryGuests').textContent = guests;
    document.getElementById('summaryEventType').textContent =
        document.querySelector('[name="event_type"]').selectedOptions[0].text;

    document.getElementById('summaryTheme').textContent = selectedTheme;
    document.getElementById('summaryTheatreFee').textContent = "€" + theatreTotal;
    document.getElementById('summaryThemeFee').textContent = "€" + selectedThemePrice;
    document.getElementById('summaryTotal').textContent = "€" + total;
    document.getElementById('paymentTotal').textContent = total;
    document.getElementById('total_amount').value = total;
}

document.getElementById('guests').addEventListener('input', updateTotals);
</script>

</body>
</html>
