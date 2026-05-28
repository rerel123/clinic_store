<?php
include '../includes/db.php';

if (isset($_POST['submit_insert'])) {
    $firstName = trim($_POST['FirstName']);
    $lastName = trim($_POST['LastName']);
    $position = trim($_POST['Position']);

    $stmt = $conn->prepare("INSERT INTO employees (FirstName, LastName, Position) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $firstName, $lastName, $position);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=inserted");
        exit();
    } else {
        die("Onboarding insertion crashed: " . $stmt->error);
    }
}
?>