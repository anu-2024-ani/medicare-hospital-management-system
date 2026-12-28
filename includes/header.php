<?php
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | MediCare HMS</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">✚ MediCare <span>HMS</span></a>
    <?php if (!empty($_SESSION['admin_id'])): ?>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="patients.php">Patients</a>
        <a href="doctors.php">Doctors</a>
        <a href="departments.php">Departments</a>
        <a href="appointments.php">Appointments</a>
        <a href="billing.php">Billing</a>
        <form action="logout.php" method="POST" class="logout-form">
    <input type="hidden" name="csrf_token"
           value="<?= e(csrf_token()) ?>">

    <button type="submit" class="logout-btn">
        Logout
    </button>
</form>
    </nav>
    <?php endif; ?>
</header>
<main class="container">
<?php show_flash(); ?>
