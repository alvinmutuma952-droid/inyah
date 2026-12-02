<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: bikes.php");
    exit;
}

$bikeId = (int)$_GET['id'];

// Get bike
$stmt = $conn->prepare("
    SELECT *
    FROM motorbikes
    WHERE id = ?
");
$stmt->bind_param("i", $bikeId);
$stmt->execute();
$bike = $stmt->get_result()->fetch_assoc();

if (!$bike) {
    header("Location: bikes.php");
    exit;
}

// Get images
$stmt = $conn->prepare("
    SELECT *
    FROM bike_images
    WHERE bike_id = ?
    ORDER BY featured DESC, id ASC
");
$stmt->bind_param("i", $bikeId);
$stmt->execute();
$images = $stmt->get_result();

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <?= htmlspecialchars($bike['make']) ?>

                <?= htmlspecialchars($bike['model']) ?>

            </h2>

            <p class="text-muted">

                Manage Bike Images

            </p>

        </div>

        <a href="bikes.php" class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="row">

<?php while($image = $images->fetch_assoc()): ?>

<div class="col-md-3 mb-4">

<div class="card shadow-sm">

<img
src="../uploads/bikes/<?= htmlspecialchars($image['image']) ?>"
class="card-img-top"
style="height:220px;object-fit:cover;">

<div class="card-body text-center">

<?php if($image['featured']): ?>

<span class="badge bg-success mb-3">

Featured Image

</span>

<?php endif; ?>

<br>

<a
href="set-featured.php?id=<?= $image['id']; ?>&bike=<?= $bikeId; ?>"
class="btn btn-primary btn-sm">

Make Featured

</a>

<a
href="delete-image.php?id=<?= $image['id']; ?>&bike=<?= $bikeId; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this image?')">

Delete

</a>

</div>

</div>

</div>

<?php endwhile; ?>

    </div>

</div>

<?php
require_once "includes/footer.php";
?>