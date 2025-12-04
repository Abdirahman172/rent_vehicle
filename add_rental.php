<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

// Handle form submission
if (isset($_POST['add_rental'])) {
    // Sanitize inputs
    $id = mysqli_real_escape_string($connection, $_POST['id']);
    $customer_id = mysqli_real_escape_string($connection, $_POST['customer_id']);
    $vehicle_id = mysqli_real_escape_string($connection, $_POST['vehicle_id']);
    $rental_date = mysqli_real_escape_string($connection, $_POST['rental_date']);
    $return_date = mysqli_real_escape_string($connection, $_POST['return_date']);

    // Insert query
    $query = "INSERT INTO rentals (id, customer_id, vehicle_id, rental_date, return_date) 
              VALUES ('$id', '$customer_id', '$vehicle_id', '$rental_date', '$return_date')";
    $result = mysqli_query($connection, $query);

    if ($result) {
        $_SESSION['message'] = "Rental added successfully";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Failed to add rental";
        $_SESSION['message_type'] = 'danger';
    }

    // Redirect to rental management page
    header("Location: rental_mang.php");
    exit(0);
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

    <title>Add Rental</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Add Rental
                            <a href="rental_mang.php" class="btn btn-danger float-end">Back</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="add_rental.php" method="POST">
                            <div class="mb-3">
                                <label for="id">Rental ID</label>
                                <input type="text" name="id" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="customer_id">Customer ID</label>
                                <input type="text" name="customer_id" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="vehicle_id">Vehicle ID</label>
                                <input type="text" name="vehicle_id" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="rental_date">Rental Date</label>
                                <input type="date" name="rental_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="return_date">Return Date</label>
                                <input type="date" name="return_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="add_rental" class="btn btn-primary">Add Rental</button>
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
