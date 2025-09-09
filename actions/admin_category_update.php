<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

checkAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['category_id'];
    $name = $_POST['name'];
    if (updateCategory($pdo, $id, $name)) {
        $_SESSION['success_message'] = "Category updated successfully!";
    }
    header('Location: ../admin/categories/index.php');
    exit();
}