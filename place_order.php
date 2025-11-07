<?php
session_start();

include 'db_connect.php';

if (isset($_POST['item_id']) && isset($_POST['quantity']) && isset($_SESSION['user_id'])) {
    $item_id = (int)$_POST['item_id'];
    $quantity = (int)$_POST['quantity'];
    $user_id = (int)$_SESSION['user_id'];
    $order_type = 'Online'; 

    $stmt = $conn->prepare("CALL PlaceNewOrder(?, ?, ?, ?)");
    $stmt->bind_param("iiis", $user_id, $item_id, $quantity, $order_type);

    if ($stmt->execute()) {
        header("Location: index.php?message=Order_Success");
        $stmt->close();
        $conn->close();
        exit();
    } else {
        $error_message = $stmt->error;
        header("Location: index.php?error=" . urlencode($error_message));
        $stmt->close();
        $conn->close();
        exit();
    }

} else {
    header("Location: index.php?error=Missing_Data_or_Not_Logged_In");
    $conn->close();
    exit();
}

?>