<?php

session_start();

require_once "../includes/db.php";


// Protect page

if(!isset($_SESSION['customer_id'])){

    header("Location: ../login.php");

    exit();

}


$user_id = $_SESSION['customer_id'];

$user_name = $_SESSION['customer_name'];


// Count user's loans

$loans = $conn->query("

SELECT COUNT(*) AS total

FROM loan_applications

WHERE user_id='$user_id'

")->fetch_assoc()['total'];



// Count bike bookings

$bookings = $conn->query("

SELECT COUNT(*) AS total

FROM bike_bookings

WHERE user_id='$user_id'

")->fetch_assoc()['total'];



// Count solar requests

$solar = $conn->query("

SELECT COUNT(*) AS total

FROM solar_quotes

WHERE user_id='$user_id'

")->fetch_assoc()['total'];



// Count messages

$messages = $conn->query("

SELECT COUNT(*) AS total

FROM messages

WHERE user_id='$user_id'

")->fetch_assoc()['total'];



?>


<!DOCTYPE html>

<html>

<head>


<title>
Customer Dashboard | INYAH
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="../assets/css/style.css">


</head>


<body>


<nav class="navbar navbar-dark bg-primary px-4">


<a class="navbar-brand fw-bold">

INYAH SOLUTIONS

</a>



<div>


<span class="text-white me-3">

Welcome,
<?= htmlspecialchars($user_name); ?>

</span>


<a href="../logout.php" class="btn btn-light btn-sm">

Logout

</a>


</div>


</nav>




<div class="container mt-5">



<h2 class="fw-bold">

Customer Dashboard

</h2>


<p class="text-muted">

Manage your INYAH services from one place.

</p>




<div class="row g-4 mt-3">



<div class="col-md-3">

<div class="card shadow text-center p-4">


<h3 class="text-success">

<?= $loans; ?>

</h3>


<p>

Loan Applications

</p>


</div>

</div>




<div class="col-md-3">

<div class="card shadow text-center p-4">


<h3 class="text-primary">

<?= $bookings; ?>

</h3>


<p>

Bike Bookings

</p>


</div>

</div>




<div class="col-md-3">

<div class="card shadow text-center p-4">


<h3 class="text-warning">

<?= $solar; ?>

</h3>


<p>

Solar Requests

</p>


</div>

</div>




<div class="col-md-3">

<div class="card shadow text-center p-4">


<h3 class="text-danger">

<?= $messages; ?>

</h3>


<p>

Messages

</p>


</div>

</div>


</div>





<div class="card shadow mt-5">


<div class="card-body">


<h4>

Quick Actions

</h4>


<a href="../loans.php" class="btn btn-success">

Apply Loan

</a>



<a href="../motorbikes.php" class="btn btn-primary">

Book Motorbike

</a>



<a href="../solar.php" class="btn btn-warning">

Request Solar Quote

</a>



<a href="profile.php" class="btn btn-secondary">

My Profile

</a>



</div>


</div>



</div>


</body>

</html>