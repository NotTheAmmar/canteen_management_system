<?php
include 'admin_check.php';
include '../db_connect.php';

if (!isset($_POST['order_id']) || !isset($_POST['new_status'])) {
    header("Location: manage_orders.php?error=Missing_data");
    exit();
}

$order_id = (int)$_POST['order_id'];
$new_status = trim($_POST['new_status']);

$valid_statuses = ['Pending', 'Completed', 'Cancelled'];
if (!in_array($new_status, $valid_statuses)) {
    header("Location: manage_orders.php?error=Invalid_status");
    exit();
}

$stmt = $conn->prepare("UPDATE `Order` SET status = ? WHERE order_id = ?");
$stmt->bind_param("si", $new_status, $order_id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: manage_orders.php?message=Order_status_updated_successfully");
    exit();
} else {
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    header("Location: manage_orders.php?error=" . urlencode($error));
    exit();
}
?>
