<?php
session_start();
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/rewards_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("
        SELECT id, password 
        FROM users 
        WHERE email = ?
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $user_id = $user['id'];

        /* 🔹 CHECK IF WELCOME BONUS ALREADY GIVEN */
        $stmt = $conn->prepare("
            SELECT COUNT(*) 
            FROM points_history 
            WHERE user_id = ? 
              AND activity = 'Welcome Bonus'
        ");
        $stmt->execute([$user_id]);

        if ($stmt->fetchColumn() == 0) {

            $conn->beginTransaction();

            /* Add welcome points */
            $stmt = $conn->prepare("
                INSERT INTO user_points (user_id, points)
                VALUES (?, ?)
            ");
            $stmt->execute([$user_id, WELCOME_BONUS_POINTS]);

            /* Record history */
            $stmt = $conn->prepare("
                INSERT INTO points_history
                (user_id, activity, points_change, balance_after)
                VALUES (?, ?, ?, ?)
            ");

            /* Calculate new balance */
            $stmtBalance = $conn->prepare("
                SELECT COALESCE(SUM(points),0) 
                FROM user_points 
                WHERE user_id = ?
            ");
            $stmtBalance->execute([$user_id]);
            $balance = (int)$stmtBalance->fetchColumn();

            $stmt->execute([
                $user_id,
                'Welcome Bonus',
                WELCOME_BONUS_POINTS,
                $balance
            ]);

            $conn->commit();
        }

        header("Location: /web_project/home");
        exit;

    } else {
        header("Location: /web_project/login?login_error=1");
        exit;
    }
}
