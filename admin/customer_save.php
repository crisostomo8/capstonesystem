<?php
require '../config/auth.php';
require '../config/db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$contact = $_POST['contact'];
$address = $_POST['address'];

if ($id == "") {
    // INSERT
    $sql = "INSERT INTO customers (name, contact, address)
            VALUES ('$name', '$contact', '$address')";
} else {
    // UPDATE
    $sql = "UPDATE customers SET 
            name='$name',
            contact='$contact',
            address='$address'
            WHERE id=$id";
}

$conn->query($sql);

header("Location: customers.php");
exit();
?>
