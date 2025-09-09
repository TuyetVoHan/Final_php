<?php
// file: actions/login_handler.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = findUserByUsername($pdo, $username);

    // Xác thực người dùng và mật khẩu
    if ($user && password_verify($password, $user['password'])) {
        // Mật khẩu chính xác, thiết lập các biến session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // BƯỚC KIỂM TRA VAI TRÒ VÀ CHUYỂN HƯỚNG
        if ($user['role'] === 'admin') {
            // Nếu là admin, chuyển hướng đến trang Dashboard
            header('Location: ../admin/index.php');
        } else {
            // Nếu là khách hàng, chuyển hướng về trang chủ
            header('Location: ../index.php');
        }
        exit(); // Dừng kịch bản sau khi chuyển hướng

    } else {
        // Sai thông tin đăng nhập
        $_SESSION['error_message'] = "Invalid username or password.";
        header('Location: ../login.php');
        exit();
    }
}