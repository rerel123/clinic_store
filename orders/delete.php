<?php

include '../includes/db.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // DELETE CHILD TABLES FIRST IF NEEDED
    // Example:
    // mysqli_query($conn, "DELETE FROM order_details WHERE OrderID='$id'");

    $query = "
        DELETE FROM orders
        WHERE OrderID = '$id'
    ";

    if (mysqli_query($conn, $query)) {

        header("Location: index.php?status=deleted");
        exit();

    } else {

        die("Delete Failed: " . mysqli_error($conn));

    }

} else {

    header("Location: index.php");
    exit();

}

?>