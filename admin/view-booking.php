<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: bookings.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
SELECT bike_bookings.*, motorbikes.make, motorbikes.model
FROM bike_bookings
LEFT JOIN motorbikes
ON bike_bookings.bike = motorbikes.id
WHERE bike_bookings.id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$booking = $stmt->get_result()->fetch_assoc();

if(!$booking){
    header("Location: bookings.php");
    exit;
}

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

<div class="d-flex justify-content-between mb-4">

<h2 class="fw-bold">
Bike Booking Details
</h2>

<a href="bookings.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i> Back
</a>

</div>

<div class="card shadow">

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">
<strong>Customer Name</strong>
<p><?= htmlspecialchars($booking['name']); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Phone</strong>
<p><?= htmlspecialchars($booking['phone']); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Email</strong>
<p><?= htmlspecialchars($booking['email']); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Bike</strong>
<p><?= htmlspecialchars($booking['make']." ".$booking['model']); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Preferred Date</strong>
<p><?= date("d M Y",strtotime($booking['preferred_date'])); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Preferred Time</strong>
<p><?= date("h:i A",strtotime($booking['preferred_time'])); ?></p>
</div>

<div class="col-12 mb-3">

<strong>Customer Message</strong>

<div class="border rounded p-3 bg-light">

<?= nl2br(htmlspecialchars($booking['message'])); ?>

</div>

</div>

<div class="col-md-6">

<strong>Status</strong>

<?php

if($booking['status']=="New"){

echo '<span class="badge bg-warning text-dark fs-6">New</span>';

}elseif($booking['status']=="Completed"){

echo '<span class="badge bg-success fs-6">Completed</span>';

}else{

echo '<span class="badge bg-secondary fs-6">'.$booking['status'].'</span>';

}

?>

</div>

<div class="col-md-6">

<strong>Booked On</strong>

<p><?= date("d M Y h:i A",strtotime($booking['created_at'])); ?></p>

</div>

</div>

<hr>

<a href="complete-booking.php?id=<?= $booking['id']; ?>"
class="btn btn-success"
onclick="return confirm('Mark this booking as completed?')">

<i class="fas fa-check"></i>

Mark Completed

</a>

<a href="delete-booking.php?id=<?= $booking['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Delete this booking?')">

<i class="fas fa-trash"></i>

Delete

</a>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>