<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../database/db.php';
require_once '../includes/csrf_token.php'; // 

if ($_SESSION['role'] !== 'patient') {
    header("Location: ../auth/login.php");
    exit();
}

$appointment_id = $_GET['id'] ?? null;
$patient_id = $_SESSION['user_id'];
$error = $success = "";

// Fetch appointment
$stmt = $conn->prepare("SELECT * FROM appointments WHERE appointment_id = ? AND patient_id = ? AND status = 'Pending'");
$stmt->bind_param("ii", $appointment_id, $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "<p style='color:red;'>Invalid or already approved appointment.</p>";
    require_once '../includes/footer.php';
    exit();
}

$appointment = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        die("Invalid CSRF token.");
    }

    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $notes = $_POST['notes'];

    $check = $conn->prepare("SELECT * FROM appointments 
        WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? 
        AND appointment_id != ?");
    $check->bind_param("issi", $appointment['doctor_id'], $date, $time, $appointment_id);
    $check->execute();
    $conflict = $check->get_result();

    if ($conflict->num_rows > 0) {
        $error = "Time slot already taken.";
    } else {
        $update = $conn->prepare("UPDATE appointments 
            SET appointment_date = ?, appointment_time = ?, notes = ? 
            WHERE appointment_id = ? AND status = 'Pending'");
        $update->bind_param("sssi", $date, $time, $notes, $appointment_id);

        if ($update->execute()) {
            $success = "Appointment updated successfully!";
            unset($_SESSION['csrf_token']); // Refresh token
            $appointment['appointment_date'] = $date;
            $appointment['appointment_time'] = $time;
            $appointment['notes'] = $notes;
        } else {
            $error = "Error updating appointment.";
        }
    }
}
?>

<h2>Edit Appointment</h2>

<?php if ($success): ?>
    <p style="color:green;"><?= $success ?></p>
<?php elseif ($error): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

    <label>Date:</label><br>
    <input type="date" name="appointment_date" value="<?= $appointment['appointment_date'] ?>" required min="<?= date('Y-m-d') ?>"><br><br>

    <label>Time:</label><br>
    <input type="time" name="appointment_time" value="<?= $appointment['appointment_time'] ?>" required><br><br>

    <label>Notes:</label><br>
    <textarea name="notes"><?= $appointment['notes'] ?></textarea><br><br>

    <input type="submit" value="Update Appointment">
</form>

<?php require_once '../includes/footer.php'; ?>
