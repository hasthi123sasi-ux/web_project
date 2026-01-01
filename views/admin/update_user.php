<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: /web_project/admin/?route=users&error=invalid_id");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: /web_project/admin/?route=users&error=not_found");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role  = trim($_POST['role']);

    if ($name === "" || $email === "") {
        $error = "All fields required";
    } else {
        $update = $conn->prepare(
            "UPDATE users SET name=?, email=?, role=? WHERE id=?"
        );
        $update->execute([$name, $email, $role, $id]);

        header("Location: /web_project/admin/?route=users&success=updated");
        exit;
    }
}
?>

<?php require 'sidebar.php'; ?>

<div class="admin-content">
    <h1>Edit User</h1>

    <form method="POST" class="form-box">
        <label>Name</label>
        <input type="text" name="name" value="<?= $user['name'] ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $user['email'] ?>" required>

        <label>Role</label>
        <select name="role">
            <option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        </select>

        <button class="btn-login">Save Changes</button>
    </form>
</div>

<style>
.form-box { width: 300px; display: flex; flex-direction: column; gap: 10px; }
</style>
