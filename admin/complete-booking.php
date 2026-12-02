<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$id = (int)$_GET['id'];

$conn->query("
UPDATE bike_bookings
SET status='Completed'
WHERE id=$id
");

header("Location: bookings.php");
exit;