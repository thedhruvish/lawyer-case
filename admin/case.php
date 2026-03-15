<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM cases WHERE id = $del_id");
    echo "<script>window.location.href='case.php';</script>";
}

$cases_query = mysqli_query($conn, "SELECT cases.*, users.name as staff_name FROM cases LEFT JOIN users ON cases.assigned_staff_id = users.id ORDER BY cases.created_at DESC");
$cases_data = [];
while($row = mysqli_fetch_assoc($cases_query)){
    $cases_data[] = $row;
}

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
            <?php foreach ($cases_data as $row): ?>
                <tr>
                    <td><?php echo $row['case_number']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['client_name']; ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo $row['status']; ?></span></td>
                    <td><?php echo $row['staff_name'] ?? 'Unassigned'; ?></td>
                    <td>
                        <a href="add_case.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                        <a href="add_case.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="case.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
