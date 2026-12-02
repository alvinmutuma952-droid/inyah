<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: gallery.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$image = $stmt->get_result()->fetch_assoc();

if (!$image) {
    header("Location: gallery.php");
    exit;
}

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">Gallery Image</h2>

        <p class="text-muted">
            View gallery image details.
        </p>

    </div>

    <a href="gallery.php" class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Back

    </a>

</div>

<div class="card shadow-sm">

<div class="card-body">

<div class="row">

<div class="col-md-6 text-center">

<img
src="../uploads/gallery/<?= htmlspecialchars($image['image']); ?>"
class="img-fluid rounded shadow"
style="max-height:500px;object-fit:contain;">

</div>

<div class="col-md-6">

<h3><?= htmlspecialchars($image['title']); ?></h3>

<hr>

<p>

<strong>Category:</strong>

<span class="badge bg-primary">

<?= htmlspecialchars($image['category']); ?>

</span>

</p>

<p>

<strong>Description:</strong>

</p>

<p>

<?= nl2br(htmlspecialchars($image['description'])); ?>

</p>

<p>

<strong>Uploaded:</strong>

<?= date("d M Y h:i A", strtotime($image['created_at'])); ?>

</p>

<hr>

<a
href="edit-gallery.php?id=<?= $image['id']; ?>"
class="btn btn-warning">

<i class="fas fa-edit"></i>

Edit

</a>

<a
href="delete-gallery.php?id=<?= $image['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Delete this image?')">

<i class="fas fa-trash"></i>

Delete

</a>

</div>

</div>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>