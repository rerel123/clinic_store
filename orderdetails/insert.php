<?php
include '../includes/db.php';

if (isset($_POST['submit_insert'])) {
    $orderID = intval($_POST['OrderID']);
    $productID = intval($_POST['ProductID']);
    $quantity = intval($_POST['Quantity']);

    $stmt = $conn->prepare("INSERT INTO orderdetails (OrderID, ProductID, Quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $orderID, $productID, $quantity);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=inserted");
        exit();
    } else {
        die("Data attach collapsed: " . $stmt->error);
    }
}
?>