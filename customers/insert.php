<?php
include '../includes/db.php';

if (isset($_POST['submit_insert'])) {
    $name = trim($_POST['CustomerName']);
    $contact = trim($_POST['ContactName']);
    $address = trim($_POST['Address']);
    $city = trim($_POST['City']);
    $country = trim($_POST['Country']);

    // MySQLi Prepared Statement mapping safely to 5 structural columns
    $stmt = $conn->prepare("INSERT INTO customers (CustomerName, ContactName, Address, City, Country) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $contact, $address, $city, $country);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=inserted");
        exit();
    } else {
        die("Insertion execution collapsed: " . $stmt->error);
    }
}
?>