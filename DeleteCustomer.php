<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

// Check if a customer ID is provided in the URL
if (isset($_GET['id'])) {
    $customer_id = mysqli_real_escape_string($connection, $_GET['id']);

    // Delete query
    $query = "DELETE FROM customers WHERE id='$customer_id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['message'] = "Customer deleted successfully";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Failed to delete customer";
        $_SESSION['message_type'] = 'danger';
    }

    // Redirect back to customer management page
    header("Location: customer_mang.php");
    exit(0);
} else {
    $_SESSION['message'] = "No customer ID provided";
    $_SESSION['message_type'] = 'warning';
    header("Location: customer_mang.php");
    exit(0);
}
