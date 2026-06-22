<?php
include "includes/db.php";

$message = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered.";
    } else {
        $insert = mysqli_query($conn, "
            INSERT INTO users(name, email, password, role)
            VALUES('$name', '$email', '$password', 'customer')
        ");

        if ($insert) {
            header("Location: login.php");
            exit;
        } else {
            $message = "Registration failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Baweed Groceries</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f6fff8;">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow p-4">
                <h3 class="text-center text-success mb-4">Create Account</h3>

                <?php if ($message != "") { ?>
                    <div class="alert alert-danger">
                        <?php echo $message; ?>
                    </div>
                <?php } ?>

                <form method="POST">
                    <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

                    <input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button type="submit" name="register" class="btn btn-success w-100">
                        Register
                    </button>
                </form>

                <p class="text-center mt-3">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

                <p class="text-center">
                    <a href="index.php">Back to Home</a>
                </p>
            </div>

        </div>
    </div>
</div>

</body>
</html>