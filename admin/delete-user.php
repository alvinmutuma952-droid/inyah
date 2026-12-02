<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: users.php");
    exit;
}

$id = (int)$_GET['id'];

// Prevent deleting yourself
if ($id == $_SESSION['admin_id']) {
    header("Location: users.php");
    exit;
}

// Get user image
$stmt = $conn->prepare("
    SELECT profile_image
    FROM admins
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: users.php");
    exit;
}

$user = $result->fetch_assoc();

// Delete profile image if not default
if (
    !empty($user['profile_image']) &&
    $user['profile_image'] != "default.png"
) {

    $image = "../uploads/admins/" . $user['profile_image'];

    if (file_exists($image)) {
        unlink($image);
    }
}

// Delete user
$delete = $conn->prepare("
    DELETE FROM admins
    WHERE id = ?
");

$delete->bind_param("i", $id);
$delete->execute();

header("Location: users.php");
exit;

?>