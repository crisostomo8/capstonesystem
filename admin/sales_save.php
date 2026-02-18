<?php
require '../config/db.php';

$customer_id = $_POST['customer_id'];
$cart = json_decode($_POST['cart_data'], true);

$total = 0;
foreach($cart as $item){
    $total += $item['price'] * $item['qty'];
}

// Insert sale
$conn->query("INSERT INTO sales (customer_id, total_amount) 
              VALUES ('$customer_id','$total')");

$sale_id = $conn->insert_id;

// Insert items
foreach($cart as $item){
    $pid = $item['product_id'];
    $qty = $item['qty'];
    $price = $item['price'];

    $conn->query("INSERT INTO sales_items 
                  (sale_id, product_id, qty, price)
                  VALUES ('$sale_id','$pid','$qty','$price')");

    // Update stock
    $conn->query("UPDATE products 
                  SET stock = stock - $qty 
                  WHERE id = $pid");
}

header("Location: sales.php");
