<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

if (isset($_POST['add_vehicle'])) {
    $type = mysqli_real_escape_string($connection, $_POST['type']);
    $model = mysqli_real_escape_string($connection, $_POST['model']);
    $rental_rate = mysqli_real_escape_string($connection, $_POST['rental_rate']);

    // Insert vehicle into the database
    $query = "INSERT INTO vehicles (type, model, rental_rate) VALUES ('$type', '$model', '$rental_rate')";
    $result = mysqli_query($connection, $query);

    if ($result) {
        // Get the ID of the newly added vehicle
        $vehicle_id = mysqli_insert_id($connection);

        // Store a detailed success message
        $_SESSION['message'] = "Vehicle ID: $vehicle_id with model '$model' and rental rate '$rental_rate' added successfully!";
        header("Location: vehicle_mang.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Failed to add vehicle.";
        header("Location: add_vehicle.php");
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

    <title>Add Vehicle</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Add Vehicle</h4>
                    </div>
                    <div class="card-body">
                        <form action="add_vehicle.php" method="POST">
                            <div class="mb-3">
                                <label for="type">Vehicle Type</label>
                                <input type="text" name="type" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="model">Vehicle Model</label>
                                <input type="text" name="model" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="rental_rate">Rental Rate</label>
                                <input type="number" step="0.01" name="rental_rate" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="add_vehicle" class="btn btn-primary">Add Vehicle</button>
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
