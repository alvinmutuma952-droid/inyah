<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if(isset($_GET['id'])){

$id=(int)$_GET['id'];

$stmt=$conn->prepare("
UPDATE solar_quotes
SET status='Completed'
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

}

header("Location: solar.php");
exit;