<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['EmployeeID']);
    $firstName = trim($_POST['FirstName']);
    $lastName = trim($_POST['LastName']);
    $position = trim($_POST['Position']);

    $stmt = $conn->prepare("UPDATE employees SET FirstName = ?, LastName = ?, Position = ? WHERE EmployeeID = ?");
    $stmt->bind_param("sssi", $firstName, $lastName, $position, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        die("Profile adjustment crashed: " . $stmt->error);
    }
}
?>