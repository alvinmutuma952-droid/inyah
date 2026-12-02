<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$users = $conn->query("
SELECT *
FROM admins
ORDER BY created_at DESC
");

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">

Admin Users

</h2>

<p class="text-muted">

Manage administrator accounts.

</p>

</div>

<a href="add-user.php" class="btn btn-primary">

<i class="fas fa-plus"></i>

Add New Admin

</a>

</div>

<div class="card shadow-sm">

<div class="card-body">

<div class="table-responsive">

<table id="dataTable" class="table table-hover align-middle">

<thead>

<tr>

<th>
<input type="checkbox" id="checkAll">
</th>

<th>Photo</th>

<th>Admin</th>

<th>Role</th>

<th>Last Login</th>

<th>Created</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($user = $users->fetch_assoc()): ?>

<tr>

<td>

<input
type="checkbox"
name="selected[]"
value="<?= $user['id']; ?>"
class="record">

</td>


<td>

<?php
$image = !empty($user['profile_image'])
? "../uploads/admins/".$user['profile_image']
: "../images/default.png";

if(!file_exists($image)){
$image="../images/default.png";
}

?>

<img
src="<?= $image; ?>"
style="width:60px;height:60px;border-radius:50%;object-fit:cover;">

</td>

<td>

<strong>

<?= htmlspecialchars($user['fullname']); ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars($user['username']); ?>

</small>

<br>

<small>

<?= htmlspecialchars($user['email']); ?>

</small>

</td>

<td>

<?php

if($user['role']=="Super Admin"){

echo '<span class="badge bg-danger">Super Admin</span>';

}else{

echo '<span class="badge bg-primary">Admin</span>';

}

?>

</td>

<td>

<?= $user['last_login'] ? date("d M Y H:i",strtotime($user['last_login'])) : "Never"; ?>

</td>

<td>

<?= date("d M Y",strtotime($user['created_at'])); ?>

</td>

<td>

<a
href="edit-user.php?id=<?= $user['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a
href="change-password.php?id=<?= $user['id']; ?>"
class="btn btn-secondary btn-sm">

<i class="fas fa-key"></i>

</a>

<?php if($user['id'] != $_SESSION['admin_id']): ?>

<a
href="delete-user.php?id=<?= $user['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this admin?')">

<i class="fas fa-trash"></i>

</a>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>