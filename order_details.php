<?php
// file: order_details.php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Yêu cầu người dùng phải đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Lấy ID đơn hàng từ URL
$order_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$order_id) {
    // Chuyển hướng nếu không có ID hợp lệ
    header('Location: order_history.php');
    exit();
}

// Lấy chi tiết đơn hàng
$orderData = getOrderDetailsById($pdo, $order_id);

// BẢO MẬT: Đảm bảo người dùng chỉ xem được đơn hàng của chính mình
if (!$orderData || $orderData['details']['user_id'] != $_SESSION['user_id']) {
    // Nếu không tìm thấy đơn hàng hoặc đơn hàng không thuộc về người dùng này,
    // chuyển hướng họ về trang lịch sử.
    header('Location: order_history.php');
    exit();
}

$details = $orderData['details'];
$items = $orderData['items'];
?>

<div class="container">
    <h1 class="page-title">Order Details #<?php echo htmlspecialchars($details['order_id']); ?></h1>

    <div class="order-details-container">
        <div class="order-meta">
            <p><strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($details['created_at'])); ?></p>
            <p><strong>Order Status:</strong> <span class="status-<?php echo strtolower(htmlspecialchars($details['status'])); ?>"><?php echo htmlspecialchars($details['status']); ?></span></p>
            <p><strong>Order Total:</strong> $<?php echo number_format($details['total'], 2); ?></p>
        </div>

        <h2 class="section-title">Items in this Order</h2>
        <table class="order-history-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['title']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="back-link-container">
            <a href="order_history.php" class="view-more-btn">&larr; Back to Order History</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>