<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (
    !isset($_GET['id']) ||
    !isset($_GET['bike']) ||
    !is_numeric($_GET['id']) ||
    !is_numeric($_GET['bike'])
) {
    header("Location: bikes.php");
    exit;
}

$imageId = (int)$_GET['id'];
$bikeId  = (int)$_GET['bike'];

/*
|--------------------------------------------------------------------------
| Remove featured from all images
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    UPDATE bike_images
    SET featured = 0
    WHERE bike_id = ?
");

$stmt->bind_param("i", $bikeId);
$stmt->execute();

/*
|--------------------------------------------------------------------------
| Set selected image as featured
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    UPDATE bike_images
    SET featured = 1
    WHERE id = ?
");

$stmt->bind_param("i", $imageId);
$stmt->execute();

/*
|--------------------------------------------------------------------------
| Redirect back
|--------------------------------------------------------------------------
*/

header("Location: bike-images.php?id=".$bikeId);
exit;