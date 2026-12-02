<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $make = trim($_POST['make']);
    $model = trim($_POST['model']);
    $bike_year = $_POST['bike_year'];
    $mileage = $_POST['mileage'];
    $engine_capacity = $_POST['engine_capacity'];
    $fuel_type = $_POST['fuel_type'];
    $transmission = $_POST['transmission'];
    $color = trim($_POST['color']);
    $price = $_POST['price'];
    $bike_condition = $_POST['bike_condition'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        INSERT INTO motorbikes
        (
            make,
            model,
            bike_year,
            mileage,
            engine_capacity,
            fuel_type,
            transmission,
            color,
            price,
            bike_condition,
            description,
            status
        )
        VALUES
        (?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "ssiissssdsss",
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
        $status
    );

    if ($stmt->execute()) {

        $bikeId = $conn->insert_id;

        // Upload images
if (!empty($_FILES['images']['name'][0])) {

    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {

        if ($_FILES['images']['error'][$key] != 0) {
            continue;
        }

        $extension = strtolower(pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extension, $allowed)) {
            continue;
        }

        $newName = uniqid('bike_') . "." . $extension;

        $uploadFolder = "../uploads/bikes/";


// create folder if it does not exist
if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder, 0777, true);
}


$destination = $uploadFolder . $newName;


if (move_uploaded_file($tmpName, $destination)) {

            $featured = ($key == 0) ? 1 : 0;

            $img = $conn->prepare("
                INSERT INTO bike_images
                (
                    bike_id,
                    image,
                    featured
                )
                VALUES
                (?, ?, ?)
            ");

            $img->bind_param(
                "isi",
                $bikeId,
                $newName,
                $featured
            );

            $img->execute();
        }
    }
}

$success = "Motorbike and images saved successfully.";

        // Image upload will be added in the next step.

    } else {

        $error = "Failed to save motorbike.";

    }

}

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                Add New Motorbike

            </h2>

            <p class="text-muted">

                Complete the form below to add a new bike.

            </p>

        </div>

        <a href="bikes.php" class="btn btn-secondary">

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

            <form
                action=""
                method="POST"
                enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Make

                        </label>

                        <input
                            type="text"
                            name="make"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Model

                        </label>

                        <input
                            type="text"
                            name="model"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Year

                        </label>

                        <input
type="number"
name="bike_year"
class="form-control"
min="1901"
max="2155"
required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Mileage (KM)

                        </label>

                        <input
                            type="number"
                            name="mileage"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Engine Capacity (CC)

                        </label>

                        <input
                            type="number"
                            name="engine_capacity"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Fuel Type

                        </label>

                        <select
                            name="fuel_type"
                            class="form-select">

                            <option value="Petrol">Petrol</option>

                            <option value="Electric">Electric</option>

                            <option value="Hybrid">Hybrid</option>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Transmission

                        </label>

                        <select
                            name="transmission"
                            class="form-select">

                            <option>Manual</option>

                            <option>Automatic</option>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">

                            Color

                        </label>

                        <input
                            type="text"
                            name="color"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Price (KSh)

                        </label>

                        <input
                            type="number"
                            name="price"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Condition

                        </label>

                           <select
    name="bike_condition"
    class="form-select"
    required>

    <option value="Excellent">Excellent</option>

    <option value="Very Good">Very Good</option>

    <option value="Good">Good</option>

    <option value="Fair">Fair</option>

</select>
                       

                    </div>

                    <div class="col-md-12 mb-3">

                        <label class="form-label">

                            Description

                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="form-control"></textarea>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option>Available</option>

                            <option>Reserved</option>

                            <option>Sold</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Bike Images

                        </label>

                     <label class="form-label">

    Bike Images

</label>

<input
    type="file"
    id="bikeImages"
    name="images[]"
    class="form-control"
    accept="image/*"
    multiple>

<small class="text-muted">

    Select one or more images. You can select more later.

</small>

<div id="previewContainer" class="row mt-3"></div>

                    </div>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Save Motorbike

                </button>

            </form>

        </div>

    </div>

</div>

<?php

require_once "includes/footer.php";

?>