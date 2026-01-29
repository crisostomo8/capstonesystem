<?php
require '../config/db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$supplier_price = $_POST['supplier_price'];
$selling_price = $_POST['selling_price'];
$stock = $_POST['stock'];
$supplier_id = $_POST['supplier_id'];

$sql = "UPDATE products SET 
        name = ?, 
        category = ?,
        supplier_price = ?, 
        selling_price = ?, 
        stock = ?, 
        supplier_id = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);

// 7 VALUES = 7 TYPES
// s = string, d = decimal/float, i = integer
$stmt->bind_param("ssddiii", 
    $name, 
    $category, 
    $supplier_price, 
    $selling_price, 
    $stock, 
    $supplier_id, 
    $id
);

if ($stmt->execute()) {
    header("Location: products.php?updated=1");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
