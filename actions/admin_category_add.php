<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

checkAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (createCategory($pdo, $_POST['name'])) {
        $_SESSION['success_message'] = "Category added successfully!";
    }
    header('Location: ../admin/categories/index.php');
    exit();
}