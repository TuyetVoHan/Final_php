<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'];
    $quantity = (int)$_POST['quantity'];

    // Check if the cart and the item exist
    if (isset($_SESSION['cart'][$book_id])) {
        if ($quantity > 0) {
            // Update the quantity
            $_SESSION['cart'][$book_id]['quantity'] = $quantity;
        } else {
            // If quantity is 0 or less, remove the item
            unset($_SESSION['cart'][$book_id]);
        }
    }
        $_SESSION['success_message'] = "Cart updated successfully!";
}

// Redirect back to the cart page
header('Location: ../cart.php');
exit();