<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$title = $case_number = $client_name = $client_phone = $client_email = $court = $description = $status = $assigned_staff_id = "";
$case_id = 0;
$view_only = false;
$is_edit = false;

// Dummy Staff Data for Dropdown
$dummy_staff = [
    ['id'=>1, 'name'=>'Alice Lawyer'],
    ['id'=>2, 'name'=>'Bob Consultant'],
    ['id'=>3, 'name'=>'Charlie Associate']
];

if (isset($_GET['id'])) {
    $case_id = $_GET['id'];
    $view_only = true;
    // Dummy Data for View
    $title = "Smith v. Jones Property Dispute";
    $case_number = "C-2023-001";
    $client_name = "John Smith";
    $status = "Open";
    $assigned_staff_id = 1;
} elseif (isset($_GET['e_id'])) {
    $case_id = $_GET['e_id'];
    $is_edit = true;
    // Dummy Data for Edit
    $title = "Smith v. Jones Property Dispute";
    $case_number = "C-2023-001";
    $client_name = "John Smith";
    $status = "Open";
    $assigned_staff_id = 1;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Simulate Save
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
                            <?php foreach($dummy_staff as $staff): ?>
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
