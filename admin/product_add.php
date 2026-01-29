<?php require '../config/auth.php'; require '../config/db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body style="font-family: Arial;">

<h2>Add New Product</h2>

<form action="product_add_action.php" method="POST">

    <label>Product Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Category:</label><br>
    <input type="text" name="category" required><br><br>

    <label>Supplier:</label><br>
    <select name="supplier_id" required>
        <option value="">-- Select Supplier --</option>
        <?php
        $result = $conn->query("SELECT * FROM suppliers ORDER BY name");
        while ($row = $result->fetch_assoc()):
        ?>
            <option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Supplier Price:</label><br>
    <input type="number" step="0.01" name="supplier_price" required><br><br>

    <label>Selling Price:</label><br>
    <input type="number" step="0.01" name="selling_price" required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" required><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>
