<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/csrf_token.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch all appointments
$query = "
SELECT 
    a.appointment_id, 
    a.appointment_date, 
    a.appointment_time,
    a.status,
    a.notes,
    u.name AS patient_name,
    duser.name AS doctor_name
FROM appointments a
JOIN users u ON a.patient_id = u.user_id
JOIN doctors d ON a.doctor_id = d.doctor_id
JOIN users duser ON d.user_id = duser.user_id
ORDER BY a.appointment_date DESC, a.appointment_time DESC
";
$result = $conn->query($query);
?>

<h2>Appointment Management (Admin)</h2>

<table border="1" cellpadding="6">
    <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Patient</th>
        <th>Doctor</th>
        <th>Status</th>
        <th>Notes</th>
        <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= $row['notes'] ? htmlspecialchars($row['notes']) : '-' ?></td>
                <td>
                    <form method="post" action="update_appointment_status.php" style="display:inline;">
                        <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                        <select name="new_status" required>
                            <option disabled selected>Change</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                            <option value="Completed">Completed</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7">No appointments found.</td></tr>
    <?php endif; ?>
</table>

<?php require_once '../includes/footer.php'; ?>
