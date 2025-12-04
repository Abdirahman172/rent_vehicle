<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

// Check if rental ID is set in the URL
if (isset($_GET['id'])) {
    $rental_id = mysqli_real_escape_string($connection, $_GET['id']);

    // Fetch rental details to populate the form
    $query = "SELECT * FROM rentals WHERE id='$rental_id'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {
        $rental = mysqli_fetch_array($result);
    } else {
        $_SESSION['message'] = "Rental not found";
        $_SESSION['message_type'] = 'danger';
        header("Location: rental_mang.php");
        exit(0);
    }
}

// Handle form submission to update rental details
if (isset($_POST['update_rental'])) {
    $rental_id = mysqli_real_escape_string($connection, $_POST['rental_id']);
    $customer_id = mysqli_real_escape_string($connection, $_POST['customer_id']);
    $vehicle_id = mysqli_real_escape_string($connection, $_POST['vehicle_id']);
    $rental_date = mysqli_real_escape_string($connection, $_POST['rental_date']);
    $return_date = mysqli_real_escape_string($connection, $_POST['return_date']);

    // Update query
    $query = "UPDATE rentals SET customer_id='$customer_id', vehicle_id='$vehicle_id', rental_date='$rental_date', return_date='$return_date' WHERE id='$rental_id'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        $_SESSION['message'] = "Rental updated successfully";
        $_SESSION['message_type'] = 'success';
        header("Location: rental_mang.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Failed to update rental";
        $_SESSION['message_type'] = 'danger';
        header("Location: UpdateRental.php?id=$rental_id");
        exit(0);
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Update Rental</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Update Rental
                            <a href="rental_mang.php" class="btn btn-danger float-end">Back</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($_SESSION['message'])) {
                            $message_type = $_SESSION['message_type'] ?? 'info';
                            echo "<div class='alert alert-$message_type'>" . $_SESSION['message'] . "</div>";
                            unset($_SESSION['message']);
                            unset($_SESSION['message_type']);
                        }
                        ?>
                        <form action="UpdateRental.php?id=<?= $rental['id']; ?>" method="POST">
                            <input type="hidden" name="rental_id" value="<?= $rental['id']; ?>">
                            <div class="mb-3">
                                <label for="customer_id">Customer ID</label>
                                <input type="text" name="customer_id" value="<?= $rental['customer_id']; ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="vehicle_id">Vehicle ID</label>
                                <input type="text" name="vehicle_id" value="<?= $rental['vehicle_id']; ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="rental_date">Rental Date</label>
                                <input type="date" name="rental_date" value="<?= $rental['rental_date']; ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="return_date">Return Date</label>
                                <input type="date" name="return_date" value="<?= $rental['return_date']; ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="update_rental" class="btn btn-primary">Update Rental</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
