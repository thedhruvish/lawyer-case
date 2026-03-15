<?php
session_start();
require_once '../db_connect.php';
if (!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'index.php') {
    header("Location: ../index.php");
    exit();
}
$base_url = "http://localhost/lawyer-case/";

$edit_profile_link = "profile.php";
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $edit_profile_link = "add_user.php?e_id=" . $_SESSION['user_id'];
}

// Notifications logic: find billings due today (or earlier) that are not fully Paid
$today = date('Y-m-d');
$notif_query = mysqli_query($conn, "
    SELECT b.id, b.amount, b.due_date, c.title AS case_title 
    FROM billings b 
    LEFT JOIN cases c ON b.case_id = c.id 
    WHERE b.due_date <= '$today' AND b.status != 'Paid'
    ORDER BY b.due_date ASC
");
$notifications = [];
if($notif_query) {
    while($rn = mysqli_fetch_assoc($notif_query)) {
        $notifications[] = $rn;
    }
}
$notif_count = count($notifications);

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
            min-height: 90vh;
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
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <span class="fs-4 fw-bold me-2">LCM</span>
            </a>
            
            <div class="d-flex align-items-center ms-auto">
                <!-- Notifications Dropdown -->
                <div class="dropdown me-3 dropdown-notif">
                    <a href="#" class="text-white text-decoration-none dropdown-toggle" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="position: relative;">
                        <!-- Bell Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                            <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
                        </svg>
                        <?php if($notif_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                <?php echo $notif_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow p-2" aria-labelledby="notifDropdown" style="min-width: 300px; max-height: 400px; overflow-y: auto;">
                        <li><h6 class="dropdown-header">Billing Notifications</h6></li>
                        <?php if($notif_count > 0): ?>
                            <?php foreach($notifications as $notif): ?>
                                <li>
                                    <a class="dropdown-item py-2 border-bottom" href="<?php echo $base_url; ?>admin/add_billing.php?id=<?php echo $notif['id']; ?>">
                                        <div class="d-flex justify-content-between">
                                            <strong class="text-truncate" style="max-width: 180px;"><?php echo htmlspecialchars($notif['case_title']); ?></strong>
                                            <small class="text-danger fw-bold">₹<?php echo number_format($notif['amount'], 2); ?></small>
                                        </div>
                                        <div class="text-muted small mt-1">Due: <?php echo $notif['due_date']; ?></div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><span class="dropdown-item text-muted">No pending payments due today.</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- Profile Dropdown -->
                <div class="dropdown">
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
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
