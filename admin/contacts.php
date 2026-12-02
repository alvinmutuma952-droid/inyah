<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$contacts = $conn->query("
SELECT *
FROM contact_messages
ORDER BY created_at DESC
");

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">

Contact Messages

</h2>

<p class="text-muted">

Manage all customer enquiries.

</p>

</div>

</div>

<div class="card shadow-sm">

<div class="card-body">
<div class="table-responsive">

<form action="delete-selected-contacts.php" method="POST">

<table id="dataTable" class="table table-hover align-middle">



<thead>

<tr>

<th>
<input type="checkbox" id="checkAll">
</th>

<th>ID</th>

<th>Name</th>

<th>Subject</th>

<th>Status</th>

<th>Date</th>

<th>Actions</th>

</tr>

</thead>


<tbody>

<?php while($contact = $contacts->fetch_assoc()): ?>

<tr>

<td>

<input
type="checkbox"
name="selected[]"
value="<?= $contact['id']; ?>"
class="record">

</td>


<td>

<?= $contact['id']; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($contact['fullname']); ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars($contact['email']); ?>

</small>

</td>

<td>

<?= htmlspecialchars($contact['subject']); ?>

</td>

<td>

<?php

if($contact['is_read']==1){

echo '<span class="badge bg-success">Read</span>';

}else{

echo '<span class="badge bg-danger">Unread</span>';

}

?>

</td>

<td>

<?= date("d M Y",strtotime($contact['created_at'])); ?>

</td>

<td>

<a
href="view-contact.php?id=<?= $contact['id']; ?>"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

</a>

<a
href="read-contact.php?id=<?= $contact['id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Mark as read?')">

<i class="fas fa-check"></i>

</a>

<a
href="delete-contact.php?id=<?= $contact['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this message?')">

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
onclick="return confirm('Delete selected contact messages?')">

<i class="fas fa-trash"></i>

Delete Selected

</button>

</form>

</div>

</div>

</div>

</div>
<script>

document.getElementById("checkAll").onclick=function(){

document.querySelectorAll(".record").forEach(function(box){

box.checked=this.checked;

});

}

</script>
<?php require_once "includes/footer.php"; ?>