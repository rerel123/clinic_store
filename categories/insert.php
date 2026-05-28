<?php
// 1. Include your database connection setup
include '../includes/db.php';

// 2. Check if the form was actually submitted via POST from the modal button
if (isset($_POST['submit_insert'])) {
    
    // 3. Capture and clean input data to remove rogue trailing whitespaces
    $categoryName = trim($_POST['CategoryName']);
    $description  = trim($_POST['Description']);

    // 4. Validate that fields are not completely empty spaces
    if (empty($categoryName) || empty($description)) {
        header("Location: index.php?status=error&message=" . urlencode("All fields are required."));
        exit();
    }

    /* 
     * 5. Prepared Statements (Crucial Security)
     * This safeguards your application from SQL Injection attacks.
     */
    $query = "INSERT INTO categories (CategoryName, Description) VALUES (?, ?)";
    
    if ($stmt = $conn->prepare($query)) {
        // "ss" indicates both parameters bound are strings
        $stmt->bind_param("ss", $categoryName, $description);
        
        // 6. Execute the query and check if it ran successfully
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            
            // Redirect with a success status and customized message
            header("Location: index.php?status=success&message=" . urlencode("New category saved successfully! ✨"));
            exit();
        } else {
            // Execution failed (e.g., duplicate category name if it's a unique field)
            $errorMsg = $stmt->error;
            $stmt->close();
            $conn->close();
            
            header("Location: index.php?status=error&message=" . urlencode("Database Error: " . $errorMsg));
            exit();
        }
    } else {
        // Query preparation failed
        header("Location: index.php?status=error&message=" . urlencode("Failed to prepare database statement."));
        exit();
    }
} else {
    // If someone tries to access insert.php directly via URL, kick them back to the dashboard
    header("Location: index.php");
    exit();
}
?>