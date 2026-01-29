<?php
require '../config/db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM suppliers WHERE id=$id");

header("Location: suppliers.php");
exit;
?>
