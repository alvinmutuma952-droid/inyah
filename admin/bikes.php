<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$bikes = $conn->query("
SELECT
    m.*,
    (
        SELECT image
        FROM bike_images
        WHERE bike_id = m.id
        AND featured = 1
        LIMIT 1
    ) AS bike_image
FROM motorbikes m
ORDER BY m.created_at DESC
");

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">
<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">
Motorbike Management
</h2>

<p class="text-muted">
Manage all available motorbikes.
</p>

</div>


<div>





</div>
   
            

        </div>

        <a href="add-bike.php" class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Add New Bike

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive"><form action="delete-selected-bikes.php" method="POST">

               <table id="dataTable" class="table table-hover align-middle">

                    <thead>
                        
                        <tr>

                            <th>

                                <input
                                   type="checkbox"
                                   id="checkAll">

                                   </th>

                            

                            <th>Image</th>

                            <th>Bike</th>

                            <th>Year</th>

                            <th>Mileage</th> 

                            <th>Condition</th>

                            <th>Price</th>

                            <th>Status</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

<?php while($bike = $bikes->fetch_assoc()): ?>

<tr>

<td>

<input
type="checkbox"
name="selected[]"
value="<?= $bike['id']; ?>"
class="record">

</td>
<td>

<?php

$image = !empty($bike['bike_image'])
    ? "../uploads/bikes/".$bike['bike_image']
    : "assets/images/no-image.png";

?>

<img
src="<?= htmlspecialchars($image); ?>"
class="rounded shadow-sm"
style="width:100px;height:70px;object-fit:cover;"
alt="Bike Image">

</td>

<td>

<strong>

<?= htmlspecialchars($bike['make']); ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars($bike['model']); ?>

</small>

</td>

<td>

<?= $bike['bike_year']; ?>

</td>

<td>

<?= number_format($bike['mileage']); ?> km

</td>

<td>

<span class="badge bg-info text-dark">

<?= htmlspecialchars($bike['bike_condition']); ?>

</span>

</td>

<td>

<strong>

KSh <?= number_format($bike['price'], 2); ?>

</strong>

</td>

<td>

<?php

$status = $bike['status'];

if($status=="Available"){

echo '<span class="badge bg-success">Available</span>';

}
elseif($status=="Sold"){

echo '<span class="badge bg-danger">Sold</span>';

}
else{

echo '<span class="badge bg-warning text-dark">'.$status.'</span>';

}

?>

</td>
<td>

<a
href="bike-images.php?id=<?= $bike['id']; ?>"
class="btn btn-info btn-sm me-1">

<i class="fas fa-images"></i>

</a>

<a
href="edit-bike.php?id=<?= $bike['id']; ?>"
class="btn btn-warning btn-sm me-1">

<i class="fas fa-edit"></i>

</a>

<a
href="delete-bike.php?id=<?= $bike['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this bike?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

                    </tbody>

                </table><button
type="submit"
class="btn btn-danger mt-3"
onclick="return confirm('Delete selected bikes?')">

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
?><script>

document.getElementById("checkAll").onclick = function(){

document.querySelectorAll(".record").forEach(function(box){

box.checked = document.getElementById("checkAll").checked;

});

};

</script>