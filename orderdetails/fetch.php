<?php
include_once '../includes/db.php';

// LEFT JOIN sa products table para mapagawas nato ang ngalan sa produkto bisag ID ang gi-input
$query = "SELECT od.*, p.ProductName 
          FROM orderdetails od
          LEFT JOIN products p ON od.ProductID = p.ProductID
          ORDER BY od.OrderDetailID DESC";

$result = $conn->query($query);

if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        
        echo "<tr>
                <td class='fw-bold text-muted'>#DET-".htmlspecialchars($row['OrderDetailID'])."</td>
                <td><span class='badge bg-light text-dark border px-2 py-1'>#ORD-".htmlspecialchars($row['OrderID'])."</span></td>
                <td><span class='badge bg-secondary px-2 py-1 rounded'>ID: ".htmlspecialchars($row['ProductID'])."</span></td>
                <td class='fw-bold text-dark'>".htmlspecialchars($row['ProductName'] ?? 'Unknown/Dropped Item')."</td>
                <td class='fw-bold text-success'><i class='bi bi-box-seam me-1'></i> ".htmlspecialchars($row['Quantity'])." pcs</td>
                <td class='text-center'>
                    <button class='btn btn-sm btn-outline-success rounded-3 me-1' onclick='openEditModal($jsonData)'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button class='btn btn-sm btn-outline-danger rounded-3' onclick='deleteDetail(".htmlspecialchars($row['OrderDetailID'])." )'>
                        <i class='bi bi-trash3-fill'></i> Delete
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6' class='text-center text-muted py-4'>No product detail configurations linked to existing orders.</td></tr>";
}
?>