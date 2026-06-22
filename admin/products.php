<?php include "../includes/db.php"; ?>

<?php
if(isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];

    mysqli_query($conn, "INSERT INTO products (name, price, image, stock)
    VALUES ('$name', '$price', '$image', '$stock')");
}

if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Manage Products</h2>

    <form method="POST" class="mb-4">
        <input name="name" class="form-control mb-2" placeholder="Product Name" required>
        <input name="price" class="form-control mb-2" placeholder="Price" required>
        <input name="stock" class="form-control mb-2" placeholder="Stock" required>
        <input name="image" class="form-control mb-2" placeholder="Image name e.g tomato.jpg" required>

        <button name="add" class="btn btn-success">Add Product</button>
    </form>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");

        while($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td>£<?php echo $row['price']; ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td>
                    <a href="products.php?delete=<?php echo $row['id']; ?>" 
                       class="btn btn-danger btn-sm">
                       Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>