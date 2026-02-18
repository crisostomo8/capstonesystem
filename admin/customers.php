<?php 
require '../config/auth.php';
require '../config/db.php';

// PAGINATION
$limit = 8;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// SEARCH
$search = "";
$searchQuery = "";
if (!empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $searchQuery = "WHERE c.name LIKE '%$search%' OR c.contact LIKE '%$search%'";
}

// FETCH CUSTOMERS + BALANCE COMPUTATION
$query = "
    SELECT 
        c.id,
        c.name,
        c.contact,
        c.address,

        IFNULL(SUM(s.total_amount), 0) AS total_purchases,
        IFNULL(SUM(p.amount_paid), 0) AS total_payments,
        (IFNULL(SUM(s.total_amount), 0) - IFNULL(SUM(p.amount_paid), 0)) AS balance

    FROM customers c
    LEFT JOIN sales s ON s.customer_id = c.id
    LEFT JOIN payments p ON p.customer_id = c.id
    $searchQuery
    GROUP BY c.id
    ORDER BY c.name
    LIMIT $start, $limit
";

$result = $conn->query($query);

// TOTAL PAGES
$totalRows = $conn->query("SELECT COUNT(*) AS total FROM customers c $searchQuery")->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Management</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f4f6fb;
    }

    /* SIDEBAR (your original CSS) */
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

    /* Buttons */
    .btn-add {
        padding: 10px 15px;
        background: #28a745;
        color: white;
        border-radius: 5px;
        cursor: pointer;
        border: none;
    }

    /* Search bar */
    .search-box { float: right; }
    .search-input {
        padding: 8px;
        width: 260px;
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

    /* MODALS - clean version */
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
    .modal-box textarea {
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

    /* Pagination */
    .pagination { text-align:center; margin-top:20px; }
    .pagination a {
        padding: 8px 12px;
        background: #ddd;
        margin: 3px;
        border-radius: 5px;
        text-decoration:none;
        color:black;
    }
    .pagination a.active { background:#0d6efd; color:white; }
</style>

<script>
function openAdd() { document.getElementById("modalAdd").style.display = "flex"; }
function closeAdd() { document.getElementById("modalAdd").style.display = "none"; }

function openEdit(id, name, contact, address) {
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_contact").value = contact;
    document.getElementById("edit_address").value = address;
    document.getElementById("modalEdit").style.display = "flex";
}
function closeEdit() { document.getElementById("modalEdit").style.display = "none"; }
</script>

</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">MENU</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Product Management</a>
    <a href="suppliers.php">Supplier Management</a>
    <a href="customers.php" style="background:#0d6efd;">Customer Management</a>
    <a href="sales.php">Sales Management</a>
    <a href="payments.php">Payments</a>
    <a href="reports.php">Reports</a>
    <a href="../pages/logout.php" style="background:#dc3545;">Logout</a>
</div>

<div class="main">
    <h1>Customer Management</h1>

    <form class="search-box" method="GET">
        <input type="text" name="search" value="<?= $search ?>" class="search-input" placeholder="Search customer...">
    </form>

    <button class="btn-add" onclick="openAdd()">+ Add Customer</button>
    <br><br><br>

    <table>
        <tr>
            <th>Name</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Total Purchases</th>
            <th>Total Payments</th>
            <th>Balance</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['contact'] ?></td>
            <td><?= $row['address'] ?></td>
            <td>₱<?= number_format($row['total_purchases'], 2) ?></td>
            <td>₱<?= number_format($row['total_payments'], 2) ?></td>
            <td><b style="color:red;">₱<?= number_format($row['balance'], 2) ?></b></td>

            <td>
                <a href="#" 
                   onclick="openEdit('<?= $row['id'] ?>','<?= addslashes($row['name']) ?>','<?= addslashes($row['contact']) ?>','<?= addslashes($row['address']) ?>')">Edit</a>
                |
                <a href="customer_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete customer?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="pagination">
        <?php for ($i=1; $i <= $totalPages; $i++): ?>
            <a class="<?= ($i==$page)?'active':'' ?>" href="?page=<?= $i ?>&search=<?= $search ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</div>

<!-- ADD CUSTOMER MODAL -->
<div class="modal-bg" id="modalAdd">
    <div class="modal-box">

        <h2>Add Customer</h2>

        <form action="customer_save.php" method="POST">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Contact:</label>
            <input type="text" name="contact">

            <label>Address:</label>
            <textarea name="address"></textarea>

            <button class="btn-save">Save</button>
            <button type="button" onclick="closeAdd()" class="btn-cancel">Cancel</button>
        </form>

    </div>
</div>

<!-- EDIT CUSTOMER MODAL -->
<div class="modal-bg" id="modalEdit">
    <div class="modal-box">

        <h2>Edit Customer</h2>

        <form action="customer_save.php" method="POST">

            <input type="hidden" name="id" id="edit_id">

            <label>Name:</label>
            <input type="text" id="edit_name" name="name" required>

            <label>Contact:</label>
            <input type="text" id="edit_contact" name="contact">

            <label>Address:</label>
            <textarea id="edit_address" name="address"></textarea>

            <button class="btn-save">Update</button>
            <button type="button" onclick="closeEdit()" class="btn-cancel">Cancel</button>
        </form>

    </div>
</div>

</body>
</html>
