<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';

$search = trim($_GET['q'] ?? "");
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = "1=1";
$params = [];

if ($search !== "") {
    $where = "(name LIKE :q OR location LIKE :q)";
    $params[':q'] = "%$search%";
}

$totalStmt = $conn->prepare("SELECT COUNT(*) FROM theatres WHERE $where");
$totalStmt->execute($params);
$total = (int)$totalStmt->fetchColumn();
$pages = ceil($total / $perPage);

$stmt = $conn->prepare("
    SELECT * FROM theatres 
    WHERE $where 
    ORDER BY id DESC 
    LIMIT :offset, :limit
");

foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}

$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->execute();

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="styles.css">
<?php require 'sidebar.php'; ?>

<div class="admin-content">

    <h2 class="admin-title">Manage Theatres</h2>

    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <form method="GET" style="display:flex; gap:8px;">
            <input type="hidden" name="route" value="theatres">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search theatres…" class="input">
            <button class="btn">Search</button>
        </form>

        <button class="btn" style="background:#4caf50;" onclick="openAddTheatre()">+ Add Theatre</button>
    </div>

    <table class="dashboard-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php if (!$rows): ?>
            <tr>
                <td colspan="6" class="empty-row">No theatres found</td>
            </tr>
        <?php else: ?>
            <?php foreach ($rows as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= htmlspecialchars($t['name']) ?></td>
                <td><?= htmlspecialchars($t['location']) ?></td>
                <td><?= (int)$t['capacity'] ?></td>
                <td>KES <?= number_format($t['price'], 2) ?></td>

                <td>
                    <button class="btn-action edit"
                            onclick="openEditTheatre(<?= $t['id'] ?>,'<?= htmlspecialchars($t['name']) ?>','<?= htmlspecialchars($t['location']) ?>','<?= $t['capacity'] ?>','<?= $t['price'] ?>')">
                        Edit
                    </button>

                    <a href="?route=delete_theatre&id=<?= $t['id'] ?>"
                       class="btn-action delete"
                       onclick="return confirm('Delete this theatre?');">
                        Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top:15px;">
        <?php for ($i=1; $i <= $pages; $i++): ?>
            <a href="?route=theatres&q=<?= urlencode($search) ?>&page=<?= $i ?>"
               class="btn <?= $i==$page?'active':'' ?>"
               style="background:<?= $i==$page?'#333':'#555' ?>;">
               <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

</div>
<!-- ADD THEATRE POPUP -->
<div id="addTheatreModal" class="modal">
    <div class="modal-content">
        <h3>Add Theatre</h3>

        <form method="POST" action="?route=add_theatre">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Capacity</label>
            <input type="number" name="capacity" required>

            <label>Price</label>
            <input type="number" name="price" required step="0.01">

            <div class="modal-actions">
                <button type="button" class="btn cancel" onclick="closeAddTheatre()">Cancel</button>
                <button type="submit" class="btn save">Save</button>
            </div>
        </form>
    </div>
</div>


<!-- EDIT THEATRE POPUP -->
<div id="editTheatreModal" class="modal">
    <div class="modal-content">
        <h3>Edit Theatre</h3>

        <form method="POST" action="?route=update_theatre">
    <input type="hidden" id="edit_id" name="id" required>
    <label>Name</label>
    <input type="text" id="edit_name" name="name" required>
    <label>Location</label>
    <input type="text" id="edit_location" name="location" required>
    <label>Capacity</label>
    <input type="number" id="edit_capacity" name="capacity" required>
    <label>Price</label>
    <input type="number" id="edit_price" name="price" step="0.01" required>
    <div class="modal-actions">
        <button type="button" class="btn cancel" onclick="closeEditTheatre()">Cancel</button>
        <button type="submit" class="btn save">Update</button>
    </div>
</form>

    </div>
</div>


<!-- DELETE CONFIRMATION POPUP -->
<div id="deleteTheatreModal" class="modal">
    <div class="modal-content small">
        <h3>Delete Theatre?</h3>
        <p>This action cannot be undone.</p>

        <div class="modal-actions">
            <button class="btn cancel" onclick="closeDeleteTheatre()">Cancel</button>
            <a id="deleteLink" class="btn delete">Delete</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script>
function openAddTheatre() {
    document.getElementById("addTheatreModal").style.display = "flex";
}
function closeAddTheatre() {
    document.getElementById("addTheatreModal").style.display = "none";
}

function openEditTheatre(id, name, location, capacity, price) {
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_location").value = location;
    document.getElementById("edit_capacity").value = capacity;
    document.getElementById("edit_price").value = price;

    document.getElementById("editTheatreModal").style.display = "flex";
}
function closeEditTheatre() {
    document.getElementById("editTheatreModal").style.display = "none";
}

function openDeleteTheatre(id) {
    document.getElementById("deleteLink").href = "?route=delete_theatre&id=" + id;
    document.getElementById("deleteTheatreModal").style.display = "flex";
}
function closeDeleteTheatre() {
    document.getElementById("deleteTheatreModal").style.display = "none";
}
</script>


<style>
    body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f4f4f4;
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
    margin-left: calc(250px + 2vw);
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
    text-align: left;
}

.dashboard-table th {
    background: #eee;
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
.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    align-items: center;
    justify-content: center;
    z-index: 2000;
}

.modal-content {
    background: #fff;
    padding: 25px;
    width: 400px;
    border-radius: 8px;
}

.modal-content.small {
    width: 300px;
}

.modal-content h3 {
    margin-bottom: 15px;
}

.modal-content input {
    width: 100%;
    padding: 8px;
    margin-bottom: 12px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.btn.cancel { background: #777; }
.btn.save { background: #4caf50; }
.btn.delete { background: #e53935; color: #fff; }

</style>