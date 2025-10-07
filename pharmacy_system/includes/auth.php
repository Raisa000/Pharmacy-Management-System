<?php
if (session_status() === PHP_SESSION_NONE) session_start();


function ensure_logged_in() {
if (!isset($_SESSION['id'])) {
header('Location: /pharmacy_system/public/login.php');
exit();
}
}
?>