<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$case_id = $amount = $description = $date = "";
$expense_id = 0;
$view_only = false;
$is_edit = false;

$user_id = $_SESSION['user_id'] ?? 0;

$cases_query = mysqli_query($conn, "SELECT id, title FROM cases WHERE assigned_staff_id = $user_id");
$cases_data = [];
while($r = mysqli_fetch_assoc($cases_query)){
    $cases_data[] = $r;
}

if (isset($_GET['id'])) {
    $expense_id = intval($_GET['id']);
    $view_only = true;
    $res = mysqli_query($conn, "SELECT * FROM expenses WHERE id = $expense_id AND user_id = $user_id");
    if($row = mysqli_fetch_assoc($res)){
        $case_id = $row['case_id'];
        $amount = $row['amount'];
        $description = $row['description'];
        $date = $row['date'];
    }
} elseif (isset($_GET['e_id'])) {
    $expense_id = intval($_GET['e_id']);
    $is_edit = true;
    $res = mysqli_query($conn, "SELECT * FROM expenses WHERE id = $expense_id AND user_id = $user_id");
    if($row = mysqli_fetch_assoc($res)){
        $case_id = $row['case_id'];
        $amount = $row['amount'];
        $description = $row['description'];
        $date = $row['date'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$view_only) {
    $case_id = !empty($_POST['case_id']) ? intval($_POST['case_id']) : 'NULL';
    $amount = !empty($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $date = !empty($_POST['date']) ? "'".mysqli_real_escape_string($conn, $_POST['date'])."'" : 'NULL';
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if($is_edit){
        mysqli_query($conn, "UPDATE expenses SET case_id=$case_id, amount=$amount, date=$date, description='$description' WHERE id=$expense_id AND user_id=$user_id");
    } else {
        mysqli_query($conn, "INSERT INTO expenses (case_id, user_id, amount, date, description) VALUES ($case_id, $user_id, $amount, $date, '$description')");
    }
    echo "<script>window.location.href='expenses.php';</script>";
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
                        <?php foreach($cases_data as $c): ?>
                            <option value="<?php echo $c['id']; ?>" <?php if($case_id == $c['id']) echo 'selected'; ?>><?php echo $c['title']; ?></option>
                        <?php endforeach; ?>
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

<?php require_once '../includes/footer.php'; ?>
