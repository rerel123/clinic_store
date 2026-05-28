<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['ShipperID']);
    $name = trim($_POST['ShipperName']);
    $phone = trim($_POST['Phone']);

    $stmt = $conn->prepare("UPDATE shippers SET ShipperName = ?, Phone = ? WHERE ShipperID = ?");
    $stmt->bind_param("ssi", $name, $phone, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        die("Modification failed: " . $stmt->error);
    }
}
?>