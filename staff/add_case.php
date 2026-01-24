<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$title = $case_number = $client_name = $client_phone = $client_email = $court = $description = $status = "";
$case_id = 0;
$view_only = false;
$is_edit = false;
$current_user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $case_id = $_GET['id'];
    $view_only = true;
} elseif (isset($_GET['e_id'])) {
    $case_id = $_GET['e_id'];
    $is_edit = true;
}

if ($case_id > 0) {
    // Ensure staff can only access their own cases
    $result = mysqli_query($conn, "SELECT * FROM cases WHERE id = $case_id AND assigned_staff_id = $current_user_id");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $title = $row['title'];
        $case_number = $row['case_number'];
        $client_name = $row['client_name'];
        $client_phone = $row['client_phone'];
        $client_email = $row['client_email'];
        $court = $row['court'];
        $description = $row['description'];
        $status = $row['status'];
    } else {
         echo "<div class='alert alert-danger'>Access Denied or Case Not Found.</div>";
         exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $case_number = mysqli_real_escape_string($conn, $_POST['case_number']);
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $client_phone = mysqli_real_escape_string($conn, $_POST['client_phone']);
    $client_email = mysqli_real_escape_string($conn, $_POST['client_email']);
    $court = mysqli_real_escape_string($conn, $_POST['court']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    // Staff assigns case to themselves automatically if new
    $assigned_staff_id = $current_user_id;

    if ($is_edit) {
        $sql = "UPDATE cases SET title='$title', case_number='$case_number', client_name='$client_name', client_phone='$client_phone', client_email='$client_email', court='$court', description='$description', status='$status' WHERE id=$case_id AND assigned_staff_id=$current_user_id";
    } else {
        $sql = "INSERT INTO cases (title, case_number, client_name, client_phone, client_email, court, description, status, assigned_staff_id) VALUES ('$title', '$case_number', '$client_name', '$client_phone', '$client_email', '$court', '$description', '$status', $assigned_staff_id)";
    }

    if (mysqli_query($conn, $sql) === TRUE) {
        echo "<script>window.location.href='case.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $view_only ? 'View Case' : ($is_edit ? 'Edit Case' : 'Add Case'); ?></h1>
</div>

<div class="row">
    <div class="col-md-9">
        <form method="POST" action="">
            <fieldset <?php echo $view_only ? 'disabled' : ''; ?>>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Case Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo $title; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="case_number" class="form-label">Case Number</label>
                        <input type="text" class="form-control" id="case_number" name="case_number" value="<?php echo $case_number; ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="client_name" class="form-label">Client Name</label>
                        <input type="text" class="form-control" id="client_name" name="client_name" value="<?php echo $client_name; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="client_phone" class="form-label">Client Phone</label>
                        <input type="text" class="form-control" id="client_phone" name="client_phone" value="<?php echo $client_phone; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="client_email" class="form-label">Client Email</label>
                        <input type="email" class="form-control" id="client_email" name="client_email" value="<?php echo $client_email; ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="court" class="form-label">Court</label>
                        <input type="text" class="form-control" id="court" name="court" value="<?php echo $court; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Open" <?php if($status == 'Open') echo 'selected'; ?>>Open</option>
                            <option value="In Progress" <?php if($status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                            <option value="Closed" <?php if($status == 'Closed') echo 'selected'; ?>>Closed</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo $description; ?></textarea>
                </div>
                
                <?php if (!$view_only): ?>
                    <button type="submit" class="btn btn-dark">Save Case</button>
                <?php endif; ?>
                <a href="case.php" class="btn btn-secondary">Back</a>
            </fieldset>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
