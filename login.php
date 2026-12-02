<?php
session_start();

require_once "includes/db.php";

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Use prepared statement
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['customer_id'] = $user['id'];
            $_SESSION['customer_name'] = $user['fullname'];
            $_SESSION['customer_email'] = $user['email'];

            header("Location: index.php");
            exit();

        }else{

            $message = "Incorrect password.";

        }

    }else{

        $message = "Account not found.";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | INYAH Solutions</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <!-- Left Side -->
        <div class="auth-image">

            <img src="images/login-bg.jpg" alt="Login Image">

            <div class="overlay">

                <h1>INYAH SOLUTIONS</h1>

                <p>Financial • Energy • Mobility Solutions</p>

            </div>

        </div>

        <!-- Right Side -->
        <div class="auth-form">

            <h2>Welcome Back</h2>

            <p class="text-muted">
                Login to your INYAH account
            </p>

            <?php if($message): ?>

                <div class="alert alert-danger">

                    <?= htmlspecialchars($message); ?>

                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        required>

                </div>

                <div class="mb-4">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required>

                </div>

                <button
                    type="submit"
                    name="login"
                    class="btn btn-primary w-100">

                    Login

                </button>

                <p class="mt-4 text-center">

                    Don't have an account?

                    <a href="register.php">Register</a>

                </p>

            </form>

        </div>

    </div>

</div>

</body>

</html>