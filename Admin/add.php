<?php
session_start();
require_once __DIR__ . '/../Script/config.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];

    // Image upload
    $image = $_FILES["image"]["name"];
    $target = "../uploads/" . basename($image);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target);

    $stmt = $conn->prepare("
        INSERT INTO products (name, description, price, stock, image)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$name, $description, $price, $stock, $image]);

    // Redirect back to admin panel so the modal workflow remains on the dashboard
    header("Location: admin.php?added=1");
    exit();
}
?>
<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">
    Name:<br>
    <input type="text" name="name" required><br><br>

    Description:<br>
    <textarea name="description"></textarea><br><br>

    Price:<br>
    <input type="number" step="0.01" name="price" required><br><br>

    Stock:<br>
    <input type="number" name="stock" required><br><br>

    Image:<br>
    <input type="file" name="image" required><br><br>

    <button type="submit">Add Product</button>
</form>
