<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$case_id = $amount = $status = $date = $due_date = $note = "";
$billing_id = 0;
$view_only = false;
$is_edit = false;

$cases_query = mysqli_query($conn, "SELECT id, title FROM cases");
$cases_data = [];
while($r = mysqli_fetch_assoc($cases_query)){
    $cases_data[] = $r;
}

if (isset($_GET['id'])) {
    $billing_id = intval($_GET['id']);
    $view_only = true;
    $res = mysqli_query($conn, "SELECT * FROM billings WHERE id = $billing_id");
    if($row = mysqli_fetch_assoc($res)){
        $case_id = $row['case_id'];
        $amount = $row['amount'];
        $date = $row['date'];
        $due_date = $row['due_date'];
        $status = $row['status'];
        $note = $row['note'];
    }
} elseif (isset($_GET['e_id'])) {
    $billing_id = intval($_GET['e_id']);
    $is_edit = true;
    $res = mysqli_query($conn, "SELECT * FROM billings WHERE id = $billing_id");
    if($row = mysqli_fetch_assoc($res)){
        $case_id = $row['case_id'];
        $amount = $row['amount'];
        $date = $row['date'];
        $due_date = $row['due_date'];
        $status = $row['status'];
        $note = $row['note'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$view_only) {
    $case_id = !empty($_POST['case_id']) ? intval($_POST['case_id']) : 'NULL';
    $amount = !empty($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $date = !empty($_POST['date']) ? "'".mysqli_real_escape_string($conn, $_POST['date'])."'" : 'NULL';
    $due_date = !empty($_POST['due_date']) ? "'".mysqli_real_escape_string($conn, $_POST['due_date'])."'" : 'NULL';
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $note = mysqli_real_escape_string($conn, $_POST['note']);

    if($is_edit){
        mysqli_query($conn, "UPDATE billings SET case_id=$case_id, amount=$amount, date=$date, due_date=$due_date, status='$status', note='$note' WHERE id=$billing_id");
    } else {
        mysqli_query($conn, "INSERT INTO billings (case_id, amount, date, due_date, status, note) VALUES ($case_id, $amount, $date, $due_date, '$status', '$note')");
    }
    echo "<script>window.location.href='billing.php';</script>";
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $view_only ? 'View Invoice' : ($is_edit ? 'Edit Invoice' : 'Add Invoice'); ?></h1>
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
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" value="<?php echo $due_date; ?>">
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="Unpaid" <?php if($status == 'Unpaid') echo 'selected'; ?>>Unpaid</option>
                        <option value="Paid" <?php if($status == 'Paid') echo 'selected'; ?>>Paid</option>
                        <option value="Partial" <?php if($status == 'Partial') echo 'selected'; ?>>Partial</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="note" class="form-label">Note / Details</label>
                    <textarea class="form-control" id="note" name="note" rows="3"><?php echo $note; ?></textarea>
                </div>

                <?php if (!$view_only): ?>
                    <button type="submit" class="btn btn-dark">Save Invoice</button>
                <?php endif; ?>
                <a href="billing.php" class="btn btn-secondary">Back</a>
            </fieldset>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
