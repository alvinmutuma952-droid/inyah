<?php
require_once "includes/settings.php";
require_once "includes/auth.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | <?= htmlspecialchars($site['business_name']); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- =========================
        NAVBAR
========================= -->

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


<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbar">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbar">

<ul class="navbar-nav mx-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="loans.php">Friendly Loans</a>
</li>

<li class="nav-item">
<a class="nav-link" href="solar.php">Solar & Internet</a>
</li>

<li class="nav-item">
<a class="nav-link" href="motorbikes.php">Motorbikes</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="about.php">About Us</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contact.php">Contact</a>
</li>
<li>
    <a class="nav-link" href="logout.php">
        <i class="fas fa-sign-out-alt me-2"></i>
        Logout
    </a>
</li>

</ul>

<a href="https://wa.me/<?= htmlspecialchars($site['phone']); ?>"
class="btn btn-success">

<i class="fab fa-whatsapp"></i>

WhatsApp Us

</a>

</div>

</div>

</nav>

<!-- =========================
        HERO
========================= -->

<section class="bg-primary text-white py-5">

<div class="container text-center">

<h1 class="display-4 fw-bold">

<?= htmlspecialchars($site['business_name']); ?>

</h1>

<p class="lead">

Building Financial, Energy and Mobility Solutions Across Kenya.

</p>

</div>

</section>

<!-- =========================
        OUR STORY
========================= -->

<section class="py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<img src="images/about.jpg"
class="img-fluid rounded shadow">

</div>

<div class="col-lg-6">

<h2 class="fw-bold">

Our Story

</h2>

<p>

<?= htmlspecialchars($site['business_name']); ?> was established to provide practical,
affordable and reliable services that improve everyday life.

We operate in three main sectors:

</p>

<ul>

<li>Friendly Loans</li>

<li>Solar & Internet Solutions</li>

<li>Quality Second-Hand Motorbikes</li>

</ul>

<p>

Our goal is to help individuals, families and businesses
grow through trusted financial support, clean energy and
affordable transportation.

</p>

</div>

</div>

</div>

</section>

<!-- =========================
        MISSION & VISION
========================= -->

<section class="bg-light py-5">

<div class="container">

<div class="row">

<div class="col-md-6">

<div class="card shadow border-0 p-4 h-100">

<i class="fas fa-bullseye fa-3x text-primary mb-3"></i>

<h3>

Our Mission

</h3>

<p>

To provide innovative, affordable and dependable financial,
energy and mobility solutions that empower communities
and businesses across Kenya.

</p>

</div>

</div>

<div class="col-md-6">

<div class="card shadow border-0 p-4 h-100">

<i class="fas fa-eye fa-3x text-primary mb-3"></i>

<h3>

Our Vision

</h3>

<p>

To become one of Kenya's most trusted providers of
financial services, renewable energy and mobility
solutions.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- =========================
        CORE VALUES
========================= -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Our Core Values

</h2>

</div>

<div class="row text-center">

<div class="col-md-3">

<i class="fas fa-handshake fa-3x text-primary mb-3"></i>

<h5>Integrity</h5>

<p>Honest and transparent services.</p>

</div>

<div class="col-md-3">

<i class="fas fa-star fa-3x text-primary mb-3"></i>

<h5>Quality</h5>

<p>Reliable products and professional service.</p>

</div>

<div class="col-md-3">

<i class="fas fa-users fa-3x text-primary mb-3"></i>

<h5>Customer Focus</h5>

<p>Your satisfaction is our priority.</p>

</div>

<div class="col-md-3">

<i class="fas fa-lightbulb fa-3x text-primary mb-3"></i>

<h5>Innovation</h5>

<p>Modern solutions for everyday needs.</p>

</div>

</div>

</div>

</section>

<!-- =========================
        WHY CHOOSE US
========================= -->

<section class="bg-light py-5">

<div class="container">

<h2 class="text-center fw-bold mb-5">

Why Choose <?= htmlspecialchars($site['business_name']); ?>?

</h2>

<div class="row">

<div class="col-lg-4 text-center">

<i class="fas fa-clock fa-3x text-primary mb-3"></i>

<h4>Fast Service</h4>

<p>Quick response and reliable support.</p>

</div>

<div class="col-lg-4 text-center">

<i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>

<h4>Trusted Company</h4>

<p>Professional and transparent operations.</p>

</div>

<div class="col-lg-4 text-center">

<i class="fas fa-headset fa-3x text-primary mb-3"></i>

<h4>Support</h4>

<p>Friendly customer assistance whenever you need it.</p>

</div>

</div>

</div>

</section>

<!-- =========================
        CTA
========================= -->

<section class="py-5 bg-primary text-white">

<div class="container text-center">

<h2>

Let's Work Together

</h2>

<p>

Need financing, solar installation or a motorbike?

We're here to help.

</p>

<a href="contact.php"
class="btn btn-light btn-lg">

Contact Us

</a>

</div>

</section>

<!-- =========================
        FOOTER
========================= -->

<footer class="bg-dark text-white py-4">

<div class="container text-center">

<p>

© <?php echo date("Y"); ?> <?= htmlspecialchars($site['business_name']); ?>.

All Rights Reserved.

</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/script.js"></script>

</body>

</html>