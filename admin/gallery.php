<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$gallery = $conn->query("
SELECT *
FROM gallery
ORDER BY created_at DESC
");

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Gallery Management
            </h2>

            <p class="text-muted">
                Manage all gallery images.
            </p>

        </div>

        <a href="add-gallery.php" class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Add Image

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

           <div class="table-responsive">

<form action="delete-selected-gallery.php" method="POST">

<table id="dataTable" class="table"> 
<thead>

<tr>

<th>
<input type="checkbox" id="checkAll">
</th>

<th>Image</th>

<th>Title</th>

<th>Category</th>

<th>Date</th>

<th>Actions</th>

</tr>

</thead>
                

                    

                    <tbody>

<?php while($row = $gallery->fetch_assoc()): ?>

<tr>

<td>

<input
type="checkbox"
name="selected[]"
value="<?= $row['id']; ?>"
class="record">

</td>


<td>

<?php

$image = !empty($row['image'])
    ? "../uploads/gallery/" . $row['image']
    : "assets/images/no-image.png";

?>

<img
src="<?= $image; ?>"
style="width:90px;height:70px;object-fit:cover;border-radius:8px;">

</td>

<td>

<strong>

<?= htmlspecialchars($row['title']); ?>

</strong>

</td>

<td>

<span class="badge bg-secondary">

<?= htmlspecialchars($row['category']); ?>

</span>

</td>

<td>

<?= date("d M Y", strtotime($row['created_at'])); ?>

</td>

<td>

<a
href="view-gallery.php?id=<?= $row['id']; ?>"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

</a>

<a
href="edit-gallery.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a
href="delete-gallery.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this image?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

                    </tbody>
</table>

<button
type="submit"
class="btn btn-danger mt-3 mb-3"
onclick="return confirm('Delete selected images?')">

<i class="fas fa-trash"></i>

Delete Selected

</button>




</form>

</div>

        </div>

    </div>

</div>
<script>
document.getElementById("checkAll").onclick = function(){

    document.querySelectorAll(".record").forEach(function(box){
        box.checked = this.checked;
    }, this);

};
</script>

<?php require_once "includes/footer.php"; ?>

</script>