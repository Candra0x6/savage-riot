<?php
require '../../config/config.php';
require '../../config/auth.php';
require_admin();

$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();
?>
<?php include '../includes/layout_top.php'; ?>
  <div class="admin-header">
    <h1 class="admin-title">Manage Orders</h1>
  </div>

  <table class="admin-table">
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Location</th>
        <th>Total Amount</th>
        <th>Status</th>
        <th>Date</th>
        <th style="text-align: right;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
      <tr>
        <td>#<?= $o['id'] ?></td>
        <td style="font-weight: 600; text-transform: uppercase; font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.05em;"><?= htmlspecialchars($o['first_name'] . ' ' . $o['last_name']) ?></td>
        <td><?= htmlspecialchars($o['city'] . ', ' . $o['zip_code']) ?></td>
        <td>$<?= number_format($o['total_amount'], 2) ?></td>
        <td>
            <span style="background: <?= $o['status'] == 'Pending' ? 'var(--red)' : 'var(--off-black)' ?>; padding: 4px 8px; border-radius: 2px; font-size: 0.8rem; border: 1px solid var(--border);">
                <?= htmlspecialchars($o['status']) ?>
            </span>
        </td>
        <td style="color: var(--muted); font-size: 0.85rem;"><?= date('M j, Y H:i', strtotime($o['created_at'])) ?></td>
        <td style="text-align: right;">
          <a href="order_details.php?id=<?= $o['id'] ?>" class="btn-outline" style="padding: 0.4rem 1rem; font-size: 0.7rem;">View Details</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if(empty($orders)): ?>
      <tr><td colspan="7" style="text-align: center; color: var(--muted); padding: 3rem;">No orders found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
<?php include '../includes/layout_bottom.php'; ?>