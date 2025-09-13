<?php
include(__DIR__ . "/includes/db.php");

if (isset($_POST['table_no'])) {
    $table_no = (int)$_POST['table_no'];

    // ✅ Option 1: Delete served/printed orders
    $conn->query("DELETE FROM orders WHERE table_no=$table_no AND added_to_bill=1");

    // ✅ Option 2: Just mark them as cleared (safer for record keeping)
    // $conn->query("UPDATE orders SET added_to_bill=0 WHERE table_no=$table_no");

    echo "Bill cleared for table $table_no";
} else {
    echo "No table number received.";
}
?>
