<?php
include 'db/db_conn.php';

// Check if ID is provided
if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM products WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to index after delete
        header("location:index.php?message=deleted");
        exit;
    } else {
        echo "Error Deleting Product:" . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>