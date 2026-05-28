<?php
include_once '../includes/db.php';

$result = $conn->query("SELECT * FROM categories ORDER BY CategoryID DESC");

if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        
        echo "<tr>
                <td class='fw-bold text-muted'>#CAT-".htmlspecialchars($row['CategoryID'])."</td>
                <td class='fw-bold'>".htmlspecialchars($row['CategoryName'])."</td>
                <td>".htmlspecialchars($row['Description'])."</td>
                <td class='text-center' style='min-width: 180px;'>
                    <button class='btn btn-sm btn-outline-success rounded-3 me-1' onclick='openEditModal($jsonData)'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button class='btn btn-sm btn-outline-danger rounded-3' onclick='deleteCategory(".htmlspecialchars($row['CategoryID'])." )'>
                        <i class='bi bi-trash3-fill'></i> Delete
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4' class='text-center text-muted py-4'>No product categories logged within the inventory parameters.</td></tr>";
}
?>