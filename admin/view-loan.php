<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: loans.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("
    SELECT *
    FROM loan_applications
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$loan = $stmt->get_result()->fetch_assoc();

if (!$loan) {
    header("Location: loans.php");
    exit;
}

require_once "includes/header.php";
require_once "includes/sidebar.php";

?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Loan Application Details
            </h2>

            <p class="text-muted">
                Review the customer's loan application.
            </p>

        </div>

        <a href="loans.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Back
        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>name</strong>
                    <p><?= htmlspecialchars($loan['name']); ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Phone</strong>
                    <p><?= htmlspecialchars($loan['phone']); ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Email</strong>
                    <p><?= htmlspecialchars($loan['email']); ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>ID Number</strong>
                    <p><?= htmlspecialchars($loan['id']); ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Loan Amount</strong>
                    <p>KSh <?= number_format($loan['loan_amount'], 2); ?></p>
                </div>
<div class="col-md-6 mb-3">

<strong>Loan Purpose</strong>

<p>
<?= htmlspecialchars($loan['loan_purpose']); ?>
</p>

</div>
                  

                

               

                

              

                <div class="col-md-12 mb-3">
                    <strong>Message</strong>
                    <div class="border rounded p-3 bg-light">
                        <?= nl2br(htmlspecialchars($loan['additional_info'])); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Status</strong><br>

                    <?php

                    if ($loan['status'] == "Pending") {

                        echo '<span class="badge bg-warning text-dark fs-6">Pending</span>';

                    } elseif ($loan['status'] == "Approved") {

                        echo '<span class="badge bg-success fs-6">Approved</span>';

                    } else {

                        echo '<span class="badge bg-danger fs-6">Rejected</span>';

                    }

                    ?>

                </div>

                <div class="col-md-6 mb-3">
                    <strong>Date Applied</strong>
                    <p><?= date("d M Y h:i A", strtotime($loan['created_at'])); ?></p>
                </div>

            </div>

            <hr>

            <div class="d-flex gap-2">

                <a href="approve-loan.php?id=<?= $loan['id']; ?>"
                    class="btn btn-success"
                    onclick="return confirm('Approve this application?')">

                    <i class="fas fa-check"></i>

                    Approve

                </a>

                <a href="reject-loan.php?id=<?= $loan['id']; ?>"
                    class="btn btn-warning"
                    onclick="return confirm('Reject this application?')">

                    <i class="fas fa-times"></i>

                    Reject

                </a>

                <a href="delete-loan.php?id=<?= $loan['id']; ?>"
                    class="btn btn-danger"
                    onclick="return confirm('Delete this application?')">

                    <i class="fas fa-trash"></i>

                    Delete

                </a>

            </div>

        </div>

    </div>

</div>

<?php require_once "includes/footer.php"; ?>