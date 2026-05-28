<?php
include '../includes/db.php';

if (isset($_POST['submit_insert'])) {
    $name = trim($_POST['ProductName']);
    $supplierID = intval($_POST['SupplierID']);
    $categoryID = intval($_POST['CategoryID']);
    $unit = trim($_POST['Unit']);
    $price = floatval($_POST['Price']);

    $stmt = $conn->prepare("INSERT INTO products (ProductName, SupplierID, CategoryID, Unit, Price) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("siisd", $name, $supplierID, $categoryID, $unit, $price);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=inserted");
        exit();
    } else {
        die("Insertion failed: " . $stmt->error);
    }
}
?>