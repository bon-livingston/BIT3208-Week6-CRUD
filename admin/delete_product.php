// Change your success redirect to include the message
header("Location: dashboard.php?message=added");
exit();
<?php
session_start();
require_once '../config/db_connect.php';

// Security check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

// Check if ProductID was sent via the URL
if (isset($_GET['id'])) {
    $productID = intval($_GET['id']);

    // USE THE CORRECT TABLE AND COLUMN NAMES
    $stmt = $conn->prepare("DELETE FROM productitems WHERE ProductID = ?");
    $stmt->bind_param("i", $productID);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "System Error: Failed to delete the product: " . $conn->error;
    }
    $stmt->close();
} else {
    die("Access Denied: No Product ID specified.");
}
?>