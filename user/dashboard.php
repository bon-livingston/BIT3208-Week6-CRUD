<?php
session_start();
// 1. Security: Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

// 2. Include database connection (go up one level to find the config folder)
require_once '../config/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>User Dashboard</title>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">My Store</a>
        <div class="d-flex">
            <span class="text-white me-3">Welcome, <?php echo $_SESSION['username']; ?>!</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2>Available Products</h2>
    <hr>
    <div class="row">
        <?php
        // 3. Fetch products from database
        $sql = "SELECT * FROM productitems";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "
                <div class='col-md-4 mb-4'>
                    <div class='card'>
                        <div class='card-body'>
                            <h5 class='card-title'>{$row['ProductName']}</h5>
                            <p class='card-text'>Price: \${$row['Price']}</p>
                            <button class='btn btn-primary'>Add to Cart</button>
                        </div>
                    </div>
                </div>";
            }
        } else {
            echo "<p>No products available.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>