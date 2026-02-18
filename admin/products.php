<?php
require '../config/auth.php';
require '../config/db.php';

// SEARCH
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";
$filterCategory = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : "";

// FETCH CATEGORIES
$categoryList = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");

// FETCH SUPPLIERS
$supplierList = $conn->query("SELECT id, name FROM suppliers ORDER BY name");

// MAIN QUERY
$query = "
    SELECT 
        p.id,
        p.name,
        p.category,
        p.supplier_price,
        p.selling_price,
        p.stock,
        s.name AS supplier_name,
        p.supplier_id
    FROM products p
    LEFT JOIN suppliers s ON s.id = p.supplier_id
    WHERE p.name LIKE '%$search%'
";

if (!empty($filterCategory)) {
    $query .= " AND p.category = '$filterCategory' ";
}

$query .= " ORDER BY p.name ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Product Management</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f4f6fb;
    }

    /* SIDEBAR */
    .sidebar {
        width: 230px;
        height: 100vh;
        background: #1e2a38;
        position: fixed;
        left: 0;
        top: 0;
        color: white;
        padding-top: 20px;
    }
    .sidebar a {
        color: white;
        padding: 15px 20px;
        display: block;
        text-decoration: none;
    }
    .sidebar a:hover { background:#0d6efd; }

    .main {
        margin-left: 230px;
        padding: 30px;
    }

    .btn-add {
        padding: 10px 15px;
        background: #28a745;
        color: white;
        border-radius: 5px;
        cursor: pointer;
        border: none;
    }

    input, select {
        padding: 8px;
        border: 1px solid #aaa;
        border-radius: 5px;
        font-size: 15px;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    th {
        background: #1e2a38;
        color: white;
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }

    /* MODAL (same structure as customers.php) */
    .modal-bg {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.4);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    .modal-box {
        background: white;
        width: 450px;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .modal-box input,
    .modal-box select {
        width: 100%;
        padding: 8px;
        margin-bottom: 12px;
        border-radius: 5px;
        border: 1px solid #aaa;
        font-size: 15px;
    }

    .btn-save {
        background:#0d6efd; 
        color:white; 
        padding:10px 15px; 
        border-radius:5px; 
        border:none;
    }
    .btn-cancel {
        background:#dc3545; 
        color:white; 
        padding:10px 15px; 
        border-radius:5px; 
        border:none;
    }
</style>

<script>
function openAdd() {
    document.getElementById("modalAdd").style.display = "flex";
}
function closeAdd() { 
    document.getElementById("modalAdd").style.display = "none"; 
}

function openEdit(id, name, category, supplier_id, supplier_price, selling_price, stock) {
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_category").value = category;
    document.getElementById("edit_supplier_id").value = supplier_id;
    document.getElementById("edit_supplier_price").value = supplier_price;
    document.getElementById("edit_selling_price").value = selling_price;
    document.getElementById("edit_stock").value = stock;

    document.getElementById("modalEdit").style.display = "flex";
}
function closeEdit() {
    document.getElementById("modalEdit").style.display = "none";
}
</script>

</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">MENU</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php" style="background:#0d6efd;">Product Management</a>
    <a href="suppliers.php">Supplier Management</a>
    <a href="customers.php">Customer Management</a>
    <a href="sales.php">Sales Management</a>
    <a href="payments.php">Payments</a>
    <a href="reports.php">Reports</a>
    <a href="../pages/logout.php" style="background:#dc3545;">Logout</a>
</div>

<div class="main">
    <h1>Product Management</h1>

    <form method="GET" style="display:flex; gap:10px; margin-bottom:20px;">
        <button type="button" class="btn-add" onclick="openAdd()">+ Add Product</button>

        <input type="text" name="search" placeholder="Search product..." value="<?= $search ?>">

        <select name="category">
            <option value="">All Categories</option>
            <?php while ($c = $categoryList->fetch_assoc()): ?>
                <option value="<?= $c['category'] ?>" <?= ($filterCategory === $c['category']) ? 'selected' : '' ?>>
                    <?= $c['category'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn-save">Filter</button>
    </form>

    <table>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Supplier</th>
            <th>Supplier Price</th>
            <th>Selling Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['supplier_name'] ?></td>
            <td>₱<?= number_format($row['supplier_price'], 2) ?></td>
            <td>₱<?= number_format($row['selling_price'], 2) ?></td>
            <td><?= $row['stock'] ?></td>

            <td>
                <a href="#"
                   onclick="openEdit(
                       '<?= $row['id'] ?>',
                       '<?= addslashes($row['name']) ?>',
                       '<?= addslashes($row['category']) ?>',
                       '<?= $row['supplier_id'] ?>',
                       '<?= $row['supplier_price'] ?>',
                       '<?= $row['selling_price'] ?>',
                       '<?= $row['stock'] ?>'
                   )">Edit</a>
                |
                <a href="product_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete product?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- ADD PRODUCT MODAL -->
<div class="modal-bg" id="modalAdd">
    <div class="modal-box">

        <h2>Add Product</h2>

        <form action="product_add_action.php" method="POST">

            <label>Product Name:</label>
            <input type="text" name="name" required>

            <label>Category:</label>
            <input type="text" name="category" required>

            <label>Supplier:</label>
            <select name="supplier_id" required>
                <option value="">-- Select Supplier --</option>
                <?php 
                $supplierList2 = $conn->query("SELECT id, name FROM suppliers ORDER BY name");
                while ($s = $supplierList2->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                <?php endwhile; ?>
            </select>

            <label>Supplier Price:</label>
            <input type="number" step="0.01" min="0" name="supplier_price" required>

            <label>Selling Price:</label>
            <input type="number" step="0.01" min="0" name="selling_price" required>

            <label>Stock:</label>
            <input type="number" step="1" min="0" name="stock" required>

            <button class="btn-save">Save</button>
            <button type="button" onclick="closeAdd()" class="btn-cancel">Cancel</button>

        </form>

    </div>
</div>

<!-- EDIT PRODUCT MODAL -->
<div class="modal-bg" id="modalEdit">
    <div class="modal-box">

        <h2>Edit Product</h2>

        <form action="product_edit_action.php" method="POST">

            <input type="hidden" name="id" id="edit_id">

            <label>Product Name:</label>
            <input type="text" id="edit_name" name="name" required>

            <label>Category:</label>
            <input type="text" id="edit_category" name="category" required>

            <label>Supplier:</label>
            <select id="edit_supplier_id" name="supplier_id">
                <option value="">-- Select Supplier --</option>
                <?php
                $supplierList3 = $conn->query("SELECT id, name FROM suppliers ORDER BY name");
                while ($s = $supplierList3->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                <?php endwhile; ?>
            </select>

            <label>Supplier Price:</label>
            <input type="number" id="edit_supplier_price" step="0.01" min="0" name="supplier_price" required>

            <label>Selling Price:</label>
            <input type="number" id="edit_selling_price" step="0.01" min="0" name="selling_price" required>

            <label>Stock:</label>
            <input type="number" id="edit_stock" step="1" min="0" name="stock" required>

            <button class="btn-save">Update</button>
            <button type="button" onclick="closeEdit()" class="btn-cancel">Cancel</button>

        </form>

    </div>
</div>

</body>
</html>
