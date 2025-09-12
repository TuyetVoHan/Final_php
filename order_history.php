<?php
// file: order_history.php (Đã cập nhật)
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Yêu cầu người dùng phải đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Lấy tất cả đơn hàng của người dùng hiện tại
$orders = getOrdersByUserId($pdo, $_SESSION['user_id']);
?>

<div class="container">
    <h1 class="page-title">My Order History</h1>

    <?php if (!empty($orders)): ?>
        <table class="order-history-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th> </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['order_id']; ?></td>
                        <td><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></td>
                        <td>$<?php echo number_format($order['total'], 2); ?></td>
                        <td>
                            <span class="status-<?php echo strtolower(htmlspecialchars($order['status'])); ?>">
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="btn-view">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You have not placed any orders yet. <a href="books.php">Start shopping now!</a></p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>