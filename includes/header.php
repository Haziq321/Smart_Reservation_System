<?php
if (!isset($_SESSION)) session_start();
require_once __DIR__ . '/../database/db.php';

$name = $_SESSION['name'] ?? 'User';
$role = $_SESSION['role'] ?? 'guest';

// Declear url 
$base_url = "/Smart_Reservation_System";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($role) ?> Penel</title>
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/styles.css">

</head>
<body>


<div class="navbar">
    <?php if ($role === 'admin'): ?>
        <a href="<?= $base_url ?>/admin/dashboard.php">🏠 Dashboard</a>
        <a href="<?= $base_url ?>/admin/manage_doctor.php">🩺 Doctor</a>
        <a href="<?= $base_url ?>/admin/manage_appointment.php">📋 Reservation</a>

    <?php elseif ($role === 'doctor'): ?>
        <a href="<?= $base_url ?>/doctor/dashboard.php">🏠 Dashboard</a>

    <?php elseif ($role === 'patient'): ?>
        <a href="<?= $base_url ?>/patient/dashboard.php">🏠 Dashboard</a>
        <a href="<?= $base_url ?>/patient/book_appointment.php">➕ Book</a>

    <?php endif; ?>

    <span>
        <?= ucfirst($role) ?>: <strong><?= htmlspecialchars($name) ?></strong>
        | <a href="<?= $base_url ?>/logout.php">🔒 Logout</a>
    </span>
    <div style="clear:both;"></div>
</div>
