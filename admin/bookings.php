<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$bookings = $conn->query("
SELECT bike_bookings.*, motorbikes.make, motorbikes.model
FROM bike_bookings
LEFT JOIN motorbikes
ON bike_bookings.bike = motorbikes.id
ORDER BY bike_bookings.created_at DESC
");

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

<h2 class="fw-bold mb-4">
Motorbike Bookings
</h2>

<div class="card shadow">

<div class="card-body">

<div class="table-responsive">
<form action="delete-selected-bookings.php" method="POST">
<table id="dataTable" class="table table-hover">
<thead>

<tr>

<th>
<input type="checkbox" id="checkAll">
</th>

<th>ID</th>

<th>Name</th>
<th>Bike</th>
<th>Phone</th>
<th>Status</th>
<th>Preferred date</th>
<th>Preferred Time</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row = $bookings->fetch_assoc()): ?>
    

<tr>
    <td>

<input 
type="checkbox"
name="selected[]"
value="<?= $row['id']; ?>"
class="record">

</td>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['name']); ?></td>

<td>
<?= htmlspecialchars($row['make']." ".$row['model']); ?>
</td>

<td><?= htmlspecialchars($row['phone']); ?></td>

<td>

<?php

if($row['status']=="New"){

echo '<span class="badge bg-warning text-dark">New</span>';

}elseif($row['status']=="Completed"){

echo '<span class="badge bg-success">Completed</span>';

}else{

echo '<span class="badge bg-secondary">'.$row['status'].'</span>';

}

?>

</td>

<td>
<?= date("d M Y", strtotime($row['preferred_date'])); ?>
</td>

<td>
<?= date("h:i A", strtotime($row['preferred_time'])); ?>
</td>

<td>

<a href="view-booking.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>
<button
type="submit"
class="btn btn-danger mt-3"
onclick="return confirm('Delete selected bookings?')">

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