<?php

$currentPage = basename($_SERVER['PHP_SELF']);
// Get business settings
$settingQuery = $conn->query("SELECT logo FROM settings LIMIT 1");
$siteSettings = $settingQuery->fetch_assoc();

$siteLogo = !empty($siteSettings['logo']) 
    ? "../uploads/settings/".$siteSettings['logo'] 
    : "../images/logo.png";

function active($page)
{
    global $currentPage;

    return ($currentPage == $page) ? "active" : "";
}

?>

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">

      <img src="<?= $siteLogo; ?>" alt="INYAH">

        <?php

$settingsQuery = $conn->query("
SELECT business_name 
FROM settings 
LIMIT 1
");

$business = $settingsQuery->fetch_assoc();

?>

<h4>
<?= htmlspecialchars($business['business_name']); ?>
</h4>

        <p>Admin Panel</p>

    </div>

    <ul>

        <li>
            <a href="dashboard.php" class="<?= active('dashboard.php'); ?>">
                <i class="fas fa-chart-line"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="bikes.php" class="<?= active('bikes.php'); ?>">
                <i class="fas fa-motorcycle"></i>
                Motorbikes
            </a>
        </li>
        <li>
    <a href="bookings.php" class="<?= active('bookings.php'); ?>">
        <i class="fas fa-calendar-check"></i>
        Bike Bookings
    </a>
</li>

     <li>
    <a href="loans.php" class="<?= active('loans.php'); ?>">
        <i class="fas fa-file-invoice-dollar"></i>
        Loan Applications
    </a>
</li>

        <li>
            <a href="solar.php" class="<?= active('solar.php'); ?>">
                <i class="fas fa-solar-panel"></i>
                Solar Quotes
            </a>
        </li>

        <li>
            <a href="gallery.php" class="<?= active('gallery.php'); ?>">
                <i class="fas fa-images"></i>
                Gallery
            </a>
        </li>

        <li>
            <a href="contacts.php" class="<?= active('contacts.php'); ?>">
                <i class="fas fa-envelope"></i>
                Contacts
            </a>
        </li>

        <li>
            <a href="users.php" class="<?= active('users.php'); ?>">
                <i class="fas fa-users"></i>
                Users
            </a>
        </li>
        
        <li>
    <a href="messages.php" class="<?= active('messages.php'); ?>">
        <i class="fas fa-envelope"></i>
        Messages
    </a>
</li>
        <li>
            <a href="settings.php" class="<?= active('settings.php'); ?>">
                <i class="fas fa-cog"></i>
                Settings
            </a>
        </li>

        <li>
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<div class="main">

    <div class="topbar">

        <button class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </button>

        <h4>
            <?= htmlspecialchars($business['business_name']); ?>
        </h4>

       <?php

$adminId = $_SESSION['admin_id'];

$result = $conn->query("
    SELECT profile_image
    FROM admins
    WHERE id = $adminId
");

$admin = $result->fetch_assoc();

$image = !empty($admin['profile_image'])
    ? "../uploads/admins/" . $admin['profile_image']
    : "../images/default.png";

?>

<div class="admin-box">
<?php

$adminID = $_SESSION['admin_id'];

$adminQuery = $conn->query("
SELECT profile_image 
FROM admins 
WHERE id='$adminID'
");

$adminData = $adminQuery->fetch_assoc();

$profile = !empty($adminData['profile_image']) 
? "../uploads/admins/".$adminData['profile_image']
: "../images/default.png";

?>

<img src="<?= $profile; ?>" alt="Admin">
    
        

    <div>

        <strong><?= $_SESSION['admin_name']; ?></strong>

        <br>

        <small>Administrator</small>

    </div>

</div>

    </div>

    <div class="content">