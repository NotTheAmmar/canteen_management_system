<?php
include 'admin_check.php';
include '../db_connect.php';

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: manage_menu.php");
    exit();
}

$item_id = (int)$_GET['id'];
$current_status = (int)$_GET['status'];

$new_status = ($current_status == 1) ? 0 : 1;

$stmt = $conn->prepare("UPDATE MenuItem SET is_available = ? WHERE item_id = ?");
$stmt->bind_param("ii", $new_status, $item_id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    // Redirect back to manage_menu with success
    header("Location: manage_menu.php?message=Availability_toggled_successfully");
    exit();
} else {
    $stmt->close();
    $conn->close();
    // Redirect back with error
    header("Location: manage_menu.php?error=Failed_to_toggle_availability");
    exit();
}
?>
