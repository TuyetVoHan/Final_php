<?php

// Thông tin kết nối CSDL
$host = 'localhost';         // Hoặc địa chỉ IP của server CSDL
$dbname = 'online_bookstore'; // Tên cơ sở dữ liệu của bạn
$username = 'root';       // Tên người dùng CSDL
$password = '';     // Mật khẩu CSDL
$charset = 'utf8mb4';        // Bộ mã hóa ký tự

// Cấu hình DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// Cấu hình các tùy chọn cho PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Bật chế độ báo lỗi (quan trọng khi phát triển)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Đặt chế độ lấy dữ liệu mặc định là mảng kết hợp
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Tắt chế độ mô phỏng prepare statement để tăng bảo mật
];

// Tiến hành kết nối
try {
    // Tạo một đối tượng PDO mới để kết nối
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    // Nếu kết nối thất bại, hiển thị thông báo lỗi và dừng chương trình
    // Trong môi trường thực tế, bạn nên ghi lỗi vào file log thay vì hiển thị ra màn hình
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}