<?php
// Call the database structure script
require_once '../config/db_connect.php';

// Verify request context method 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capture and clean data inputs dynamically 
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Server-side baseline check
    if (empty($username) || empty($email) || empty($password)) {
        die("Error: All system form fields must be populated.");
    }
    
    // Input Sanitization for system safety
    $username = htmlspecialchars(mysqli_real_escape_string($conn, $username));
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    
    // Password Hashing via native PHP encryption algorithms
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Formulate SQL Query to insert into the users table
    $sql = "INSERT INTO accounts (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
    
    // Execute dynamic storage operations using procedural connection
    if (mysqli_query($conn, $sql) === TRUE) {
        echo "<div style='padding:20px; background:#d4edda; color:#155724; border-radius:5px; font-family:Arial;'>";
        echo "<h3>Success!</h3> Account created dynamically for user: <strong>" . $username . "</strong>.";
        echo "<br><br><a href='register.html'>Return to Registration</a>";
        echo "</div>";
    } else {
        echo "System Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    
    // Drop execution pipeline connections safely
    mysqli_close($conn);
} else {
    // Redirect unauthorized requests
    header("Location: register.html");
    exit();
}
?>