<?php
require_once '../includes/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/csrf_token.php';
require_once '../database/db.php';

// ✅ Restrict access to admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$success = $error = "";

// ✅ Handle Add Doctor Form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_doctor"])) {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        die("Invalid CSRF token.");
    }

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $specialization = trim($_POST["specialization"]);
    $availability = trim($_POST["availability"]);

    // ✅ Basic Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6 || !preg_match('/[0-9]/', $password)) {
        $error = "Password must be at least 6 characters and contain at least one number.";
    } else {
        // ✅ Check for duplicate email
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "Email already exists.";
        } else {
            $hashedPassword = md5($password); // ✅ Use secure hashing
            $role = "doctor";

            // ✅ Insert into users
            $insertUser = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $insertUser->bind_param("ssss", $name, $email, $hashedPassword, $role);

            if ($insertUser->execute()) {
                $user_id = $insertUser->insert_id;

                // ✅ Insert into doctors
                $insertDoctor = $conn->prepare("INSERT INTO doctors (user_id, specialization, availability) VALUES (?, ?, ?)");
                $insertDoctor->bind_param("iss", $user_id, $specialization, $availability);
                if ($insertDoctor->execute()) {
                    $success = "Doctor added successfully!";
                    unset($_SESSION['csrf_token']); // Rotate CSRF token
                } else {
                    $error = "Error inserting into doctors table.";
                }
            } else {
                $error = "Error creating doctor user.";
            }
        }
    }
}

// ✅ Load Doctor List
$query = "SELECT d.doctor_id, u.name, u.email, d.specialization, d.availability 
          FROM doctors d 
          JOIN users u ON d.user_id = u.user_id";
$result = $conn->query($query);
?>

<h2>Manage Doctors</h2>

<!-- ✅ Display messages -->
<?php if ($success): ?>
    <p style="color:green;"><?= htmlspecialchars($success) ?></p>
<?php elseif ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<h3>Add a New Doctor</h3>
<form method="post" action="">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Specialization:</label><br>
    <input type="text" name="specialization" required><br><br>

    <label>Availability:</label><br>
    <input type="text" name="availability" value="Mon-Fri: 10:00-17:00" required><br><br>

    <input type="submit" name="add_doctor" value="Add Doctor">
</form>

<hr>

<h3>Doctor List</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Specialization</th>
        <th>Availability</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['doctor_id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['specialization']) ?></td>
            <td><?= htmlspecialchars($row['availability']) ?></td>
            <td>
                <a href="edit_doctor.php?id=<?= $row['doctor_id'] ?>">✏️ Edit</a> |
                <form action="delete_doctor.php" method="post" style="display:inline;" onsubmit="return confirm('Are you sure to delete this doctor?');">
                    <input type="hidden" name="doctor_id" value="<?= $row['doctor_id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token(); ?>">
                    <button type="submit">❌ Delete</button>
                </form>
            </td>

        </tr>
    <?php endwhile; ?>
</table>

<?php require_once '../includes/footer.php'; ?>