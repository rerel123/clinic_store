<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['OrderID']);
    $customerID = intval($_POST['CustomerID']);
    $orderDate = $_POST['OrderDate'];
    $shipperID = intval($_POST['ShipperID']);

    $stmt = $conn->prepare("UPDATE orders SET CustomerID = ?, OrderDate = ?, ShipperID = ? WHERE OrderID = ?");
    $stmt->bind_param("isii", $customerID, $orderDate, $shipperID, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        die("Modification collapsed: " . $stmt->error);
    }
}
?>