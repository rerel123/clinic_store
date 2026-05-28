<?php
include '../includes/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM employees WHERE EmployeeID = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=deleted");
        exit();
    } else {
        die("Dismissal deployment crashed: " . $stmt->error);
    }
}
?>