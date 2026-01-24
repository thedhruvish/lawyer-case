<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$title = $case_id = $assigned_to = $priority = $status = $description = $due_date = "";
$task_id = 0;
$view_only = false;
$is_edit = false;

// Dummy Dropdown Data
$dummy_cases = [
    ['id'=>1, 'title'=>'Smith v. Jones Property Dispute'],
    ['id'=>2, 'title'=>'TechCorp Merger']
];
$dummy_staff = [
    ['id'=>1, 'name'=>'Alice Lawyer'],
    ['id'=>2, 'name'=>'Bob Consultant']
];

if (isset($_GET['id'])) {
    $task_id = $_GET['id'];
    $view_only = true;
    $title = "Draft Initial Contract";
    $case_id = 2;
    $priority = "High";
    $status = "In Progress";
} elseif (isset($_GET['e_id'])) {
    $task_id = $_GET['e_id'];
    $is_edit = true;
    $title = "Draft Initial Contract";
    $case_id = 2;
    $priority = "High";
    $status = "In Progress";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<script>window.location.href='task.php';</script>";
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $view_only ? 'View Task' : ($is_edit ? 'Edit Task' : 'Add Task'); ?></h1>
</div>

<div class="row">
    <div class="col-md-8">
        <form method="POST" action="">
            <fieldset <?php echo $view_only ? 'disabled' : ''; ?>>
                <div class="mb-3">
                    <label for="title" class="form-label">Task Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo $title; ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="case_id" class="form-label">Related Case</label>
                        <select class="form-select" id="case_id" name="case_id" required>
                            <option value="">-- Select Case --</option>
                            <?php foreach($dummy_cases as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php if($case_id == $c['id']) echo 'selected'; ?>><?php echo $c['title']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="assigned_to" class="form-label">Assigned To</label>
                        <select class="form-select" id="assigned_to" name="assigned_to">
                            <option value="">-- Select Staff --</option>
                            <?php foreach($dummy_staff as $s): ?>
                                <option value="<?php echo $s['id']; ?>" <?php if($assigned_to == $s['id']) echo 'selected'; ?>><?php echo $s['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="priority" class="form-label">Priority</label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="Low" <?php if($priority == 'Low') echo 'selected'; ?>>Low</option>
                            <option value="Medium" <?php if($priority == 'Medium') echo 'selected'; ?>>Medium</option>
                            <option value="High" <?php if($priority == 'High') echo 'selected'; ?>>High</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Pending" <?php if($status == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="In Progress" <?php if($status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                            <option value="Completed" <?php if($status == 'Completed') echo 'selected'; ?>>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" class="form-control" id="due_date" name="due_date" value="<?php echo $due_date; ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo $description; ?></textarea>
                </div>

                <?php if (!$view_only): ?>
                    <button type="submit" class="btn btn-dark">Save Task</button>
                <?php endif; ?>
                <a href="task.php" class="btn btn-secondary">Back</a>
            </fieldset>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
