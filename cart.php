<?php
require_once 'includes/header.php'; // Header will start the session

// Initialize total
$cart_total = 0;
?>

<div class="container">
    <h1 class="page-title">Your Shopping Cart</h1>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <?php 
            echo $_SESSION['success_message']; 
            unset($_SESSION['success_message']); // Xóa thông báo sau khi hiển thị
            ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th colspan="2">Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        
                        <td class="cart-item-cover">
                            <img src="uploads/books/<?php echo htmlspecialchars($item['cover']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        </td>
                        <td class="cart-item-title">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form action="actions/cart_update.php" method="POST" class="cart-quantity-form">
                                <input type="hidden" name="book_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="cart-quantity-input">
                                <button type="submit" class="update-btn">Update</button>
                            </form>
                        </td>
                        <td>
                            <?php
                                $subtotal = $item['price'] * $item['quantity'];
                                $cart_total += $subtotal;
                                echo '$' . number_format($subtotal, 2);
                            ?>
                        </td>
                        <td>
                           <a href="actions/cart_remove.php?id=<?php echo $item['id']; ?>" class="remove-btn" onclick="return confirm('Are you sure you want to remove this item?');">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <h2 class="cart-total">Grand Total: $<?php echo number_format($cart_total, 2); ?></h2>
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>

    <?php else: ?>
        <p>Your shopping cart is empty. <a href="books.php">Continue shopping</a>.</p>
    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>