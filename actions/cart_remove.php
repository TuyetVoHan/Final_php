<?php
session_start();

// Get book ID from the URL
$book_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($book_id) {
    // Check if the item exists in the cart and remove it
    if (isset($_SESSION['cart'][$book_id])) {
        unset($_SESSION['cart'][$book_id]);
        $_SESSION['success_message'] = "Item successfully removed from cart.";

    }
}

// Redirect back to the cart page
header('Location: ../cart.php');
exit();