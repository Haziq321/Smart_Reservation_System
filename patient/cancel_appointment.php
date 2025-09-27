<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../database/db.php';
require_once '../includes/csrf_token.php';

if ($_SESSION['role'] !== 'patient') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request method.");
}

// Validate CSRF
if (!validate_csrf_token($_POST['csrf_token'])) {
    die("Invalid CSRF token.");
}

$appointment_id = $_POST['appointment_id'] ?? null;
$patient_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM appointments WHERE appointment_id = ? AND patient_id = ? AND status = 'Pending'");
$stmt->bind_param("ii", $appointment_id, $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "<p style='color:red;'>Appointment not found or already approved.</p>";
    require_once '../includes/footer.php';
    exit();
}

$delete = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ? AND patient_id = ?");
$delete->bind_param("ii", $appointment_id, $patient_id);

if ($delete->execute()) {
    echo "<p style='color:green;'>Appointment cancelled successfully.</p>";
} else {
    echo "<p style='color:red;'>Error cancelling appointment.</p>";
}

echo '<p><a href="dashboard.php">← Back to Dashboard</a></p>';
require_once '../includes/footer.php';
