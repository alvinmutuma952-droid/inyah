<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";


if(isset($_POST['selected'])){


foreach($_POST['selected'] as $id){

$id = (int)$id;


$conn->query("
DELETE FROM bike_bookings
WHERE id=$id
");


}


}


header("Location: bookings.php");
exit;

?>