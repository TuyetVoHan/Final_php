<?php
// file: actions/register_handler.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $username = $_POST['username']; // <-- Lấy username
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // --- Cập nhật Validation ---
    if ($password !== $confirm_password) {
        $_SESSION['error_message'] = "Passwords do not match.";
        header('Location: ../register.php');
        exit();
    }

    // ✅ KIỂM TRA USERNAME ĐÃ TỒN TẠI CHƯA
    if (findUserByUsername($pdo, $username)) {
        $_SESSION['error_message'] = "This username is already taken.";
        header('Location: ../register.php');
        exit();
    }

    // Vẫn giữ lại kiểm tra email để đảm bảo email là duy nhất
    if (findUserByEmail($pdo, $email)) {
        $_SESSION['error_message'] = "An account with this email already exists.";
        header('Location: ../register.php');
        exit();
    }

    // Hash the password for security
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Gọi hàm createUser với tham số username mới
    if (createUser($pdo, $name, $email, $passwordHash, $username)) {
        // Chuyển hướng đến trang đăng nhập với thông báo thành công (tùy chọn)
        header('Location: ../login.php');
        exit();
    } else {
        $_SESSION['error_message'] = "An error occurred during registration. Please try again.";
        header('Location: ../register.php');
        exit();
    }
}