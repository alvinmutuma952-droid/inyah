<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];

    // Check passwords
    if ($password != $confirm) {

        $error = "Passwords do not match.";

    } else {

        // Check duplicate username/email
        $check = $conn->prepare("
            SELECT id
            FROM admins
            WHERE username = ? OR email = ?
        ");

        $check->bind_param("ss", $username, $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $error = "Username or Email already exists.";

        } else {

            $image = "default.png";

            if (!empty($_FILES['profile_image']['name'])) {

                $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));

                $allowed = ['jpg','jpeg','png','webp'];

                if (in_array($ext, $allowed)) {

                    $image = uniqid("admin_") . "." . $ext;

                    move_uploaded_file(
                        $_FILES['profile_image']['tmp_name'],
                        "../uploads/admins/" . $image
                    );
                }

            }

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO admins
                (
                    fullname,
                    username,
                    email,
                    password,
                    profile_image,
                    role
                )
                VALUES
                (?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "ssssss",
                $fullname,
                $username,
                $email,
                $hash,
                $image,
                $role
            );

            if ($stmt->execute()) {

                $success = "Admin added successfully.";

            } else {

                $error = "Failed to add admin.";

            }

        }

    }

}

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">Add New Admin</h2>

<p class="text-muted">Create a new administrator account.</p>

</div>

<a href="users.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i> Back

</a>

</div>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label>Full Name</label>
<input type="text" name="fullname" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Role</label>
<select name="role" class="form-select">
<option value="Admin">Admin</option>
<option value="Super Admin">Super Admin</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Confirm Password</label>
<input type="password" name="confirm_password" class="form-control" required>
</div>

<div class="col-md-12 mb-3">
<label>Profile Image</label>
<input type="file" name="profile_image" class="form-control" accept="image/*">
</div>

</div>

<button type="submit" class="btn btn-primary">

<i class="fas fa-save"></i>

Save Admin

</button>

</form>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>