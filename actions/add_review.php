<?php
// file: actions/add_review.php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Yêu cầu người dùng phải đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
    $user_id = $_SESSION['user_id'];
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment']);

    // BẢO MẬT: Kiểm tra lại lần nữa xem người dùng có thực sự đã mua sách không
    if ($book_id && $rating && hasUserPurchasedBook($pdo, $user_id, $book_id)) {
        if (addReview($pdo, $book_id, $user_id, $rating, $comment)) {
            $_SESSION['success_message'] = "Your review has been submitted successfully!";
        } else {
            $_SESSION['error_message'] = "There was an error submitting your review.";
        }
    } else {
        $_SESSION['error_message'] = "You are not authorized to review this book.";
    }

    // Chuyển hướng về lại trang chi tiết sách
    header('Location: ../book_details.php?id=' . $book_id);
    exit();
}