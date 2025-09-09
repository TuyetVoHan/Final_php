<?php
// file: success.php
require_once 'includes/header.php'; // Header sẽ bắt đầu session

// Lấy ID đơn hàng từ session (nếu có)
$orderId = $_SESSION['last_order_id'] ?? null;
unset($_SESSION['last_order_id']); // Xóa đi để không hiển thị lại khi tải lại trang
?>

<div class="container">
    <div class="success-container">
        <h1>Thank You For Your Order!</h1>
        <?php if ($orderId): ?>
            <p>Your order has been placed successfully. Your order number is <strong>#<?php echo htmlspecialchars($orderId); ?></strong>.</p>
        <?php else: ?>
            <p>Your order has been placed successfully.</p>
        <?php endif; ?>
        <p>We will process it shortly. You can view your order history in your profile.</p>
        <a href="index.php" class="checkout-btn">Continue Shopping</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>