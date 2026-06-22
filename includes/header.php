<!DOCTYPE html>
<html>
<head>
    <title>Baweed Groceries</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top glass-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-basket2-fill"></i> Baweed Groceries
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#products">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Basket</a></li>
            </ul>

            <div class="nav-actions">
                <a href="login.php" class="nav-login">Login</a>
                <a href="register.php" class="nav-register">Register</a>
            </div>
        </div>
    </div>
</nav>