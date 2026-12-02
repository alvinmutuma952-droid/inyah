<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: solar.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT *
    FROM solar_quotes
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$quote = $stmt->get_result()->fetch_assoc();

if (!$quote) {
    header("Location: solar.php");
    exit;
}

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">Solar Quote Details</h2>

<p class="text-muted">
Review customer request.
</p>

</div>

<a href="solar.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i>
Back
</a>

</div>

<div class="card shadow-sm">

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">
<strong>Full Name</strong>
<p><?= htmlspecialchars($quote['fullname']); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Phone</strong>
<p><?= htmlspecialchars($quote['phone']); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Email</strong>
<p><?= htmlspecialchars($quote['email']); ?></p>
</div>

<div class="col-md-6 mb-3">
<strong>Requested Service</strong>
<p><?= htmlspecialchars($quote['service']); ?></p>
</div>

<div class="col-md-12 mb-3">
<strong>Message</strong>

<div class="border rounded p-3 bg-light">

<?= nl2br(htmlspecialchars($quote['message'])); ?>

</div>

</div>

<div class="col-md-6 mb-3">

<strong>Status</strong><br>

<?php

if($quote['status']=="Pending"){

echo '<span class="badge bg-warning text-dark fs-6">Pending</span>';

}
elseif($quote['status']=="Contacted"){

echo '<span class="badge bg-primary fs-6">Contacted</span>';

}
else{

echo '<span class="badge bg-success fs-6">Completed</span>';

}

?>

</div>

<div class="col-md-6 mb-3">

<strong>Date Submitted</strong>

<p><?= date("d M Y h:i A",strtotime($quote['created_at'])); ?></p>

</div>

</div>

<hr>

<div class="d-flex gap-2">

<a
href="contacted-solar.php?id=<?= $quote['id']; ?>"
class="btn btn-primary">

<i class="fas fa-phone"></i>

Mark Contacted

</a>

<a
href="complete-solar.php?id=<?= $quote['id']; ?>"
class="btn btn-success">

<i class="fas fa-check"></i>

Mark Completed

</a>

<a
href="delete-solar.php?id=<?= $quote['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Delete this quote?')">

<i class="fas fa-trash"></i>

Delete

</a>

</div>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>