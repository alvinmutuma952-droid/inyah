<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: users.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM admins WHERE id=?");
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

    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    $image = $user['profile_image'];

    if (!empty($_FILES['profile_image']['name'])) {

        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext,$allowed)) {

            $newImage = uniqid("admin_").".".$ext;

            if(move_uploaded_file(
                $_FILES['profile_image']['tmp_name'],
                "../uploads/admins/".$newImage
            )){

                if(
                    $image != "default.png" &&
                    file_exists("../uploads/admins/".$image)
                ){
                    unlink("../uploads/admins/".$image);
                }

                $image = $newImage;
            }

        }

    }

    $update = $conn->prepare("
        UPDATE admins
        SET
        fullname=?,
        username=?,
        email=?,
        role=?,
        profile_image=?
        WHERE id=?
    ");

    $update->bind_param(
        "sssssi",
        $fullname,
        $username,
        $email,
        $role,
        $image,
        $id
    );

    if($update->execute()){

        $success = "Admin updated successfully.";

        $stmt = $conn->prepare("SELECT * FROM admins WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

    }else{

        $error = "Update failed.";

    }

}

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">Edit Admin</h2>

<p class="text-muted">Update administrator details.</p>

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

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>Full Name</label>

<input
type="text"
name="fullname"
class="form-control"
value="<?= htmlspecialchars($user['fullname']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
value="<?= htmlspecialchars($user['username']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($user['email']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Role</label>

<select name="role" class="form-select">

<option value="Admin" <?= $user['role']=="Admin" ? "selected":""; ?>>Admin</option>

<option value="Super Admin" <?= $user['role']=="Super Admin" ? "selected":""; ?>>Super Admin</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Profile Image</label>

<input
type="file"
name="profile_image"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<?php if(!empty($user['profile_image'])): ?>

<img
src="../uploads/admins/<?= $user['profile_image']; ?>"
style="width:90px;height:90px;border-radius:50%;object-fit:cover;">

<?php endif; ?>

</div>

</div>

<button
class="btn btn-primary"
type="submit">

<i class="fas fa-save"></i>

Update Admin

</button>

</form>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>