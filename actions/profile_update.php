<?php
// file: actions/profile_update.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Yêu cầu người dùng phải đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    
    // Thu thập dữ liệu từ form
    $data = [
        'name'    => $_POST['name'],
        'phone'   => $_POST['phone'],
        'address' => $_POST['address']
    ];

    // Gọi hàm để cập nhật profile
    if (updateUserProfile($pdo, $userId, $data)) {
        $_SESSION['success_message'] = "Your profile has been updated successfully!";
        // Cập nhật lại tên chào mừng nếu người dùng đổi tên
        $_SESSION['user_name'] = $data['name'];
    } else {
        $_SESSION['error_message'] = "There was an error updating your profile. Please try again.";
    }

    // Chuyển hướng về lại trang profile
    header('Location: ../profile.php');
    exit();
}