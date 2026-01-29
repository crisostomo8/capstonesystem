<?php 
require '../config/auth_staff.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">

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
            margin-bottom: 30px;
            font-size: 20px;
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

        .card-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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
    <h2>STAFF MENU</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="customers.php">Customers</a>
    <a href="orders.php">Orders</a>
    <a href="payments.php">Payments</a>
    <a href="../pages/logout.php" style="background:#dc3545;">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <h1>Dashboard</h1>
    <p>Welcome, <?php echo $_SESSION['user']['username']; ?>!</p>

    <!-- DASHBOARD CARDS -->
    <div class="card-container">
        <div class="card">
            <h3>Orders Today</h3>
            <div class="value">35</div>
        </div>

        <div class="card">
            <h3>Payments Received</h3>
            <div class="value">₱5,200</div>
        </div>

        <div class="card">
            <h3>Pending Deliveries</h3>
            <div class="value">4</div>
        </div>
    </div>

    <!-- RECENT TRANSACTIONS -->
    <h3>Recent Orders</h3>
    <table>
        <tr>
            <th>Customer</th>
            <th>Items</th>
            <th>Total</th>
            <th>Date</th>
        </tr>

        <tr>
            <td>Juan Dela Cruz</td>
            <td>3 items</td>
            <td>₱750</td>
            <td>2025-10-27</td>
        </tr>

        <tr>
            <td>Maria Santos</td>
            <td>2 items</td>
            <td>₱300</td>
            <td>2025-10-27</td>
        </tr>

    </table>

</div>

</body>
</html>