<?php
require '../config/auth.php';
require '../config/db.php';

// Fetch customers
$customers = $conn->query("SELECT id, name FROM customers ORDER BY name");

// Fetch products
$products = $conn->query("SELECT id, name, category, selling_price, stock FROM products ORDER BY name");

// Fetch categories
$categories = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
?>

<!DOCTYPE html>
<html>
<head>
<title>Sales Management</title>

<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background:#f4f6fb;
}
.sidebar {
    width:230px;
    height:100vh;
    background:#1e2a38;
    position:fixed;
    left:0;
    top:0;
    color:white;
    padding-top:20px;
}
.sidebar a {
    color:white;
    padding:15px 20px;
    display:block;
    text-decoration:none;
}
.sidebar a:hover { background:#0d6efd; }

.main {
    margin-left:230px;
    padding:30px;
}

.btn {
    padding:8px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    color:white;
}
.btn-add { background:#28a745; }
.btn-save { background:#0d6efd; }
.btn-delete { background:#dc3545; }

table {
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
th {
    background:#1e2a38;
    color:white;
}
th, td {
    padding:10px;
    border-bottom:1px solid #ddd;
}

input, select {
    padding:6px;
}

.top-controls {
    display:flex;
    gap:15px;
    align-items:flex-end;
    margin-bottom:15px;
    flex-wrap:wrap;
}
</style>

<script>
let cart = [];
let allProducts = [];

function loadProducts() {
    allProducts = Array.from(document.querySelectorAll("#productList option"));
}

function filterByCategory() {
    let category = document.getElementById("categoryFilter").value;
    let list = document.getElementById("productList");
    list.innerHTML = "";

    allProducts.forEach(opt => {
        if(category === "" || opt.dataset.category === category) {
            list.appendChild(opt);
        }
    });
}

function addToCart() {
    let input = document.getElementById("product_input").value;
    let option = document.querySelector("#productList option[value='"+input+"']");
    let qty = parseInt(document.getElementById("qty").value);

    if(!option) {
        alert("Please select a valid product");
        return;
    }

    let productId = option.dataset.id;
    let price = parseFloat(option.dataset.price);

    let existing = cart.find(item => item.product_id == productId);
    if(existing) {
        existing.qty += qty;
    } else {
        cart.push({
            product_id: productId,
            name: input,
            price: price,
            qty: qty
        });
    }

    renderCart();
}

function removeItem(index) {
    cart.splice(index,1);
    renderCart();
}

function renderCart() {
    let tbody = document.getElementById("cartBody");
    tbody.innerHTML = "";
    let total = 0;

    cart.forEach((item, i) => {
        let subtotal = item.qty * item.price;
        total += subtotal;

        tbody.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>${item.qty}</td>
                <td>₱${item.price.toFixed(2)}</td>
                <td>₱${subtotal.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-delete" onclick="removeItem(${i})">X</button>
                </td>
            </tr>
        `;
    });

    applyDiscount(total);
    document.getElementById("cart_data").value = JSON.stringify(cart);
}

function applyDiscount(total) {
    let discount = parseFloat(document.getElementById("discount").value) || 0;
    let final = total - discount;
    if(final < 0) final = 0;

    document.getElementById("total").innerText = "₱" + total.toFixed(2);
    document.getElementById("finalTotal").innerText = "₱" + final.toFixed(2);
    document.getElementById("final_amount").value = final.toFixed(2);
}

window.onload = loadProducts;
</script>

</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">MENU</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Product Management</a>
    <a href="suppliers.php">Supplier Management</a>
    <a href="customers.php">Customer Management</a>
    <a href="sales.php" style="background:#0d6efd;">Sales Management</a>
    <a href="payments.php">Payments</a>
    <a href="reports.php">Reports</a>
    <a href="../pages/logout.php" style="background:#dc3545;">Logout</a>
</div>

<div class="main">
<h1>Sales Management</h1>

<form action="sales_save.php" method="POST">

<div class="top-controls">

<div>
<label>Customer</label><br>
<select name="customer_id" required>
    <option value="">Select</option>
    <?php while($c = $customers->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
    <?php endwhile; ?>
</select>
</div>

<div>
<label>Category</label><br>
<select id="categoryFilter" onchange="filterByCategory()">
    <option value="">All</option>
    <?php while($cat = $categories->fetch_assoc()): ?>
        <option value="<?= $cat['category'] ?>"><?= $cat['category'] ?></option>
    <?php endwhile; ?>
</select>
</div>

<div>
<label>Product (type)</label><br>
<input list="productList" id="product_input" placeholder="Type product name">
<datalist id="productList">
<?php while($p = $products->fetch_assoc()): ?>
<option 
    value="<?= $p['name'] ?>"
    data-id="<?= $p['id'] ?>"
    data-price="<?= $p['selling_price'] ?>"
    data-category="<?= $p['category'] ?>">
</option>
<?php endwhile; ?>
</datalist>
</div>

<div>
<label>Qty</label><br>
<input type="number" id="qty" value="1" min="1">
</div>

<div>
<br>
<button type="button" class="btn btn-add" onclick="addToCart()">Add</button>
</div>

</div>

<table>
<tr>
<th>Product</th>
<th>Qty</th>
<th>Price</th>
<th>Subtotal</th>
<th>Action</th>
</tr>
<tbody id="cartBody"></tbody>
</table>

<br>

<label>Discount (₱)</label>
<input type="number" id="discount" value="0" min="0" oninput="renderCart()">

<h3>Total: <span id="total">₱0.00</span></h3>
<h2>Final Total: <span id="finalTotal">₱0.00</span></h2>

<input type="hidden" name="cart_data" id="cart_data">
<input type="hidden" name="final_amount" id="final_amount">

<button class="btn btn-save">Save Sale</button>
</form>
</div>
</body>
</html>
