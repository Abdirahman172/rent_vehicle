<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");
?>
<?php include('index.html'); ?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Vehicle Management</title>
    <style>
        body {
            margin: 0px;
            padding: 0;
        }
        .container {
            margin-top: 50px;
            margin-left: -1350px;
            margin-right: -500px;
         
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }
        .bck {
            margin-top: 20px;
            margin-left: 20px;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card{
            align-items: left;
            

        }
    </style>
</head>
<body>

   

    <div class="container">
        <?php
        // Display session message if set
        if (isset($_SESSION['message'])) {
            $message = $_SESSION['message'];
            $message_type = $_SESSION['message_type'] ?? 'success'; // Default to 'success'
            echo '<div class="alert alert-' . htmlspecialchars($message_type) . '">' . htmlspecialchars($message) . '</div>';
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>

        <div class="card">
            <div class="card-header">
                <h4>Vehicle Data</h4>
                <a href="add_vehicle.php" class="btn btn-primary">Add Vehicle</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Model</th>
                            <th>Rental Rate</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Query to fetch all vehicles
                    $vehicleQuery = "SELECT * FROM vehicles";
                    $vehicleResult = mysqli_query($connection, $vehicleQuery);

                    if (mysqli_num_rows($vehicleResult) > 0) {
                        foreach ($vehicleResult as $vehicle) {
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($vehicle['id']); ?></td>
                                <td><?= htmlspecialchars($vehicle['type']); ?></td>
                                <td><?= htmlspecialchars($vehicle['model']); ?></td>
                                <td><?= htmlspecialchars($vehicle['rental_rate']); ?></td>
                                <td>
                                    <a href="UpdateVehicle.php?id=<?= htmlspecialchars($vehicle['id']); ?>" class="btn btn-primary btn-sm">Update</a>
                                    <a href="DeleteVehicle.php?id=<?= htmlspecialchars($vehicle['id']); ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='5'>No vehicle data available</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
