<?php
require 'includes/db.php';

$base = "/web_project";

/* Fetch theatres (NO status column) */
$sql = "SELECT * FROM theatres ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$theatres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velvet Screen - All Private Theatres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Header -->
<?php include 'header.php'; ?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h2>Explore Our Private Theatres</h2>
        <p>Select the perfect venue for movies, birthdays, corporate events & more</p>
    </div>
</section>

<!-- Theatre Listings -->
<section class="theatre-listings">
    <div class="container">
        <h2 class="section-title">Available Theatres</h2>

        <div class="theatre-grid">

        <?php if (!empty($theatres)): ?>
            <?php foreach ($theatres as $t): ?>

            <div class="theatre-card">

                <div class="theatre-image">
                    <?= !empty($t['image']) 
                        ? '<img src="uploads/'.$t['image'].'" alt="'.$t['name'].'">' 
                        : '🎬' ?>
                </div>

                <div class="theatre-info">
                    <h3><?= htmlspecialchars($t['name']) ?></h3>

                    <p><?= htmlspecialchars($t['description']) ?></p>

                    <div class="theatre-details">
                        <span>📍 <?= htmlspecialchars($t['location']) ?></span>
                        <span>👥 <?= (int)$t['capacity'] ?> Seats</span>
                        <span>⏱ <?= (int)$t['duration_hours'] ?>-Hour Slot</span>
                    </div>

                    <?php if (!empty($t['amenities'])): ?>
                        <p><strong>Amenities:</strong> <?= htmlspecialchars($t['amenities']) ?></p>
                    <?php endif; ?>

                    <div class="theatre-price">
                        €<?= number_format($t['price'], 2) ?> / Event
                    </div>

                    <a href="<?= $base ?>/?route=booking&theatre_id=<?= $t['id'] ?>" 
   class="btn-primary">
   Book Now
</a>

                </div>

            </div>

            <?php endforeach; ?>
        <?php else: ?>
            <p>No theatres available at the moment.</p>
        <?php endif; ?>

        </div>
    </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?>

</body>
</html>
