<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM tasks WHERE id = $delete_id");
    echo "<script>window.location.href='task.php';</script>";
}

$sql = "SELECT tasks.*, cases.title as case_title, users.name as assigned_name 
        FROM tasks 
        LEFT JOIN cases ON tasks.case_id = cases.id 
        LEFT JOIN users ON tasks.assigned_to = users.id";
$result = mysqli_query($conn, $sql);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tasks</h1>
    <a href="add_task.php" class="btn btn-dark">Add New Task</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Case</th>
                <th>Assigned To</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['case_title']; ?></td>
                        <td><?php echo $row['assigned_name']; ?></td>
                        <td><?php echo $row['priority']; ?></td>
                        <td><span class="badge bg-secondary"><?php echo $row['status']; ?></span></td>
                        <td><?php echo $row['due_date']; ?></td>
                        <td>
                            <a href="add_task.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                            <a href="add_task.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="task.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No tasks found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
