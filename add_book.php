<?php
require 'db.php';

$title    = trim($_POST['title'] ?? '');
$author   = trim($_POST['author'] ?? '');
$category = trim($_POST['category'] ?? '');
$quantity = $_POST['quantity'] ?? '';

if ($title === '' || $author === '' || $category === '' || $quantity === '') {
    header("Location: index.php?err=" . urlencode("All fields are required."));
    exit;
}

$quantity = (int)$quantity;
if ($quantity < 0) {
    header("Location: index.php?err=" . urlencode("Quantity cannot be negative."));
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO books (title, author, category, quantity) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssi", $title, $author, $category, $quantity);
mysqli_stmt_execute($stmt);

header("Location: index.php?msg=" . urlencode("Book added successfully."));
exit;