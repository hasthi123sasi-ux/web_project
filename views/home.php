<?php
require 'includes/db.php';

$base = "/web_project";

/* Fetch featured theatres (limit 3) */
$stmt = $conn->prepare(
    "SELECT id, name, description, location, capacity, duration_hours, price
     FROM theatres
     ORDER BY id DESC
     LIMIT 3"
);
$stmt->execute();
$theatres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h2>Experience Cinema Like Never Before</h2>
            <p>Book your private theatre for movies, celebrations, and special events</p>
            <a href="<?= $base ?>/?route=theatres" class="cta-button">
                Book Your Event Now
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="container">
        <h2 class="section-title">Why Choose Velvet Screen?</h2>

        <div class="features-grid">
            <div class="feature-card"><div class="feature-icon">🎭</div><h3>Private Theatres</h3></div>
            <div class="feature-card"><div class="feature-icon">🎨</div><h3>Themed Decor</h3></div>
            <div class="feature-card"><div class="feature-icon">💳</div><h3>Secure Booking</h3></div>
            <div class="feature-card"><div class="feature-icon">⭐</div><h3>Rewards Program</h3></div>
            <div class="feature-card"><div class="feature-icon">🍿</div><h3>Premium Amenities</h3></div>
            <div class="feature-card"><div class="feature-icon">📞</div><h3>24/7 Support</h3></div>
        </div>
    </div>
</section>

<!-- Featured Theatres (DB) -->
<section class="theatre-listings">
    <div class="container">
        <h2 class="section-title">Featured Theatres</h2>

        <div class="theatre-grid">

        <?php foreach ($theatres as $t): ?>
            <div class="theatre-card">
                <div class="theatre-image">🎬</div>

                <div class="theatre-info">
                    <h3><?= htmlspecialchars($t['name']) ?></h3>
                    <p><?= htmlspecialchars($t['description']) ?></p>

                    <div class="theatre-details">
                        <span>📍 <?= htmlspecialchars($t['location']) ?></span>
                        <span>👥 <?= $t['capacity'] ?> seats</span>
                        <span>⏱ <?= $t['duration_hours'] ?> hrs</span>
                    </div>

                    <div class="theatre-price">
                        €<?= number_format($t['price'], 2) ?>/event
                    </div>

                    <a href="<?= $base ?>/?route=booking&theatre_id=<?= $t['id'] ?>"
                       class="btn-primary">
                        Book Now
                    </a>
                </div>
            </div>
        <?php endforeach; ?>

        </div>

        <div class="text-center mt-3">
            <a href="<?= $base ?>/?route=theatres" class="cta-button">
                Browse All Theatres
            </a>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="hero" style="min-height:300px">
    <div class="container">
        <div class="hero-content">
            <h2>Ready to Create Unforgettable Memories?</h2>
            <p>Start planning your perfect event today.</p>
            <a href="<?= $base ?>/?route=theatres" class="cta-button">
                Get Started
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
