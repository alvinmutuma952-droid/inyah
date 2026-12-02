<?php

require_once "includes/settings.php";
require_once "includes/auth.php";
$featuredBikes = $conn->query("
SELECT *
FROM motorbikes
ORDER BY created_at DESC
LIMIT 3
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($site['business_name']); ?> | Financial • Energy • Mobility Solutions</title>

    <meta name="description"
        content="<?= htmlspecialchars($site['business_name']); ?> offers Friendly Loans, Solar & Internet Installation, and Quality Motorbike Sales in Kenya.">

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Custom CSS -->

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!--==============================
        NAVIGATION
================================-->

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">

        <!-- Logo -->

       <a class="navbar-brand" href="index.php">

    <img src="<?= $logo; ?>" alt="<?= htmlspecialchars($site['business_name']); ?>">

    <div>
<h5>
<?= htmlspecialchars($site['business_name']); ?>
</h5>

    </div>

</a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
            id="navbar">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">

                    <a class="nav-link active"
                        href="index.php">

                        Home

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                        href="loans.php">

                        Friendly Loans

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                        href="solar.php">

                        Solar & Internet

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                        href="motorbikes.php">

                        Motorbikes

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                        href="about.php">

                        About Us

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                        href="contact.php">

                        Contact

                    </a>

                </li>
                <li>
    <a class="nav-link" href="logout.php">
        <i class="fas fa-sign-out-alt me-2"></i>
        Logout
    </a>
</li>

            </ul>

            <a href="https://wa.me/254745742322"
                target="_blank"
                class="btn btn-success px-4">

                <i class="fab fa-whatsapp me-2"></i>

                WhatsApp Us

            </a>

        </div>

    </div>

</nav>

<!--==============================
        HERO SECTION
================================-->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<!-- LEFT -->

<div class="col-lg-6">

<span class="hero-top-text">

FINANCIAL • ENERGY • MOBILITY SOLUTIONS

</span>

<h1 class="display-3 fw-bold mt-3">

Solutions That Move

<span class="text-primary">

Your Business

</span>

Forward

</h1>

<p class="lead mt-4">

From accessible financing to reliable solar installations,
internet connectivity and quality second-hand motorbikes,
<?= htmlspecialchars($site['business_name']); ?>helps individuals and businesses move
forward with confidence.

</p>

<div class="mt-5">

<a href="#services"
class="btn btn-primary btn-lg px-5 me-3">

Explore Services

<i class="fas fa-arrow-right ms-2"></i>

</a>

<a href="contact.php"
class="btn btn-outline-primary btn-lg px-5">

Contact Us

</a>

</div>

<div class="row mt-5">

<div class="col-md-4">

<div class="hero-feature">

<i class="fas fa-check-circle text-primary"></i>

Trusted

</div>

</div>

<div class="col-md-4">

<div class="hero-feature">

<i class="fas fa-check-circle text-primary"></i>

Reliable

</div>

</div>

<div class="col-md-4">

<div class="hero-feature">

<i class="fas fa-check-circle text-primary"></i>

Customer Focused

</div>

</div>

</div>

</div>

<!-- RIGHT -->

<!-- Hero Right Side -->

<div class="col-lg-6">

    <div class="hero-slanted">

        <!-- Friendly Loans -->

        <div class="slant-card loan">

            <img src="images/loan.jpg" alt="Friendly Loans">

            <div class="hero-overlay">

                <div class="hero-icon">
                    <i class="fas fa-wallet"></i>
                </div>

                <h3>Friendly Loans</h3>

                <p>Your goals. Our support.</p>

                <a href="loans.php">
                    Explore <i class="fas fa-arrow-right"></i>
                </a>

            </div>

        </div>

        <!-- Solar -->

        <div class="slant-card solar">

            <img src="images/solar.jpg" alt="Solar">

            <div class="hero-overlay">

                <div class="hero-icon">
                    <i class="fas fa-solar-panel"></i>
                </div>

                <h3>Solar & Internet</h3>

                <p>Clean energy. Better connectivity.</p>

                <a href="solar.php">
                    Explore <i class="fas fa-arrow-right"></i>
                </a>

            </div>

        </div>

        <!-- Motorbikes -->

        <div class="slant-card bike">

            <img src="images/bike.jpg" alt="Motorbikes">

            <div class="hero-overlay">

                <div class="hero-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>

                <h3>Motorbikes</h3>

                <p>Reliable rides. Great value.</p>

                <a href="motorbikes.php">
                    Explore <i class="fas fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

</div>
<!-- ==========================================
        WHAT WE DO
=========================================== -->

<section class="py-5 bg-light" id="services">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold text-uppercase">
                What We Do
            </span>

            <h2 class="fw-bold mt-2">
                Complete Solutions Under One Roof
            </h2>

            <p class="text-muted">
                <?= htmlspecialchars($site['business_name']); ?> provides financial services, clean energy,
                internet connectivity and affordable motorbike solutions
                across Kenya.
            </p>

        </div>

        <div class="row g-4">

            <!-- Loans -->

            <div class="col-lg-4">

                <div class="service-card h-100 shadow-sm">

                    <img src="images/loan.jpg"
                        class="img-fluid rounded-top"
                        alt="Loans">

                    <div class="p-4">

                        <div class="icon-circle bg-primary">

                            <i class="fas fa-wallet"></i>

                        </div>

                        <h3 class="mt-3">
                            Friendly Loans
                        </h3>

                        <p class="text-muted">

                            Access quick and transparent financing for
                            personal and business needs with flexible
                            repayment options.

                        </p>

                        <ul class="service-list">

                            <li>
                                <i class="fas fa-check"></i>
                                Personal Loans
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Business Loans
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Flexible Repayment
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Fast Approval
                            </li>

                        </ul>

                        <a href="loans.php"
                            class="btn btn-primary mt-3">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

            <!-- Solar -->

            <div class="col-lg-4">

                <div class="service-card h-100 shadow-sm">

                    <img src="images/solar.jpg"
                        class="img-fluid rounded-top"
                        alt="Solar">

                    <div class="p-4">

                        <div class="icon-circle bg-warning">

                            <i class="fas fa-solar-panel"></i>

                        </div>

                        <h3 class="mt-3">

                            Solar & Internet

                        </h3>

                        <p class="text-muted">

                            Reliable solar energy and networking
                            solutions for homes, businesses and
                            institutions.

                        </p>

                        <ul class="service-list">

                            <li>
                                <i class="fas fa-check"></i>
                                Solar Installation
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Inverters
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Batteries
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Internet Installation
                            </li>

                        </ul>

                        <a href="solar.php"
                            class="btn btn-primary mt-3">

                            Learn More

                        </a>

                    </div>

                </div>

            </div>

            <!-- Motorbikes -->

            <div class="col-lg-4">

                <div class="service-card h-100 shadow-sm">

                    <img src="images/bike.jpg"
                        class="img-fluid rounded-top"
                        alt="Motorbike">

                    <div class="p-4">

                        <div class="icon-circle bg-success">

                            <i class="fas fa-motorcycle"></i>

                        </div>

                        <h3 class="mt-3">

                            Motorbikes

                        </h3>

                        <p class="text-muted">

                            Browse affordable, inspected and quality
                            second-hand motorcycles with financing
                            options available.

                        </p>

                        <ul class="service-list">

                            <li>
                                <i class="fas fa-check"></i>
                                Boxer
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                TVS
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Bajaj
                            </li>

                            <li>
                                <i class="fas fa-check"></i>
                                Honda
                            </li>

                        </ul>

                        <a href="motorbikes.php"
                            class="btn btn-primary mt-3">

                            View Inventory

                        </a>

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

        <div class="row align-items-center">

            <div class="col-lg-6">

                <img src="images/team.jpg"
                    class="img-fluid rounded shadow">

            </div>

            <div class="col-lg-6">

                <span class="text-primary fw-bold">
                    WHY CHOOSE US
                </span>

                <h2 class="fw-bold mt-3">

                    Helping You Move Forward With Confidence

                </h2>

                <p class="text-muted mt-3">

                    At <?= htmlspecialchars($site['business_name']); ?> we combine financial support,
                    clean energy and mobility services under one trusted
                    company. We focus on professionalism, transparency
                    and customer satisfaction.

                </p>

                <div class="row mt-4">

                    <div class="col-md-6 mb-3">

                        <div class="feature-box">

                            <i class="fas fa-handshake text-primary"></i>

                            <div>

                                <h5>

                                    Trusted Service

                                </h5>

                                <p>

                                    Honest and transparent.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="feature-box">

                            <i class="fas fa-bolt text-warning"></i>

                            <div>

                                <h5>

                                    Fast Delivery

                                </h5>

                                <p>

                                    Quick response time.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="feature-box">

                            <i class="fas fa-user-shield text-success"></i>

                            <div>

                                <h5>

                                    Reliable Team

                                </h5>

                                <p>

                                    Qualified professionals.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="feature-box">

                            <i class="fas fa-headset text-danger"></i>

                            <div>

                                <h5>

                                    Customer Support

                                </h5>

                                <p>

                                    Always available.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <a href="about.php"
                    class="btn btn-primary mt-3">

                    Learn More About Us

                </a>

            </div>

        </div>

    </div>

</section><!-- ==========================================
        COMPANY STATISTICS
=========================================== -->


<!deleted Statistics>
<!-- ==========================================
        FEATURED MOTORBIKES
=========================================== -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold">
                FEATURED BIKES
            </span>

            <h2 class="fw-bold">
                Recently Added Motorbikes
            </h2>

        </div>

        <div class="row g-4">
        <div class="row g-4">

<?php while($bike = $featuredBikes->fetch_assoc()): ?>

<?php

$image = $conn->query("
SELECT image
FROM bike_images
WHERE bike_id=".$bike['id']."
ORDER BY featured DESC,id ASC
LIMIT 1
")->fetch_assoc();

?>

<div class="col-lg-4 col-md-6">

<div class="card shadow border-0 h-100">

<?php if($image): ?>

<img
src="uploads/bikes/<?= htmlspecialchars($image['image']); ?>"
class="card-img-top"
style="height:250px;object-fit:cover;"
alt="<?= htmlspecialchars($bike['make'].' '.$bike['model']); ?>">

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

<p><strong>Year:</strong> <?= $bike['bike_year']; ?></p>

<p><strong>Mileage:</strong> <?= number_format($bike['mileage']); ?> km</p>

<h4 class="text-primary">
    KSh <?= number_format($bike['price']); ?>
</h4>



<?php

$badge="success";

if($bike['status']=="Reserved"){
    $badge="warning";
}elseif($bike['status']=="Sold"){
    $badge="danger";
}

?>
<div class="d-flex justify-content-between align-items-center mt-3">

    <span class="badge bg-<?= $badge; ?>">
        <?= htmlspecialchars($bike['status']); ?>
    </span>

    <a href="motorbikes.php#bike<?= $bike['id']; ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-eye"></i> View Details
    </a>

</div>


</div>

</div>

</div>

<?php endwhile; ?>

</div>

            
        </div>

    </div>

</section>

<!-- ==========================================
        RECENT SOLAR PROJECTS
=========================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold">
                OUR WORK
            </span>

            <h2 class="fw-bold">

                Recent Solar Installations

            </h2>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <img src="images/project1.jpg"
                    class="img-fluid rounded shadow">

            </div>

            <div class="col-md-4">

                <img src="images/project2.jpg"
                    class="img-fluid rounded shadow">

            

        </div>
        <div class="col-md-4">

                <img src="images/project3.jpg"
                    class="img-fluid rounded shadow">

            </div>

    </div>

</section>

<!-- ==========================================
        TESTIMONIALS
=========================================== -->

<!deleted the testimonial section kawarm

<!-- ==========================================
        CALL TO ACTION
=========================================== -->

<section class="py-5 bg-dark text-white">

    <div class="container text-center">

        <h2 class="fw-bold">

            Ready to Get Started?

        </h2>

        <p class="mt-3">

            Whether you need financing, solar installation,
            internet connectivity or a quality motorbike,
            <?= htmlspecialchars($site['business_name']); ?> is ready to help.

        </p>

        <a href="contact.php"
            class="btn btn-primary btn-lg mt-3">

            Contact Us Today

        </a>

        <a href="https://wa.me/254745742322"
            class="btn btn-success btn-lg mt-3 ms-2">

            <i class="fab fa-whatsapp"></i>

            WhatsApp

        </a>

    </div>

</section>

<!-- ==========================================
        NEWSLETTER
========================================== -->

<! I deleted this section >

<!-- ==========================================
        FOOTER
========================================== -->

<footer class="bg-dark text-white pt-5">

    <div class="container">

        <div class="row">

            <!-- Company -->

            <div class="col-lg-4 mb-4">

                <h3 class="fw-bold">

                    <?= htmlspecialchars($site['business_name']); ?>

                </h3>

                <p>

                    We provide trusted financial services,
                    solar & internet installation,
                    and quality second-hand motorbikes
                    across Kenya.

                </p>

                <div class="mt-4">

                   <a href="<?= htmlspecialchars($site['facebook']); ?>" target="_blank">
    <i class="fab fa-facebook-f"></i>
</a>

                    <a href="#" class="text-white me-3">

                        <i class="fab fa-instagram fa-lg"></i>

                    </a>

                    <a href="#" class="text-white me-3">

                        <i class="fab fa-linkedin fa-lg"></i>

                    </a>

                    <a href="#" class="text-white">

                        <i class="fab fa-x-twitter fa-lg"></i>

                    </a>

                </div>

            </div>

            <!-- Services -->

            <div class="col-lg-2 mb-4">

                <h5>

                    Services

                </h5>

                <ul class="list-unstyled">

                    <li>

                        <a href="loans.php"
                            class="text-white text-decoration-none">

                            Friendly Loans

                        </a>

                    </li>

                    <li>

                        <a href="solar.php"
                            class="text-white text-decoration-none">

                            Solar

                        </a>

                    </li>

                    <li>

                        <a href="solar.php"
                            class="text-white text-decoration-none">

                            Internet

                        </a>

                    </li>

                    <li>

                        <a href="motorbikes.php"
                            class="text-white text-decoration-none">

                            Motorbikes

                        </a>

                    </li>
                    <li>
    <a class="nav-link" href="logout.php">
        <i class="fas fa-sign-out-alt me-2"></i>
        Logout
    </a>
</li>

                </ul>

            </div>

            <!-- Quick Links -->

            <div class="col-lg-2 mb-4">

                <h5>

                    Quick Links

                </h5>

                <ul class="list-unstyled">

                    <li>

                        <a href="index.php"
                            class="text-white text-decoration-none">

                            Home

                        </a>

                    </li>

                    <li>

                        <a href="about.php"
                            class="text-white text-decoration-none">

                            About

                        </a>

                    </li>

                    <li>

                        <a href="contact.php"
                            class="text-white text-decoration-none">

                            Contact

                        </a>

                    </li>

                </ul>

            </div>

            <!-- Contact -->

            <div class="col-lg-4 mb-4">

                <h5>

                    Contact Information

                </h5>

                <p>

                    <i class="fas fa-map-marker-alt text-primary me-2"></i>

                  <?= nl2br(htmlspecialchars($site['address'])); ?>

                </p>

                <p>

                    <i class="fas fa-phone text-primary me-2"></i>

                    <?= htmlspecialchars($site['phone']); ?>

                </p>

                <p>

                    <i class="fas fa-envelope text-primary me-2"></i>

                   <?= htmlspecialchars($site['email']); ?>

                </p>

                <a href="https://wa.me/254745742322"
                    class="btn btn-success">

                    <i class="fab fa-whatsapp"></i>

                    Chat on WhatsApp

                </a>

            </div>

        </div>

        <hr class="border-secondary">

        <div class="row">

            <div class="col-md-6">

                <p>

                    © <?php echo date("Y"); ?>

                    <?= htmlspecialchars($site['business_name']); ?>

                    All Rights Reserved.

                </p>

            </div>

            <div class="col-md-6 text-md-end">

                <p>

                    Designed by

                    <strong>

                     <?= htmlspecialchars($site['business_name']); ?>

                    </strong>

                </p>

            </div>

        </div>

    </div>

</footer>

<!-- WhatsApp Floating Button -->

<a href="https://wa.me/254745742322"
    class="whatsapp-float"
    target="_blank">

    <i class="fab fa-whatsapp"></i>

</a>

<!-- Back To Top -->

<button id="topBtn">

    <i class="fas fa-arrow-up"></i>

</button>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->

<script src="js/script.js"></script>

</body>

</html>