<?php

require __DIR__ . '/../includes/db.php';


$base = '/web_project'; 
$currentRoute = trim($_GET['route'] ?? '', '/');
$currentRoute = $currentRoute ?: 'home';
$userName = '';
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $userName = $user['name'];
    }
}
?>
<header class="main-header">
    <div class="container">
        <div class="logo">
            <h1>Velvet Screen</h1>
            <p class="tagline">Private Theatre Experiences</p>
        </div>

        <nav class="main-nav">
            <ul>
            <li><a href="<?= $base ?>/home" class="<?= $currentRoute==='home'?'active':'' ?>">Home</a></li>
            <li><a href="<?= $base ?>/theatres" class="<?= $currentRoute==='theatres'?'active':'' ?>">Theatres</a></li>
            <li><a href="<?= $base ?>/booking" class="<?= $currentRoute==='booking'?'active':'' ?>">Book Now</a></li>
            <li><a href="<?= $base ?>/rewards" class="<?= $currentRoute==='rewards'?'active':'' ?>">Rewards</a></li>
            <li><a href="<?= $base ?>/contact" class="<?= $currentRoute==='contact'?'active':'' ?>">Contact</a></li>
        </ul>
        </nav>

        <div class="header-actions">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $base ?>/profile" class="btn-login"><?= htmlspecialchars($userName ?: 'My Account') ?></a>
                <a href="<?= $base ?>/logout" class="btn-login">Logout</a>
            <?php else: ?>
                <a href="<?= $base ?>/login" class="btn-login">Login</a>
                <a href="<?= $base ?>/login" class="btn-book">Book Now</a>
            <?php endif; ?>
        </div>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<script>
function toggleMobileMenu() {
    const nav = document.querySelector('.main-nav');
    const toggle = document.querySelector('.mobile-menu-toggle');
    nav.classList.toggle('active');
    toggle.classList.toggle('active');
}
</script>

<style>
.main-nav ul li a.active {
    color: var(--primary-color, #f44336);
    font-weight: bold;
}
</style>
