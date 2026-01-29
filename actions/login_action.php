<?php
session_start();
require '../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Simple password match (you said you'll use admin123 for now)
    if ($password === $user['password']) {

        // Save user info in session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];

        // Redirect based on role
        if ($user['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
            exit();
        } 
        elseif ($user['role'] === 'staff') {
            header("Location: ../staff/dashboard.php");
            exit();
        }
    }
}

// If login failed
header("Location: ../pages/login.php?error=1");
exit();
?>
