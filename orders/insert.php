<?php

include '../includes/db.php';

if(isset($_POST['submit_insert'])){

    $CustomerID = $_POST['CustomerID'];
    $OrderDate  = $_POST['OrderDate'];
    $ShipperID  = $_POST['ShipperID'];

    $insert = mysqli_query($conn, "

        INSERT INTO orders
        (CustomerID, OrderDate, ShipperID)

        VALUES
        ('$CustomerID', '$OrderDate', '$ShipperID')

    ");

    if($insert){

        header("Location: index.php");

    }else{

        echo mysqli_error($conn);

    }

}
?>