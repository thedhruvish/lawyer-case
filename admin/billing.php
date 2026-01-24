<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    echo "<script>window.location.href='billing.php';</script>";
}

// Dummy Billing
$dummy_billing = [
    ['id'=>101, 'case_title'=>'Smith v. Jones Property Dispute', 'amount'=>1500.00, 'status'=>'Paid', 'date'=>'2023-10-15'],
    ['id'=>102, 'case_title'=>'TechCorp Merger', 'amount'=>5000.00, 'status'=>'Partial', 'date'=>'2023-11-01'],
    ['id'=>103, 'case_title'=>'Doe Family Law', 'amount'=>750.50, 'status'=>'Unpaid', 'date'=>'2023-11-10'],
];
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
            <?php foreach ($dummy_billing as $row): ?>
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
