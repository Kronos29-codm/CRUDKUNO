
<?php
    // Include database connection
    include "db/db_connect.php";

    // Check if 'id' is set and is numeric
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = (int)$_GET['id'];
        // Delete student
        $sql = "DELETE FROM students WHERE id = $id";
        $conn->query($sql);
    }
    // Redirect back to index.php
    header("Location: index.php");
    exit();
?>