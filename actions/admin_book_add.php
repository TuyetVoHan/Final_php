<?php
// file: actions/admin_book_add.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Bảo vệ: Chỉ admin mới được thực hiện hành động này
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Xử lý upload ảnh bìa
    $cover_name = "default.jpg"; // Ảnh mặc định nếu upload lỗi
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/books/';
        $cover_name = basename($_FILES['cover']['name']);
        $target_file = $upload_dir . $cover_name;
        move_uploaded_file($_FILES['cover']['tmp_name'], $target_file);
    }
    
    // Chuẩn bị dữ liệu để chèn vào CSDL
    $data = [
        'title' => $_POST['title'],
        'author' => $_POST['author'],
        'category_id' => !empty($_POST['category_id']) ? $_POST['category_id'] : null,
        'year' => $_POST['year'],
        'price' => $_POST['price'],
        'quantity' => $_POST['quantity'],
        'description' => $_POST['description'],
        'cover' => $cover_name
    ];

    if (createBook($pdo, $data)) {
        $_SESSION['success_message'] = "Book added successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to add book.";
    }

    header('Location: ../admin/books/index.php');
    exit();
}