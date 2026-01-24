<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Dummy Tasks
$dummy_tasks = [
    ['id'=>2, 'title'=>'Client Meeting Review', 'case_title'=>'Smith v. Jones', 'priority'=>'Medium', 'status'=>'Pending', 'due_date'=>'2023-11-20'],
    ['id'=>3, 'title'=>'File Motion to Dismiss', 'case_title'=>'Doe Family Law', 'priority'=>'High', 'status'=>'Completed', 'due_date'=>'2023-10-01'],
];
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
             <?php foreach ($dummy_tasks as $row): ?>
                <tr>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['case_title']; ?></td>
                    <td><?php echo $row['priority']; ?></td>
                    <td><span class="badge bg-secondary"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['due_date']; ?></td>
                    <td>
                        <a href="#" class="btn btn-sm btn-outline-info">View</a>
                        <a href="#" class="btn btn-sm btn-outline-secondary">Update</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
