<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$case_id = $amount = $description = $date = "";
$expense_id = 0;
$view_only = false;
$is_edit = false;
$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $expense_id = $_GET['id'];
    $view_only = true;
} elseif (isset($_GET['e_id'])) {
    $expense_id = $_GET['e_id'];
    $is_edit = true;
}

if ($expense_id > 0) {
    $result = $conn->query("SELECT * FROM expenses WHERE id = $expense_id AND user_id = $user_id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $case_id = $row['case_id'];
        $amount = $row['amount'];
        $description = $row['description'];
        $date = $row['date'];
    } else {
        echo "<div class='alert alert-danger'>Access Denied.</div>";
        exit();
    }
}

// Fetch cases assigned to this staff
$cases_result = $conn->query("SELECT id, title FROM cases WHERE assigned_staff_id = $user_id OR status = 'Open'"); 
// Allowing generic open cases too maybe? Or just assigned. Let's stick to assigned for safety unless requirement says otherwise.
// Actually, usually expenses might be on any case if they work on it. 
// For now, I'll list all cases to be flexible, or maybe just limit to assigned. 
// I'll list all cases so they can log expense for unassigned if needed, but safer to list all active cases.
$cases_result = $conn->query("SELECT id, title FROM cases");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $case_id = $_POST['case_id'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $date = $_POST['date'];

    if ($is_edit) {
        $sql = "UPDATE expenses SET case_id=$case_id, amount='$amount', description='$description', date='$date' WHERE id=$expense_id AND user_id=$user_id";
    } else {
        $sql = "INSERT INTO expenses (case_id, user_id, amount, description, date) VALUES ($case_id, $user_id, '$amount', '$description', '$date')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location.href='expenses.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $view_only ? 'View Expense' : ($is_edit ? 'Edit Expense' : 'Add Expense'); ?></h1>
</div>

<div class="row">
    <div class="col-md-6">
        <form method="POST" action="">
            <fieldset <?php echo $view_only ? 'disabled' : ''; ?>>
                <div class="mb-3">
                    <label for="case_id" class="form-label">Case</label>
                    <select class="form-select" id="case_id" name="case_id" required>
                        <option value="">-- Select Case --</option>
                        <?php while($c = $cases_result->fetch_assoc()): ?>
                            <option value="<?php echo $c['id']; ?>" <?php if($case_id == $c['id']) echo 'selected'; ?>><?php echo $c['title']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="<?php echo $amount; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" value="<?php echo $date; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo $description; ?></textarea>
                </div>

                <?php if (!$view_only): ?>
                    <button type="submit" class="btn btn-dark">Save Expense</button>
                <?php endif; ?>
                <a href="expenses.php" class="btn btn-secondary">Back</a>
            </fieldset>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
