<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['CustomerID']);
    $name = trim($_POST['CustomerName']);
    $contact = trim($_POST['ContactName']);
    $address = trim($_POST['Address']);
    $city = trim($_POST['City']);
    $country = trim($_POST['Country']);

    $stmt = $conn->prepare("UPDATE customers SET CustomerName = ?, ContactName = ?, Address = ?, City = ?, Country = ? WHERE CustomerID = ?");
    $stmt->bind_param("sssssi", $name, $contact, $address, $city, $country, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        die("Modification execution collapsed: " . $stmt->error);
    }
}
?>