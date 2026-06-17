<?php
require_once '../config/db_connect.php';

// Get the ID from the URL
$id = $_GET['id'];

// Fetch current product data
$result = $conn->query("SELECT * FROM productitems WHERE ProductID = $id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head><title>Edit Product</title></head>
<body>
    <h2>Edit Product</h2>
    <form action="process_edit.php" method="POST">
        <input type="hidden" name="ProductID" value="<?php echo $row['ProductID']; ?>">
        
        <label>Product Name:</label><br>
        <input type="text" name="ProductName" value="<?php echo $row['ProductName']; ?>"><br><br>
        
        <label>Category:</label><br>
        <input type="text" name="Category" value="<?php echo $row['Category']; ?>"><br><br>
        
        <label>Price:</label><br>
        <input type="number" step="0.01" name="Price" value="<?php echo $row['Price']; ?>"><br><br>
        
        <label>Quantity:</label><br>
        <input type="number" name="Quantity" value="<?php echo $row['Quantity']; ?>"><br><br>
        
        <button type="submit">Update Product</button>
    </form>
</body>
</html>