<?php
require '../config/auth.php';
require '../config/db.php';

$name = $_POST['name'];
$category = $_POST['category'];
$supplier_id = $_POST['supplier_id'];
$supplier_price = $_POST['supplier_price'];
$selling_price = $_POST['selling_price'];
$stock = $_POST['stock'];

$stmt = $conn->prepare("
    INSERT INTO products 
    (name, category, supplier_id, supplier_price, selling_price, stock)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("ssiddi",
    $name,
    $category,
    $supplier_id,
    $supplier_price,
    $selling_price,
    $stock
);

if ($stmt->execute()) {
    header("Location: products.php?success=1");
    exit;
} else {
    echo "ERROR: " . $conn->error;
}
