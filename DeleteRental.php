<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

if (isset($_GET['id'])) {
    $rental_id = mysqli_real_escape_string($connection, $_GET['id']);

    // Delete query
    $query = "DELETE FROM rentals WHERE id='$rental_id'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        $_SESSION['message'] = "Rental deleted successfully";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Failed to delete rental";
        $_SESSION['message_type'] = 'danger';
    }
} else {
    $_SESSION['message'] = "No rental ID provided";
    $_SESSION['message_type'] = 'warning';
}

// Redirect to rental management page
header("Location: rental_mang.php");
exit(0);
?>
