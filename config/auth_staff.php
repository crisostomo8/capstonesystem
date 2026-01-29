<?php
session_start();

// Must be logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../pages/login.php");
    exit();
}

// Must be staff
if ($_SESSION['user']['role'] !== 'staff') {
    header("Location: ../admin/dashboard.php"); // redirect admin
    exit();
}
?>
