<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";


$messages = $conn->query("
    SELECT *
    FROM messages
    ORDER BY created_at DESC
");


?>


<?php

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>


<div class="container-fluid">


<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">
Customer Messages
</h2>


<span class="badge bg-primary">

<?= $messages->num_rows; ?> Messages

</span>


</div>



<div class="card shadow border-0">

<div class="card-body">
<div class="table-responsive">

<form action="delete-selected-messages.php" method="POST">

<table id="dataTable" class="table table-hover">

<thead class="table-dark">

<tr>

<th>
<input type="checkbox" id="checkAll">
</th>

<th>#</th>

<th>Name</th>

<th>Phone</th>

<th>Email</th>

<th>Subject</th>

<th>Date</th>

<th>Action</th>

</tr>

</thead>





<tbody>


<?php $count = 1; ?>


<?php while($msg = $messages->fetch_assoc()): ?>

<tr>

<td>

<input
type="checkbox"
name="selected[]"
value="<?= $msg['id']; ?>"
class="record">

</td>


<td>
<?= $count++; ?>
</td>



<td>
<?= htmlspecialchars($msg['name']); ?>
</td>


<td>
<?= htmlspecialchars($msg['phone']); ?>
</td>


<td>
<?= htmlspecialchars($msg['email']); ?>
</td>


<td>
<?= htmlspecialchars($msg['subject']); ?>
</td>


<td>

<?= !empty($msg['created_at']) ? date("d M Y", strtotime($msg['created_at'])) : '-'; ?>

</td>


<td>


<button 
class="btn btn-primary btn-sm"
data-bs-toggle="modal"
data-bs-target="#message<?= $msg['id']; ?>">

<i class="fas fa-eye"></i>

View

</button>


</td>


</tr>



<!-- MESSAGE MODAL -->

<div class="modal fade" id="message<?= $msg['id']; ?>">


<div class="modal-dialog">


<div class="modal-content">


<div class="modal-header">


<h5 class="modal-title">
<?= htmlspecialchars($msg['subject'] ?? '-'); ?>

</h5>


<button 
class="btn-close"
data-bs-dismiss="modal">

</button>


</div>



<div class="modal-body">


<p>

<strong>Name:</strong>
<?= htmlspecialchars($msg['name'] ?? '-'); ?>

</p>


<p>

<strong>Phone:</strong>

<?= htmlspecialchars($msg['phone'] ?? '-'); ?>

</p>


<p>

<strong>Email:</strong>
<?= htmlspecialchars($msg['email'] ?? '-'); ?>

</p>



<hr>


<p>

<?= nl2br(htmlspecialchars($msg['message'])); ?>

</p>


</div>



<div class="modal-footer">


<button 
class="btn btn-secondary"
data-bs-dismiss="modal">

Close

</button>


</div>


</div>


</div>


</div>



<?php endwhile; ?>



</tbody>


</table>
<button
type="submit"
class="btn btn-danger mt-3"
onclick="return confirm('Delete selected messages?')">

<i class="fas fa-trash"></i>

Delete Selected

</button>

</form>

</div>


</div>

</div>


</div>



<?php

require_once "includes/footer.php";

?>
<script>

document.getElementById("checkAll").onclick=function(){

document.querySelectorAll(".record").forEach(function(box){

box.checked=this.checked;

});

}

</script>