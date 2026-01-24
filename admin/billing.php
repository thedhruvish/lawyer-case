<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM billings WHERE id = $delete_id");
    echo "<script>window.location.href='billing.php';</script>";
}

$sql = "SELECT billings.*, cases.title as case_title FROM billings LEFT JOIN cases ON billings.case_id = cases.id";
$result = mysqli_query($conn, $sql);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Billing / Invoices</h1>
    <a href="add_billing.php" class="btn btn-dark">Add New Invoice</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Case</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['case_title']; ?></td>
                        <td>$<?php echo number_format($row['amount'], 2); ?></td>
                        <td>
                            <span class="badge <?php echo $row['status'] == 'Paid' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td><?php echo $row['date']; ?></td>
                        <td>
                            <a href="add_billing.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                            <a href="add_billing.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="billing.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No records found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
