<?php
// Include your database connection
require_once '../config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    // We use password_hash to scramble the password so it's secure
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Prepare the SQL statement
    $sql = "INSERT INTO customers (username, password) VALUES ('$user', '$pass')";
    
    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Registration successful! <a href='customer_login.php'>Login here</a></div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Register Account</title>
</head>
<body class="container mt-5" style="max-width: 400px;">
    <h2>Create New Account</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Register</button>
    </form>
</body>
</html>