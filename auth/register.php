<?php
require_once '../database/db.php';
require_once '../includes/header.php';
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    //Server-side validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Not a valid email.";
    }

    if (strlen($password) < 6 || !preg_match('/[0-9]/', $password)) {
        $errors[] = "The password must be at least 6 characters long and contain at least one number.";
    }

    if (empty($errors)) {
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Email is already in use. Please use another email.";
        } else {
            $hashed = md5($password);
            $role = "patient";
            $insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $name, $email, $hashed, $role);

            if ($insert->execute()) {
                echo "<p style='color:green;'>Registration successful! <a href='login.php'>Login Here</a></p>";
            } else {
                $errors[] = "System error while registering.";
            }
        }
    }

    // Display Error
    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color:red;'>$err</p>";
        }
    }
}
?>

<!-- form HTML + Client-side validation -->
<h2>Register As A Patient</h2>
<form method="post" action="" onsubmit="return validateForm()">
    <label>Name:</label><br>
    <input type="text" name="name" id="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" id="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" id="password" required><br>
    <small>Password must be ≥ 6 characters and contain numbers</small><br><br>

    <input type="submit" value="Register">
</form>

<script>
    function validateForm() {
        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const numberRegex = /[0-9]/;

        if (!emailRegex.test(email)) {
            alert("Please enter a valid email address..");
            return false;
        }

        if (password.length < 6 || !numberRegex.test(password)) {
            alert("Passwords must be at least 6 characters long and have at least one number.");
            return false;
        }

        return true;
    }
</script>