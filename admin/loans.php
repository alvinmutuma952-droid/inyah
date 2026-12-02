<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

$loans = $conn->query("
    SELECT *
    FROM loan_applications
    ORDER BY created_at DESC
");

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Loan Applications
            </h2>

            <p class="text-muted">
                Manage all customer loan applications.
            </p>

        </div>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">
<form action="delete-selected-loans.php" method="POST">
                <table id="dataTable" class="table table-hover align-middle">

                    <thead>


                        <tr>
                    <th><input type="checkbox" id="checkAll"></th>

                            <th>ID</th>
                            <th>Applicant</th>
                            <th>Phone</th>
                            <th>Loan Amount</th>
                            


                           <th>Purpose</th>
                           <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

<?php while($loan = $loans->fetch_assoc()): ?>

<tr>

<td>
<input
type="checkbox"
class="record"
name="selected[]"
value="<?= $loan['id']; ?>">
</td>

<td>
<?= $loan['id']; ?>
</td>

<td>

<strong>

<?= htmlspecialchars($loan['name']); ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars($loan['email']); ?>

</small>

</td>

<td>

<?= htmlspecialchars($loan['phone']); ?>

</td>

<td>

<strong>

KSh <?= number_format($loan['loan_amount'],2); ?>

</strong>

</td>



<td>

<?= htmlspecialchars($loan['loan_purpose']); ?>

</td>


<td>

<?php

if($loan['status']=="New"){

    echo '<span class="badge bg-warning text-dark">New</span>';

}
elseif($loan['status']=="Approved"){

    echo '<span class="badge bg-success">Approved</span>';

}
elseif($loan['status']=="Rejected"){

    echo '<span class="badge bg-danger">Rejected</span>';

}
else{
echo '<span class="badge bg-secondary">'
. htmlspecialchars($loan['status']) .
'</span>';
    

}

?>

</td>

<td>

<?= date("d M Y", strtotime($loan['created_at'])); ?>

</td>

<td>

<a
href="view-loan.php?id=<?= $loan['id']; ?>"
class="btn btn-info btn-sm me-1">

<i class="fas fa-eye"></i>

</a>

<a
href="approve-loan.php?id=<?= $loan['id']; ?>"
class="btn btn-success btn-sm me-1"
onclick="return confirm('Approve this loan application?')">

<i class="fas fa-check"></i>

</a>

<a
href="reject-loan.php?id=<?= $loan['id']; ?>"
class="btn btn-warning btn-sm me-1"
onclick="return confirm('Reject this loan application?')">

<i class="fas fa-times"></i>

</a>

<a
href="delete-loan.php?id=<?= $loan['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this application?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

                    </tbody>

                </div>

<button
type="submit"
class="btn btn-danger mt-3"
onclick="return confirm('Delete selected applications?')">

<i class="fas fa-trash"></i>

Delete Selected

</button>

</form></table>

            </div>

        </div>

    </div>

</div>

<?php require_once "includes/footer.php"; ?>
<script>

document.getElementById("checkAll").onclick = function(){

document.querySelectorAll(".record").forEach(function(box){

box.checked = document.getElementById("checkAll").checked;

});

};

</script>