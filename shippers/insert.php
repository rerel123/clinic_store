<?php
include '../includes/db.php';

if (isset($_POST['submit_insert'])) {
    $name = trim($_POST['ShipperName']);
    $phone = trim($_POST['Phone']);

    $stmt = $conn->prepare("INSERT INTO shippers (ShipperName, Phone) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $phone);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=inserted");
        exit();
    } else {
        die("Data placement failed: " . $stmt->error);
    }
}
?>