<?php
require __DIR__ ."../includes/auth_admin.php";

$base = "/web_project/admin";

$route = trim($_GET['route'] ?? "", "/");
$route = $route ?: "dashboard"; // default admin page

switch ($route) {
    case 'login':
        require __DIR__ . 'login.php';
        break;

    case "dashboard":
        require "dashboard.php";
        break;

    case "users":
        require "users.php";
        break;

    case "user/edit":
        require "edit_user.php";
        break;

    case "user/delete":
        require "delete_user.php";
        break;

    case "theatres":
        require "theatres.php";
        break;

    case "bookings":
        require "bookings.php";
        break;

    case "login":
        require "login.php";
        break;

    case "update_user":
        require "update_user.php";
        break;

    case "delete_user":
        require "delete_user.php";
        break;

    case "add_user":
        require "add_user.php";
        break;    
    
    case "update_theatre":
        require "update_theatre.php";
        break;

    case "delete_theatre":
        require "delete_theatre.php";
        break;

    case "add_theatre":
        require "add_theatre.php";
        break;    
        
    case "logout":
        require "actions/process_logout.php";
        break;

    default:
        require "../views/404.php";
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velvet Screen - Private Theatre Booking</title>
    <link rel="stylesheet" href="style.css">
</head>