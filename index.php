<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("config/db.php");

if (isset($_SESSION['user'])) {
    header("Location: pages/dashboard.php");
    exit();
} else {
    header("Location: auth/login.php");
    exit();
}
?>