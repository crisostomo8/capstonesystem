<?php
require '../config/auth.php';
require '../config/db.php';

$edit = false;
$customer = [
    "name" => "",
    "contact" => "",
    "address" => ""
];

if (isset($_GET['id'])) {
    $edit = true;
    $id = $_GET['id'];

    $query = $conn->query("SELECT * FROM customers WHERE id = $id");
    $customer = $query->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $edit ? "Edit" : "Add" ?> Customer</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6fb;
        }

        .modal-box {
            width: 450px;
            background: white;
            margin: 60px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .modal-box h2 { margin-top: 0; }

        .form-group { margin-bottom: 15px; }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #aaa;
        }

        .btn-save {
            background: #0d6efd;
            border: none;
            padding: 10px 15px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-cancel {
            background: #dc3545;
            border: none;
            padding: 10px 15px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

    </style>
</head>
<body>

<div class="modal-box">
    <h2><?= $edit ? "Edit Customer" : "Add Customer" ?></h2>

    <form action="customer_save.php" method="POST">
        <input type="hidden" name="id" value="<?= $edit ? $customer['id'] : "" ?>">

        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" value="<?= $customer['name'] ?>" required>
        </div>

        <div class="form-group">
            <label>Contact:</label>
            <input type="text" name="contact" value="<?= $customer['contact'] ?>">
        </div>

        <div class="form-group">
            <label>Address:</label>
            <textarea name="address" rows="3"><?= $customer['address'] ?></textarea>
        </div>

        <button class="btn-save">Save</button>
        <a href="customers.php"><button type="button" class="btn-cancel">Cancel</button></a>
    </form>
</div>

</body>
</html>
