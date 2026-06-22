<?php include "../includes/db.php"; ?>

<?php
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Admin Dashboard</h2>

    <a href="products.php" class="btn btn-success">Manage Products</a>
    <a href="suppliers.php" class="btn btn-primary">Manage Suppliers</a>
    <a href="../logout.php" class="btn btn-danger">Logout</a>
</div>

</body>
</html>