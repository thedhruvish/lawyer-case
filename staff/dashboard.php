<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Fetch Data for Dashboard
$user_id = $_SESSION['user_id'] ?? 0;

$q_my_cases = mysqli_query($conn, "SELECT COUNT(*) as count FROM cases WHERE assigned_staff_id = $user_id AND status != 'Closed'");
$my_cases = mysqli_fetch_assoc($q_my_cases)['count'] ?? 0;

$q_my_tasks = mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks WHERE assigned_to = $user_id AND status != 'Completed'");
$my_tasks = mysqli_fetch_assoc($q_my_tasks)['count'] ?? 0;

$q_my_expenses = mysqli_query($conn, "SELECT SUM(amount) as total FROM expenses WHERE user_id = $user_id");
$my_expenses = mysqli_fetch_assoc($q_my_expenses)['total'] ?? 0;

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
