<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Add Product */
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }

    header("Location: cart.php");
    exit;
}

/* Increase Quantity */
if (isset($_GET['increase'])) {
    $id = (int)$_GET['increase'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    }

    header("Location: cart.php");
    exit;
}

/* Decrease Quantity */
if (isset($_GET['decrease'])) {
    $id = (int)$_GET['decrease'];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]--;

        if ($_SESSION['cart'][$id] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }

    header("Location: cart.php");
    exit;
}

/* Remove Product */
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];

    unset($_SESSION['cart'][$id]);

    header("Location: cart.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Basket</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f3faf5;
}

.navbar{
    background:#14532d;
}

.navbar-brand,
.nav-link{
    color:white !important;
    font-weight:600;
}

.page-title{
    color:#14532d;
    font-weight:700;
}

.qty-box{
    display:flex;
    align-items:center;
    gap:10px;
}

.qty-btn{
    width:38px;
    height:38px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:bold;
}

.summary-box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 10px rgba(0,0,0,.08);
}

footer{
    background:#14532d;
    color:white;
    padding:20px;
    text-align:center;
    margin-top:50px;
}

</style>

</head>
<body>

<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="index.php">
🥦 Baweed Groceries
</a>

<div class="navbar-nav ms-auto">
<a class="nav-link" href="index.php">Home</a>
<a class="nav-link" href="index.php#products">Products</a>
<a class="nav-link" href="checkout.php">Checkout</a>
</div>

</div>
</nav>

<div class="container py-5">

<h1 class="page-title mb-4">
Your Basket
</h1>

<?php if(empty($_SESSION['cart'])): ?>

<div class="alert alert-warning">
Your basket is empty.
</div>

<a href="index.php#products" class="btn btn-success">
Continue Shopping
</a>

<?php else: ?>

<div class="table-responsive">

<table class="table table-bordered bg-white">

<thead>
<tr>
<th>Product</th>
<th>Price / KG</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
foreach($_SESSION['cart'] as $id => $qty):

$id = (int)$id;

$query = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE id=$id"
);

if(mysqli_num_rows($query) > 0):

$product = mysqli_fetch_assoc($query);

$subtotal = $product['price'] * $qty;

$total += $subtotal;
?>

<tr>

<td>
<?php echo htmlspecialchars($product['name']); ?>
</td>

<td>
£<?php echo number_format($product['price'],2); ?>
</td>

<td>

<div class="qty-box">

<a href="cart.php?decrease=<?php echo $id; ?>"
class="btn btn-danger qty-btn">
-
</a>

<strong>
<?php echo $qty; ?> KG
</strong>

<a href="cart.php?increase=<?php echo $id; ?>"
class="btn btn-success qty-btn">
+
</a>

</div>

</td>

<td>
£<?php echo number_format($subtotal,2); ?>
</td>

<td>

<a href="cart.php?remove=<?php echo $id; ?>"
class="btn btn-danger">
Remove
</a>

</td>

</tr>

<?php
endif;
endforeach;
?>

</tbody>

</table>

</div>

<div class="summary-box mt-4">

<h3>Order Summary</h3>

<hr>

<h4>
Total: £<?php echo number_format($total,2); ?>
</h4>

<a href="checkout.php" class="btn btn-success mt-3">
Proceed to Checkout
</a>

</div>

<?php endif; ?>

</div>

<footer>
© 2026 Baweed Groceries Ltd. All Rights Reserved.
</footer>

</body>
</html>