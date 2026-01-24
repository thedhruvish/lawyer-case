<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$case_id = $amount = $status = $date = $note = "";
$billing_id = 0;
$view_only = false;
$is_edit = false;

$dummy_cases = [
    ['id'=>1, 'title'=>'Smith v. Jones Property Dispute'],
    ['id'=>2, 'title'=>'TechCorp Merger']
];

if (isset($_GET['id'])) {
    $billing_id = $_GET['id'];
    $view_only = true;
    $amount = 1500;
    $case_id = 1;
    $status = 'Paid';
} elseif (isset($_GET['e_id'])) {
    $billing_id = $_GET['e_id'];
    $is_edit = true;
    $amount = 1500;
    $case_id = 1;
    $status = 'Paid';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
                        <?php foreach($dummy_cases as $c): ?>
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
