<?php

session_start();

require_once "includes/auth.php";
require_once "includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: contacts.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("
    SELECT *
    FROM contact_messages
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: contacts.php");
    exit;
}

$contact = $result->fetch_assoc();

require_once "includes/header.php";
require_once "includes/sidebar.php";
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">
Contact Message
</h2>

<p class="text-muted">
View customer enquiry.
</p>

</div>

<a href="contacts.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<div class="card shadow-sm">

<div class="card-body">

<table class="table">

<tr>

<th width="200">Full Name</th>

<td><?= htmlspecialchars($contact['fullname']); ?></td>

</tr>

<tr>

<th>Phone</th>

<td><?= htmlspecialchars($contact['phone']); ?></td>

</tr>

<tr>

<th>Email</th>

<td><?= htmlspecialchars($contact['email']); ?></td>

</tr>

<tr>

<th>Subject</th>

<td><?= htmlspecialchars($contact['subject']); ?></td>

</tr>

<tr>

<th>Message</th>

<td><?= nl2br(htmlspecialchars($contact['message'])); ?></td>

</tr>

<tr>

<th>Date</th>

<td><?= date("d M Y H:i", strtotime($contact['created_at'])); ?></td>

</tr>

</table>

</div>

</div>

</div>

<?php require_once "includes/footer.php"; ?>