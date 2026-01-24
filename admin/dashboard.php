<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Dummy Data for Dashboard
$total_cases = 24;
$active_cases = 15;
$pending_tasks = 8;
$staff_count = 5;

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

<?php require_once '../includes/footer.php'; ?>
