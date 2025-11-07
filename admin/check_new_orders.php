<?php
// API endpoint to check for new pending orders
// Returns JSON with pending order count

include 'admin_check.php';
include '../db_connect.php';

$sql = "SELECT COUNT(*) AS pending_count FROM `Order` WHERE status = 'Pending'";
$result = $conn->query($sql);

$row = $result->fetch_assoc();
$count = (int)$row['pending_count'];

$conn->close();

header('Content-Type: application/json');

echo json_encode(['pending_count' => $count]);
exit();
?>
