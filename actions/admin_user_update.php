<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

checkAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['user_id'];
    $data = [
        'name' => $_POST['name'],
        'username' => $_POST['username'],
        'email' => $_POST['email'],
        'role' => $_POST['role']
    ];
    if (updateUserByAdmin($pdo, $id, $data)) {
        $_SESSION['success_message'] = "User updated successfully!";
    }
    header('Location: ../admin/users/index.php');
    exit();
}