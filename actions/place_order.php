<?php
// file: actions/place_order.php (Đã cập nhật)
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
    $total = (float)$_POST['total_amount'];

    // Thu thập thông tin giao hàng từ form
    $shippingDetails = [
        'name'    => $_POST['name'],
        'phone'   => $_POST['phone'],
        'address' => $_POST['address']
    ];

    // Gọi hàm để tạo đơn hàng với thông tin giao hàng
    $orderId = createOrder($pdo, $userId, $shippingDetails, $cart, $total);

    if ($orderId) {
        unset($_SESSION['cart']);
        $_SESSION['last_order_id'] = $orderId;
        header('Location: ../success.php');
        exit();
    } else {
        $_SESSION['error_message'] = 'There was an error placing your order. Please try again.';
        header('Location: ../checkout.php');
        exit();
    }
} else {
    header('Location: ../index.php');
    exit();
}