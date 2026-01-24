<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Fetch some stats for the dashboard
$total_cases = $conn->query("SELECT COUNT(*) as count FROM cases")->fetch_assoc()['count'];
$active_cases = $conn->query("SELECT COUNT(*) as count FROM cases WHERE status = 'Open' OR status = 'In Progress'")->fetch_assoc()['count'];
$pending_tasks = $conn->query("SELECT COUNT(*) as count FROM tasks WHERE status = 'Pending'")->fetch_assoc()['count'];
$staff_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'staff'")->fetch_assoc()['count'];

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
