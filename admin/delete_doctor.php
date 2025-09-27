<?php
require_once '../includes/auth_check.php';
require_once '../database/db.php';
require_once '../includes/csrf_token.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method.");
}

if (!validate_csrf_token($_POST['csrf_token'])) {
    die("Invalid CSRF token.");
}

$doctor_id = $_POST['doctor_id'] ?? null;

// Find user_id from doctor_id
$stmt = $conn->prepare("SELECT user_id FROM doctors WHERE doctor_id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
    die("Doctor not found.");
}

$user_id = $res->fetch_assoc()['user_id'];

// Delete from doctors first, then users
$deleteDoctor = $conn->prepare("DELETE FROM doctors WHERE doctor_id = ?");
$deleteDoctor->bind_param("i", $doctor_id);
$deleteDoctor->execute();

$deleteUser = $conn->prepare("DELETE FROM users WHERE user_id = ?");
$deleteUser->bind_param("i", $user_id);
$deleteUser->execute();

header("Location: manage_doctor.php");
exit();
