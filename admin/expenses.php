<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM expenses WHERE id = $del_id");
    echo "<script>window.location.href='expenses.php';</script>";
}

$expenses_query = mysqli_query($conn, "
    SELECT expenses.*, cases.title as case_title, users.name as user_name 
    FROM expenses 
    LEFT JOIN cases ON expenses.case_id = cases.id 
    LEFT JOIN users ON expenses.user_id = users.id 
    ORDER BY expenses.date DESC
");
$expenses_data = [];
while($row = mysqli_fetch_assoc($expenses_query)){
    $expenses_data[] = $row;
}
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
            <?php foreach ($expenses_data as $row): ?>
                <tr>
                    <td><?php echo $row['case_title']; ?></td>
                    <td><?php echo $row['user_name'] ?? 'Unassigned'; ?></td>
                    <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td>
                        <a href="add_expenses.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                        <a href="add_expenses.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <a href="expenses.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
