<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$case_id = $amount = $status = $date = $note = "";
$billing_id = 0;
$view_only = false;
$is_edit = false;

if (isset($_GET['id'])) {
    $billing_id = $_GET['id'];
    $view_only = true;
} elseif (isset($_GET['e_id'])) {
    $billing_id = $_GET['e_id'];
    $is_edit = true;
}

if ($billing_id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM billings WHERE id = $billing_id");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $case_id = $row['case_id'];
        $amount = $row['amount'];
        $status = $row['status'];
        $date = $row['date'];
        $note = $row['note'];
    }
}

$cases_result = mysqli_query($conn, "SELECT id, title FROM cases");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $case_id = mysqli_real_escape_string($conn, $_POST['case_id']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $note = mysqli_real_escape_string($conn, $_POST['note']);

    if ($is_edit) {
        $sql = "UPDATE billings SET case_id=$case_id, amount='$amount', status='$status', date='$date', note='$note' WHERE id=$billing_id";
    } else {
        $sql = "INSERT INTO billings (case_id, amount, status, date, note) VALUES ($case_id, '$amount', '$status', '$date', '$note')";
    }

    if (mysqli_query($conn, $sql) === TRUE) {
        echo "<script>window.location.href='billing.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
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
                        <?php while($c = mysqli_fetch_assoc($cases_result)): ?>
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

<?php include '../includes/footer.php'; ?>
