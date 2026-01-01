<?php
session_start();

$base = "/web_project";

// GET route from URL
$route = $_GET['route'] ?? '';
$route = trim($route, '/');

// If URL starts with admin → redirect
if (strpos($route, "admin") === 0) {
    $sub = substr($route, 6);   // remove "admin/"
    header("Location: $base/admin/?route=$sub");
    exit;
}

// FRONTEND ROUTES
$routes = [
    ""          => "views/home.php",
    "home"      => "views/home.php",
    "theatres"  => "views/theatres.php",
    "booking"   => "views/booking.php",
    "contact"   => "views/contact.php",
    "rewards"   => "views/rewards.php",
    "profile"   => "views/profile.php",
    "login"     => "views/login.php",
    "payment"     => "views/payment.php",
    "confirmation"     => "views/confirmation.php",
    "redeem_reward"    => "actions/reedem_reward.php",

    "logout"    => "actions/process_logout.php",
];

if (array_key_exists($route, $routes)) {
    include $routes[$route];
} else {
    include "views/404.php";
}
