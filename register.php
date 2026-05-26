<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize email
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Get password
    $password = $_POST['password'];

    // Check password length
    if (strlen($password) < 6) {
        die("Password must be at least 6 characters long.");
    }

    // Hash password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Display confirmation
    echo "<h2>Registration Successful</h2>";

    echo "<p><strong>Sanitized Email:</strong> "
         . htmlspecialchars($email) . "</p>";

    echo "<p><strong>Hashed Password:</strong> "
         . htmlspecialchars($hashedPassword) . "</p>";
}

?>