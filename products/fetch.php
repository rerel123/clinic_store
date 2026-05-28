<?php
include_once '../includes/db.php';

// LEFT JOIN para mapagawas gihapon nato ang Text Names sa Supplier ug Category para nindot tan-awon sa table, pero manual inputs gihapon ang gigamit sa forms.
$query = "SELECT p.*, s.SupplierName, c.CategoryName 
          FROM products p
          LEFT JOIN suppliers s ON p.SupplierID = s.SupplierID
          LEFT JOIN categories c ON p.CategoryID = c.CategoryID
          ORDER BY p.ProductID DESC";

$result = $conn->query($query);

if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        
        $supplierDisplay = $row['SupplierName'] ? htmlspecialchars($row['SupplierName'])." (ID: ".$row['SupplierID'].")" : "ID: ".$row['SupplierID']." (No Profile)";
        $categoryDisplay = $row['CategoryName'] ? htmlspecialchars($row['CategoryName']) : "ID: ".$row['CategoryID'];

        echo "<tr>
                <td class='fw-bold text-muted'>#P-".htmlspecialchars($row['ProductID'])."</td>
                <td class='fw-bold text-dark'>".htmlspecialchars($row['ProductName'])."</td>
                <td>".$supplierDisplay."</td>
                <td><span class='badge bg-light text-success border border-success-subtle px-3 py-2 rounded-pill'>".$categoryDisplay."</span></td>
                <td>".htmlspecialchars($row['Unit'])."</td>
                <td class='fw-bold text-success'>₱".number_format($row['Price'], 2)."</td>
                <td class='text-center'>
                    <button class='btn btn-sm btn-outline-success rounded-3 me-1' onclick='openEditModal($jsonData)'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button class='btn btn-sm btn-outline-danger rounded-3' onclick='deleteProduct(".htmlspecialchars($row['ProductID'])." )'>
                        <i class='bi bi-trash3-fill'></i> Delete
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7' class='text-center text-muted py-4'>No batch products logged inside the warehouse registers.</td></tr>";
}
?>