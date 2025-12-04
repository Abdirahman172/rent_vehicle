<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

if (isset($_GET['id'])) {
    $vehicle_id = mysqli_real_escape_string($connection, $_GET['id']);

    // Fetch vehicle details to populate the form
    $query = "SELECT * FROM vehicles WHERE id='$vehicle_id'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {
        $vehicle = mysqli_fetch_array($result);
    } else {
        $_SESSION['message'] = "Vehicle not found";
        header("Location: vehicle_mang.php");
        exit(0);
    }
}

if (isset($_POST['update_vehicle'])) {
    $vehicle_id = mysqli_real_escape_string($connection, $_POST['vehicle_id']);
    $type = mysqli_real_escape_string($connection, $_POST['type']);
    $model = mysqli_real_escape_string($connection, $_POST['model']);
    $rental_rate = mysqli_real_escape_string($connection, $_POST['rental_rate']);

    // Update query
    $query = "UPDATE vehicles SET type='$type', model='$model', rental_rate='$rental_rate' WHERE id='$vehicle_id'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        $_SESSION['message'] = "Vehicle updated successfully!";
        header("Location: vehicle_mang.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Failed to update vehicle";
        header("Location: UpdateVehicle.php?id=$vehicle_id");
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

    <title>Update Vehicle</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Update Vehicle
                            <a href="vehicle_mang.php" class="btn btn-danger float-end">Back</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="UpdateVehicle.php?id=<?= $vehicle['id']; ?>" method="POST">
                            <input type="hidden" name="vehicle_id" value="<?= $vehicle['id']; ?>">
                            <div class="mb-3">
                                <label for="type">Vehicle Type</label>
                                <input type="text" name="type" value="<?= $vehicle['type']; ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="model">Vehicle Model</label>
                                <input type="text" name="model" value="<?= $vehicle['model']; ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="rental_rate">Rental Rate</label>
                                <input type="number" step="0.01" name="rental_rate" value="<?= $vehicle['rental_rate']; ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="update_vehicle" class="btn btn-primary">Update Vehicle</button>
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
