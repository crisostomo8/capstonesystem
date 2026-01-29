<?php
require '../config/db.php';

$name = $_POST['name'];
$contact = $_POST['contact'];

$stmt = $conn->prepare("INSERT INTO suppliers (name, contact) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $contact);
$stmt->execute();

header("Location: suppliers.php");
exit;
?>
