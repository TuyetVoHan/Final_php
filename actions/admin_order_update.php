<?php
// file: actions/admin_order_update.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

checkAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $status = $_POST['status']; // Giả sử status luôn là một trong các giá trị hợp lệ

    if ($order_id && $status) {
        if (updateOrderStatus($pdo, $order_id, $status)) {
            $_SESSION['success_message'] = "Order status updated successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to update order status.";
        }
    }
    // Chuyển hướng về lại trang danh sách đơn hàng
    header('Location: ../admin/orders/index.php');
    exit();
}