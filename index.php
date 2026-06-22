<?php
include "includes/db.php";

if (isset($_GET['add'])) {
    $id = intval($_GET['add']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }

    header("Location: index.php");
    exit;
}

$cart_count = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baweed Groceries</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6fff8;
        }

        .navbar {
            background: linear-gradient(90deg, #052e16, #15803d);
            padding: 15px 0;
        }

        .navbar-brand {
            color: white !important;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-link {
            color: white !important;
            font-weight: 600;
            margin-left: 15px;
        }

        .nav-link:hover {
            color: #facc15 !important;
        }

        .register-btn {
            background: #facc15;
            color: #14532d !important;
            padding: 9px 18px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            margin-left: 15px;
        }

        .cart-badge {
            background: #facc15;
            color: #14532d;
            padding: 2px 8px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: bold;
            margin-left: 5px;
        }

        .hero {
            min-height: 90vh;
            background:
                linear-gradient(rgba(5, 46, 22, 0.78), rgba(5, 46, 22, 0.78)),
                url("https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            text-align: center;
        }

        .hero h1 {
            font-size: 58px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 20px;
            max-width: 720px;
            margin: 0 auto 30px;
        }

        .btn-shop {
            background: #facc15;
            color: #14532d;
            padding: 14px 35px;
            border-radius: 35px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .btn-shop:hover {
            background: white;
            color: #14532d;
        }

        .features {
            padding: 70px 0;
        }

        .feature-card {
            background: white;
            padding: 35px 25px;
            border-radius: 22px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            height: 100%;
        }

        .feature-card i {
            font-size: 45px;
            color: #16a34a;
            margin-bottom: 15px;
        }

        .feature-card h4 {
            font-weight: bold;
            color: #14532d;
        }

        .products {
            padding: 70px 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: 40px;
            font-weight: 800;
            color: #14532d;
        }

        .search-box {
            max-width: 600px;
            margin: 0 auto 40px;
        }

        .search-box input {
            border-radius: 30px;
            padding: 13px 22px;
            border: 2px solid #16a34a;
        }

        .product-card {
            border-radius: 22px;
            overflow: hidden;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.10);
            transition: 0.3s;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-8px);
        }

        .product-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .product-body {
            padding: 20px;
            text-align: center;
        }

        .product-body h5 {
            font-weight: bold;
            color: #14532d;
        }

        .price {
            color: #dc2626;
            font-size: 22px;
            font-weight: bold;
        }

        .stock {
            font-size: 14px;
            color: #666;
        }

        .cart-btn {
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 25px;
            font-weight: bold;
            display: inline-block;
        }

        .cart-btn:hover {
            background: #14532d;
            color: white;
        }

        .footer {
            background: #052e16;
            color: white;
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 16px;
            }

            .register-btn {
                margin-left: 0;
                margin-top: 10px;
                display: inline-block;
            }

            .product-card img {
                height: 160px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            🥦 Baweed Groceries
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#products">
                        Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#features">
                        Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        Basket
                        <span class="cart-badge">
                            <?php echo $cart_count; ?>
                        </span>
                    </a>
                </li>

                <?php if (isset($_SESSION['user_id'])) { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>
                        </a>
                    </li>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/dashboard.php">
                                Admin
                            </a>
                        </li>
                    <?php } ?>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            Logout
                        </a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="register-btn" href="register.php">
                            Register
                        </a>
                    </li>

                <?php } ?>

            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Fresh Vegetables Delivered To Your Door</h1>

        <p>
            Shop fresh tomatoes, onions, carrots, peppers, garlic and potatoes online
            with fast delivery and flexible payment options.
        </p>

        <a href="#products" class="btn-shop">
            Shop Now
        </a>
    </div>
</section>

<section id="features" class="features">
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-basket2-fill"></i>
                    <h4>Fresh Products</h4>
                    <p>Daily fresh vegetables from trusted suppliers.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-truck"></i>
                    <h4>Fast Delivery</h4>
                    <p>Quick grocery delivery service across UK cities.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi bi-credit-card"></i>
                    <h4>Flexible Payment</h4>
                    <p>Pay by debit card, credit card or cash on delivery.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="products" class="products">
    <div class="container">

        <div class="section-title">
            <h2>Our Fresh Products</h2>
            <p>Choose from high-quality vegetables at affordable prices.</p>
        </div>

        <form method="GET" class="search-box">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search product..."
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
            >
        </form>

        <div class="row g-4">

            <?php
            $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

            if ($search != "") {
                $query = "SELECT * FROM products WHERE name LIKE '%$search%'";
            } else {
                $query = "SELECT * FROM products";
            }

            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">

                        <?php
                        $imagePath = "assets/images/" . $row['image'];

                        if (!file_exists($imagePath) || empty($row['image'])) {
                            $imagePath = "https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=600&q=80";
                        }
                        ?>

                        <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">

                        <div class="product-body">
                            <h5>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </h5>

                            <p class="price">
                                £<?php echo number_format($row['price'], 2); ?>
                            </p>

                            <p class="stock">
                                Stock: <?php echo $row['stock']; ?>
                            </p>

                            <a href="index.php?add=<?php echo $row['id']; ?>" class="cart-btn">
                                <i class="bi bi-cart-plus"></i>
                                Add to Basket
                            </a>
                        </div>
                    </div>
                </div>

            <?php
                }
            } else {
                echo "<p class='text-center'>No products found.</p>";
            }
            ?>

        </div>
    </div>
</section>

<footer class="footer">
    <p>© 2026 Baweed Groceries Ltd. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>