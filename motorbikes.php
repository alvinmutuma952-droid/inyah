<?php

require_once "includes/settings.php";
require_once "includes/auth.php";
$bikes = $conn->query("
SELECT *
FROM motorbikes
ORDER BY created_at DESC
");
// Load Motorbike gallery images
$gallery = $conn->query("
    SELECT *
    FROM gallery
    WHERE category='Motorbike'
    ORDER BY created_at DESC
");

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Motorbike Sales | <?= htmlspecialchars($site['business_name']); ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!--==========================
        NAVBAR
===========================-->

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

<div class="container">

<a class="navbar-brand" href="index.php">

<img src="<?= $logo; ?>" alt="<?= htmlspecialchars($site['business_name']); ?>">

<div>
<a class="navbar-brand d-flex align-items-center gap-2" href="index.php">



<span style="
font-size:22px;
font-weight:700;
white-space:nowrap;
">
<?= htmlspecialchars($site['business_name']); ?>
</span>

</a>

</div>

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbar">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbar">

<ul class="navbar-nav mx-auto">

<li class="nav-item">

<a class="nav-link" href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="loans.php">

Friendly Loans

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="solar.php">

Solar & Internet

</a>

</li>

<li class="nav-item">

<a class="nav-link active" href="motorbikes.php">

Motorbikes

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="about.php">

About

</a>

</li>

<li class="nav-item">

<a class="nav-link" href="contact.php">

Contact

</a>

</li>
<li>
    <a class="" href="logout.php">
        <i class="fas fa-sign-out-alt me-2"></i>
        Logout
    </a>
</li>

</ul>

<a
href="https://wa.me/<?= htmlspecialchars($site['phone']); ?>"
class="btn btn-success">

<i class="fab fa-whatsapp"></i>

WhatsApp

</a>

</div>

</div>

</nav>
<li>
    
</li>

<!--==========================
        HERO
===========================-->

<section class="bg-primary text-white py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<span class="text-uppercase">

Affordable Mobility

</span>

<h1 class="display-4 fw-bold mt-3">

Quality Second-Hand Motorbikes

</h1>

<p class="lead mt-4">

Browse our carefully inspected second-hand motorcycles.
Ideal for personal use, delivery businesses and boda boda operators.

</p>

<a
href="#inventory"
class="btn btn-light btn-lg">

View Inventory

</a>

<a
href="#booking"
class="btn btn-outline-light btn-lg ms-2">

Book Viewing

</a>

</div>

<div class="col-lg-6">

<img
src="images/bike-banner.jpg"
class="img-fluid rounded shadow"
alt="Motorbike">

</div>

</div>

</div>

</section>

<!--==========================
        FEATURED BIKES
===========================-->



<div class="row g-4">

<?php while($bike = $bikes->fetch_assoc()): ?>
<?php

$images = $conn->query("
    SELECT image
    FROM bike_images
    WHERE bike_id=".$bike['id']."
");

?>

<div class="col-lg-4 col-md-6">

<div class="card shadow border-0 h-100">

<?php if($images->num_rows > 0): ?>
<div id="bike<?= $bike['id']; ?>" class="carousel slide">

<div class="carousel-inner">

<?php 
$first = true;

while($img = $images->fetch_assoc()):
?>

<div class="carousel-item <?= $first ? 'active' : ''; ?>">

<img 
src="uploads/bikes/<?= htmlspecialchars($img['image']); ?>"
class="d-block w-100"
style="height:250px;object-fit:cover;"
alt="<?= htmlspecialchars($bike['make'].' '.$bike['model']); ?>">

</div>

<?php 
$first = false;
endwhile;
?>

</div>


<button 
class="carousel-control-prev"
type="button"
data-bs-target="#bike<?= $bike['id']; ?>"
data-bs-slide="prev">

<span class="carousel-control-prev-icon"></span>

</button>


<button 
class="carousel-control-next"
type="button"
data-bs-target="#bike<?= $bike['id']; ?>"
data-bs-slide="next">

<span class="carousel-control-next-icon"></span>

</button>


</div>


<?php else: ?>

<img
src="images/no-bike.jpg"
class="card-img-top"
style="height:250px;object-fit:cover;"
alt="No Image">

<?php endif; ?>

<div class="card-body">

<h4>

<?= htmlspecialchars($bike['make'].' '.$bike['model']); ?>

</h4>

<p>

<strong>Year:</strong>

<?= $bike['bike_year']; ?>

</p>

<p>

<strong>Mileage:</strong>

<?= number_format($bike['mileage']); ?> km

</p>

<p>

<strong>Condition:</strong>

<?= htmlspecialchars($bike['bike_condition']); ?>

</p>

<p>

<strong>Engine:</strong>

<?= htmlspecialchars($bike['engine_capacity']); ?> CC

</p>

<h4 class="text-primary">

KSh <?= number_format($bike['price']); ?>

</h4>

<?php

$badge = "success";

if($bike['status']=="Reserved"){

    $badge="warning";

}elseif($bike['status']=="Sold"){

    $badge="danger";

}

?>

<span class="badge bg-<?= $badge; ?>">

<?= htmlspecialchars($bike['status']); ?>

</span>

</div>

</div>

</div>

<?php endwhile; ?>

</div>

</section><!-- ==========================================
        WHY BUY FROM US
========================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<span class="text-primary fw-bold">

WHY CHOOSE US

</span>

<h2 class="fw-bold">

Why Buy From <?= htmlspecialchars($site['business_name']); ?>?

</h2>

<p>

Quality motorcycles with transparent pricing and professional service.

</p>

</div>

<div class="row g-4">

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100 p-4">

<i class="fas fa-motorcycle fa-3x text-primary mb-3"></i>

<h4>

Quality Bikes

</h4>

<p>

Every motorcycle is carefully inspected before sale.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100 p-4">

<i class="fas fa-file-contract fa-3x text-success mb-3"></i>

<h4>

Legal Transfer

</h4>

<p>

We assist with ownership transfer documentation.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100 p-4">

<i class="fas fa-money-bill-wave fa-3x text-warning mb-3"></i>

<h4>

Affordable Prices

</h4>

<p>

Competitive pricing with flexible payment discussions.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100 p-4">

<i class="fas fa-headset fa-3x text-danger mb-3"></i>

<h4>

Customer Support

</h4>

<p>

Friendly assistance before and after purchase.

</p>

</div>

</div>

</div>

</div>

</section>





<!-- ==========================================
        OWNERSHIP TRANSFER
========================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<img src="images/ownership.jpg"

class="img-fluid rounded shadow"

alt="Ownership Transfer">

</div>

<div class="col-lg-6">

<h2 class="fw-bold mb-4">

Ownership & Documentation

</h2>

<ul class="list-group list-group-flush">

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Logbook verification

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Ownership transfer guidance

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Purchase agreement documentation

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Inspection before purchase

</li>

<li class="list-group-item">

<i class="fas fa-check-circle text-success me-2"></i>

Transparent ownership history where available

</li>

</ul>

</div>

</div>

</div>

</section>

<!-- ==========================================
        COMPANY STATS
========================================== -->

<section class="bg-primary text-white py-5">

<div class="container">

<div class="row text-center">

<div class="col-md-3">

<h1 class="counter">

200+

</h1>

<p>

Motorbikes Sold

</p>

</div>

<div class="col-md-3">

<h1 class="counter">

350+

</h1>

<p>

Happy Customers

</p>

</div>

<div class="col-md-3">

<h1 class="counter">

15+

</h1>

<p>

Motorbike Models

</p>

</div>

<div class="col-md-3">

<h1 class="counter">

100%

</h1>

<p>

Customer Support

</p>

</div>

</div>

</div>

</section><!-- ==========================================
        MOTORBIKE GALLERY
========================================== -->
<!-- ==========================================
        MOTORBIKE GALLERY
========================================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<span class="text-primary fw-bold">
OUR SHOWROOM
</span>

<h2 class="fw-bold">
Motorbike Gallery
</h2>

<p>
Browse some of our available motorcycles.
</p>

</div>

<div class="row g-4">

<?php if($gallery->num_rows > 0): ?>

<?php while($image = $gallery->fetch_assoc()): ?>

<div class="col-lg-4 col-md-6">

<div class="card border-0 shadow h-100">

<img
src="uploads/gallery/<?= htmlspecialchars($image['image']); ?>"
class="card-img-top"
style="height:250px; object-fit:cover;"
alt="<?= htmlspecialchars($image['title']); ?>">

<div class="card-body">

<h5 class="fw-bold">
<?= htmlspecialchars($image['title']); ?>
</h5>

<?php if(!empty($image['description'])): ?>

<p class="text-muted mb-0">
<?= htmlspecialchars($image['description']); ?>
</p>

<?php endif; ?>

</div>

</div>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="col-12 text-center">

<p class="text-muted">
No motorbike images available.
</p>

</div>

<?php endif; ?>

</div>

</div>

</section>


<!-- ==========================================
        BOOK A VIEWING
========================================== -->

<section class="py-5 bg-light" id="booking">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow border-0">

<div class="card-body p-5">

<div class="text-center mb-4">

<h2 class="fw-bold">

Book a Viewing

</h2>

<p>

Schedule a visit to inspect your preferred motorcycle.

</p>

</div>

<form action="save-bike-booking.php" method="POST" class="shadow p-5 rounded bg-white">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Full Name

</label>

<input
type="text"
class="form-control"
name="name"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Phone Number

</label>

<input
type="tel"
class="form-control"
name="phone"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Email Address

</label>

<input
type="email"
class="form-control"
name="email">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Select Bike

</label>

<select class="form-select" name="bike" required>

<?php
$result = $conn->query("
    SELECT id, make, model
    FROM motorbikes
    WHERE status='Available'
    ORDER BY make
");

while($row = $result->fetch_assoc()):
?>

<option value="<?= $row['id']; ?>">
    <?= htmlspecialchars($row['make']." ".$row['model']); ?>
</option>

<?php endwhile; ?>

</select>

</div>

<div class="col-md-6 mb-3">

e

<label class="form-label">
Preferred Date
</label>

<input
type="date"
class="form-control"
name="preferred_date"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Preferred Time

</label>

<input
type="time"
class="form-control"
name="preferred_time"
required>

</div>

<div class="col-12 mb-4">

<label class="form-label">

Additional Message

</label>
<textarea
class="form-control"
rows="5"
name="message"></textarea>


</div>

</div>

<button class="btn btn-primary btn-lg w-100">

Book Appointment

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ==========================================
        FAQ
========================================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Frequently Asked Questions

</h2>

</div>

<div class="accordion" id="bikeFAQ">

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button"
type="button"
data-bs-toggle="collapse"
data-bs-target="#bikeOne">

Can I inspect the bike before buying?

</button>

</h2>

<div id="bikeOne"
class="accordion-collapse collapse show"
data-bs-parent="#bikeFAQ">

<div class="accordion-body">

Yes. We encourage every customer to inspect and test the motorcycle before making a purchase.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#bikeTwo">

Do you assist with ownership transfer?

</button>

</h2>

<div id="bikeTwo"
class="accordion-collapse collapse"
data-bs-parent="#bikeFAQ">

<div class="accordion-body">

Yes. We guide buyers through the ownership transfer process and required documentation.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#bikeThree">

Can I reserve a bike?

</button>

</h2>

<div id="bikeThree"
class="accordion-collapse collapse"
data-bs-parent="#bikeFAQ">

<div class="accordion-body">

Yes. Contact us to discuss reservation terms and availability.

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ==========================================
        CALL TO ACTION
========================================== -->

<section class="py-5 bg-primary text-white">

<div class="container text-center">

<h2 class="fw-bold">

Found a Bike You Like?

</h2>

<p>

Contact our sales team today for pricing, viewing and purchase assistance.

</p>

<a href="https://wa.me/<?= htmlspecialchars($site['phone']); ?>"
class="btn btn-success btn-lg">

<i class="fab fa-whatsapp"></i>

Chat on WhatsApp

</a>

</div>

</section>

<!-- ==========================================
        FOOTER
========================================== -->

<footer class="bg-dark text-white py-4">

<div class="container">

<div class="row">

<div class="col-md-6">

<p class="mb-0">

© <?php echo date("Y"); ?>

<?= htmlspecialchars($site['business_name']); ?>.

All Rights Reserved.

</p>

</div>

<div class="col-md-6 text-md-end">

<p class="mb-0">

Quality Used Motorbikes • Trusted Service

</p>

</div>

</div>

</div>

</footer>

<a href="https://wa.me/<?= htmlspecialchars($site['phone']); ?>"
class="whatsapp-float">

<i class="fab fa-whatsapp"></i>

</a>

<button id="topBtn">

<i class="fas fa-arrow-up"></i>

</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/script.js"></script>

</body>

</html>