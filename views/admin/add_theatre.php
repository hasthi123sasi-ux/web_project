<?php
require __DIR__ . '/../../includes/auth_admin.php';
require __DIR__ . '/../../includes/db.php';
$base = "/web_project/admin";
require 'sidebar.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = trim($_POST['name'] ?? "");
    $location = trim($_POST['location'] ?? "");
    $capacity = (int)($_POST['capacity'] ?? 0);
    $price    = (float)($_POST['price'] ?? 0);
    $desc     = trim($_POST['description'] ?? "");

    if ($name === "") $errors[] = "Name required";
    if ($capacity <= 0) $errors[] = "Capacity required";

    if (!$errors) {
        $stmt = $conn->prepare("
            INSERT INTO theatres (name, location, capacity, price, description)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([$name, $location, $capacity, $price, $desc]);

        header("Location: $base/theatres");
        exit;
    }
}
?>

<div class="admin-content">

    <h2 class="admin-title">Add Theatre</h2>

    <?php foreach ($errors as $e): ?>
        <div class="error-box"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form method="POST" class="form-box">

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Location</label>
        <input type="text" name="location">

        <label>Capacity</label>
        <input type="number" name="capacity" required>

        <label>Price</label>
        <input type="number" step="0.01" name="price">

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <button class="btn" type="submit">Create</button>
        <a href="<?= $base ?>/theatres" class="btn" style="background:#777;">Cancel</a>
    </form>

</div>

<?php include 'footer.php'; ?>
