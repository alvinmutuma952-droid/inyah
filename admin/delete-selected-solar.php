<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";


if(isset($_POST['selected'])){


foreach($_POST['selected'] as $id){

$id = (int)$id;


$conn->query("
DELETE FROM solar_quotes
WHERE id=$id
");


}

}


header("Location: solar.php");
exit;

?>