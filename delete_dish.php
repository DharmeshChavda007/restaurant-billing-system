<?php
// ✅ Correct path for DB connection
include 'includes/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    // Delete the dish from database
    $conn->query("DELETE FROM menu WHERE id = $id");

    // Redirect back to menu page
    header("Location: menu.php");
    exit;
} else {
    echo "No dish ID provided.";
}
?>
