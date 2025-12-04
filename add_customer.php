<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

// Check if form is submitted
if (isset($_POST['add_customer'])) {
    $id = mysqli_real_escape_string($connection, $_POST['id']);
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $contact_number = mysqli_real_escape_string($connection, $_POST['contact_number']);

    // Insert query
    $query = "INSERT INTO customers (id, name, contact_number) VALUES ('$id', '$name', '$contact_number')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['message'] = "Customer added successfully: ID - $id, Name - $name, Contact Number - $contact_number";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Failed to add customer.";
        $_SESSION['message_type'] = 'danger';
    }

    // Redirect to customer_mang.php
    header("Location: customer_mang.php");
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

    <title>Add Customer</title>
</head>
<body>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Add Customer
                            <a href="customer_mang.php" class="btn btn-danger float-end">Back</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Form for adding a customer -->
                        <form action="add_customer.php" method="POST">
                            <div class="mb-3">
                                <label for="id">Customer ID</label>
                                <input type="text" name="id" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="name">Customer Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="contact_number">Contact Number</label>
                                <input type="text" name="contact_number" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="add_customer" class="btn btn-primary">Add Customer</button>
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
