<?php
include '../db_connect.php';
include '../includes/header.php';
include '../includes/sidebar.php';

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current details
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!empty($password)) {
        // Updated to use plain text password
        $sql = "UPDATE users SET name='$name', email='$email', phone='$phone', password='$password' WHERE id=$user_id";
    } else {
        $sql = "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$user_id";
    }

    if (mysqli_query($conn, $sql) === TRUE) {
        $message = "Profile updated successfully!";
        // Refresh user data
        $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
        $user = mysqli_fetch_assoc($result);
        $_SESSION['name'] = $user['name']; // Update session name
    } else {
        $message = "Error updating profile: " . mysqli_error($conn);
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Profile</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-info"><?php echo $message; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $user['name']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo $user['phone']; ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>
            <button type="submit" class="btn btn-dark">Update Profile</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
