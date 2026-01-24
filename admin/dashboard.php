<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Fetch some stats for the dashboard
$total_cases_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM cases");
$total_cases = mysqli_fetch_assoc($total_cases_res)['count'];

$active_cases_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM cases WHERE status = 'Open' OR status = 'In Progress'");
$active_cases = mysqli_fetch_assoc($active_cases_res)['count'];

$pending_tasks_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks WHERE status = 'Pending'");
$pending_tasks = mysqli_fetch_assoc($pending_tasks_res)['count'];

$staff_count_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'staff'");
$staff_count = mysqli_fetch_assoc($staff_count_res)['count'];

?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h5 class="card-title">Total Cases</h5>
                <p class="card-text display-4"><?php echo $total_cases; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h5 class="card-title">Active Cases</h5>
                <p class="card-text display-4"><?php echo $active_cases; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h5 class="card-title">Pending Tasks</h5>
                <p class="card-text display-4"><?php echo $pending_tasks; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h5 class="card-title">Staff Members</h5>
                <p class="card-text display-4"><?php echo $staff_count; ?></p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
