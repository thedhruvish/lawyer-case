<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$title = $case_number = $client_name = $client_phone = $client_email = $court = $description = $status = $assigned_staff_id = "";
$case_id = 0;
$view_only = false;
$is_edit = false;

$staff_query = mysqli_query($conn, "SELECT id, name FROM users WHERE role='staff'");
$staff_data = [];
while($r = mysqli_fetch_assoc($staff_query)){
    $staff_data[] = $r;
}

if (isset($_GET['id'])) {
    $case_id = intval($_GET['id']);
    $view_only = true;
    $res = mysqli_query($conn, "SELECT * FROM cases WHERE id = $case_id");
    if($row = mysqli_fetch_assoc($res)){
        $title = $row['title'];
        $case_number = $row['case_number'];
        $client_name = $row['client_name'];
        $client_phone = $row['client_phone'];
        $client_email = $row['client_email'];
        $court = $row['court'];
        $description = $row['description'];
        $status = $row['status'];
        $assigned_staff_id = $row['assigned_staff_id'];
    }
} elseif (isset($_GET['e_id'])) {
    $case_id = intval($_GET['e_id']);
    $is_edit = true;
    $res = mysqli_query($conn, "SELECT * FROM cases WHERE id = $case_id");
    if($row = mysqli_fetch_assoc($res)){
        $title = $row['title'];
        $case_number = $row['case_number'];
        $client_name = $row['client_name'];
        $client_phone = $row['client_phone'];
        $client_email = $row['client_email'];
        $court = $row['court'];
        $description = $row['description'];
        $status = $row['status'];
        $assigned_staff_id = $row['assigned_staff_id'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$view_only) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $case_number = mysqli_real_escape_string($conn, $_POST['case_number']);
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $client_phone = mysqli_real_escape_string($conn, $_POST['client_phone']);
    $client_email = mysqli_real_escape_string($conn, $_POST['client_email']);
    $court = mysqli_real_escape_string($conn, $_POST['court']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $assigned_staff_id = !empty($_POST['assigned_staff_id']) ? intval($_POST['assigned_staff_id']) : 'NULL';
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if($is_edit){
        mysqli_query($conn, "UPDATE cases SET title='$title', case_number='$case_number', client_name='$client_name', client_phone='$client_phone', client_email='$client_email', court='$court', status='$status', assigned_staff_id=$assigned_staff_id, description='$description' WHERE id=$case_id");
    } else {
        mysqli_query($conn, "INSERT INTO cases (title, case_number, client_name, client_phone, client_email, court, status, assigned_staff_id, description) VALUES ('$title', '$case_number', '$client_name', '$client_phone', '$client_email', '$court', '$status', $assigned_staff_id, '$description')");
    }
    echo "<script>window.location.href='case.php';</script>";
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
                    <div class="col-md-3 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Open" <?php if($status == 'Open') echo 'selected'; ?>>Open</option>
                            <option value="In Progress" <?php if($status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                            <option value="Closed" <?php if($status == 'Closed') echo 'selected'; ?>>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="assigned_staff_id" class="form-label">Assign Staff</label>
                        <select class="form-select" id="assigned_staff_id" name="assigned_staff_id">
                            <option value="">-- Select Staff --</option>
                            <?php foreach($staff_data as $staff): ?>
                                <option value="<?php echo $staff['id']; ?>" <?php if($assigned_staff_id == $staff['id']) echo 'selected'; ?>><?php echo $staff['name']; ?></option>
                            <?php endforeach; ?>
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

<?php require_once '../includes/footer.php'; ?>
