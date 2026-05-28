<?php
include_once '../includes/db.php';

$result = $conn->query("SELECT * FROM suppliers ORDER BY SupplierID DESC");

if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        
        echo "<tr>
                <td class='fw-bold text-muted'>#SUP-".htmlspecialchars($row['SupplierID'])."</td>
                <td class='fw-bold text-dark'>".htmlspecialchars($row['SupplierName'])."</td>
                <td>".htmlspecialchars($row['ContactName'])."</td>
                <td>".htmlspecialchars($row['Address'])."</td>
                <td>".htmlspecialchars($row['City'])."</td>
                <td>".htmlspecialchars($row['Country'])."</td>
                <td><i class='bi bi-telephone text-success me-1'></i> ".htmlspecialchars($row['Phone'])."</td>
                <td class='text-center'>
                    <button class='btn btn-sm btn-outline-success rounded-3 me-1' onclick='openEditModal($jsonData)'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button class='btn btn-sm btn-outline-danger rounded-3' onclick='deleteSupplier(".htmlspecialchars($row['SupplierID'])." )'>
                        <i class='bi bi-trash3-fill'></i> Delete
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='8' class='text-center text-muted py-4'>No supplier distributors logged inside the directory parameters.</td></tr>";
}
?>