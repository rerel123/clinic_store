<?php
include '../includes/db.php';

if (isset($_POST['submit_update'])) {
    $id = intval($_POST['CategoryID']);
    $name = trim($_POST['CategoryName']);
    $description = trim($_POST['Description']);

    $stmt = $conn->prepare("UPDATE categories SET CategoryName = ?, Description = ? WHERE CategoryID = ?");
    $stmt->bind_param("ssi", $name, $description, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=updated");
        exit();
    }
}
?>