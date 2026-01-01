<?php
require __DIR__ . '/../../includes/db.php';
require __DIR__ . '/../../includes/auth_admin.php';

$base = "/web_project/admin";

/* ===================== FILTERS ===================== */
$status = $_GET['status'] ?? '';
$from   = $_GET['from'] ?? '';
$to     = $_GET['to'] ?? '';

$where = [];
$params = [];

if ($status !== '') {
    $where[] = "t.status = ?";
    $params[] = $status;
}

if ($from) {
    $where[] = "DATE(t.created_at) >= ?";
    $params[] = $from;
}

if ($to) {
    $where[] = "DATE(t.created_at) <= ?";
    $params[] = $to;
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

/* ===================== TOTAL AMOUNT ===================== */
$totalStmt = $conn->prepare("
    SELECT COALESCE(SUM(t.amount),0)
    FROM transactions t
    $whereSQL
");
$totalStmt->execute($params);
$totalAmount = $totalStmt->fetchColumn();

/* ===================== TRANSACTIONS ===================== */
$stmt = $conn->prepare("
    SELECT 
        t.id,
        t.amount,
        t.status,
        t.method,
        t.reference,
        t.created_at,
        t.booking_id,
        u.name AS user_name
    FROM transactions t
    JOIN users u ON t.user_id = u.id
    $whereSQL
    ORDER BY t.id DESC
");
$stmt->execute($params);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Transactions</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="admin-content">

    <h2 class="admin-title">Transactions</h2>
    <p class="admin-subtitle">All payments and system transactions</p>

    <!-- ================= FILTERS ================= -->
    <form method="GET" class="filter-bar">
        <input type="hidden" name="route" value="transactions">

        <select name="status">
            <option value="">All Statuses</option>
            <option value="success" <?= $status==='success'?'selected':'' ?>>Success</option>
            <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option>
            <option value="failed" <?= $status==='failed'?'selected':'' ?>>Failed</option>
        </select>

        <input type="date" name="from" value="<?= htmlspecialchars($from) ?>">
        <input type="date" name="to" value="<?= htmlspecialchars($to) ?>">

        <button type="submit" class="btn-primary">Filter</button>
        <a href="<?= $base ?>/transactions" class="btn-secondary">Reset</a>
    </form>

    <!-- ================= TOTAL ================= -->
    <div class="summary-card">
        <h3>Total Amount</h3>
        <p class="summary-amount">KES <?= number_format($totalAmount, 2) ?></p>
    </div>

    <!-- ================= TABLE ================= -->
    <div class="table-card">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>

            <?php if ($transactions): ?>
                <?php foreach ($transactions as $t): ?>

                    <?php
                        // Determine transaction type safely
                        $type = $t['booking_id']
                            ? "Booking Payment"
                            : "Wallet / System";

                        $statusClass = strtolower($t['status']);
                    ?>

                    <tr>
                        <td>#<?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['user_name']) ?></td>
                        <td><?= $type ?></td>
                        <td>KES <?= number_format($t['amount'], 2) ?></td>
                        <td><?= strtoupper($t['method'] ?? 'N/A') ?></td>
                        <td>
                            <span class="status <?= $statusClass ?>">
                                <?= ucfirst($t['status']) ?>
                            </span>
                        </td>
                        <td><?= date("M j, Y H:i", strtotime($t['created_at'])) ?></td>
                    </tr>

                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center;">No transactions found</td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<style>
.filter-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.filter-bar select,
.filter-bar input {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.btn-primary {
    background: #f44336;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
}

.btn-secondary {
    background: #777;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
}

.summary-card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.summary-amount {
    font-size: 1.8rem;
    color: #f44336;
}

.table-card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.status.success { background: #4caf50; }
.status.pending { background: #ff9800; }
.status.failed  { background: #f44336; }

.status {
    padding: 4px 8px;
    border-radius: 6px;
    color: white;
    font-size: 0.85rem;
}
  
.admin-content {
    margin-left: 250px;
    padding: 25px;
}

.admin-title {
    font-size: 26px;
    margin-bottom: 5px;
}

.admin-subtitle {
    color: #666;
    margin-bottom: 20px;
}

.admin-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-table th,
.dashboard-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.dashboard-table th {
    background: #eee;
}

.btn-action {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    margin-right: 5px;
}

.btn-action.edit {
    background: #4caf50;
    color: white;
}

.btn-action.delete {
    background: #f44336;
    color: white;
}

.empty-row {
    text-align: center;
    padding: 20px;
    color: #777;
}

.admin-sidebar {
    width: 250px;
    height: 100vh;
    background: #111;
    padding: 25px 15px;
    position: fixed;
    top: 0;
    left: 0;
    color: white;
}

.admin-sidebar .logo {
    font-size: 22px;
    margin-bottom: 30px;
}

.admin-nav li {
    list-style: none;
    margin: 18px 0;
}

.admin-nav a {
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    display: block;
    padding: 10px;
    border-radius: 6px;
}

.admin-nav a:hover,
.admin-nav a.active {
    background: #f44336;
}


.admin-content {
    margin-left: 300px;
    padding: 25px;
    background: #f4f4f4;
    min-height: 100vh;
}

.admin-title {
    font-size: 26px;
    margin-bottom: 5px;
}

.admin-subtitle {
    color: #666;
    margin-bottom: 25px;
}


.admin-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.admin-card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.admin-card .number {
    font-size: 2rem;
    color: #f44336;
}


.quick-actions {
    display: flex;
    gap: 15px;
    margin-bottom: 35px;
}

.btn-primary {
    background: #f44336;
    color: white;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 8px;
}


.recent-bookings-card {
    background: white;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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

.status.approved { background: #4caf50; }
.status.pending { background: #ff9800; }
.status.cancelled { background: #f44336; }
</style>

</body>
</html>
