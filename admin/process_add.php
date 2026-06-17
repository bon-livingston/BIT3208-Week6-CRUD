<?php
require_once '../config/db_connect.php';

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

    <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php 
                $msg = $_GET['message'];
                if ($msg == 'success' || $msg == 'added') echo "Product added successfully!";
                elseif ($msg == 'updated') echo "Product updated successfully!";
                elseif ($msg == 'deleted') echo "Product deleted successfully!";
                else echo "Action completed successfully!";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <h2>Product Inventory Management</h2>
    
    <a href="add_product.php" class="btn btn-primary mb-3">+ Add New Product</a>

    <form method="GET" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name or category..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-secondary me-2">Search</button>
        <a href="dashboard.php" class="btn btn-outline-secondary">Reset</a>
    </form>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>