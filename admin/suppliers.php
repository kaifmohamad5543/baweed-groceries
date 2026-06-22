<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../includes/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['add_supplier'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $product_supplied = mysqli_real_escape_string($conn, $_POST['product_supplied']);
    $date_of_supply = mysqli_real_escape_string($conn, $_POST['date_of_supply']);

    mysqli_query($conn, "INSERT INTO suppliers(full_name,address,email,phone,product_supplied,date_of_supply)
    VALUES('$full_name','$address','$email','$phone','$product_supplied','$date_of_supply')");

    header("Location: suppliers.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM suppliers WHERE id=$id");
    header("Location: suppliers.php");
    exit;
}

$suppliers = mysqli_query($conn, "SELECT * FROM suppliers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Suppliers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f6fff8;">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand fw-bold">Admin Panel</a>
        <div>
            <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-light btn-sm">Products</a>
            <a href="../index.php" class="btn btn-warning btn-sm">Website</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="text-success fw-bold mb-4">Manage Suppliers</h2>

    <div class="card shadow p-4 mb-5">
        <h4>Add New Supplier</h4>

        <form method="POST">
            <input name="full_name" class="form-control mb-3" placeholder="Supplier Name" required>
            <textarea name="address" class="form-control mb-3" placeholder="Address" required></textarea>
            <input name="email" type="email" class="form-control mb-3" placeholder="Email" required>
            <input name="phone" class="form-control mb-3" placeholder="Phone" required>
            <input name="product_supplied" class="form-control mb-3" placeholder="Product Supplied" required>
            <input name="date_of_supply" type="date" class="form-control mb-3" required>

            <button name="add_supplier" class="btn btn-success">Add Supplier</button>
        </form>
    </div>

    <div class="card shadow p-4">
        <h4>Supplier List</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <tr class="table-success">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Product</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($suppliers)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['product_supplied']); ?></td>
                        <td><?php echo htmlspecialchars($row['date_of_supply']); ?></td>
                        <td>
                            <a href="suppliers.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this supplier?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            </table>
        </div>
    </div>
</div>

</body>
</html>
