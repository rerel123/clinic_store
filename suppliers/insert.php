<?php
include '../includes/db.php';

if (isset($_POST['submit_insert'])) {
    $name = trim($_POST['SupplierName']);
    $contact = trim($_POST['ContactName']);
    $address = trim($_POST['Address']);
    $city = trim($_POST['City']);
    $country = trim($_POST['Country']);
    $phone = trim($_POST['Phone']);

    $stmt = $conn->prepare("INSERT INTO suppliers (SupplierName, ContactName, Address, City, Country, Phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $contact, $address, $city, $country, $phone);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=inserted");
        exit();
    } else {
        die("Insertion failed: " . $stmt->error);
    }
}
?>