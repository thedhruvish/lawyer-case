<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Dummy Stats for staff
$my_cases = 5;
$my_tasks = 3;
$my_expenses = 350.75;

?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Staff Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h5 class="card-title">My Active Cases</h5>
                <p class="card-text display-4"><?php echo $my_cases; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h5 class="card-title">My Pending Tasks</h5>
                <p class="card-text display-4"><?php echo $my_tasks; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <h5 class="card-title">My Expenses</h5>
                <p class="card-text display-4">₹<?php echo number_format($my_expenses, 2); ?></p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
