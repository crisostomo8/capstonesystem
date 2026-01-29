<?php
require '../config/db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$contact = $_POST['contact'];

$stmt = $conn->prepare("UPDATE suppliers SET name=?, contact=? WHERE id=?");
$stmt->bind_param("ssi", $name, $contact, $id);
$stmt->execute();

header("Location: suppliers.php");
exit;
?>
