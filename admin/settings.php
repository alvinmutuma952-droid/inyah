<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$success = "";
$error = "";

// Get current settings
$result = $conn->query("SELECT * FROM settings LIMIT 1");
$settings = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $business_name = trim($_POST['business_name']);
    $phone = trim($_POST['phone']);
    $whatsapp = trim($_POST['whatsapp']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $facebook = trim($_POST['facebook']);
    $instagram = trim($_POST['instagram']);
    $linkedin = trim($_POST['linkedin']);

    $logo = $settings['logo'];

    // Upload logo
    if (!empty($_FILES['logo']['name'])) {

        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext,$allowed)) {

            $newName = "logo_".time().".".$ext;

            move_uploaded_file(
                $_FILES['logo']['tmp_name'],
                "../uploads/settings/".$newName
            );

            $logo = $newName;
        }
    }

    $stmt = $conn->prepare("
        UPDATE settings
        SET
        business_name=?,
        phone=?,
        whatsapp=?,
        email=?,
        address=?,
        facebook=?,
        instagram=?,
        linkedin=?,
        logo=?
        WHERE id=1
    ");

    $stmt->bind_param(
        "sssssssss",
        $business_name,
        $phone,
        $whatsapp,
        $email,
        $address,
        $facebook,
        $instagram,
        $linkedin,
        $logo
    );

    if($stmt->execute()){

        $success="Settings updated successfully.";

        $result = $conn->query("SELECT * FROM settings LIMIT 1");
        $settings = $result->fetch_assoc();

    }else{

        $error="Failed to update settings.";

    }

}

require_once "includes/header.php";
require_once "includes/sidebar.php";

?><div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">
Settings
</h2>

<p class="text-muted">
Manage your business information.
</p>

</div>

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

<label class="form-label">Business Name</label>

<input
type="text"
name="business_name"
class="form-control"
value="<?= htmlspecialchars($settings['business_name']); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($settings['phone']); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">WhatsApp</label>

<input
type="text"
name="whatsapp"
class="form-control"
value="<?= htmlspecialchars($settings['whatsapp']); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($settings['email']); ?>">

</div>

<div class="col-md-12 mb-3">

<label class="form-label">Address</label>

<textarea
name="address"
rows="3"
class="form-control"><?= htmlspecialchars($settings['address']); ?></textarea>

</div>

<div class="col-md-4 mb-3">

<label class="form-label">Facebook</label>

<input
type="text"
name="facebook"
class="form-control"
value="<?= htmlspecialchars($settings['facebook']); ?>">

</div>

<div class="col-md-4 mb-3">

<label class="form-label">Instagram</label>

<input
type="text"
name="instagram"
class="form-control"
value="<?= htmlspecialchars($settings['instagram']); ?>">

</div>

<div class="col-md-4 mb-3">

<label class="form-label">LinkedIn</label>

<input
type="text"
name="linkedin"
class="form-control"
value="<?= htmlspecialchars($settings['linkedin']); ?>">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Company Logo</label>

<input
type="file"
name="logo"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<?php if(!empty($settings['logo'])): ?>

<img
src="../uploads/settings/<?= $settings['logo']; ?>"
style="height:80px;object-fit:contain;">

<?php endif; ?>

</div>

</div>

<button
type="submit"
class="btn btn-primary">

<i class="fas fa-save"></i>

Save Settings

</button>

</form>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>