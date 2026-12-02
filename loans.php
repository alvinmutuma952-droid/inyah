
<?php
session_start();
if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}
require_once "includes/settings.php";
require_once "includes/auth.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
$user_id = $_SESSION['customer_id'];

$name = trim($_POST['name']);
$phone = trim($_POST['phone']);
$email = trim($_POST['email']);
$national_id = trim($_POST['national_id']);
$loan_amount = (float) $_POST['loan_amount'];
$loan_purpose = trim($_POST['loan_purpose']);
$additional_info = trim($_POST['additional_info']);

if($loan_amount <= 0){

die("Invalid loan amount.");

}

$stmt = $conn->prepare("
INSERT INTO loan_applications
(
user_id,
name,
phone,
email,
national_id,
loan_amount,
loan_purpose,
additional_info
)
VALUES (?,?,?,?,?,?,?,?)
");

$user_id = $_SESSION['customer_id'];
$stmt->bind_param(
"issssdss",
$user_id,
$name,
$phone,
$email,
$national_id,
$loan_amount,
$loan_purpose,
$additional_info
);


if($stmt->execute()){

    $stmt->close();

    echo "<script>
    alert('Loan application submitted successfully');
    window.location='loans.php';
    </script>";

}else{

    echo "<script>alert('Something went wrong');</script>";

}


}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Friendly Loans | <?= htmlspecialchars($site['business_name']); ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- ==========================================
            NAVBAR
=========================================== -->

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

<div class="collapse navbar-collapse"
id="navbar">

<ul class="navbar-nav mx-auto">

<li class="nav-item">

<a class="nav-link"
href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link active"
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

<a href="https://wa.me/<?= htmlspecialchars($site['phone']); ?>"

class="btn btn-success">

<i class="fab fa-whatsapp"></i>

WhatsApp

</a>

</div>

</div>

</nav>

<!-- ==========================================
            HERO
=========================================== -->

<section class="bg-primary text-white py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<span class="text-uppercase">

Financial Solutions

</span>

<h1 class="display-4 fw-bold mt-3">

Friendly Loans

Made Simple

</h1>

<p class="lead mt-4">

Get quick, transparent and affordable loans for personal,
business and emergency needs.

Simple application.

Fast approval.

Flexible repayment.

</p>

<a href="#apply"

class="btn btn-light btn-lg mt-3">

Apply Now

</a>

<a href="#calculator"

class="btn btn-outline-light btn-lg mt-3 ms-2">

Loan Calculator

</a>

</div>

<div class="col-lg-6">

<img src="images/loan-banner.jpg"

class="img-fluid rounded shadow">

</div>

</div>

</div>

</section>

<!-- ==========================================
        LOAN PRODUCTS
=========================================== -->

<section class="py-5">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Our Loan Products

</h2>

<p>

Choose a financing option that fits your needs.

</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="card shadow h-100">

<div class="card-body">

<i class="fas fa-user fa-3x text-primary mb-3"></i>

<h4>

Personal Loan

</h4>

<p>

Perfect for school fees,
medical expenses,
rent and emergencies.

</p>

<h5 class="text-primary">

Up to KSh 300,000

</h5>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card shadow h-100">

<div class="card-body">

<i class="fas fa-briefcase fa-3x text-primary mb-3"></i>

<h4>

Business Loan

</h4>

<p>

Grow your business with
flexible financing.

</p>

<h5 class="text-primary">

Up to KSh 1,000,000

</h5>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card shadow h-100">

<div class="card-body">

<i class="fas fa-coins fa-3x text-primary mb-3"></i>

<h4>

Emergency Loan

</h4>

<p>

Fast approval for urgent
financial needs.

</p>

<h5 class="text-primary">

Same Day Approval*

</h5>

</div>

</div>

</div>

</div>

</div>

</section><!-- ==========================================
        WHY CHOOSE OUR LOANS
=========================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold">
                WHY CHOOSE US
            </span>

            <h2 class="fw-bold">
                Fast, Transparent & Reliable Lending
            </h2>

        </div>

        <div class="row g-4">

            <div class="col-lg-3">

                <div class="card shadow border-0 text-center h-100 p-4">

                    <i class="fas fa-bolt fa-3x text-warning mb-3"></i>

                    <h4>Fast Approval</h4>

                    <p>

                        Applications are reviewed quickly to help
                        you receive funds as soon as possible.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card shadow border-0 text-center h-100 p-4">

                    <i class="fas fa-lock fa-3x text-primary mb-3"></i>

                    <h4>Secure</h4>

                    <p>

                        Your personal information is protected and
                        handled confidentially.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card shadow border-0 text-center h-100 p-4">

                    <i class="fas fa-handshake fa-3x text-success mb-3"></i>

                    <h4>Fair Terms</h4>

                    <p>

                        Transparent repayment plans with no hidden
                        charges.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card shadow border-0 text-center h-100 p-4">

                    <i class="fas fa-headset fa-3x text-danger mb-3"></i>

                    <h4>Support</h4>

                    <p>

                        Our customer support team is always ready
                        to assist you.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ==========================================
        LOAN ELIGIBILITY
=========================================== -->

<section class="py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <img src="images/loan-eligibility.jpg"
                    class="img-fluid rounded shadow">

            </div>

            <div class="col-lg-6">

                <h2 class="fw-bold mb-4">

                    Who Can Apply?

                </h2>

                <ul class="list-group list-group-flush">

                    <li class="list-group-item">

                        <i class="fas fa-check-circle text-success me-2"></i>

                        Must be 18 years or older

                    </li>

                    <li class="list-group-item">

                        <i class="fas fa-check-circle text-success me-2"></i>

                        Valid National ID or Passport

                    </li>

                    <li class="list-group-item">

                        <i class="fas fa-check-circle text-success me-2"></i>

                        Active phone number

                    </li>

                    <li class="list-group-item">

                        <i class="fas fa-check-circle text-success me-2"></i>

                        Proof of income or business

                    </li>

                    <li class="list-group-item">

                        <i class="fas fa-check-circle text-success me-2"></i>

                        Guarantor may be required depending on the loan

                    </li>

                </ul>

            </div>

        </div>

    </div>

</section>

<!-- ==========================================
        REQUIRED DOCUMENTS
=========================================== -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                Required Documents

            </h2>

            <p>

                Prepare these documents before applying.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card border-0 shadow h-100 text-center p-4">

                    <i class="fas fa-id-card fa-3x text-primary mb-3"></i>

                    <h4>National ID</h4>

                    <p>

                        Original ID or Passport.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow h-100 text-center p-4">

                    <i class="fas fa-file-invoice fa-3x text-primary mb-3"></i>

                    <h4>Proof of Income</h4>

                    <p>

                        Payslip, bank statement or business records.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow h-100 text-center p-4">

                    <i class="fas fa-users fa-3x text-primary mb-3"></i>

                    <h4>Guarantor</h4>

                    <p>

                        Required for selected loan products.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ==========================================
        HOW IT WORKS
=========================================== -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                How It Works

            </h2>

        </div>

        <div class="row text-center">

            <div class="col-lg-3">

                <div class="card border-0 shadow p-4">

                    <div class="display-5 fw-bold text-primary">

                        1

                    </div>

                    <h4>

                        Apply

                    </h4>

                    <p>

                        Complete the loan application form.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card border-0 shadow p-4">

                    <div class="display-5 fw-bold text-primary">

                        2

                    </div>

                    <h4>

                        Verification

                    </h4>

                    <p>

                        We verify your submitted information.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card border-0 shadow p-4">

                    <div class="display-5 fw-bold text-primary">

                        3

                    </div>

                    <h4>

                        Approval

                    </h4>

                    <p>

                        Receive approval after successful review.

                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="card border-0 shadow p-4">

                    <div class="display-5 fw-bold text-primary">

                        4

                    </div>

                    <h4>

                        Receive Funds

                    </h4>

                    <p>

                        Funds are disbursed to your preferred account.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section><!-- ==========================================
        LOAN CALCULATOR
=========================================== -->

<section class="py-5 bg-light" id="calculator">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold">
                LOAN CALCULATOR
            </span>

            <h2 class="fw-bold">
                Estimate Your Monthly Repayment
            </h2>

            <p class="text-muted">
                Use this calculator to estimate your monthly loan repayment.
            </p>

        </div>

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow border-0">

                    <div class="card-body p-5">

                        <div class="mb-3">

                            <label class="form-label">
                                Loan Amount (KSh)
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="loanAmount"
                                placeholder="100000">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Interest Rate (%)
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="interest"
                                value="12">

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Repayment Period (Months)
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="months"
                                value="12">

                        </div>

                        <button
                            class="btn btn-primary w-100"
                            onclick="calculateLoan()">

                            Calculate Repayment

                        </button>

                        <div class="alert alert-primary mt-4">

                            <h4>

                                Estimated Monthly Payment

                            </h4>

                            <h2 id="monthlyPayment">

                                KSh 0

                            </h2>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ==========================================
        APPLICATION FORM
=========================================== -->

<section class="py-5" id="apply">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Loan Application Form

</h2>

<p>

Fill in your details and our team will contact you.

</p>

</div>

<div class="row justify-content-center">

<div class="col-lg-8">
<form 
method="POST"
action=""
class="shadow p-5 rounded bg-white">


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

<label>National ID</label>

<input
type="text"
name="national_id"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Loan Amount</label>

<input
type="number"
name="loan_amount"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Loan Purpose</label>
<select name="loan_purpose" class="form-select">


<option>Business</option>

<option>Personal</option>

<option>Emergency</option>

<option>Education</option>

<option>Medical</option>

</select>

</div>

<div class="col-12 mb-4">

<label>Additional Information</label>


<textarea
name="additional_info"
class="form-control"
rows="5"></textarea>
</div>

</div>

<button
class="btn btn-primary btn-lg w-100">

Submit Application

</button>

</form>

</div>

</div>

</div>

</section>

<!-- ==========================================
        FAQ
=========================================== -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2>

Frequently Asked Questions

</h2>

</div>

<div class="accordion" id="faq">

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button"
data-bs-toggle="collapse"
data-bs-target="#faq1">

How long does approval take?

</button>

</h2>

<div
id="faq1"
class="accordion-collapse collapse show"
data-bs-parent="#faq">

<div class="accordion-body">

Applications are reviewed as quickly as possible once all required information has been provided.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button collapsed"
data-bs-toggle="collapse"
data-bs-target="#faq2">

Do I need a guarantor?

</button>

</h2>

<div
id="faq2"
class="accordion-collapse collapse"
data-bs-parent="#faq">

<div class="accordion-body">

Some loan products may require a guarantor depending on the amount and assessment.

</div>

</div>

</div>

<div class="accordion-item">

<h2 class="accordion-header">

<button
class="accordion-button collapsed"
data-bs-toggle="collapse"
data-bs-target="#faq3">

Can I repay early?

</button>

</h2>

<div
id="faq3"
class="accordion-collapse collapse"
data-bs-parent="#faq">

<div class="accordion-body">

Please refer to your loan agreement for any early repayment options and applicable terms.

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

Need Financial Assistance?

</h2>

<p>

Speak with our loan officers today.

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

<div class="container text-center">

<p>

© <?php echo date("Y"); ?>

<?= htmlspecialchars($site['business_name']); ?>.

All Rights Reserved.

</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/script.js"></script>

<script>

function calculateLoan(){

let amount = parseFloat(document.getElementById("loanAmount").value);

let rate = parseFloat(document.getElementById("interest").value);

let months = parseFloat(document.getElementById("months").value);

if(isNaN(amount)||isNaN(rate)||isNaN(months)){

document.getElementById("monthlyPayment").innerHTML="Enter valid values";

return;

}

let interest=(amount*(rate/100))/12;

let payment=(amount/months)+interest;

document.getElementById("monthlyPayment").innerHTML=

"KSh "+payment.toLocaleString(undefined,{maximumFractionDigits:2});

}

</script>

</body>

</html>