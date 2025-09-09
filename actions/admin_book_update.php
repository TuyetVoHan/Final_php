<?php
// file: actions/admin_book_update.php (Phiên bản cuối cùng, đã sửa theo yêu cầu)
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Bảo vệ
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);

    if (!$book_id) {
        header('Location: ../admin/books/index.php');
        exit();
    }
    
    // Dữ liệu văn bản luôn được chuẩn bị để cập nhật
    $data = [
        'title'       => $_POST['title'],
        'author'      => $_POST['author'],
        'category_id' => !empty($_POST['category_id']) ? $_POST['category_id'] : null,
        'year'        => $_POST['year'],
        'price'       => $_POST['price'],
        'quantity'    => $_POST['quantity'],
        'description' => $_POST['description']
    ];

    // Xử lý upload ảnh mới nếu có
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/books/';
        
        // ✅ SỬA LỖI: Chỉ lấy tên file gốc, không thêm timestamp
        $cover_name = basename($_FILES['cover']['name']); 
        $target_file = $upload_dir . $cover_name;
        
        // Di chuyển file đã upload
        if (move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
            // Nếu thành công, thêm tên file mới vào mảng dữ liệu để cập nhật
            $data['cover'] = $cover_name;
        } else {
            // Nếu thất bại, tạo thông báo lỗi và dừng lại
            $_SESSION['error_message'] = "Sorry, there was an error uploading your file. Please check folder permissions.";
            header('Location: ../admin/books/edit.php?id=' . $book_id);
            exit();
        }
    }

    // Gọi hàm updateBook với toàn bộ dữ liệu (bao gồm cả ảnh bìa nếu có)
    if (updateBook($pdo, $book_id, $data)) {
        $_SESSION['success_message'] = "Book updated successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to update book in the database.";
    }

    header('Location: ../admin/books/index.php');
    exit();
}