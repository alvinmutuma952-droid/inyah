
<?php

require_once "includes/settings.php";
require_once "includes/auth.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Solar & Internet | <?= htmlspecialchars($site['business_name']); ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- ==========================
        NAVBAR
=========================== -->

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
<a class="nav-link active" href="solar.php">Solar & Internet</a>
</li>

<li class="nav-item">
<a class="nav-link" href="motorbikes.php">Motorbikes</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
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

WhatsApp

</a>

</div>

</div>

</nav>

<!-- ==========================
        HERO
=========================== -->

<section class="bg-primary text-white py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<span class="text-uppercase">

Renewable Energy & Connectivity

</span>

<h1 class="display-4 fw-bold mt-3">

Solar & Internet

Solutions

</h1>

<p class="lead mt-4">

Professional solar installations, backup power systems,
internet networking and maintenance services for homes,
businesses and institutions across Kenya.

</p>

<a href="#quote"

class="btn btn-light btn-lg">

Request a Quote

</a>

<a href="#services"

class="btn btn-outline-light btn-lg ms-2">

Our Services

</a>

</div>

<div class="col-lg-6">

<img src="images/solar-installation-banner.jpg"

class="img-fluid rounded shadow"

alt="Solar Installation">

</div>

</div>

</div>

</section>

<!-- ==========================
        SERVICES
=========================== -->

<section class="py-5" id="services">

<div class="container">

<div class="text-center mb-5">

<span class="text-primary fw-bold">

OUR SERVICES

</span>

<h2 class="fw-bold">

What We Offer

</h2>

<p>

Complete solar energy and internet solutions.

</p>

</div>

<div class="row g-4">

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100">

<div class="card-body">

<i class="fas fa-solar-panel fa-3x text-warning mb-3"></i>

<h4>

Solar Installation

</h4>

<p>

Residential and commercial solar power systems.

</p>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100">

<div class="card-body">

<i class="fas fa-battery-full fa-3x text-success mb-3"></i>

<h4>

Backup Batteries

</h4>

<p>

Reliable energy storage for uninterrupted power.

</p>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100">

<div class="card-body">

<i class="fas fa-wifi fa-3x text-primary mb-3"></i>

<h4>

Internet Setup

</h4>

<p>

Wi-Fi, routers, structured cabling and networking.

</p>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card border-0 shadow text-center h-100">

<div class="card-body">

<i class="fas fa-tools fa-3x text-danger mb-3"></i>

<h4>

Maintenance

</h4>

<p>

Repairs, servicing and system upgrades.

</p>

</div>

</div>

</div>

</div>

</div>

</section><!-- ==========================================
        PRODUCTS
=========================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold">
                OUR PRODUCTS
            </span>

            <h2 class="fw-bold">
                High Quality Products
            </h2>

            <p>
                We supply quality equipment from trusted manufacturers.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3">

                <div class="card shadow border-0 h-100">

                    <img src="images/project1.jpg"
                        class="card-img-top"
                        alt="Solar Panel">

                    <div class="card-body text-center">

                        <h4>Solar Panels</h4>

                        <p>

                            High-efficiency solar panels for homes,
                            businesses and institutions.

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card shadow border-0 h-100">

                    <img src="images/inverter.jpg"
                        class="card-img-top"
                        alt="Inverter">

                    <div class="card-body text-center">

                        <h4>Inverters</h4>

                        <p>

                            Reliable pure sine wave and hybrid
                            inverter solutions.

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card shadow border-0 h-100">

                    <img src="images/battery.jpg"
                        class="card-img-top"
                        alt="Battery">

                    <div class="card-body text-center">

                        <h4>Solar Batteries</h4>

                        <p>

                            Long-lasting lithium and AGM batteries
                            for backup power.

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card shadow border-0 h-100">

                    <img src="images/router.jpg"
                        class="card-img-top"
                        alt="Router">

                    <div class="card-body text-center">

                        <h4>Networking</h4>

                        <p>

                            Routers, Wi-Fi systems,
                            switches and accessories.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ==========================================
        WHY CHOOSE US
=========================================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<span class="text-primary fw-bold">

WHY CHOOSE INYAH?

</span>

<h2 class="fw-bold">

Reliable Energy & Internet Solutions

</h2>

</div>

<div class="row g-4">

<div class="col-md-6 col-lg-3">

<div class="feature-box">

<i class="fas fa-award text-warning"></i>

<div>

<h5>

Certified Quality

</h5>

<p>

High quality equipment and workmanship.

</p>

</div>

</div>

</div>

<div class="col-md-6 col-lg-3">

<div class="feature-box">

<i class="fas fa-user-tie text-primary"></i>

<div>

<h5>

Experienced Team

</h5>

<p>

Professional installation technicians.

</p>

</div>

</div>

</div>

<div class="col-md-6 col-lg-3">

<div class="feature-box">

<i class="fas fa-shield-alt text-success"></i>

<div>

<h5>

Warranty Support

</h5>

<p>

Reliable after-sales support.

</p>

</div>

</div>

</div>

<div class="col-md-6 col-lg-3">

<div class="feature-box">

<i class="fas fa-headset text-danger"></i>

<div>

<h5>

Customer Care

</h5>

<p>

Friendly assistance whenever you need help.

</p>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ==========================================
        INSTALLATION PROCESS
=========================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Our Installation Process

</h2>

</div>

<div class="row text-center">

<div class="col-lg-3">

<div class="card shadow border-0 p-4">

<div class="display-5 text-primary fw-bold">

1

</div>

<h4>

Site Visit

</h4>

<p>

We assess your energy and internet requirements.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow border-0 p-4">

<div class="display-5 text-primary fw-bold">

2

</div>

<h4>

Quotation

</h4>

<p>

Receive a clear quotation based on your needs.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow border-0 p-4">

<div class="display-5 text-primary fw-bold">

3

</div>

<h4>

Installation

</h4>

<p>

Professional installation by our experienced team.

</p>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow border-0 p-4">

<div class="display-5 text-primary fw-bold">

4

</div>

<h4>

Support

</h4>

<p>

Testing, maintenance and ongoing customer support.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- ==========================================
        STATISTICS
=========================================== -->

<!-- ==========================================
        PROJECT GALLERY
=========================================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<span class="text-primary fw-bold">

OUR PROJECTS

</span>

<h2 class="fw-bold">

Recent Installations

</h2>

<p>

A few of the solar and internet projects we've completed.

</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<img src="images/project1.jpg"
class="img-fluid rounded shadow"
alt="Project 1">

</div>

<div class="col-lg-4">

<img src="images/project2.jpg"
class="img-fluid rounded shadow"
alt="Project 2">

</div>

<div class="col-lg-4">

<img src="images/project3.jpg"
class="img-fluid rounded shadow"
alt="Project 3">

</div>


</div>

</div>

</section>

<!-- ==========================================
        REQUEST A QUOTE
=========================================== -->

<!-- ==========================================
        REQUEST A QUOTE
=========================================== -->

<section class="py-5 bg-light" id="quote">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card border-0 shadow">

<div class="card-body p-5">


<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success">
    Your quote request has been submitted successfully.
    Our team will contact you soon.
</div>

<?php endif; ?>


<div class="text-center mb-4">

<h2 class="fw-bold">
Request a Free Quote
</h2>

<p>
Tell us about your project and we'll contact you.
</p>

</div>
<form action="submit_solar_quote.php" method="POST">

<div class="row">


<!-- Full Name -->

<div class="col-md-6 mb-3">

<label class="form-label">
Full Name
</label>

<input
type="text"
name="full_name"
class="form-control"
required>

</div>



<!-- Phone -->

<div class="col-md-6 mb-3">

<label class="form-label">
Phone Number
</label>

<input
type="tel"
name="phone"
class="form-control"
required>

</div>



<!-- Email -->

<div class="col-md-6 mb-3">

<label class="form-label">
Email Address
</label>

<input
type="email"
name="email"
class="form-control">

</div>



<!-- Service -->

<div class="col-md-6 mb-3">

<label class="form-label">
Service Needed
</label>


<select 
name="service"
class="form-select"
required>


<option value="">
Select Service
</option>

<option>
Solar Installation
</option>

<option>
Internet Installation
</option>

<option>
Solar Maintenance
</option>

<option>
Network Maintenance
</option>

<option>
Battery Backup
</option>


</select>

</div>



<!-- Message -->

<div class="col-12 mb-4">

<label class="form-label">
Project Description
</label>


<textarea

name="message"

class="form-control"

rows="5"

placeholder="Describe your project..."

required></textarea>


</div>


</div>



<button

type="submit"

name="submit_quote"

class="btn btn-primary btn-lg w-100">

Request Quote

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
=========================================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Frequently Asked Questions

</h2>

</div>

<div class="accordion" id="solarFAQ">

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faqOne">

How long does installation take?

</button>

</h2>

<div
id="faqOne"
class="accordion-collapse collapse show"
data-bs-parent="#solarFAQ">

<div class="accordion-body">

Installation time depends on the project size.
Many residential installations can be completed within one to three days.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faqTwo">

Do you provide maintenance?

</button>

</h2>

<div
id="faqTwo"
class="accordion-collapse collapse"
data-bs-parent="#solarFAQ">

<div class="accordion-body">

Yes. We offer maintenance, inspections,
repairs and system upgrades.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faqThree">

Can I request both solar and internet services?

</button>

</h2>

<div
id="faqThree"
class="accordion-collapse collapse"
data-bs-parent="#solarFAQ">

<div class="accordion-body">

Yes. We provide complete solar and networking
solutions for homes and businesses.

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ==========================================
        CALL TO ACTION
=========================================== -->

<section class="py-5 bg-primary text-white">

<div class="container text-center">

<h2 class="fw-bold">

Ready to Power Your Home or Business?

</h2>

<p>

Talk to our team today for professional
solar and internet solutions.

</p>

<a
href="https://wa.me/<?= htmlspecialchars($site['phone']); ?>"
class="btn btn-success btn-lg">

<i class="fab fa-whatsapp"></i>

Chat on WhatsApp

</a>

</div>

</section>

<!-- ==========================================
        FOOTER
=========================================== -->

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

Reliable Solar • Internet • Energy Solutions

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