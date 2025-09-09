<?php
// file: admin/orders/index.php
require_once '../../includes/db_connect.php';
require_once '../includes/header.php';

$orders = getAllOrders($pdo);
?>
<div class="container-fluid">
    <h1 class="page-title">Manage Orders</h1>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td>$<?php echo number_format($order['total'], 2); ?></td>
                        <td><span class="status-<?php echo strtolower(htmlspecialchars($order['status'])); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                        <td><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a href="view.php?id=<?php echo $order['order_id']; ?>" class="btn btn-primary">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>