<?php

require_once "db.php";

$result = $conn->query("
    SELECT *
    FROM settings
    LIMIT 1
");

$site = $result->fetch_assoc();

$logo = !empty($site['logo'])
    ? "uploads/settings/" . $site['logo']
    : "images/logo.png";

?>