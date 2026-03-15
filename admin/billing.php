<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM billings WHERE id = $del_id");
    echo "<script>window.location.href='billing.php';</script>";
}

$billing_query = mysqli_query($conn, "
    SELECT billings.*, cases.title as case_title 
    FROM billings 
    LEFT JOIN cases ON billings.case_id = cases.id 
    ORDER BY billings.date DESC
");
$billing_data = [];
while($row = mysqli_fetch_assoc($billing_query)){
    $billing_data[] = $row;
}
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
                <th>Due Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($billing_data as $row): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['case_title']; ?></td>
                    <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                    <td>
                        <span class="badge <?php echo $row['status'] == 'Paid' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['due_date'] ? $row['due_date'] : '<span class="text-muted">N/A</span>'; ?></td>
                    <td>
                        <a href="add_billing.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                        <a href="add_billing.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="invoice.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">Invoice</a>
                        <a href="billing.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
