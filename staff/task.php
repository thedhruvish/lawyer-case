<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT tasks.*, cases.title as case_title 
        FROM tasks 
        LEFT JOIN cases ON tasks.case_id = cases.id 
        WHERE assigned_to = $user_id";
$result = mysqli_query($conn, $sql);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Tasks</h1>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Case</th>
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
                        <td><?php echo $row['priority']; ?></td>
                        <td><span class="badge bg-secondary"><?php echo $row['status']; ?></span></td>
                        <td><?php echo $row['due_date']; ?></td>
                        <td>
                            <a href="add_task.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                            <a href="add_task.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Update</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No tasks assigned</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
