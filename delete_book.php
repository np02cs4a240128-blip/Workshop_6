<?php
require 'db.php';

$book_id = (int)($_POST['book_id'] ?? 0);
$return_category = trim($_POST['return_category'] ?? '');

if ($book_id <= 0) {
    header("Location: index.php?err=" . urlencode("Invalid book ID."));
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM books WHERE book_id = ?");
mysqli_stmt_bind_param($stmt, "i", $book_id);
mysqli_stmt_execute($stmt);

if ($return_category !== '') {
    header("Location: index.php?category=" . urlencode($return_category) . "&msg=" . urlencode("Book deleted successfully."));
} else {
    header("Location: index.php?msg=" . urlencode("Book deleted successfully."));
}
exit;