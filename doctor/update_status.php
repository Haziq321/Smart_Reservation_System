<?php
require_once '../includes/auth_check.php';
require_once '../database/db.php';
require_once '../includes/csrf_token.php';

if ($_SESSION['role'] !== 'doctor') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

// ✅ Validate CSRF token
if (!validate_csrf_token($_POST['csrf_token'])) {
    die("Invalid CSRF token.");
}

$appointment_id = $_POST['appointment_id'] ?? null;
$new_status = $_POST['new_status'] ?? null;
$user_id = $_SESSION['user_id'];

// Get the doctor's ID
$stmt = $conn->prepare("SELECT doctor_id FROM doctors WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$doctorResult = $stmt->get_result();

if ($doctorResult->num_rows !== 1) {
    die("Doctor not found.");
}

$doctor_id = $doctorResult->fetch_assoc()['doctor_id'];

// Check if appointment belongs to this doctor
$check = $conn->prepare("SELECT * FROM appointments WHERE appointment_id = ? AND doctor_id = ?");
$check->bind_param("ii", $appointment_id, $doctor_id);
$check->execute();
$appointment = $check->get_result();

if ($appointment->num_rows !== 1) {
    die("Unauthorized action.");
}

// Update the status
$update = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
$update->bind_param("si", $new_status, $appointment_id);
if ($update->execute()) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Error updating status.";
}
