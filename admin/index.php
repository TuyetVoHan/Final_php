<?php
// file: admin/index.php
require_once '../includes/db_connect.php'; // Kết nối DB trước
require_once 'includes/header.php';     // Header đã gọi checkAdmin() và các hàm

// Lấy dữ liệu thống kê
$totalBooks = getTotalBookCount($pdo);
$totalCustomers = getTotalUserCount($pdo);
$totalOrders = getTotalOrderCount($pdo);
$totalSales = getTotalSales($pdo);
$recentOrders = getRecentOrders($pdo);
?>

<div class="dashboard">
    <h1 class="page-title">Dashboard</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h2>Total Books</h2>
            <p><?php echo $totalBooks; ?></p>
        </div>
        <div class="stat-card">
            <h2>Total Customers</h2>
            <p><?php echo $totalCustomers; ?></p>
        </div>
        <div class="stat-card">
            <h2>Total Orders</h2>
            <p><?php echo $totalOrders; ?></p>
        </div>
        <div class="stat-card">
            <h2>Total Sales</h2>
            <p>$<?php echo number_format($totalSales, 2); ?></p>
        </div>
    </div>
    
    <div class="recent-orders">
        <h2>Recent Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td>#<?php echo $order['order_id']; ?></td>
                    <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                    <td>$<?php echo number_format($order['total'], 2); ?></td>
                    <td><span class="status-<?php echo strtolower($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                    <td><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>