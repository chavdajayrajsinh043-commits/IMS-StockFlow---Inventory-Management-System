<?php
require_once "config/auth_helper.php";

// Redirect based on authentication status
if (isset($_SESSION['user_id'])) {
    header("Location: pages/dashboard.php");
} else {
    header("Location: pages/login.php");
}
exit();
?>
