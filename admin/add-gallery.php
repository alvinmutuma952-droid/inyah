<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $description = trim($_POST['description']);

    if (!empty($_FILES['image']['name'])) {

        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($extension, $allowed)) {

            $newName = uniqid('gallery_') . "." . $extension;
$uploadDir = __DIR__ . "/../uploads/gallery/";

if (!is_dir($uploadDir)) {
    die("Upload folder not found: " . $uploadDir);
}

$destination = $uploadDir . $newName;
          

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {

                $stmt = $conn->prepare("
                    INSERT INTO gallery
                    (
                        title,
                        category,
                        image,
                        description
                    )
                    VALUES
                    (?,?,?,?)
                ");

                $stmt->bind_param(
                    "ssss",
                    $title,
                    $category,
                    $newName,
                    $description
                );

                if ($stmt->execute()) {

                    $success = "Image uploaded successfully.";

                } else {

                    $error = "Database error.";

                }

            } else {

                $error = "Failed to upload image.";

            }

        } else {

            $error = "Only JPG, JPEG, PNG and WEBP images are allowed.";

        }

    } else {

        $error = "Please select an image.";

    }

}

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">Add Gallery Image</h2>

<p class="text-muted">
Upload a new gallery image.
</p>

</div>

<a href="gallery.php" class="btn btn-secondary">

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

<label class="form-label">Title</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Category</label>

<select
name="category"
class="form-select">

<option value="General">General</option>
<option value="Motorbike">Motorbike</option>
<option value="Solar">Solar</option>
<option value="Loans">Loans</option>

</select>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">Description</label>

<textarea
name="description"
rows="4"
class="form-control"></textarea>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">Gallery Image</label>

<input
type="file"
id="galleryImage"
name="image"
accept="image/*"
class="form-control"
required>

</div>

<div class="col-md-12">

<div id="previewContainer"></div>

</div>

</div>

<button
type="submit"
class="btn btn-primary">

<i class="fas fa-upload"></i>

Upload Image

</button>

</form>

</div>

</div>

</div>

<script>

const input = document.getElementById("galleryImage");

const preview = document.getElementById("previewContainer");

input.addEventListener("change",function(){

preview.innerHTML="";

const file=this.files[0];

if(!file)return;

const reader=new FileReader();

reader.onload=function(e){

preview.innerHTML=`
<img
src="${e.target.result}"
style="
width:250px;
border-radius:10px;
margin-top:15px;
box-shadow:0 0 10px rgba(0,0,0,.15);
">
`;

};

reader.readAsDataURL(file);

});

</script>

<?php require_once "includes/footer.php"; ?>