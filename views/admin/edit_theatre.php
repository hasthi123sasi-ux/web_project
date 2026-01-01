<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';
$base = "/web_project/admin";
require 'sidebar.php';

// Get theatre ID from URL
$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM theatres WHERE id = ?");
$stmt->execute([$id]);
$theatre = $stmt->fetch(PDO::FETCH_ASSOC);

// Redirect if theatre not found
if (!$theatre) {
    header("Location: ?route=theatres&error=not_found");
    exit;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name']);
    $location = trim($_POST['location']);
    $capacity = (int)$_POST['capacity'];
    $price    = (float)$_POST['price'];
    $desc     = trim($_POST['description']);

    if ($name === "") $errors[] = "Name required";
    if ($capacity <= 0) $errors[] = "Capacity required";

    if (!$errors) {
        $upd = $conn->prepare("
            UPDATE theatres 
            SET name=?, location=?, capacity=?, price=?, description=?
            WHERE id=?
        ");

        $upd->execute([$name, $location, $capacity, $price, $desc, $id]);

        // Redirect back to theatres list
        header("Location: ?route=theatres&success=updated");
        exit;
    }
}
?>

<div class="admin-content">
    <h2 class="admin-title">Edit Theatre</h2>

    <?php foreach ($errors as $e): ?>
        <div class="error-box"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form method="POST" class="form-box">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($theatre['name']) ?>" required>

        <label>Location</label>
        <input type="text" name="location" value="<?= htmlspecialchars($theatre['location']) ?>">

        <label>Capacity</label>
        <input type="number" name="capacity" value="<?= $theatre['capacity'] ?>" required>

        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= $theatre['price'] ?>" required>

        <label>Description</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($theatre['description']) ?></textarea>

        <div class="form-actions">
            <button class="btn" type="submit">Save</button>
            <a href="?route=theatres" class="btn" style="background:#777;">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
