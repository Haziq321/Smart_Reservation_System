<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../database/db.php';
require_once '../includes/csrf_token.php'; // ✅ Include CSRF token functions

if ($_SESSION['role'] !== 'patient') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = $error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ✅ Validate CSRF token
    if (!validate_csrf_token($_POST['csrf_token'])) {
        die("Invalid CSRF token.");
    }

    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $notes = $_POST['notes'];

    // Check for slot conflict
    $check = $conn->prepare("SELECT * FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?");
    $check->bind_param("iss", $doctor_id, $date, $time);
    $check->execute();
    $checkResult = $check->get_result();

    if ($checkResult->num_rows > 0) {
        $error = "This time slot is already booked.";
    } else {
        $stmt = $conn->prepare("INSERT INTO appointments 
            (patient_id, doctor_id, appointment_date, appointment_time, notes, status) 
            VALUES (?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("iisss", $user_id, $doctor_id, $date, $time, $notes);

        if ($stmt->execute()) {
            $success = "Appointment booked successfully!";
            unset($_SESSION['csrf_token']); // ✅ Optional: regenerate token on next load
        } else {
            $error = "Error booking appointment.";
        }
    }
}

// Fetch doctors
$doctors = $conn->query("SELECT d.doctor_id, u.name, d.specialization FROM doctors d JOIN users u ON d.user_id = u.user_id");
?>

<h2>Book a New Appointment</h2>

<?php if ($success): ?>
    <p style="color:green;"><?= $success ?></p>
<?php elseif ($error): ?>
    <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="">
    <!-- ✅ Embed CSRF token -->
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

    <label>Select Doctor:</label><br>
    <select name="doctor_id" required>
        <option disabled selected>-- Choose Doctor --</option>
        <?php while ($doc = $doctors->fetch_assoc()): ?>
            <option value="<?= $doc['doctor_id'] ?>">
                <?= $doc['name'] ?> (<?= $doc['specialization'] ?>)
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Appointment Date:</label><br>
    <input type="date" name="appointment_date" required min="<?= date('Y-m-d') ?>"><br><br>

    <label>Appointment Time:</label><br>
    <input type="time" name="appointment_time" required><br><br>

    <label>Notes:</label><br>
    <textarea name="notes" placeholder="(Optional)"></textarea><br><br>

    <input type="submit" value="Submit Appointment">
</form>

<?php require_once '../includes/footer.php'; ?>
