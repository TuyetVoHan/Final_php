<?php
// file: checkout.php (Đã cập nhật)
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Bảo vệ trang: Yêu cầu người dùng phải đăng nhập
if (!isset($_SESSION['user_id'])) {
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

// Lấy thông tin người dùng hiện tại để điền vào form
$user = getUserById($pdo, $_SESSION['user_id']);

// Tính tổng tiền giỏ hàng
$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}
?>

<div class="container">
    <h1 class="page-title">Checkout</h1>
    
    <div class="checkout-layout">
        <div class="shipping-info">
            <h2>Shipping Information</h2>
            <form action="actions/place_order.php" method="POST" class="checkout-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Shipping Address</label>
                    <textarea id="address" name="address" class="form-control" rows="4" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
                
                <input type="hidden" name="total_amount" value="<?php echo $cart_total; ?>">
                
                <button type="submit" class="checkout-btn large">Place Order</button>
            </form>
        </div>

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
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>