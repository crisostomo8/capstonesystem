<?php
session_start();

// Must be logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../pages/login.php");
    exit();
}

// Must be admin
if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: ../staff/dashboard.php"); // redirect staff
    exit();
}
?>
