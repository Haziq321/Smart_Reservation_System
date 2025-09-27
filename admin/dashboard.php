<?php

require_once '../includes/auth_check.php';
require_once '../includes/header.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Total of doctor
$doctors = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'doctor'");
$totalDoctors = $doctors->fetch_assoc()['total'];

// total patients
$patients = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'patient'");
$totalPatients = $patients->fetch_assoc()['total'];

// Jumlah appointment
$appointments = $conn->query("SELECT COUNT(*) AS total FROM appointments");
$totalAppointments = $appointments->fetch_assoc()['total'];

// Status appointment
$statusCounts = $conn->query("SELECT status, COUNT(*) AS total FROM appointments GROUP BY status");
$statusMap = [];
while ($row = $statusCounts->fetch_assoc()) {
    $statusMap[$row['status']] = $row['total'];
}
?>

<h2>Wlcome, Admin!</h2>

<h3>Overall Statement</h3>
<ul>
    <li><strong>Total Doctors:</strong> <?= $totalDoctors ?></li>
    <li><strong>Total Patients:</strong> <?= $totalPatients ?></li>
    <li><strong>Totals Appointment:</strong> <?= $totalAppointments ?></li>
</ul>

<h3>Appointment Status</h3>
<ul>
    <li><strong>Pending:</strong> <?= $statusMap['Pending'] ?? 0 ?></li>
    <li><strong>Approved:</strong> <?= $statusMap['Approved'] ?? 0 ?></li>
    <li><strong>Completed:</strong> <?= $statusMap['Completed'] ?? 0 ?></li>
    <li><strong>Rejected:</strong> <?= $statusMap['Rejected'] ?? 0 ?></li>
</ul>

<p>
    <a href="/Smart_Reservation_System/admin/manage_doctor.php">👩‍⚕️ The management of the doctor</a><br>
    <a href="/Smart_Reservation_System/admin/manage_appointment.php">📋 Check the appointment</a><br>
</p>

<?php require_once '../includes/footer.php'; ?>