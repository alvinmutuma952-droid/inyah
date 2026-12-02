<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$id = (int)$_GET['id'];

$conn->query("
DELETE FROM bike_bookings
WHERE id=$id
");

header("Location: bookings.php");
exit;