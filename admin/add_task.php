<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$title = $case_id = $assigned_to = $priority = $status = $description = $due_date = "";
$task_id = 0;
$view_only = false;
$is_edit = false;

$cases_query = mysqli_query($conn, "SELECT id, title FROM cases");
$cases_data = [];
while($r = mysqli_fetch_assoc($cases_query)){
    $cases_data[] = $r;
}

$staff_query = mysqli_query($conn, "SELECT id, name FROM users WHERE role='staff'");
$staff_data = [];
while($r = mysqli_fetch_assoc($staff_query)){
    $staff_data[] = $r;
}

if (isset($_GET['id'])) {
    $task_id = intval($_GET['id']);
    $view_only = true;
    $res = mysqli_query($conn, "SELECT * FROM tasks WHERE id = $task_id");
    if($row = mysqli_fetch_assoc($res)){
        $title = $row['title'];
        $case_id = $row['case_id'];
        $assigned_to = $row['assigned_to'];
        $priority = $row['priority'];
        $status = $row['status'];
        $description = $row['description'];
        $due_date = $row['due_date'];
    }
} elseif (isset($_GET['e_id'])) {
    $task_id = intval($_GET['e_id']);
    $is_edit = true;
    $res = mysqli_query($conn, "SELECT * FROM tasks WHERE id = $task_id");
    if($row = mysqli_fetch_assoc($res)){
        $title = $row['title'];
        $case_id = $row['case_id'];
        $assigned_to = $row['assigned_to'];
        $priority = $row['priority'];
        $status = $row['status'];
        $description = $row['description'];
        $due_date = $row['due_date'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$view_only) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $case_id = !empty($_POST['case_id']) ? intval($_POST['case_id']) : 'NULL';
    $assigned_to = !empty($_POST['assigned_to']) ? intval($_POST['assigned_to']) : 'NULL';
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $due_date = !empty($_POST['due_date']) ? "'".mysqli_real_escape_string($conn, $_POST['due_date'])."'" : 'NULL';
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if($is_edit){
        mysqli_query($conn, "UPDATE tasks SET title='$title', case_id=$case_id, assigned_to=$assigned_to, priority='$priority', status='$status', due_date=$due_date, description='$description' WHERE id=$task_id");
    } else {
        mysqli_query($conn, "INSERT INTO tasks (title, case_id, assigned_to, priority, status, due_date, description) VALUES ('$title', $case_id, $assigned_to, '$priority', '$status', $due_date, '$description')");
    }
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
                            <?php foreach($cases_data as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php if($case_id == $c['id']) echo 'selected'; ?>><?php echo $c['title']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="assigned_to" class="form-label">Assigned To</label>
                        <select class="form-select" id="assigned_to" name="assigned_to">
                            <option value="">-- Select Staff --</option>
                            <?php foreach($staff_data as $s): ?>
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
