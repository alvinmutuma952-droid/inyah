<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: gallery.php");
    exit;
}

$id = (int) $_GET['id'];

// Get image filename
$stmt = $conn->prepare("
    SELECT image
    FROM gallery
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$image = $result->fetch_assoc();

if (!$image) {
    header("Location: gallery.php");
    exit;
}

// Delete image file
$file = __DIR__ . "/../uploads/gallery/" . $image['image'];

if (file_exists($file)) {
    unlink($file);
}

// Delete database record
$delete = $conn->prepare("
    DELETE FROM gallery
    WHERE id = ?
");

$delete->bind_param("i", $id);
$delete->execute();

// Return to gallery
header("Location: gallery.php");
exit;

?>