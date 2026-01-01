<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$base = '/web_project/views/admin';
?>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="brand">Velvet Admin</div>
        <nav>
            <ul>
                <li><a href="<?= $base ?>/dashboard.php">Dashboard</a></li>
                <li><a href="<?= $base ?>/users.php">Users</a></li>
                <li><a href="<?= $base ?>/bookings.php">Bookings</a></li>
                <li><a href="<?= $base ?>/theatres.php">Theatres</a></li>
                <li><a href="<?= $base ?>/transactions.php">Add Theatre</a></li>
                <li><a href="<?= $base ?>/logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div class="top-left">
                <button id="toggleSidebar">☰</button>
                <h1>Admin</h1>
            </div>
            <div class="top-right">
                <span><?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></span>
            </div>
        </header>
