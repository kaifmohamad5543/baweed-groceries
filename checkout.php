<?php include "includes/db.php"; ?>

<?php
if(isset($_POST['place_order'])) {
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];

    $grandTotal = 0;

    foreach($_SESSION['cart'] as $id => $qty) {
        $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
        $product = mysqli_fetch_assoc($result);
        $grandTotal += $product['price'] * $qty;
    }

    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "NULL";

    $orderQuery = "INSERT INTO orders 
    (user_id, customer_name, email, address, payment_method, total)
    VALUES ($user_id, '$customer_name', '$email', '$address', '$payment_method', '$grandTotal')";

    mysqli_query($conn, $orderQuery);

    $order_id = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $id => $qty) {
        $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
        $product = mysqli_fetch_assoc($result);

        mysqli_query($conn, "INSERT INTO order_items 
        (order_id, product_id, quantity, price)
        VALUES ($order_id, $id, $qty, {$product['price']})");

        mysqli_query($conn, "UPDATE products SET stock = stock - $qty WHERE id=$id");
    }

    unset($_SESSION['cart']);

    echo "<script>alert('Order placed successfully. Receipt generated.'); window.location='index.php';</script>";
}
?>

<?php include "includes/header.php"; ?>

<div class="container mt-4">
    <h2>Checkout</h2>

    <form method="POST">
        <input type="text" name="customer_name" class="form-control mb-3" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <textarea name="address" class="form-control mb-3" placeholder="Shipping Address" required></textarea>

        <select name="payment_method" class="form-control mb-3" required>
            <option value="">Select Payment Method</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="Cash on Delivery">Cash on Delivery</option>
        </select>

        <button name="place_order" class="btn btn-success">Place Order</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>