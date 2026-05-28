<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['OrderDetailID']);
    $orderID = intval($_POST['OrderID']);
    $productID = intval($_POST['ProductID']);
    $quantity = intval($_POST['Quantity']);

    $stmt = $conn->prepare("UPDATE orderdetails SET OrderID = ?, ProductID = ?, Quantity = ? WHERE OrderDetailID = ?");
    $stmt->bind_param("iiii", $orderID, $productID, $quantity, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        die("Modification failed: " . $stmt->error);
    }
}
?>