<?php
require_once "admin/includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $bike = $_POST['bike'];
    $preferred_date = $_POST['preferred_date'];
    $preferred_time = $_POST['preferred_time'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("
        INSERT INTO bike_bookings
        (name, phone, email, bike, preferred_date, preferred_time, message)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssss",
        $name,
        $phone,
        $email,
        $bike,
        $preferred_date,
        $preferred_time,
        $message
    );

    if ($stmt->execute()) {

        echo "<script>
                alert('Viewing booked successfully.');
                window.location='motorbikes.php';
              </script>";

    } else {

        echo "Error: ".$conn->error;

    }

}
?>