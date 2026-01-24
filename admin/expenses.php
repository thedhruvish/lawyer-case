<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    echo "<script>window.location.href='expenses.php';</script>";
}

// Dummy Expenses
$dummy_expenses = [
    ['id'=>1, 'case_title'=>'TechCorp Merger', 'user_name'=>'Bob Consultant', 'amount'=>200.00, 'description'=>'Travel to client HQ', 'date'=>'2023-10-25'],
    ['id'=>2, 'case_title'=>'Smith v. Jones', 'user_name'=>'Alice Lawyer', 'amount'=>45.00, 'description'=>'Court filing fees', 'date'=>'2023-10-30'],
    ['id'=>3, 'case_title'=>'General', 'user_name'=>'Admin', 'amount'=>120.00, 'description'=>'Office Supplies', 'date'=>'2023-11-05'],
];
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Expenses</h1>
    <a href="add_expenses.php" class="btn btn-dark">Record New Expense</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Case</th>
                <th>Spent By</th>
                <th>Amount</th>
                <th>Description</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dummy_expenses as $row): ?>
                <tr>
                    <td><?php echo $row['case_title']; ?></td>
                    <td><?php echo $row['user_name']; ?></td>
                    <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo $row['description']; ?></td>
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
