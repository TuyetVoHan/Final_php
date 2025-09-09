<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

checkAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id && deleteCategory($pdo, $id)) {
    $_SESSION['success_message'] = "Category deleted successfully!";
}
header('Location: ../admin/categories/index.php');
exit();