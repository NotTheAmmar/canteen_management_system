<?php
// Admin Gatekeeper Script
// Include this at the top of every admin page to ensure only staff can access it

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user_type'] != 'Staff') {
    header("Location: ../login.php");
    exit();
}

?>
