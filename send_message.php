<?php

require_once "includes/db.php";

if (isset($_POST['send'])) {

    $fullname = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("
        INSERT INTO contact_messages
        (fullname, phone, email, subject, message, is_read)
        VALUES (?, ?, ?, ?, ?, 0)
    ");

    $stmt->bind_param(
        "sssss",
        $fullname,
        $phone,
        $email,
        $subject,
        $message
    );

    if ($stmt->execute()) {
        header("Location: contact.php?success=1");
        exit();
    } else {
        die("Database Error: " . $stmt->error);
    }

}
?>