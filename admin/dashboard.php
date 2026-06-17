<?php
// 1. Start session and secure the page
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// 2. Connect to the database
require_once '../config/db_connect.php';

// 3. Search Logic
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search != '') {
    $sql = "SELECT * FROM productitems WHERE ProductName LIKE '%$search%' OR Category LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM productitems";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Product Dashboard</title>
</head>
<body class="container mt-4">

    <!-- Header with Logout -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Product Inventory Management</h2>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
    
    <!-- Add New Product Button -->
    <a href="add_product.php" class="btn btn-primary mb-3">+ Add New Product</a>

    <!-- Search and Reset Form -->
    <form method="GET" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name or category..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-secondary me-2">Search</button>
        <a href="dashboard.php" class="btn btn-outline-secondary">Reset</a>
    </form>

    <!-- Data Table -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['ProductID']}</td>
                            <td>{$row['ProductName']}</td>
                            <td>{$row['Category']}</td>
                            <td>{$row['Price']}</td>
                            <td>{$row['Quantity']}</td>
                            <td>
                                <a href='edit_product.php?id={$row['ProductID']}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='delete_product.php?id={$row['ProductID']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No products found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>