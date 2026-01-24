<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM cases WHERE id = $delete_id");
    echo "<script>window.location.href='case.php';</script>";
}

$sql = "SELECT cases.*, users.name as staff_name FROM cases LEFT JOIN users ON cases.assigned_staff_id = users.id";
$result = mysqli_query($conn, $sql);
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
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['case_number']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['client_name']; ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo $row['status']; ?></span></td>
                        <td><?php echo $row['staff_name'] ? $row['staff_name'] : 'Unassigned'; ?></td>
                        <td>
                            <a href="add_case.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                            <a href="add_case.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="case.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No cases found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
