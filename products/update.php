<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['ProductID']);
    $name = trim($_POST['ProductName']);
    $supplierID = intval($_POST['SupplierID']);
    $categoryID = intval($_POST['CategoryID']);
    $unit = trim($_POST['Unit']);
    $price = floatval($_POST['Price']);

    $stmt = $conn->prepare("UPDATE products SET ProductName = ?, SupplierID = ?, CategoryID = ?, Unit = ?, Price = ? WHERE ProductID = ?");
    $stmt->bind_param("siisdi", $name, $supplierID, $categoryID, $unit, $price, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        die("Modification failed: " . $stmt->error);
    }
}
?>