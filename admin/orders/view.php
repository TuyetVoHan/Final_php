<?php
// file: admin/orders/view.php
require_once '../../includes/db_connect.php';
require_once '../includes/header.php';

$order_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$order_id) {
    header('Location: index.php');
    exit();
}

$orderData = getOrderDetailsById($pdo, $order_id);
if (!$orderData) {
    echo "Order not found.";
    exit();
}
$details = $orderData['details'];
$items = $orderData['items'];
?>
<div class="container-fluid">
    <h1 class="page-title">Order Details #<?php echo $details['order_id']; ?></h1>

    <div class="order-details-grid">
        <div class="card">
            <div class="card-header"><h2>Order Items</h2></div>
            <div class="card-body">
                <table class="admin-table">
                    <thead><tr><th>Product</th><th>Quantity</th><th>Price</th><th>Subtotal</th></tr></thead>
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
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align:right;font-weight:bold;">Grand Total</td>
                            <td style="font-weight:bold;">$<?php echo number_format($details['total'], 2); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Customer & Status</h2></div>
            <div class="card-body">
                <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($details['shipping_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($details['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($details['shipping_phone']); ?></p>
                <p><strong>Shipping Address:</strong> <?php echo nl2br(htmlspecialchars($details['shipping_address'])); ?></p>
                <hr>
                <form action="../../actions/admin_order_update.php" method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $details['order_id']; ?>">
                    <div class="form-group">
                        <label for="status"><strong>Order Status</strong></label>
                        <select name="status" id="status" class="form-control">
                            <option value="Processing" <?php echo ($details['status'] == 'Processing') ? 'selected' : ''; ?>>Processing</option>
                            <option value="Shipped" <?php echo ($details['status'] == 'Shipped') ? 'selected' : ''; ?>>Shipped</option>
                            <option value="Delivered" <?php echo ($details['status'] == 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="Cancelled" <?php echo ($details['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>