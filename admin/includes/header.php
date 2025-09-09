<?php
// file: admin/includes/header.php (Đã sửa lỗi)

// Sử dụng __DIR__ để có đường dẫn tuyệt đối, đảm bảo luôn tìm thấy file functions.php
require_once __DIR__ . '/../../includes/functions.php'; 
checkAdmin(); // Gọi hàm bảo mật

// Giả sử thư mục gốc của bạn là "OnlineBookstore"
// Nếu bạn đổi tên thư mục, hãy thay đổi nó ở đây
$base_url = "/OnlineBookstore"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bookstore</title>
    
    <link rel="stylesheet" href="<?php echo $base_url; ?>/public/css/style.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/public/css/admin_style.css">
</head>
<body>
    <button class="admin-menu-toggle">&#9776;</button>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h1 class="admin-logo">Admin</h1>
        <nav class="admin-nav">
            <a href="<?php echo $base_url; ?>/admin/index.php">Dashboard</a>
            <a href="<?php echo $base_url; ?>/admin/books/index.php">Books</a>
            <a href="<?php echo $base_url; ?>/admin/categories/index.php">Categories</a>
            <a href="<?php echo $base_url; ?>/admin/users/index.php">Users</a>
            <a href="<?php echo $base_url; ?>/admin/orders/index.php">Orders</a>
            <a href="<?php echo $base_url; ?>/actions/logout.php">Logout</a>
        </nav>
    </aside>
    <main class="admin-main-content">