<?php
session_start();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/rewards_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        header("Location: /web_project/login?register_error=1");
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    try {
        $conn->beginTransaction();

        /* Create user */
        $stmt = $conn->prepare("
            INSERT INTO users (name, email, phone, password)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $phone, $hashed]);

        $user_id = (int)$conn->lastInsertId();

        /* Grant welcome bonus */
        $stmt = $conn->prepare("
            INSERT INTO user_points (user_id, points)
            VALUES (?, ?)
        ");
        $stmt->execute([$user_id, WELCOME_BONUS_POINTS]);

        /* History entry */
        $stmt = $conn->prepare("
            INSERT INTO points_history
            (user_id, activity, points_change, balance_after)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $user_id,
            'Welcome Bonus',
            WELCOME_BONUS_POINTS,
            WELCOME_BONUS_POINTS
        ]);

        $conn->commit();

        /* Auto login */
        $_SESSION['user_id'] = $user_id;

        header("Location: /web_project/home");
        exit;

    } catch (Exception $e) {
        $conn->rollBack();
        header("Location: /web_project/login?register_error=1");
        exit;
    }
}
