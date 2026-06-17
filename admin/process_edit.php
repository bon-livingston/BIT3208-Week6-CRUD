// Change your success redirect to include the message
header("Location: dashboard.php?message=added");
exit();
<?php if (isset($_GET['error'])): ?>
    <p style="color: red;">Invalid input: Please ensure all fields are filled and values are positive.</p>
<?php endif; ?>
<?php
require_once '../config/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['ProductID'];
    $name = trim($_POST['ProductName']);
    $cat = trim($_POST['Category']);
    $price = $_POST['Price'];
    $qty = $_POST['Quantity'];

    // 1. Validation Logic
    if (empty($name) || empty($cat) || $price < 0 || $qty < 0) {
        // Redirect back to edit page with an error
        header("Location: edit_product.php?id=$id&error=invalid_data");
        exit();
    }

    // 2. Prepare and Execute Update
    $stmt = $conn->prepare("UPDATE productitems SET ProductName=?, Category=?, Price=?, Quantity=? WHERE ProductID=?");
    $stmt->bind_param("ssdii", $name, $cat, $price, $qty, $id);

    if ($stmt->execute()) {
        header("Location: dashboard.php?message=updated");
    } else {
        echo "Error updating: " . $conn->error;
    }
}
?>