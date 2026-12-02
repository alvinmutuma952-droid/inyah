<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: users.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT fullname
    FROM admins
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: users.php");
    exit;
}

$user = $result->fetch_assoc();

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password != $confirm) {

        $error = "Passwords do not match.";

    } elseif (strlen($password) < 6) {

        $error = "Password must be at least 6 characters.";

    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $update = $conn->prepare("
            UPDATE admins
            SET password = ?
            WHERE id = ?
        ");

        $update->bind_param("si", $hash, $id);

        if ($update->execute()) {

            $success = "Password changed successfully.";

        } else {

            $error = "Failed to update password.";

        }

    }

}

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">Change Password</h2>

<p class="text-muted">

<?= htmlspecialchars($user['fullname']); ?>

</p>

</div>

<a href="users.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<?php if($success): ?>

<div class="alert alert-success">

<?= $success ?>

</div>

<?php endif; ?>

<?php if($error): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>New Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button
type="submit"
class="btn btn-primary">

<i class="fas fa-key"></i>

Update Password

</button>

</form>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>