<?php
session_start();
require_once '../db_connect.php';
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'index.php') {
    header("Location: ../index.php");
    exit();
}
$base_url = "http://localhost/lawyer-case/";
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = 'Dashboard';
switch ($current_page) {
    case 'dashboard.php': $page_title = 'Dashboard'; break;
    case 'users.php': 
    case 'add_user.php': $page_title = 'Users'; break;
    case 'case.php': 
    case 'add_case.php': $page_title = 'Cases'; break;
    case 'task.php': 
    case 'add_task.php': $page_title = 'Tasks'; break;
    case 'billing.php': 
    case 'add_billing.php': $page_title = 'Billing'; break;
    case 'expenses.php': 
    case 'add_expenses.php': $page_title = 'Expenses'; break;
    case 'profile.php': $page_title = 'Profile'; break;
}

$edit_profile_link = "profile.php";
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $edit_profile_link = "add_user.php?e_id=" . $_SESSION['user_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawyer Case Management</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>static/bootstrap.min.css">
   
    <style>
        body {
            background-color: #f8f9fa; /* bg-light */
            color: #000; /* black font */
        }
        .sidebar {
            min-height: 100vh;
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .nav-link {
            color: #333;
        }
        .nav-link.active {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top p-2 shadow">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <span class="fs-4 fw-bold me-2">LCM</span>
                <span class="fs-6 border-start ps-2 text-white-50"><?php echo $page_title; ?></span>
            </a>
            
            <div class="dropdown ms-auto">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-person-circle me-2" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                    </svg>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="<?php echo $edit_profile_link; ?>">Edit Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
