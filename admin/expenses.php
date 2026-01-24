<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM expenses WHERE id = $delete_id");
    echo "<script>window.location.href='expenses.php';</script>";
}

$sql = "SELECT expenses.*, cases.title as case_title, users.name as user_name 
        FROM expenses 
        LEFT JOIN cases ON expenses.case_id = cases.id 
        LEFT JOIN users ON expenses.user_id = users.id";
$result = mysqli_query($conn, $sql);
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
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['case_title']; ?></td>
                        <td><?php echo $row['user_name']; ?></td>
                        <td>$<?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo $row['description']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td>
                            <a href="add_expenses.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info">View</a>
                            <a href="add_expenses.php?e_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="expenses.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No expenses found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
