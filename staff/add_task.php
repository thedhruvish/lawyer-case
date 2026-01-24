<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$title = $case_title = $priority = $status = $description = $due_date = "";
$task_id = 0;
$view_only = false;
$is_edit = false;

if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    $view_only = true;
    $title = "Sample Task";
    $case_title = "Smith Case";
    $priority = "Medium";
    $status = "Pending";
} elseif (isset($_GET['e_id'])) {
    $task_id = $_GET['e_id'];
    $is_edit = true;
    $title = "Sample Task";
    $case_title = "Smith Case";
    $priority = "Medium";
    $status = "Pending";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<script>window.location.href='task.php';</script>";
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $view_only ? 'View Task' : 'Update Task'; ?></h1>
</div>

<div class="row">
    <div class="col-md-8">
        <form method="POST" action="">
            <fieldset <?php echo $view_only ? 'disabled' : ''; ?>>
                <div class="mb-3">
                    <label class="form-label">Task Title</label>
                    <input type="text" class="form-control" value="<?php echo $title; ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Related Case</label>
                    <input type="text" class="form-control" value="<?php echo $case_title; ?>" disabled>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Priority</label>
                        <input type="text" class="form-control" value="<?php echo $priority; ?>" disabled>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" <?php echo $view_only ? 'disabled' : ''; ?>>
                            <option value="Pending" <?php if($status == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="In Progress" <?php if($status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                            <option value="Completed" <?php if($status == 'Completed') echo 'selected'; ?>>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" class="form-control" value="<?php echo $due_date; ?>" disabled>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="3" disabled><?php echo $description; ?></textarea>
                </div>

                <?php if (!$view_only): ?>
                    <button type="submit" class="btn btn-dark">Update Status</button>
                <?php endif; ?>
                <a href="task.php" class="btn btn-secondary">Back</a>
            </fieldset>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
