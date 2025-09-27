<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/csrf_token.php'; // ✅ Include CSRF utilities

if ($_SESSION['role'] !== 'patient') {
    header("Location:  ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Retrieve appointment records for this patient
$stmt = $conn->prepare("SELECT a.*, u.name AS doctor_name 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    JOIN users u ON d.user_id = u.user_id 
    WHERE a.patient_id = ? 
    ORDER BY a.appointment_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Welcome, <?= htmlspecialchars($name) ?>!</h2>

<h3>Your Appointments:</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Doctor</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td>
                    <?php if ($row['status'] === 'Pending'): ?>
                        <!-- Edit button -->
                        <a href="edit_appointment.php?id=<?= $row['appointment_id'] ?>">✏️ Edit</a> |

                        <!-- Cancel form with CSRF protection -->
                        <form action="cancel_appointment.php" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                            <input type="hidden" name="appointment_id" value="<?= $row['appointment_id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                            <button type="submit">❌ Cancel</button>
                        </form>
                    <?php else: ?>
                        Cannot go back what you have done
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No appointments found.</td>
        </tr>
    <?php endif; ?>
</table>

<?php require_once '../includes/footer.php'; ?>
