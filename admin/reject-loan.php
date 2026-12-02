<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: loans.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    UPDATE loan_applications
    SET status='Rejected'
    WHERE id=?
");

$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: loans.php");
exit;