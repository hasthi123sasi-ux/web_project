<?php
session_start();

$route = $_GET['route'] ?? 'dashboard';

switch ($route) {


    case 'login':
        require __DIR__ . '/../views/admin/login.php';
        break;

    case 'logout':
        require __DIR__ . '/../actions/process_logout.php';
        break;



    default:
        require __DIR__ . '/../includes/auth_admin.php';

        switch ($route) {

            case 'dashboard':
                require __DIR__ . '/../views/admin/dashboard.php';
                break;


            case 'users':
                require __DIR__ . '/../views/admin/users.php';
                break;

            case 'add_user':
                require __DIR__ . '/../views/admin/add_user.php';
                break;

            case 'update_user':
                require __DIR__ . '/../views/admin/edit_user.php';
                break;

            case 'delete_user':
                require __DIR__ . '/../views/admin/delete_user.php';
                break;


            case 'bookings':
                require __DIR__ . '/../views/admin/bookings.php';
                break;

            case 'add_booking':
                require __DIR__ . '/../views/admin/add_bookings.php';
                break;

            case 'update_booking':
                require __DIR__ . '/../views/admin/update_bookings.php';
                break;

            case 'delete_booking':
                require __DIR__ . '/../views/admin/delete_bookings.php';
                break;


            case 'theatres':
                require __DIR__ . '/../views/admin/theatres.php';
                break;

            case 'add_theatre':
                require __DIR__ . '/../views/admin/add_theatre.php';
                break;

            case 'update_theatre':
                require __DIR__ . '/../views/admin/edit_theatre.php';
                break;

            case 'delete_theatre':
                require __DIR__ . '/../views/admin/delete_theatre.php';
                break;


            case 'transactions':
                require __DIR__ . '/../views/admin/transactions.php';
                break;    

            default:
                require __DIR__ . '/../views/admin/404.php';
                break;
        }

        break;
}
