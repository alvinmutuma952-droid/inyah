<?php

require_once "includes/db.php";


if(isset($_POST['submit_quote'])){


$fullname = $_POST['full_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$service = $_POST['service_type'];
$message = $_POST['description'];

$status = "Pending";


$stmt = $conn->prepare("

INSERT INTO solar_quotes

(fullname, phone, email, service, message, status)

VALUES (?, ?, ?, ?, ?, ?)

");


$stmt->bind_param(

"ssssss",

$fullname,
$phone,
$email,
$service,
$message,
$status

);



if($stmt->execute()){


header("Location: solar.php?success=1");

exit();


}else{


echo "Error: ".$stmt->error;


}


}

?>