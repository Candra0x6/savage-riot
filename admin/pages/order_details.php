<?php
require '../../config/config.php';
require '../../config/auth.php';
require_admin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header("Location: order_details.php?id=$id");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    echo "Order not found";
    exit;
}

$stmt_items = $pdo->prepare("SELECT oi.*, p.name, p.image_class, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->execute([$id]);
$items = $stmt_items->fetchAll();
?>
<?php include '../includes/layout_top.php'; ?>
  <div class="admin-header">
    <h1 class="admin-title">Order #<?= $order['id'] ?></h1>
    <a href="orders.php" class="btn-outline">Back to Orders</a>
  </div>

  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Items List -->
    <div>
        <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; color: var(--red);">Order Items</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td style="display: flex; align-items: center; gap: 1rem;">
                        <?php if ($item['image']): ?>
                            <img src="/public/<?= htmlspecialchars($item['image']) ?>" alt="img" style="width: 40px; height: 40px; object-fit: cover; border: 1px solid var(--border);">
                        <?php else: ?>
                            <div class="<?= htmlspecialchars($item['image_class']) ?>" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center; border: 1px solid var(--border); font-size:10px;">SVG</div>
                        <?php endif; ?>
                        <span style="font-weight: 600; text-transform: uppercase; font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.05em;"><?= htmlspecialchars($item['name']) ?></span>
                    </td>
                    <td style="text-align: center;"><?= $item['quantity'] ?></td>
                    <td style="text-align: right; color: var(--muted);">$<?= number_format($item['price'], 2) ?></td>
                    <td style="text-align: right;">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Order Details -->
    <div>
        <div class="admin-form" style="padding: 2rem; margin-bottom: 2rem;">
            <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; color: var(--red);">Customer Details</h3>
            <p style="margin-bottom: 0.5rem;"><strong>Name:</strong> <?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></p>
            <p style="margin-bottom: 0.5rem;"><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
            <p style="margin-bottom: 0.5rem;"><strong>Location:</strong> <?= htmlspecialchars($order['city'] . ', ' . $order['zip_code']) ?></p>
            <p style="margin-bottom: 0.5rem; border-top: 1px solid var(--border); padding-top: 1rem; margin-top: 1rem;"><strong>Order Date:</strong> <?= date('M j, Y H:i', strtotime($order['created_at'])) ?></p>
            <p style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; font-size: 1.4rem; color: var(--red); font-weight: 700;">Total: $<?= number_format($order['total_amount'], 2) ?></p>
        </div>

        <div class="admin-form" style="padding: 2rem;">
            <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem; color: var(--red);">Update Status</h3>
            <form method="POST">
                <div class="form-group">
                    <select name="status" class="form-control" style="margin-bottom: 1rem;">
                        <option value="Pending" <?= $order['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Processing" <?= $order['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                        <option value="Shipped" <?= $order['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                        <option value="Delivered" <?= $order['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                        <option value="Cancelled" <?= $order['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Update</button>
            </form>
        </div>
    </div>
  </div>
<?php include '../includes/layout_bottom.php'; ?>