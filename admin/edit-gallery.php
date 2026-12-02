<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: gallery.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$image = $stmt->get_result()->fetch_assoc();

if (!$image) {
    header("Location: gallery.php");
    exit;
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $description = trim($_POST['description']);

    $imageName = $image['image'];

    // Upload new image if selected
    if (!empty($_FILES['image']['name'])) {

        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($extension, $allowed)) {

            $newName = uniqid("gallery_") . "." . $extension;

            $uploadDir = __DIR__ . "/../uploads/gallery/";

            $destination = $uploadDir . $newName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {

                if (file_exists($uploadDir . $image['image'])) {
                    unlink($uploadDir . $image['image']);
                }

                $imageName = $newName;

            } else {

                $error = "Failed to upload image.";

            }

        } else {

            $error = "Invalid image type.";

        }
    }

    if ($error == "") {

        $update = $conn->prepare("
            UPDATE gallery
            SET
                title=?,
                category=?,
                image=?,
                description=?
            WHERE id=?
        ");

        $update->bind_param(
            "ssssi",
            $title,
            $category,
            $imageName,
            $description,
            $id
        );

        if ($update->execute()) {

            header("Location: gallery.php");
            exit;

        } else {

            $error = "Failed to update image.";

        }
    }
}

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">Edit Gallery Image</h2>

<p class="text-muted">Update gallery information.</p>

</div>

<a href="gallery.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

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

<label class="form-label">Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?= htmlspecialchars($image['title']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Category</label>

<select
name="category"
class="form-select">

<option value="General" <?= $image['category']=="General"?"selected":""; ?>>General</option>

<option value="Motorbike" <?= $image['category']=="Motorbike"?"selected":""; ?>>Motorbike</option>

<option value="Solar" <?= $image['category']=="Solar"?"selected":""; ?>>Solar</option>

<option value="Loans" <?= $image['category']=="Loans"?"selected":""; ?>>Loans</option>

</select>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">Description</label>

<textarea
name="description"
rows="5"
class="form-control"><?= htmlspecialchars($image['description']); ?></textarea>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">Current Image</label>

<br>

<img
src="../uploads/gallery/<?= htmlspecialchars($image['image']); ?>"
style="max-width:250px;border-radius:10px;"
class="shadow">

</div>

<div class="col-md-12 mb-3">

<label class="form-label">Replace Image (Optional)</label>

<input
type="file"
name="image"
class="form-control"
accept="image/*">

</div>

</div>

<button
type="submit"
class="btn btn-primary">

<i class="fas fa-save"></i>

Update Image

</button>

</form>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>