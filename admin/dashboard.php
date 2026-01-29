<?php require '../config/auth.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="assets/css/sidebar.css">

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
            padding-top: 20px;
            position: fixed;
            left: 0;
            top: 0;
            color: white;
        }

        .sidebar h2 {
            text-align: center;
        }

        .sidebar a {
            display: block;
            padding: 14px 20px;
            text-decoration: none;
            color: white;
            font-size: 15px;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #0d6efd;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 30px;
        }

        h1 {
            margin-bottom: 20px;
        }

        /* DASHBOARD CARDS */
        .card-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            margin-bottom: 10px;
            font-size: 16px;
            color: #555;
        }

        .card .value {
            font-size: 28px;
            font-weight: bold;
        }

        /* TABLE */
        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            border-collapse: collapse;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #1e2a38;
            color: white;
        }
    </style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>MENU</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Product Management</a>
    <a href="suppliers.php">Supplier Management</a>
    <a href="customers.php">Customer Management</a>
    <a href="sales.php">Sales Management</a>
    <a href="payments.php">Payments</a>
    <a href="reports.php">Reports</a>
    <a href="../pages/logout.php" style="background:#dc3545;">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <h1>Dashboard</h1>
    <p>Welcome, <?php echo $_SESSION['user']['username']; ?>!</p>

    <!-- DASHBOARD CARDS -->
    <div class="card-container">
        <div class="card">
            <h3>Products Sold</h3>
            <div class="value">120</div>
        </div>

        <div class="card">
            <h3>Sales Today</h3>
            <div class="value">₱8,500</div>
        </div>

        <div class="card">
            <h3>Revenue This Month</h3>
            <div class="value">₱3,000</div>
        </div>

        <div class="card">
            <h3>Invoices</h3>
            <div class="value">12</div>
        </div>
    </div>

    <!-- TOP PRODUCT -->
    <div class="card" style="margin-bottom:30px; text-align:left;">
        <h3>Top Product</h3>
        <p><strong>Cement</strong> — 45 units sold this week</p>
    </div>

    <!-- RECENT TRANSACTIONS -->
    <h3>Recent Transactions</h3>
    <table>
        <tr>
            <th>Customer</th>
            <th>Product</th>
            <th>Qty</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>

        <tr>
            <td>Juan Dela Cruz</td>
            <td>Cement</td>
            <td>3</td>
            <td>₱750</td>
            <td>2025-10-27</td>
        </tr>

        <tr>
            <td>Maria Santos</td>
            <td>Gravel</td>
            <td>2</td>
            <td>₱300</td>
            <td>2025-10-27</td>
        </tr>

    </table>

</div>

</body>
</html>
