<?php
$role = $_SESSION['role'] ?? '';
?>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    Dashboard
                </a>
            </li>
            <?php if ($role == 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link" href="users.php">
                    Staff
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="case.php">
                    Cases
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="task.php">
                    Tasks
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="billing.php">
                    Billing
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="expenses.php">
                    Expenses
                </a>
            </li>
            <?php elseif ($role == 'staff'): ?>
            <li class="nav-item">
                <a class="nav-link" href="case.php">
                    Cases
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="task.php">
                    Tasks
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="expenses.php">
                    Expenses
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    Profile
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
