<?php
// file: checkout.php
require_once 'includes/header.php'; // Header sẽ bắt đầu session

// BẢO VỆ TRANG: Yêu cầu người dùng phải đăng nhập
if (!isset($_SESSION['user_id'])) {
    // Lưu lại trang hiện tại để có thể quay lại sau khi đăng nhập
    $_SESSION['redirect_url'] = 'checkout.php'; 
    $_SESSION['error_message'] = 'Please login to proceed to checkout.';
    header('Location: login.php');
    exit();
}

// Chuyển hướng nếu giỏ hàng trống
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

// Tính toán lại tổng tiền để đảm bảo chính xác
$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}
?>

<div class="container">
    <h1 class="page-title">Checkout</h1>
    
    <div class="checkout-layout">
        <div class="order-summary">
            <h2>Order Summary</h2>
            <table class="summary-table">
                <?php foreach ($_SESSION['cart'] as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['title']); ?> (x<?php echo $item['quantity']; ?>)</td>
                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="summary-total">
                    <td><strong>Total</strong></td>
                    <td><strong>$<?php echo number_format($cart_total, 2); ?></strong></td>
                </tr>
            </table>
        </div>

        <div class="shipping-info">
            <h2>Shipping Information</h2>
            <form action="actions/place_order.php" method="POST">
                <p>Your order will be shipped to the address on file.</p>
                <p><em>(In a real application, you would have a form here to enter shipping details.)</em></p>
                
                <input type="hidden" name="total_amount" value="<?php echo $cart_total; ?>">
                
                <button type="submit" class="checkout-btn large">Place Order</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>