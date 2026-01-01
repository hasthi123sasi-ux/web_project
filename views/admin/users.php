<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';

$base = "/web_project";

// Filters
$search     = $_GET['search'] ?? "";
$roleFilter = $_GET['role'] ?? "";
$page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$limit  = 10;
$offset = ($page - 1) * $limit;

// Count query
$countSql = "SELECT COUNT(*) FROM users WHERE 1=1";
$params   = [];

if ($search !== "") {
    $countSql .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if ($roleFilter !== "") {
    $countSql .= " AND role = ?";
    $params[] = $roleFilter;
}

$stmt = $conn->prepare($countSql);
$stmt->execute($params);
$totalRecords = $stmt->fetchColumn();
$totalPages   = ceil($totalRecords / $limit);

// Fetch users
$sql = "SELECT id, name, email, phone, role, created_at FROM users WHERE 1=1";

$params = [];

if ($search !== "") {
    $sql .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if ($roleFilter !== "") {
    $sql .= " AND role = ?";
    $params[] = $roleFilter;
}

$sql .= " ORDER BY id DESC LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
< lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin — Users</title>
    <link rel="stylesheet" href="admin.css">

    <style>
        .popup-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .popup-box {
            background: #fff;
            padding: 20px;
            width: 380px;
            border-radius: 8px;
        }

        .popup-header {
            font-size: 18px;
            font-weight: bold;
        }

        .form-box input,
        .form-box select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
        }

        .popup-actions {
            margin-top: 15px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel { background:#777; color:#fff; padding:8px 14px; border-radius:6px; }
        .btn-save { background:#28a745; color:#fff; padding:8px 14px; border-radius:6px; }
        .btn-delete-confirm { background:#dc3545; color:#fff; padding:8px 14px; border-radius:6px; }

        .top-controls {
            display:flex;
            justify-content:space-between;
            margin-bottom:15px;
        }

        .pagination {
            margin-top: 15px;
            text-align:center;
        }

        .pagination a {
            padding:8px 12px;
            background:#ddd;
            margin:3px;
            border-radius:6px;
            text-decoration:none;
        }

        .pagination .active {
            background:#f44336;
            color:white;
        }
    </style>
</head>

<body>

<?php require 'sidebar.php'; ?>

<div class="admin-content">

    <h2 class="admin-title">Manage Users</h2>

    <!-- FILTER BAR -->
    <div class="top-controls">

        <form method="GET">
            <input type="hidden" name="route" value="users">

            <input type="text" name="search" placeholder="Search…" value="<?= htmlspecialchars($search) ?>">

            <select name="role">
                <option value="">All Roles</option>
                <option value="user"  <?= $roleFilter=='user'?'selected':'' ?>>User</option>
                <option value="admin" <?= $roleFilter=='admin'?'selected':'' ?>>Admin</option>
            </select>

            <button class="btn-primary">Filter</button>
        </form>

        <button class="btn-primary" onclick="openPopup('addPopup')">+ Add User</button>

    </div>

    <!-- TABLE -->
    <div class="admin-card">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Email</th><th>Phone</th>
                    <th>Role</th><th>Joined</th><th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($users): ?>
                <?php foreach ($users as $i => $u): ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['phone']) ?></td>
                    <td><?= htmlspecialchars($u['role']) ?></td>
                    <td><?= date("M j, Y", strtotime($u['created_at'])) ?></td>

                    <td>
                      <button class="btn-action edit"
        onclick="openEditPopup(
            <?= $u['id'] ?>,
            '<?= htmlspecialchars(addslashes($u['name'])) ?>',
            '<?= htmlspecialchars(addslashes($u['email'])) ?>',
            '<?= htmlspecialchars(addslashes($u['phone'])) ?>',
            '<?= htmlspecialchars($u['role']) ?>'
        )">
    Edit
</button>


                        <a href="?route=delete_user&id=<?= $u['id'] ?>"
   class="btn-action delete"
   onclick="return confirm('Delete this user?');">
   Delete
</a>

                    </td>
                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="empty-row">No users found</td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

        <!-- PAGINATION -->
        <div class="pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="?route=users&page=<?= $p ?>&search=<?= $search ?>&role=<?= $roleFilter ?>"
                   class="<?= $p == $page ? 'active' : '' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>
        </div>

    </div>
</div>

<!-- ✅ ADD POPUP -->
<div class="popup-overlay" id="addPopup">
    <div class="popup-box">
        <div class="popup-header">Add User</div>

        <form method="POST" action="?route=add_user" class="form-box">

            <label>Name</label>
            <input name="name">

            <label>Email</label>
            <input name="email" type="email">

            <label>Phone</label>
            <input name="phone">

            <label>Password</label>
            <input name="password" type="password">

            <label>Role</label>
            <select name="role">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>

            <div class="popup-actions">
                <button type="button" class="btn-cancel" onclick="closePopup('addPopup')">Cancel</button>
                <button class="btn-save">Save</button>
            </div>

        </form>
    </div>
</div>

<!-- Edit Popup -->
<div class="popup-overlay" id="editPopup">
    <div class="popup-box">
        <div class="popup-header">Edit User</div>

        <form method="POST" action="?route=edit_user" class="form-box">

            <input type="hidden" name="id" id="edit_id">

            <label>Name</label>
            <input id="edit_name" name="name" required>

            <label>Email</label>
            <input id="edit_email" name="email" type="email" required>

            <label>Role</label>
            <select id="edit_role" name="role" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>

            <div class="popup-actions">
                <button type="button" class="btn-cancel" onclick="closePopup('editPopup')">Cancel</button>
                <button type="submit" class="btn-save">Save</button>
            </div>

        </form>
    </div>
</div>


<!-- ✅ DELETE POPUP -->
<div class="popup-overlay" id="deletePopup">
    <div class="popup-box">

        <div class="popup-header">Delete User?</div>
        <p>Are you sure you want to delete this user?</p>

        <form method="POST" action="?route=delete_user">

            <input type="hidden" name="id" id="delete_id">

            <div class="popup-actions">
                <button type="button" class="btn-cancel" onclick="closePopup('deletePopup')">Cancel</button>
                <button class="btn-delete-confirm">Delete</button>
            </div>

        </form>

    </div>
</div>

<script>
function openPopup(id){
    document.getElementById(id).style.display = "flex";
}

function closePopup(id){
    document.getElementById(id).style.display = "none";
}

function openEditPopup(id, name, email, role){
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_email").value = email;
    document.getElementById("edit_role").value = role;

    openPopup("editPopup");
}

function openDeletePopup(id){
    document.getElementById("delete_id").value = id;
    openPopup("deletePopup");
}
</script>

<?php include 'footer.php'; ?>

</body>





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
</style>
</html>
