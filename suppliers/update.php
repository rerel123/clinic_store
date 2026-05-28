<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['SupplierID']);
    $name = trim($_POST['SupplierName']);
    $contact = trim($_POST['ContactName']);
    $address = trim($_POST['Address']);
    $city = trim($_POST['City']);
    $country = trim($_POST['Country']);
    $phone = trim($_POST['Phone']);

    $stmt = $conn->prepare("UPDATE suppliers SET SupplierName = ?, ContactName = ?, Address = ?, City = ?, Country = ?, Phone = ? WHERE SupplierID = ?");
    $stmt->bind_param("ssssssi", $name, $contact, $address, $city, $country, $phone, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        die("Modification failed: " . $stmt->error);
    }
}
?>