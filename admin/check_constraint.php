<?php
include 'admin_check.php';
include '../db_connect.php';

$sql = "SELECT CONSTRAINT_NAME, CHECK_CLAUSE 
        FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS 
        WHERE CONSTRAINT_SCHEMA = 'canteen_db' 
        AND TABLE_NAME = 'MenuItem'";

$result = $conn->query($sql);

echo "<h2>MenuItem Table Constraints:</h2>";
echo "<pre>";
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Constraint Name: " . $row['CONSTRAINT_NAME'] . "\n";
        echo "Check Clause: " . $row['CHECK_CLAUSE'] . "\n\n";
    }
} else {
    echo "No constraints found.\n";
}
echo "</pre>";

$sql2 = "SELECT DISTINCT category FROM MenuItem ORDER BY category";
$result2 = $conn->query($sql2);

echo "<h2>Existing Categories in Database:</h2>";
echo "<pre>";
if ($result2->num_rows > 0) {
    while($row = $result2->fetch_assoc()) {
        echo "- " . $row['category'] . "\n";
    }
} else {
    echo "No menu items found.\n";
}
echo "</pre>";

$conn->close();
?>
