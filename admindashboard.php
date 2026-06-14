<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: Admin.php');
    exit;
}

// Set session timeout (30 minutes)
$timeout_duration = 1800;

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    // If last activity is older than timeout, destroy session and redirect to login
    session_unset();
    session_destroy();
    header('Location: Admin.php');
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time(); // Update last activity time

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/car_wash/dashboard.css?v=<?php echo time(); ?>"> <!-- Cache busting CSS -->
</head>
<body>
    <div class="container">
        <h1>Welcome, Admin</h1>
        <nav>
            <ul>
                <li><a href="usermanagement.php">Manage Users</a></li>
                <li><a href="servicemanagement.php">Manage Services</a></li>
                <li><a href="booking.php">View Bookings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>
