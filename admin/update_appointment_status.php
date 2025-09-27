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

$appointment_id = $_POST['appointment_id'] ?? null;
$new_status = $_POST['new_status'] ?? null;

if (!$appointment_id || !$new_status) {
    die("Missing required fields.");
}

// Update status in database
$stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
$stmt->bind_param("si", $new_status, $appointment_id);

if ($stmt->execute()) {
    header("Location: manage_appointment.php");
    exit();
} else {
    echo "Error updating appointment status.";
}
