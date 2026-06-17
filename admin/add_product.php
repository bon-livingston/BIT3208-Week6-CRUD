<?php if (isset($_GET['error'])): ?>
    <p style="color: red;">Error: Please fill in all fields correctly (Price/Quantity cannot be negative).</p>
<?php endif; ?>
<!DOCTYPE html>
<html>
<head><title>Add New Product</title></head>
<body>
    <h2>Add New Product</h2>
    <form action="process_add.php" method="POST">
        <label>Product Name:</label><br>
        <input type="text" name="ProductName" required><br><br>
        
        <label>Category:</label><br>
        <input type="text" name="Category" required><br><br>
        
        <label>Price:</label><br>
        <input type="number" step="0.01" name="Price" required><br><br>
        
        <label>Quantity:</label><br>
        <input type="number" name="Quantity" required><br><br>
        
        <button type="submit">Save Product</button>
    </form>
</body>
</html>
