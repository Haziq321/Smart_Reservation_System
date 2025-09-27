<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/csrf_token.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$doctor_id = $_GET['id'] ?? null;
if (!$doctor_id) {
    echo "<p>Invalid request.</p>";
    exit();
}

// Get doctor + user data
$stmt = $conn->prepare("SELECT d.*, u.name, u.email FROM doctors d 
                        JOIN users u ON d.user_id = u.user_id 
                        WHERE d.doctor_id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$data = $stmt->get_result();

if ($data->num_rows !== 1) {
    echo "<p>Doctor not found.</p>";
    exit();
}
$doctor = $data->fetch_assoc();

// Update form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        die("Invalid CSRF token.");
    }

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $specialization = trim($_POST['specialization']);
    $availability = trim($_POST['availability']);

    // Update both users and doctors tables
    $updateUser = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE user_id = ?");
    $updateUser->bind_param("ssi", $name, $email, $doctor['user_id']);

    $updateDoctor = $conn->prepare("UPDATE doctors SET specialization = ?, availability = ? WHERE doctor_id = ?");
    $updateDoctor->bind_param("ssi", $specialization, $availability, $doctor_id);

    if ($updateUser->execute() && $updateDoctor->execute()) {
        echo "<p style='color:green;'>Doctor info updated.</p>";
        echo "<p><a href='manage_doctor.php'>← Back to List</a></p>";
        exit();
    } else {
        echo "<p style='color:red;'>Error updating doctor info.</p>";
    }
}
?>

<h2>Edit Doctor</h2>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($doctor['email']) ?>" required><br><br>

    <label>Specialization:</label><br>
    <input type="text" name="specialization" value="<?= htmlspecialchars($doctor['specialization']) ?>" required><br><br>

    <label>Availability:</label><br>
    <input type="text" name="availability" value="<?= htmlspecialchars($doctor['availability']) ?>" required><br><br>

    <input type="submit" value="Update Doctor">
</form>
