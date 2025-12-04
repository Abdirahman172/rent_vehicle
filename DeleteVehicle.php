<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

if (isset($_GET['id'])) {
    $vehicle_id = mysqli_real_escape_string($connection, $_GET['id']);

    // Check if the vehicle exists in the database
    $check_query = "SELECT * FROM vehicles WHERE id='$vehicle_id'";
    $check_result = mysqli_query($connection, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Check if there are related records in the rentals table
        $related_query = "SELECT * FROM rentals WHERE vehicle_id='$vehicle_id'";
        $related_result = mysqli_query($connection, $related_query);

        if (mysqli_num_rows($related_result) > 0) {
            // There are related records, so display a message
            $_SESSION['message'] = "Cannot delete vehicle as it has active rentals. Please handle related rentals first.";
            header("Location: vehicle_mang.php");
            exit(0);
        } else {
            // No related records, proceed with deletion
            $delete_query = "DELETE FROM vehicles WHERE id='$vehicle_id'";
            $delete_result = mysqli_query($connection, $delete_query);

            if ($delete_result) {
                $_SESSION['message'] = "Vehicle deleted successfully";
                header("Location: vehicle_mang.php");
                exit(0);
            } else {
                $_SESSION['message'] = "Failed to delete vehicle";
                header("Location: vehicle_mang.php");
                exit(0);
            }
        }
    } else {
        $_SESSION['message'] = "Vehicle not found";
        header("Location: vehicle_mang.php");
        exit(0);
    }
} else {
    $_SESSION['message'] = "Invalid request";
    header("Location: vehicle_mang.php");
    exit(0);
}
?>
