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

    <title>Customer Management</title>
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

    <!-- <div class="bck">
        <a href="index.html" class="btn btn-primary">Back</a>
    </div>
    -->
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h4>Customer Data
                    <a href="add_customer.php" class="btn btn-primary float-end">Add Customer</a>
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
                            <th>Name</th>
                            <th>Contact Number</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $customerQuery = "SELECT * FROM customers";
                    $customerResult = mysqli_query($connection, $customerQuery);

                    if (mysqli_num_rows($customerResult) > 0) {
                        foreach ($customerResult as $customer) {
                            ?>
                            <tr>
                                <td><?= $customer['id']; ?></td>
                                <td><?= $customer['name']; ?></td>
                                <td><?= $customer['contact_number']; ?></td>
                                <td>
                                    <a href="UpdateCustomer.php?id=<?= $customer['id']; ?>" class="btn btn-primary btn-sm">Update</a>
                                    <a href="DeleteCustomer.php?id=<?= $customer['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='4'>No customer data available</td></tr>";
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
