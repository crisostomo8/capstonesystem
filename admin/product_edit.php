<?php 
require '../config/auth.php';
require '../config/db.php';

$id = $_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body style="font-family: Arial;">

<h2>Edit Product</h2>

<form action="product_edit_action.php" method="POST">
<input type="hidden" name="id" value="<?= $product['id']; ?>">

<label>Product Name:</label><br>
<input type="text" name="name" value="<?= $product['name']; ?>" required><br><br>

<label>Supplier:</label><br>
<select name="supplier_id" required>
    <?php
    $suppliers = $conn->query("SELECT * FROM suppliers ORDER BY name");
    while ($s = $suppliers->fetch_assoc()):
        $selected = ($s['id'] == $product['supplier_id']) ? "selected" : "";
    ?>
    <option value="<?= $s['id']; ?>" <?= $selected; ?>><?= $s['name']; ?></option>
    <?php endwhile; ?>
</select><br><br>

<label>Supplier Price:</label><br>
<input type="number" step="0.01" name="supplier_price" value="<?= $product['supplier_price']; ?>" required><br><br>

<label>Selling Price:</label><br>
<input type="number" step="0.01" name="selling_price" value="<?= $product['selling_price']; ?>" required><br><br>

<label>Stock:</label><br>
<input type="number" name="stock" value="<?= $product['stock']; ?>" required><br><br>

<button type="submit">Update</button>
</form>

</body>
</html>
