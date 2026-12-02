<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

/*
|--------------------------------------------------------------------------
| Validate Request
|--------------------------------------------------------------------------
*/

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
| Get Image Details
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT *
    FROM bike_images
    WHERE id = ?
");

$stmt->bind_param("i", $imageId);
$stmt->execute();

$image = $stmt->get_result()->fetch_assoc();

if (!$image) {
    header("Location: bike-images.php?id=".$bikeId);
    exit;
}

/*
|--------------------------------------------------------------------------
| Delete Physical File
|--------------------------------------------------------------------------
*/

$filePath = "../uploads/bikes/" . $image['image'];

if (file_exists($filePath)) {
    unlink($filePath);
}

/*
|--------------------------------------------------------------------------
| Delete Database Record
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    DELETE FROM bike_images
    WHERE id = ?
");

$stmt->bind_param("i", $imageId);
$stmt->execute();

/*
|--------------------------------------------------------------------------
| If Featured Was Deleted,
| Make Another Image Featured
|--------------------------------------------------------------------------
*/

if ($image['featured'] == 1) {

    $stmt = $conn->prepare("
        SELECT id
        FROM bike_images
        WHERE bike_id = ?
        ORDER BY id ASC
        LIMIT 1
    ");

    $stmt->bind_param("i", $bikeId);
    $stmt->execute();

    $nextImage = $stmt->get_result()->fetch_assoc();

    if ($nextImage) {

        $stmt = $conn->prepare("
            UPDATE bike_images
            SET featured = 1
            WHERE id = ?
        ");

        $stmt->bind_param("i", $nextImage['id']);
        $stmt->execute();
    }
}

/*
|--------------------------------------------------------------------------
| Redirect Back
|--------------------------------------------------------------------------
*/

header("Location: bike-images.php?id=".$bikeId);
exit;