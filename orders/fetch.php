<?php

include_once '../includes/db.php';

$query = "
    SELECT 
        o.*, 
        c.CustomerName, 
        s.ShipperName 

    FROM orders o

    LEFT JOIN customers c 
        ON o.CustomerID = c.CustomerID

    LEFT JOIN shippers s 
        ON o.ShipperID = s.ShipperID

    ORDER BY o.OrderID DESC
";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        $jsonData = htmlspecialchars(
            json_encode($row),
            ENT_QUOTES,
            'UTF-8'
        );

        $formattedDate = date(
            'M d, Y - h:i A',
            strtotime($row['OrderDate'])
        );

        echo "

        <tr>

            <td class='fw-bold text-muted'>
                #ORD-" . htmlspecialchars($row['OrderID']) . "
            </td>

            <td>
                <span class='badge bg-secondary px-2 py-1 rounded'>
                    ID: " . htmlspecialchars($row['CustomerID']) . "
                </span>
            </td>

            <td class='fw-bold text-dark'>
                " . htmlspecialchars(
                        $row['CustomerName']
                        ?? 'No Matching Customer Record'
                    ) . "
            </td>

            <td>
                <i class='bi bi-clock-history text-muted me-1'></i>
                " . $formattedDate . "
            </td>

            <td>
                <span class='badge bg-light text-success border border-success-subtle px-3 py-2 rounded-pill'>
                    " . htmlspecialchars(
                            $row['ShipperName']
                            ?? 'Shipper ID: ' . $row['ShipperID']
                        ) . "
                </span>
            </td>

            <td class='text-center'>

                <!-- EDIT BUTTON -->
                <button
                    class='btn btn-sm btn-outline-success rounded-3 me-1'

                    onclick='openEditModal($jsonData)'>

                    <i class='bi bi-pencil-square'></i>
                    Edit

                </button>

                <!-- DELETE BUTTON -->
                <button
                    class='btn btn-sm btn-outline-danger rounded-3'

                    onclick='deleteOrder(" . htmlspecialchars($row['OrderID']) . ")'>

                    <i class='bi bi-trash3-fill'></i>
                    Delete

                </button>

            </td>

        </tr>

        ";
    }

} else {

    echo "
        <tr>
            <td colspan='6' class='text-center text-muted py-4'>
                No transaction orders recorded inside database frameworks.
            </td>
        </tr>
    ";
}

?>