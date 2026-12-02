
<?php
require_once "includes/settings.php";
require_once "includes/auth.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us | <?= htmlspecialchars($site['business_name']); ?></title>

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
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="contact.php">Contact</a>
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

<!--==========================
        HERO
===========================-->

<section class="bg-primary text-white py-5">

<div class="container text-center">

<span class="text-uppercase">

Get In Touch

</span>

<h1 class="display-4 fw-bold mt-3">

We're Here To Help

</h1>

<p class="lead">

Need a loan, solar installation or a quality motorbike?

Contact our friendly team today.

</p>

</div>

</section>

<!--==========================
    CONTACT INFORMATION
===========================-->

<section class="py-5">

<div class="container">

<div class="row g-4">

<div class="col-lg-4">

<div class="card border-0 shadow text-center p-4 h-100">

<i class="fas fa-phone fa-3x text-primary mb-3"></i>

<h4>Phone</h4>

<p><?= htmlspecialchars($site['phone']); ?></p>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow text-center p-4 h-100">

<i class="fas fa-envelope fa-3x text-primary mb-3"></i>

<h4>Email</h4>

<p><?= htmlspecialchars($site['email']); ?></p>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow text-center p-4 h-100">

<i class="fas fa-location-dot fa-3x text-primary mb-3"></i>

<h4>Location</h4>

<p><?= nl2br(htmlspecialchars($site['address'])); ?></p>

</div>

</div>

</div>

</div>

</section>
<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success">

Your message has been sent successfully.
We will contact you soon.

</div>

<?php endif; ?>

<!--==========================
    CONTACT FORM
===========================-->

<section class="py-5 bg-light">

<div class="container">

<div class="row">

<div class="col-lg-7">

<h2 class="fw-bold mb-4">

Send Us a Message

</h2>

<form action="send_message.php" method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label>Full Name</label>
<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Phone Number</label>
<input
type="tel"
name="phone"
class="form-control"
required>


</div>

<div class="col-md-6 mb-3">

<label>Email</label>
<input
type="email"
name="email"
class="form-control">


</div>

<div class="col-md-6 mb-3">

<label>Subject</label>
<select name="subject" class="form-select">

<option>Friendly Loans</option>

<option>Solar Installation</option>

<option>Internet Installation</option>

<option>Motorbike Sales</option>

<option>General Inquiry</option>

</select>

</div>

<div class="col-12 mb-4">

<label>Message</label>
<textarea
name="message"
class="form-control"
rows="6"></textarea>

</div>

</div>
<button
type="submit"
name="send"
class="btn btn-primary btn-lg">

Send Message

</button>

</form>

</div>

<div class="col-lg-5">

<div class="card shadow border-0 p-4">

<h3>

Business Hours

</h3>

<hr>

<p>

<strong>Monday - Friday</strong>

<br>

8:00 AM - 5:00 PM

</p>

<p>

<strong>Saturday</strong>

<br>

8:00 AM - 1:00 PM

</p>

<p>

<strong>Sunday</strong>

<br>

Closed

</p>

<hr>

<h5>

Follow Us

</h5>

<div class="mt-3">
<a href="<?= htmlspecialchars($site['facebook']); ?>" target="_blank">
    <i class="fab fa-facebook-f"></i>
</a>

<a href="#" class="me-3 fs-3 text-danger">

<i class="fab fa-instagram"></i>

</a>

<a href="#" class="me-3 fs-3 text-success">

<i class="fab fa-whatsapp"></i>

</a>

<a href="#" class="fs-3 text-dark">

<i class="fab fa-linkedin"></i>

</a>

</div>

</div>

</div>

</div>

</div>

</section><!-- ==========================================
        GOOGLE MAP
========================================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<span class="text-primary fw-bold">

OUR LOCATION

</span>

<h2 class="fw-bold">

Visit Our Office

</h2>

<p>

We welcome you to visit our offices during business hours.

</p>

</div>

<div class="ratio ratio-21x9 shadow rounded">

<iframe
src="https://www.google.com/maps?q=<?= nl2br(htmlspecialchars($site['address'])); ?>&output=embed"
style="border:0;"
allowfullscreen=""
loading="lazy">
</iframe>

</div>

</div>

</section>

<!-- ==========================================
        FAQ
========================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Frequently Asked Questions

</h2>

</div>

<div class="accordion" id="contactFAQ">

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq1">

How quickly do you respond?

</button>

</h2>

<div
id="faq1"
class="accordion-collapse collapse show"
data-bs-parent="#contactFAQ">

<div class="accordion-body">

We aim to respond to all inquiries as soon as possible during business hours.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq2">

Can I request multiple services?

</button>

</h2>

<div
id="faq2"
class="accordion-collapse collapse"
data-bs-parent="#contactFAQ">

<div class="accordion-body">

Yes. You can contact us for loans, solar installation,
internet services and motorbike sales.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq3">

Do you offer support after purchase?

</button>

</h2>

<div
id="faq3"
class="accordion-collapse collapse"
data-bs-parent="#contactFAQ">

<div class="accordion-body">

Yes. We continue to support our customers after the sale or installation.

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

Let's Talk

</h2>

<p>

Whether you need financing, solar installation,
internet services or a quality motorbike,
our team is ready to help.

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
========================================== -->

<footer class="bg-dark text-white pt-5">

<div class="container">

<div class="row">

<div class="col-lg-4 mb-4">

<h4 class="fw-bold">

<?= htmlspecialchars($site['business_name']); ?>

</h4>

<p>

Providing trusted financial services,
solar & internet solutions,
and quality second-hand motorbikes
across Kenya.

</p>

</div>

<div class="col-lg-4 mb-4">

<h5>

Quick Links

</h5>

<ul class="list-unstyled">

<li><a href="index.php" class="text-white text-decoration-none">Home</a></li>

<li><a href="about.php" class="text-white text-decoration-none">About</a></li>

<li><a href="loans.php" class="text-white text-decoration-none">Loans</a></li>

<li><a href="solar.php" class="text-white text-decoration-none">Solar</a></li>

<li><a href="motorbikes.php" class="text-white text-decoration-none">Motorbikes</a></li>

</ul>

</div>

<div class="col-lg-4 mb-4">

<h5>

Contact Info

</h5>

<p>

<i class="fas fa-phone me-2"></i>

<?= htmlspecialchars($site['phone']); ?>

</p>

<p>

<i class="fas fa-envelope me-2"></i>

<?= htmlspecialchars($site['email']); ?>

</p>

<p>

<i class="fas fa-location-dot me-2"></i>

<?= nl2br(htmlspecialchars($site['address'])); ?>

</p>

</div>

</div>

<hr class="border-light">

<div class="text-center pb-3">

<p class="mb-0">

© <?php echo date("Y"); ?>

<?= htmlspecialchars($site['business_name']); ?>

All Rights Reserved.

</p>

</div>

</div>

</footer>

<!-- WhatsApp Floating Button -->

<a
href="https://wa.me/<?= htmlspecialchars($site['phone']); ?>"
class="whatsapp-float">

<i class="fab fa-whatsapp"></i>

</a>

<!-- Back To Top -->

<button id="topBtn">

<i class="fas fa-arrow-up"></i>

</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/script.js"></script>

</body>

</html>