<?php
// Start session
session_start();

// Connect to the database
$connection = mysqli_connect("localhost", "root", "", "vehicle_rental_system");

// Check if a customer ID is provided in the URL
if (isset($_GET['id'])) {
    $customer_id = mysqli_real_escape_string($connection, $_GET['id']);

    // Fetch customer details to populate the form
    $query = "SELECT * FROM customers WHERE id='$customer_id'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {
        $customer = mysqli_fetch_array($result);
    } else {
        $_SESSION['message'] = "Customer not found";
        $_SESSION['message_type'] = 'danger';
        header("Location: customer_mang.php");
        exit(0);
    }
}

// Handle form submission to update customer details
if (isset($_POST['update_customer'])) {
    $customer_id = mysqli_real_escape_string($connection, $_POST['customer_id']);
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $contact_number = mysqli_real_escape_string($connection, $_POST['contact_number']);

    // Update query
    $query = "UPDATE customers SET name='$name', contact_number='$contact_number' WHERE id='$customer_id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['message'] = "Customer updated successfully";
        $_SESSION['message_type'] = 'success';
        header("Location: customer_mang.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Failed to update customer";
        $_SESSION['message_type'] = 'danger';
        header("Location: UpdateCustomer.php?id=$customer_id");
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

    <title>Update Customer</title>
</head>
<body>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Update Customer
                            <a href="customer_mang.php" class="btn btn-danger float-end">Back</a>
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
                        <form action="UpdateCustomer.php?id=<?= $customer['id']; ?>" method="POST">
                            <input type="hidden" name="customer_id" value="<?= $customer['id']; ?>">
                            <div class="mb-3">
                                <label for="name">Customer Name</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($customer['name']); ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="contact_number">Contact Number</label>
                                <input type="text" name="contact_number" value="<?= htmlspecialchars($customer['contact_number']); ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="update_customer" class="btn btn-primary">Update Customer</button>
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
