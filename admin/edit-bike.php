<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

/*
|--------------------------------------------------------------------------
| Check Bike ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location: bikes.php");
    exit;

}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| Get Bike Details
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT *
    FROM motorbikes
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    header("Location: bikes.php");
    exit;

}

$bike = $result->fetch_assoc();

$success = "";
$error = "";

/*
|--------------------------------------------------------------------------
| Update Bike
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $make = trim($_POST['make']);
    $model = trim($_POST['model']);
    $bike_year = $_POST['bike_year'];
    $mileage = $_POST['mileage'];
    $engine_capacity = trim($_POST['engine_capacity']);
    $fuel_type = $_POST['fuel_type'];
    $transmission = $_POST['transmission'];
    $color = trim($_POST['color']);
    $price = $_POST['price'];
    $bike_condition = $_POST['bike_condition'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        UPDATE motorbikes
        SET
            make = ?,
            model = ?,
            bike_year = ?,
            mileage = ?,
            engine_capacity = ?,
            fuel_type = ?,
            transmission = ?,
            color = ?,
            price = ?,
            bike_condition = ?,
            description = ?,
            status = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "sssissssdsssi",
        $make,
        $model,
        $bike_year,
        $mileage,
        $engine_capacity,
        $fuel_type,
        $transmission,
        $color,
        $price,
        $bike_condition,
        $description,
        $status,
        $id
    );

    if ($stmt->execute()) {

        $success = "Motorbike updated successfully.";

        /*
        |----------------------------------------------
        | Reload Updated Bike
        |----------------------------------------------
        */

        $stmt = $conn->prepare("
            SELECT *
            FROM motorbikes
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $bike = $stmt->get_result()->fetch_assoc();

    } else {

        $error = "Failed to update motorbike.";

    }

}

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">

Edit Motorbike

</h2>

<p class="text-muted">

Update motorbike details below.

</p>

</div>

<div>

<a
href="bike-images.php?id=<?= $bike['id']; ?>"
class="btn btn-info">

<i class="fas fa-images"></i>

Manage Images

</a>

<a
href="bikes.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

</div>

<?php if($success): ?>

<div class="alert alert-success">

<?= $success; ?>

</div>

<?php endif; ?>

<?php if($error): ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php endif; ?>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST">

<div class="row">
    <!-- Make -->
<div class="col-md-6 mb-3">

    <label class="form-label">Make</label>

    <input
        type="text"
        name="make"
        class="form-control"
        value="<?= htmlspecialchars($bike['make']); ?>"
        required>

</div>

<!-- Model -->
<div class="col-md-6 mb-3">

    <label class="form-label">Model</label>

    <input
        type="text"
        name="model"
        class="form-control"
        value="<?= htmlspecialchars($bike['model']); ?>"
        required>

</div>

<!-- Year -->
<div class="col-md-4 mb-3">

    <label class="form-label">Year</label>

    <input
        type="number"
        name="bike_year"
        class="form-control"
        min="1901"
        max="2155"
        value="<?= $bike['bike_year']; ?>"
        required>

</div>

<!-- Mileage -->
<div class="col-md-4 mb-3">

    <label class="form-label">Mileage (KM)</label>

    <input
        type="number"
        name="mileage"
        class="form-control"
        value="<?= $bike['mileage']; ?>"
        required>

</div>

<!-- Engine Capacity -->
<div class="col-md-4 mb-3">

    <label class="form-label">Engine Capacity (CC)</label>

    <input
        type="text"
        name="engine_capacity"
        class="form-control"
        value="<?= htmlspecialchars($bike['engine_capacity']); ?>"
        required>

</div>

<!-- Fuel -->
<div class="col-md-4 mb-3">

    <label class="form-label">Fuel Type</label>

    <select
        name="fuel_type"
        class="form-select">

        <option value="Petrol" <?= ($bike['fuel_type']=="Petrol") ? "selected" : ""; ?>>Petrol</option>

        <option value="Electric" <?= ($bike['fuel_type']=="Electric") ? "selected" : ""; ?>>Electric</option>

        <option value="Hybrid" <?= ($bike['fuel_type']=="Hybrid") ? "selected" : ""; ?>>Hybrid</option>

    </select>

</div>

<!-- Transmission -->
<div class="col-md-4 mb-3">

    <label class="form-label">Transmission</label>

    <select
        name="transmission"
        class="form-select">

        <option value="Manual" <?= ($bike['transmission']=="Manual") ? "selected" : ""; ?>>Manual</option>

        <option value="Automatic" <?= ($bike['transmission']=="Automatic") ? "selected" : ""; ?>>Automatic</option>

    </select>

</div>

<!-- Color -->
<div class="col-md-4 mb-3">

    <label class="form-label">Color</label>

    <input
        type="text"
        name="color"
        class="form-control"
        value="<?= htmlspecialchars($bike['color']); ?>">

</div>

<!-- Price -->
<div class="col-md-6 mb-3">

    <label class="form-label">Price (KSh)</label>

    <input
        type="number"
        step="0.01"
        name="price"
        class="form-control"
        value="<?= $bike['price']; ?>"
        required>

</div>

<!-- Condition -->
<div class="col-md-6 mb-3">

    <label class="form-label">Condition</label>

    <select
        name="bike_condition"
        class="form-select">

        <option value="Excellent" <?= ($bike['bike_condition']=="Excellent") ? "selected" : ""; ?>>Excellent</option>

        <option value="Very Good" <?= ($bike['bike_condition']=="Very Good") ? "selected" : ""; ?>>Very Good</option>

        <option value="Good" <?= ($bike['bike_condition']=="Good") ? "selected" : ""; ?>>Good</option>

        <option value="Fair" <?= ($bike['bike_condition']=="Fair") ? "selected" : ""; ?>>Fair</option>

    </select>

</div>

<!-- Description -->
<div class="col-md-12 mb-3">

    <label class="form-label">Description</label>

    <textarea
        name="description"
        rows="5"
        class="form-control"><?= htmlspecialchars($bike['description']); ?></textarea>

</div>

<!-- Status -->
<div class="col-md-6 mb-3">

    <label class="form-label">Status</label>

    <select
        name="status"
        class="form-select">

        <option value="Available" <?= ($bike['status']=="Available") ? "selected" : ""; ?>>Available</option>

        <option value="Reserved" <?= ($bike['status']=="Reserved") ? "selected" : ""; ?>>Reserved</option>

        <option value="Sold" <?= ($bike['status']=="Sold") ? "selected" : ""; ?>>Sold</option>

    </select>

</div>

<div class="col-md-12 mt-3">

    <button
        type="submit"
        class="btn btn-primary">

        <i class="fas fa-save"></i>

        Update Motorbike

    </button>

</div></div>

</form>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>