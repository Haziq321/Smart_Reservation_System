<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/csrf_token.php'; // ✅ CSRF protection

if ($_SESSION['role'] !== 'doctor') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Get doctor_id based on user_id
$getDoctor = $conn->prepare("SELECT doctor_id FROM doctors WHERE user_id = ?");
$getDoctor->bind_param("i", $user_id);
$getDoctor->execute();
$doctorResult = $getDoctor->get_result();
$doctorRow = $doctorResult->fetch_assoc();
$doctor_id = $doctorRow['doctor_id'];

// Fetch appointments for this doctor
$stmt = $conn->prepare("SELECT a.*, u.name AS patient_name 
    FROM appointments a 
    JOIN users u ON a.patient_id = u.user_id 
    WHERE a.doctor_id = ? 
    ORDER BY a.appointment_date ASC");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Welcome, <?= htmlspecialchars($name) ?></h2>
<h3>Appointment List</h3>

<table border="1" cellpadding="6">
    <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Patient</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['appointment_date'] ?></td>
                <td><?= $row['appointment_time'] ?></td>
                <td><?= $row['patient_name'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <form method="post" action="update_status.php" style="display:inline;">
                        <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                        <select name="new_status" required>
                            <option disabled selected>Update</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                            <option value="Completed">Completed</option>
                        </select>
                        <input type="submit" value="Update">
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="5">No appointments found.</td></tr>
    <?php endif; ?>
</table>

<?php require_once '../includes/footer.php'; ?>
