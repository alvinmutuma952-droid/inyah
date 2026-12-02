<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$quotes = $conn->query("
SELECT *
FROM solar_quotes
ORDER BY created_at DESC
");

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">

Solar Quote Requests

</h2>

<p class="text-muted">

Manage all customer solar quote requests.

</p>

</div>

</div>

<div class="card shadow-sm">

<div class="card-body">
<div class="table-responsive">

<form action="delete-selected-solar.php" method="POST">

<table id="dataTable" class="table table-hover align-middle">

<thead>

<tr>

<th>
<input type="checkbox" id="checkAll">
</th>

<th>ID</th>

<th>Customer</th>

<th>Phone</th>

<th>Service</th>

<th>Status</th>

<th>Date</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($quote = $quotes->fetch_assoc()): ?>

<tr>

<td>

<input
type="checkbox"
name="selected[]"
value="<?= $quote['id']; ?>"
class="record">

</td>


<td>

<?= $quote['id']; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($quote['fullname']); ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars($quote['email']); ?>

</small>

</td>

<td>

<?= htmlspecialchars($quote['phone']); ?>

</td>

<td>

<?= htmlspecialchars($quote['service']); ?>

</td>

<td>

<?php

if($quote['status']=="Pending"){

echo '<span class="badge bg-warning text-dark">Pending</span>';

}
elseif($quote['status']=="Contacted"){

echo '<span class="badge bg-primary">Contacted</span>';

}
else{

echo '<span class="badge bg-success">Completed</span>';

}

?>

</td>

<td>

<?= date("d M Y",strtotime($quote['created_at'])); ?>

</td>

<td>

<a
href="view-solar.php?id=<?= $quote['id']; ?>"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

</a>

<a
href="contacted-solar.php?id=<?= $quote['id']; ?>"
class="btn btn-primary btn-sm"
onclick="return confirm('Mark as contacted?')">

<i class="fas fa-phone"></i>

</a>

<a
href="complete-solar.php?id=<?= $quote['id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Mark as completed?')">

<i class="fas fa-check"></i>

</a>

<a
href="delete-solar.php?id=<?= $quote['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this quote?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>
<button
type="submit"
class="btn btn-danger mt-3"
onclick="return confirm('Delete selected solar quotes?')">

<i class="fas fa-trash"></i>

Delete Selected

</button>
</form>

</div>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>

<script>

document.getElementById("checkAll").onclick=function(){

document.querySelectorAll(".record").forEach(function(box){

box.checked=this.checked;

});

}

</script>