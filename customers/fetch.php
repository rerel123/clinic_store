<?php
// Gi-siguro nga naka-connect sa db kung independently gi-run
include_once '../includes/db.php';

$result = $conn->query("SELECT * FROM customers ORDER BY CustomerID ASC");

if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Gi-sanitize ang array row gamit ang json_encode para dili maguba ang HTML buttons
        $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        
        echo "<tr>
                <td class='fw-bold text-muted'>#C-".htmlspecialchars($row['CustomerID'])."</td>
                <td class='fw-bold'>".htmlspecialchars($row['CustomerName'])."</td>
                <td>".htmlspecialchars($row['ContactName'])."</td>
                <td>".htmlspecialchars($row['Address'])."</td>
                <td>".htmlspecialchars($row['City'])."</td>
                <td>".htmlspecialchars($row['Country'])."</td>
                <td class='text-center'>
                    <button class='btn btn-sm btn-outline-success rounded-3 me-1' onclick='openEditModal($jsonData)'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button class='btn btn-sm btn-outline-danger rounded-3' onclick='deleteCustomer(".htmlspecialchars($row['CustomerID'])." )'>
                        <i class='bi bi-trash3-fill'></i> Delete
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7' class='text-center text-muted py-4'>No customer profiles found inside the system framework.</td></tr>";
}
?>