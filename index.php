<?php
session_start();
include 'includes/header.php';

if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
    switch ($role) {
        case 'admin':
            header("Location: admin/dashboard.php");
            exit();
        case 'doctor':
            header("Location: doctor/dashboard.php");
            exit();
        case 'patient':
            header("Location: patient/dashboard.php");
            exit();
    }
}

$base_url = "/Smart_Reservation_System";
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Smart Doctor Appointment System</title>
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
    <style>
        .welcome-container {
            max-width: 850px;
            margin: 60px auto;
            padding: 40px;
            text-align: center;
            background-image: url("<?= $base_url ?>/assets/images/bg_welcome.png");
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .welcome-container h1 {
            font-size: 36px;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px #000;
            background-color:aquamarine;
            color: black;
        }
        .welcome-container p {
            font-size: 18px;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px #000;
            color: black;
        }
        .welcome-logo {
            height: 70px;
            margin-bottom: 20px;
        }
        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body class="guest">

    <div class="welcome-container">
        <img src="<?= $base_url ?>/assets/images/logo_clinic.png" alt="System Logo" class="welcome-logo">
        <h1>👨‍⚕️ Smart Doctor Appointment System</h1>
        <p>Welcome! Book your doctor appointment with ease and speed.</p>

        <div>
            <a class="btn" href="<?= $base_url ?>/auth/login.php">🔑 Login</a>
            <a class="btn" href="<?= $base_url ?>/auth/register.php">📝 Register as Patient</a>
        </div>
    </div>

</body>
</html>

<?php
include 'includes/footer.php';
?>