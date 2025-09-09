<?php
// file: actions/admin_book_delete.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Bảo vệ
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied.");
}

$book_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($book_id) {
    if (deleteBook($pdo, $book_id)) {
        $_SESSION['success_message'] = "Book deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to delete book.";
    }
}

header('Location: ../admin/books/index.php');
exit();