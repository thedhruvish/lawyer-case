<?php

require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$name = $email = $role = $phone = "";
$user_id = 0;

if (isset($_GET['e_id'])) {
    $user_id = $_GET['e_id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['name'];
        $email = $row['email'];
        $role = $row['role'];
        $phone = $row['phone'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if ($user_id > 0) {
        // Update
        if (!empty($password)) {
            // Updated to use plain text password
            $sql = "UPDATE users SET name='$name', email='$email', role='$role', phone='$phone', password='$password' WHERE id=$user_id";
        } else {
            $sql = "UPDATE users SET name='$name', email='$email', role='$role', phone='$phone' WHERE id=$user_id";
        }
    } else {
        // Insert
        if (empty($password)) {
            $error = "Password is required for new users.";
        } else {
            // Updated to use plain text password
            $sql = "INSERT INTO users (name, email, password, role, phone) VALUES ('$name', '$email', '$password', '$role', '$phone')";
        }
    }

    if (isset($sql)) {
        if (mysqli_query($conn, $sql) === TRUE) {
            echo "<script>window.location.href='users.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo ($user_id > 0) ? ($user_id == $_SESSION['user_id'] ? 'My Profile' : 'Edit Staff') : 'Add Staff'; ?></h1>
</div>

<div class="row">
    <div class="col-md-6">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo $phone; ?>">
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="staff" <?php if($role == 'staff') echo 'selected'; ?>>Staff</option>
                    <option value="admin" <?php if($role == 'admin') echo 'selected'; ?>>Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password <?php echo ($user_id > 0) ? '(Leave blank to keep current)' : ''; ?></label>
                <input type="password" class="form-control" id="password" name="password" <?php echo ($user_id == 0) ? 'required' : ''; ?>>
            </div>
            <button type="submit" class="btn btn-dark">Save</button>
            <a href="users.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
