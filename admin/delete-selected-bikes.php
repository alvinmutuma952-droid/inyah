<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if(isset($_POST['selected'])){

    foreach($_POST['selected'] as $id){

        $stmt = $conn->prepare("
            DELETE FROM motorbikes
            WHERE id=?
        ");

        $stmt->bind_param("i",$id);
        $stmt->execute();

    }

}

header("Location: bikes.php");
exit;