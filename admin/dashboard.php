<?php
session_start();

require_once "includes/auth.php";
require_once "includes/db.php";


// Total Loans
$loanCount = $conn->query("
SELECT COUNT(*) AS total 
FROM loan_applications
")->fetch_assoc()['total'];


// Total Bikes
$bikeCount = $conn->query("
SELECT COUNT(*) AS total 
FROM motorbikes
")->fetch_assoc()['total'];


// Total Solar Requests
$solarCount = $conn->query("
SELECT COUNT(*) AS total 
FROM solar_quotes
")->fetch_assoc()['total'];


// Total Messages
$messageCount = $conn->query("
SELECT COUNT(*) AS total 
FROM messages
")->fetch_assoc()['total'];

?>
<?php

// ==========================
// Dashboard Statistics
// ==========================

// Total Motorbikes
$result = $conn->query("SELECT COUNT(*) AS total FROM motorbikes");
$totalBikes = $result->fetch_assoc()['total'];

// Total Loans
$result = $conn->query("SELECT COUNT(*) AS total FROM loan_applications");
$totalLoans = $result->fetch_assoc()['total'];

// Total Solar Quotes
$result = $conn->query("SELECT COUNT(*) AS total FROM solar_quotes");
$totalSolar = $result->fetch_assoc()['total'];

// Total Contact Messages
$result = $conn->query("SELECT COUNT(*) AS total FROM contact_messages");
$totalMessages = $result->fetch_assoc()['total'];

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

    <!-- Welcome -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">Dashboard</h2>

            <p class="text-muted">
                Welcome back,
                <strong><?= htmlspecialchars($_SESSION['admin_name']); ?></strong>.
                Here's what's happening at INYAH Solutions.
            </p>

        </div>

        <div class="text-end">

            <small class="text-muted">
                <?= date("l, d M Y"); ?>
            </small>

            <br>

            <strong>
                <?= date("h:i A"); ?>
            </strong>

        </div>

    </div>

    <!-- Statistics Cards -->

    <div class="row g-4">

        <!-- Motorbikes -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card bg-primary">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small>Total Motorbikes</small>

                        <h2><?= $totalBikes; ?></h2>

                    </div>

                    <i class="fas fa-motorcycle fa-3x"></i>

                </div>

            </div>

        </div>

        <!-- Loans -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card bg-success">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small>Loan Applications</small>

                        <h2><?= $totalLoans; ?></h2>

                    </div>

                    <i class="fas fa-wallet fa-3x"></i>

                </div>

            </div>

        </div>

        <!-- Solar -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card bg-warning text-dark">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small>Solar Quotes</small>

                        <h2><?= $totalSolar; ?></h2>

                    </div>

                    <i class="fas fa-solar-panel fa-3x"></i>

                </div>

            </div>

        </div>

        <!-- Messages -->

        <div class="col-lg-3 col-md-6">

            <div class="stat-card bg-danger">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small>Messages</small>

                        <h2><?= $totalMessages; ?></h2>

                    </div>

                    <i class="fas fa-envelope fa-3x"></i>

                </div>

            </div>

        </div>

</div>

   <!-- Latest Motorbikes -->
    <div class="row mt-4">

    <!-- Monthly Activity LEFT -->
    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-body">

                <h5 class="fw-bold">
                    Monthly Activity
                </h5>

                <canvas id="monthlyChart"></canvas>

            </div>

        </div>

    </div>


    <!-- Business Overview RIGHT -->
    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-body">

                <h5 class="fw-bold">
                    Business Overview
                </h5>

                <canvas id="businessChart"></canvas>

            </div>

        </div>

    </div>

</div>

<?php

$bikes = $conn->query("
SELECT *
FROM motorbikes
ORDER BY id DESC
LIMIT 5
");

?>

<div class="row mt-4">

    <div class="col-12">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    <i class="fas fa-motorcycle text-primary"></i>

                    Latest Motorbikes

                </h5>

                <a href="bikes.php" class="btn btn-primary btn-sm">

                    View All

                </a>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Make</th>

                                <th>Model</th>

                                <th>Price</th>

                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

<?php

while($bike = $bikes->fetch_assoc()):

?>

<tr>

<td>

<?= $bike['id']; ?>

</td>

<td>

<?= htmlspecialchars($bike['make']); ?>

</td>

<td>

<?= htmlspecialchars($bike['model']); ?>

</td>

<td>

KSh <?= number_format($bike['price']); ?>

</td>

<td>

<?php

if($bike['status']=="Available"){

echo '<span class="badge bg-success">Available</span>';

}

elseif($bike['status']=="Sold"){

echo '<span class="badge bg-danger">Sold</span>';

}

else{

echo '<span class="badge bg-warning text-dark">'.$bike['status'].'</span>';

}

?>

</td>

</tr>

<?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div> 

</div>
<!-- Recent Loan Applications -->

<?php

$loans = $conn->query("
SELECT *
FROM loan_applications
ORDER BY id DESC
LIMIT 5
");

?>

<div class="row mt-4">

    <div class="col-12">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    <i class="fas fa-wallet text-success"></i>

                    Recent Loan Applications

                </h5>

                <a href="loans.php" class="btn btn-success btn-sm">

                    View All

                </a>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>Name</th>

                                <th>Phone</th>

                                <th>Amount</th>

                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

<?php while($loan = $loans->fetch_assoc()): ?>

<tr>

<td>

<?= htmlspecialchars($loan['name']); ?>

</td>

<td>

<?= htmlspecialchars($loan['phone']); ?>

</td>

<td>

KSh <?= number_format($loan['loan_amount']); ?>

</td>

<td>

<?php

$status = $loan['status'];

if($status=="Approved"){

echo '<span class="badge bg-success">Approved</span>';

}

elseif($status=="Rejected"){

echo '<span class="badge bg-danger">Rejected</span>';

}

else{

echo '<span class="badge bg-warning text-dark">Pending</span>';

}

?>

</td>

</tr>

<?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- =========================================
     Recent Solar Quote Requests
========================================= -->

<?php

$solar = $conn->query("
    SELECT *
    FROM solar_quotes
    ORDER BY id DESC
    LIMIT 5
");

?>

<div class="row mt-4">

    <div class="col-12">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    <i class="fas fa-solar-panel text-warning"></i>

                    Recent Solar Quote Requests

                </h5>

                <a href="solar.php" class="btn btn-warning btn-sm">

                    View All

                </a>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>Name</th>

                                <th>Phone</th>

                                <th>Location</th>

                                <th>Service</th>

                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

<?php while($quote = $solar->fetch_assoc()): ?>

<tr>

    <td><?= htmlspecialchars($quote['fullname']); ?></td>

    <td><?= htmlspecialchars($quote['phone']); ?></td>

    

    <td><?= htmlspecialchars($quote['service']); ?></td>

    <td>

<?php

$status = $quote['status'];

if($status=="Completed"){

    echo '<span class="badge bg-success">Completed</span>';

}
elseif($status=="Cancelled"){

    echo '<span class="badge bg-danger">Cancelled</span>';

}
else{

    echo '<span class="badge bg-warning text-dark">Pending</span>';

}

?>

    </td>

</tr>

<?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- =====================================
     Recent Contact Messages
===================================== -->

<?php

$messages = $conn->query("
    SELECT *
    FROM contact_messages
    ORDER BY id DESC
    LIMIT 5
");

?>

<div class="row mt-4">

    <div class="col-12">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    <i class="fas fa-envelope text-danger"></i>

                    Recent Contact Messages

                </h5>

                <a href="contacts.php" class="btn btn-danger btn-sm">

                    View All

                </a>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>Name</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Date</th>

                            </tr>

                        </thead>

                        <tbody>

<?php while($message = $messages->fetch_assoc()): ?>

<tr>

<td>

<?= htmlspecialchars($message['fullname']); ?>

</td>

<td>

<?= htmlspecialchars($message['phone']); ?>

</td>

<td>

<?= htmlspecialchars($message['subject']); ?>

</td>

<td>

<?php

if($message['is_read'] == 1){

    echo '<span class="badge bg-success">Read</span>';

}else{

    echo '<span class="badge bg-warning text-dark">Unread</span>';

}

?>

</td>

<td>

<?= date("d M Y", strtotime($message['created_at'])); ?>

</td>

</tr>

<?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('businessChart');
const monthly = document.getElementById('monthlyChart');

new Chart(monthly, {

type:'line',

data:{

labels:[
'Jan',
'Feb',
'Mar',
'Apr',
'May',
'Jun'
],

datasets:[{

label:'Requests',

data:[
5,
8,
12,
15,
20,
25
],

borderWidth:2

}]

}

});


new Chart(ctx, {

type: 'bar',

data: {

labels: [

'Loans',

'Motorbikes',

'Solar Quotes',

'Messages'

],

datasets:[{

label:'Total',

data:[

<?= $loanCount ?>,
<?= $bikeCount ?>,
<?= $solarCount ?>,
<?= $messageCount ?>

],

backgroundColor:[

'#198754',
'#0d6efd',
'#ffc107',
'#dc3545'

],

borderWidth:1

}]

},


options: {

responsive:true,


scales: {

y: {

beginAtZero:true

}

}

}


});


</script>

<?php
require_once "includes/footer.php";
?>