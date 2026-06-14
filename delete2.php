<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "harsh_mordiya");
if (!$con) {
    echo 'not connected';
    exit;
}

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the delete query
    $query = "DELETE FROM servicemanagement WHERE id = '$id'";

    // Execute the query
    if (mysqli_query($con, $query)) {
        // Redirect back to servicemanagement.php after successful deletion
        header('Location: servicemanagement.php');
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
} else {
    header('Location: servicemanagement.php');
    exit;
}
?>