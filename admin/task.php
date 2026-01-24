<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    echo "<script>window.location.href='task.php';</script>";
}

// Dummy Tasks
$dummy_tasks = [
    ['id'=>1, 'title'=>'Draft Initial Contract', 'case_title'=>'TechCorp Merger', 'assigned_name'=>'Bob Consultant', 'priority'=>'High', 'status'=>'In Progress', 'due_date'=>'2023-11-15'],
    ['id'=>2, 'title'=>'Client Meeting Review', 'case_title'=>'Smith v. Jones', 'assigned_name'=>'Alice Lawyer', 'priority'=>'Medium', 'status'=>'Pending', 'due_date'=>'2023-11-20'],
    ['id'=>3, 'title'=>'File Motion to Dismiss', 'case_title'=>'Doe Family Law', 'assigned_name'=>'Alice Lawyer', 'priority'=>'High', 'status'=>'Completed', 'due_date'=>'2023-10-01'],
    ['id'=>4, 'title'=>'Research Copyright Precedents', 'case_title'=>'Copyright Infringement', 'assigned_name'=>'Charlie Associate', 'priority'=>'Low', 'status'=>'Pending', 'due_date'=>'2023-12-05'],
];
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
            <?php foreach ($dummy_tasks as $row): ?>
                <tr>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['case_title']; ?></td>
                    <td><?php echo $row['assigned_name']; ?></td>
                    <td><?php echo $row['priority']; ?></td>
                    <td><span class="badge bg-secondary"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['due_date']; ?></td>
                    <td>
                        <a href="#" class="btn btn-sm btn-outline-info">View</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="#" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
