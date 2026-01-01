<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/auth_user.php';

require __DIR__ . '/../../includes/db.php';

$search = $_GET['search'] ?? "";
$statusFilter = $_GET['status'] ?? "";
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

$limit = 10;
$offset = ($page - 1) * $limit;

/* Count total records */
$countSql = "
    SELECT COUNT(*) 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN theatres t ON b.theatre_id = t.id
    WHERE 1=1
";

$params = [];

if (!empty($search)) {
    $countSql .= " AND (u.name LIKE ? OR t.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($statusFilter)) {
    $countSql .= " AND b.status = ?";
    $params[] = $statusFilter;
}

$stmtCount = $conn->prepare($countSql);
$stmtCount->execute($params);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

/* Fetch paginated bookings */
$sql = "
    SELECT 
        b.id,
        u.name AS user_name,
        t.name AS theatre_name,
        b.booking_date,
        b.total_price,
        b.status
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN theatres t ON b.theatre_id = t.id
    WHERE 1=1
";

$params = [];

if (!empty($search)) {
    $sql .= " AND (u.name LIKE ? OR t.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($statusFilter)) {
    $sql .= " AND b.status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY b.id DESC LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Fetch users list */
$usersList = $conn->query("SELECT id, name FROM users ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

/* Fetch theatres list */
$theatresList = $conn->query("SELECT id, name FROM theatres ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="admin.css">
<?php require 'sidebar.php'; ?>

<section class="admin-content">
    <h2 class="admin-title">Manage Bookings</h2>

    <div class="top-controls">

        <form method="GET" action="">
            <input type="hidden" name="route" value="bookings">

            <input type="text" name="search" placeholder="Search user or theatre…" 
                   value="<?= htmlspecialchars($search) ?>">

            <select name="status">
                <option value="">All Status</option>
                <option value="pending" <?= $statusFilter=='pending'?'selected':'' ?>>Pending</option>
                <option value="paid" <?= $statusFilter=='paid'?'selected':'' ?>>Paid</option>
                <option value="cancelled" <?= $statusFilter=='cancelled'?'selected':'' ?>>Cancelled</option>
            </select>

            <button class="btn-primary">Filter</button>
        </form>

        <button class="btn-primary" onclick="openPopup('addPopup')">+ Add Booking</button>
    </div>

    <div class="admin-card">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Theatre</th>
                    <th>Booking Date</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= $b['id'] ?></td>
                        <td><?= htmlspecialchars($b['user_name']) ?></td>
                        <td><?= htmlspecialchars($b['theatre_name']) ?></td>
                        <td><?= $b['booking_date'] ?></td>
                        <td>KES <?= number_format($b['total_price']) ?></td>
                        <td><?= $b['status'] ?></td>

                        <td>
                            <button class="btn-action edit"
                                onclick="openEditPopup(
                                    <?= $b['id'] ?>,
                                    '<?= $b['user_name'] ?>',
                                    '<?= $b['theatre_name'] ?>',
                                    '<?= $b['booking_date'] ?>',
                                    '<?= $b['total_price'] ?>',
                                    '<?= $b['status'] ?>'
                                )">Edit</button>

                            <button class="btn-action delete"
                                onclick="openDeletePopup(<?= $b['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        </table>

        <div class="pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="?route=bookings&page=<?= $p ?>&search=<?= $search ?>&status=<?= $statusFilter ?>"
                   class="<?= $p == $page ? 'active' : '' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</section>


<div class="popup-overlay" id="addPopup">
    <div class="popup-box">
        <div class="popup-header">Add Booking</div>

        <form method="POST" action="?route=add_booking" class="form-box">
            
            <label>User</label>
            <select name="user_id" required>
                <?php foreach ($usersList as $u): ?>
                    <option value="<?= $u['id'] ?>"><?= $u['name'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Theatre</label>
            <select name="theatre_id" required>
                <?php foreach ($theatresList as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= $t['name'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Booking Date</label>
            <input type="datetime-local" name="booking_date" required>

            <label>Total Amount (KES)</label>
            <input name="total_price" type="number" required>

            <label>Status</label>
            <select name="status">
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="cancelled">Cancelled</option>
            </select>

            <div class="popup-actions">
                <button type="button" class="btn-cancel" onclick="closePopup('addPopup')">Cancel</button>
                <button class="btn-save">Add Booking</button>
            </div>
        </form>
    </div>
</div>


<!-- EDIT BOOKING POPUP -->
<div class="popup-overlay" id="editPopup">
    <div class="popup-box">
        <div class="popup-header">Edit Booking</div>

        <form method="POST" action="?route=update_booking" class="form-box">

            <input type="hidden" name="id" id="edit_id">

            <label>User</label>
            <select name="user_id" id="edit_user">
                <?php foreach ($usersList as $u): ?>
                    <option value="<?= $u['id'] ?>"><?= $u['name'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Theatre</label>
            <select name="theatre_id" id="edit_theatre">
                <?php foreach ($theatresList as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= $t['name'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Booking Date</label>
            <input type="datetime-local" name="booking_date" id="edit_date" required>

            <label>Total Price</label>
            <input type="number" name="total_price" id="edit_price" required>

            <label>Status</label>
            <select name="status" id="edit_status">
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="cancelled">Cancelled</option>
            </select>

            <div class="popup-actions">
                <button type="button" class="btn-cancel" onclick="closePopup('editPopup')">Cancel</button>
                <button class="btn-save">Save Changes</button>
            </div>
        </form>
    </div>
</div>


<div class="popup-overlay" id="deletePopup">
    <div class="popup-box">
        <div class="popup-header">Delete Booking?</div>
        <p>This action cannot be undone.</p>

        <form method="GET" action="?route=delete_booking">
            <input type="hidden" name="id" id="delete_id">

            <div class="popup-actions">
                <button type="button" class="btn-cancel" onclick="closePopup('deletePopup')">Cancel</button>
                <button class="btn-delete-confirm">Delete</button>
            </div>
        </form>
    </div>
</div>


<script>
function openPopup(id){ document.getElementById(id).style.display = "flex"; }
function closePopup(id){ document.getElementById(id).style.display = "none"; }

function openEditPopup(id, userName, theatreName, date, price, status) {
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_date").value = date.replace(" ", "T");
    document.getElementById("edit_price").value = price;
    document.getElementById("edit_status").value = status;

    [...document.querySelectorAll("#edit_user option")].forEach(opt => {
        opt.selected = (opt.text === userName);
    });

    [...document.querySelectorAll("#edit_theatre option")].forEach(opt => {
        opt.selected = (opt.text === theatreName);
    });

    openPopup("editPopup");
}

function openDeletePopup(id) {
    document.getElementById("delete_id").value = id;
    openPopup("deletePopup");
}
</script>

<?php include 'footer.php'; ?>



<style>



    body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f4f4;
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

.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: none;
    justify-content: center;
    align-items: center;
}

.popup-box {
    background: white;
    padding: 25px;
    width: 350px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
}

.popup-box h3 {
    margin-bottom: 15px;
}

.popup-box input,
.popup-box select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.popup-actions {
    margin-top: 15px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.btn-cancel {
    background: #777;
    color: white;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
}

.btn-save {
    background: #4caf50;
    color: white;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
}

</style>
