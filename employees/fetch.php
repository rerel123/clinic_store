<?php
include_once '../includes/db.php';

$result = $conn->query("SELECT * FROM employees ORDER BY EmployeeID DESC");

if($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        
        echo "<tr>
                <td class='fw-bold text-muted'>#EMP-".htmlspecialchars($row['EmployeeID'])."</td>
                <td class='fw-bold text-dark'>".htmlspecialchars($row['FirstName'])."</td>
                <td class='fw-bold text-dark'>".htmlspecialchars($row['LastName'])."</td>
                <td><span class='badge bg-light text-success border border-success-subtle px-3 py-2 rounded-pill'><i class='bi bi-person-badge me-1'></i> ".htmlspecialchars($row['Position'])."</span></td>
                <td class='text-center' style='width: 180px;'>
                    <button class='btn btn-sm btn-outline-success rounded-3 me-1' onclick='openEditModal($jsonData)'>
                        <i class='bi bi-pencil-square'></i> Edit
                    </button>
                    <button class='btn btn-sm btn-outline-danger rounded-3' onclick='deleteEmployee(".htmlspecialchars($row['EmployeeID'])." )'>
                        <i class='bi bi-trash3-fill'></i> Delete
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center text-muted py-4'>No staff members logged within the personnel dashboard rosters.</td></tr>";
}
?>