<?php
// file: actions/cart_add.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Chỉ xử lý nếu request là POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
    
    // ✅ KIỂM TRA NẾU QUANTITY KHÔNG ĐƯỢC GỬI, MẶC ĐỊNH LÀ 1
    $quantity_to_add = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    if (!$quantity_to_add) {
        $quantity_to_add = 1; // Mặc định số lượng là 1
    }

    if ($book_id && $quantity_to_add > 0) {
        // ... (phần logic còn lại của file giữ nguyên)
        if (isset($_SESSION['cart'][$book_id])) {
            $_SESSION['cart'][$book_id]['quantity'] += $quantity_to_add;
        } else {
            $book = getBookById($pdo, $book_id);
            if ($book) {
                $_SESSION['cart'][$book_id] = [
                    'id'        => $book['book_id'],
                    'title'     => $book['title'],
                    'price'     => $book['price'],
                    'cover'     => $book['cover'],
                    'quantity'  => $quantity_to_add
                ];
            }
        }
        $_SESSION['success_message'] = "Item(s) added to cart successfully!";
    }
}

// Chuyển hướng người dùng về lại trang trước đó
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();