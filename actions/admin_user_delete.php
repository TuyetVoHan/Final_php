<?php
// file: actions/admin_user_delete.php (Đã cập nhật)
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

checkAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Đảm bảo ID hợp lệ và không phải là admin chính hoặc chính mình
if ($id && $id != 1 && $id != $_SESSION['user_id']) {
    
    // ✅ BƯỚC KIỂM TRA MỚI: Kiểm tra xem người dùng có đơn hàng không
    if (checkUserHasOrders($pdo, $id)) {
        // Nếu có, tạo thông báo lỗi và không xóa
        $_SESSION['error_message'] = "Cannot delete this user because they have existing orders.";
    } else {
        // Nếu không có đơn hàng, tiến hành xóa
        if (deleteUser($pdo, $id)) {
            $_SESSION['success_message'] = "User deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to delete user.";
        }
    }
} else {
    // Đặt thông báo lỗi nếu hành động không hợp lệ
    $_SESSION['error_message'] = "Invalid delete action.";
}

// Chuyển hướng về lại trang danh sách người dùng
header('Location: ../admin/users/index.php');
exit();