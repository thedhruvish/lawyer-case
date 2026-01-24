<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    // Dummy delete action
    echo "<script>window.location.href='case.php';</script>";
}

// Dummy Cases Data
$dummy_cases = [
    ['id'=>1, 'case_number'=>'C-2023-001', 'title'=>'Smith v. Jones Property Dispute', 'client_name'=>'John Smith', 'status'=>'Open', 'staff_name'=>'Alice Lawyer'],
    ['id'=>2, 'case_number'=>'C-2023-045', 'title'=>'TechCorp Merger', 'client_name'=>'TechCorp Inc.', 'status'=>'In Progress', 'staff_name'=>'Bob Consultant'],
    ['id'=>3, 'case_number'=>'C-2022-890', 'title'=>'Doe Family Law', 'client_name'=>'Jane Doe', 'status'=>'Closed', 'staff_name'=>'Alice Lawyer'],
    ['id'=>4, 'case_number'=>'C-2023-112', 'title'=>'Estate of H. Potter', 'client_name'=>'Harry Potter', 'status'=>'Open', 'staff_name'=>'Unassigned'],
    ['id'=>5, 'case_number'=>'C-2023-156', 'title'=>'Copyright Infringement: Music', 'client_name'=>'Best Records', 'status'=>'In Progress', 'staff_name'=>'Charlie Associate'],
];

?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Cases</h1>
    <a href="add_case.php" class="btn btn-dark">Add New Case</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Case No</th>
                <th>Title</th>
                <th>Client</th>
                <th>Status</th>
                <th>Assigned Staff</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dummy_cases as $row): ?>
                <tr>
                    <td><?php echo $row['case_number']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['client_name']; ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['staff_name']; ?></td>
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
