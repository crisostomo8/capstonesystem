<?php
session_start();

// If already logged in → redirect based on role
if (isset($_SESSION['user'])) {

    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
        exit();
    }

    if ($_SESSION['user']['role'] === 'staff') {
        header("Location: ../staff/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- SYSTEM TITLE -->
<h2 style="text-align:center; font-size:28px; color:#1a73e8; margin-top:40px;">
    Sales Management and Billing System
</h2>
<p style="text-align:center; margin-top:-10px; color:#666; margin-bottom:30px;">
    D&M's Construction Supply
</p>

<div class="container">
    <h1>Login</h1>

    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;">Invalid username or password!</p>
    <?php endif; ?>

    <form action="../actions/login_action.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
