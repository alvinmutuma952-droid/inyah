<?php

session_start();

require_once "includes/db.php";

// If already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {

        $error = "Please enter your username and password.";

    } else {

        $stmt = $conn->prepare("
            SELECT *
            FROM admins
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $admin = $result->fetch_assoc();
if (password_verify($password, $admin['password'])) {

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['username'];
    $_SESSION['admin_fullname'] = $admin['fullname'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['admin_image'] = $admin['profile_image'];

    // Update last login
    $update = $conn->prepare("
        UPDATE admins
        SET last_login = NOW()
        WHERE id = ?
    ");
    $update->bind_param("i", $admin['id']);
    $update->execute();

    header("Location: dashboard.php");
    exit();

}
            else {

                $error = "Invalid username or password.";

            }

        } else {

            $error = "Invalid username or password.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Login | INYAH SOLUTIONS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f5f7fb;
    height:100vh;
}

.login-card{
    border:none;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.logo{
    width:90px;
    height:90px;
    object-fit:contain;
}

.btn-primary{
    background:#0d6efd;
}

</style>

</head>

<body>

<div class="container h-100">

<div class="row h-100 justify-content-center align-items-center">

<div class="col-lg-4 col-md-6">

<div class="card login-card">

<div class="card-body p-5">

<div class="text-center mb-4">

<?php
$result = $conn->query("SELECT logo FROM settings LIMIT 1");
$loginLogo = $result->fetch_assoc();
?>

<img 
src="<?= !empty($loginLogo['logo']) ? '../uploads/settings/'.$loginLogo['logo'] : '../images/logo.png'; ?>"
class="logo"
alt="INYAH">

<h3 class="mt-3 fw-bold">

INYAH SOLUTIONS

</h3>

<p class="text-muted">

Administrator Login

</p>

</div>

<?php if($error!=""): ?>

<div class="alert alert-danger">

<?= htmlspecialchars($error); ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Username

</label>

<div class="input-group">

<span class="input-group-text">

<i class="fas fa-user"></i>

</span>

<input
type="text"
name="username"
class="form-control"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Password

</label>

<div class="input-group">

<span class="input-group-text">

<i class="fas fa-lock"></i>

</span>

<input
type="password"
name="password"
class="form-control"
required>

</div>

</div>

<button
class="btn btn-primary w-100">

<i class="fas fa-sign-in-alt"></i>

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>