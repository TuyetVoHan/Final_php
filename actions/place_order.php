<?php
// file: actions/place_order.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Yêu cầu người dùng phải đăng nhập và giỏ hàng không được trống
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $cart = $_SESSION['cart'];
    $total = (float)$_POST['total_amount']; // Lấy tổng tiền từ form

    // Gọi hàm để tạo đơn hàng
    $orderId = createOrder($pdo, $userId, $cart, $total);

    if ($orderId) {
        // Nếu thành công, xóa giỏ hàng
        unset($_SESSION['cart']);

        // Lưu ID đơn hàng vào session để hiển thị trên trang thành công
        $_SESSION['last_order_id'] = $orderId;
        
        // Chuyển hướng đến trang thông báo thành công
        header('Location: ../success.php');
        exit();
    } else {
        // Nếu thất bại, thông báo lỗi và quay lại trang checkout
        $_SESSION['error_message'] = 'There was an error placing your order. Please try again.';
        header('Location: ../checkout.php');
        exit();
    }
} else {
    // Nếu không phải là POST request, chuyển hướng về trang chủ
    header('Location: ../index.php');
    exit();
}