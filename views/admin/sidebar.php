<div class="admin-sidebar">
    <div class="logo-box">
        <h2 class="logo">Velvet Admin</h2>
    </div>

    <?php $admin = "/web_project/admin"; ?>

    <ul class="admin-nav">
        <li><a href="<?= $admin ?>" class="<?= ($route ?? '') === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a></li>

        <li><a href="<?= $admin ?>/users" class="<?= ($route ?? '') === 'users' ? 'active' : '' ?>">👤 Users</a></li>

        <li><a href="<?= $admin ?>/theatres" class="<?= ($route ?? '') === 'theatres' ? 'active' : '' ?>">🎥 Theatres</a></li>

        <li><a href="<?= $admin ?>/bookings" class="<?= ($route ?? '') === 'bookings' ? 'active' : '' ?>">🎟️ Bookings</a></li>
        <li><a href="<?= $admin ?>/transactions" class="<?= ($route ?? '') === 'transactions' ? 'active' : '' ?>">🎟️ Transactions</a></li>

        <li><a href="<?= $admin ?>/logout" class="logout">🚪 Logout</a></li>
    </ul>
</div>
