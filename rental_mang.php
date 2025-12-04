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

    <title>Rental Management</title>
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        .container {
            margin-top: 50px;
            margin-left: -1350px;
            margin-right: -500px;
        }
        .table th, .table td {
            text-align: center;
        }
        .bck {
            margin-top: 20px;
            margin-left: 20px;
        }
    </style>
</head>
<body>

   

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h4>Rental Data
                    <a href="add_rental.php" class="btn btn-primary float-end">Add Rental</a>
                </h4>
            </div>
            <div class="card-body">
                <!-- Displaying session message -->
                <?php
                if (isset($_SESSION['message'])) {
                    $message_type = $_SESSION['message_type'] ?? 'info';
                    echo "<div class='alert alert-$message_type'>" . $_SESSION['message'] . "</div>";
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                }
                ?>
                
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer ID</th>
                            <th>Vehicle ID</th>
                            <th>Rental Date</th>
                            <th>Return Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $rentalQuery = "SELECT * FROM rentals";
                    $rentalResult = mysqli_query($connection, $rentalQuery);

                    if (mysqli_num_rows($rentalResult) > 0) {
                        foreach ($rentalResult as $rental) {
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($rental['id']); ?></td>
                                <td><?= htmlspecialchars($rental['customer_id']); ?></td>
                                <td><?= htmlspecialchars($rental['vehicle_id']); ?></td>
                                <td><?= htmlspecialchars($rental['rental_date']); ?></td>
                                <td><?= htmlspecialchars($rental['return_date']); ?></td>
                                <td>
                                    <a href="UpdateRental.php?id=<?= htmlspecialchars($rental['id']); ?>" class="btn btn-primary btn-sm">Update</a>
                                    <a href="DeleteRental.php?id=<?= htmlspecialchars($rental['id']); ?>" class="btn btn-danger btn-sm">Delete</a>
                                    <a href="print.php?id=<?= htmlspecialchars($rental['id']); ?>" class="btn btn-success btn-sm">Print</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6'>No rental data available</td></tr>";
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
