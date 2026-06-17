<?php
session_start();

// Define your credentials
$admin_user = 'admin';
$admin_pass = 'password123';

// Capture the POST data
$input_user = isset($_POST['username']) ? $_POST['username'] : '';
$input_pass = isset($_POST['password']) ? $_POST['password'] : '';

// Check if credentials match
if ($input_user === $admin_user && $input_pass === $admin_pass) {
    $_SESSION['loggedin'] = true;
    header("Location: dashboard.php");
    exit();
} else {
    // If it fails, give a clear way back
    echo "<h2>Invalid login!</h2>";
    echo "<p>You entered: User: " . htmlspecialchars($input_user) . "</p>";
    echo "<a href='login.php' class='btn btn-primary'>Try again</a>";
}
?>