<?php
include '../includes/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM orderdetails WHERE OrderDetailID = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=deleted");
        exit();
    } else {
        die("Removal collapsed: " . $stmt->error);
    }
}
?>