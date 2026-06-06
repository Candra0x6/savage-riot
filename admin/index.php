<?php
require '../config/config.php';
require '../config/auth.php';
require_admin();

$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id");
$products = $stmt->fetchAll();
?>
<?php include 'includes/layout_top.php'; ?>
  <div class="admin-header">
    <h1 class="admin-title">Manage Products</h1>
    <a href="pages/product_add.php" class="btn-primary">+ Add New Product</a>
  </div>

  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>CSS Class</th>
        <th style="text-align: right;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
      <tr>
        <td>#<?= $p['id'] ?></td>
        <td>
            <?php if ($p['image']): ?>
                <img src="/public/<?= htmlspecialchars($p['image']) ?>" alt="img" style="width: 40px; height: 40px; object-fit: cover; border: 1px solid var(--border);">
            <?php else: ?>
                <div class="<?= htmlspecialchars($p['image_class']) ?>" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center; border: 1px solid var(--border); font-size:10px;">SVG</div>
            <?php endif; ?>
        </td>
        <td style="font-weight: 600; text-transform: uppercase; font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.05em;"><?= htmlspecialchars($p['name']) ?></td>
        <td>$<?= number_format($p['price'], 2) ?></td>
        <td><span style="background: var(--off-black); padding: 4px 8px; border-radius: 2px; font-size: 0.8rem; border: 1px solid var(--border);"><?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></span></td>
        <td><?= htmlspecialchars($p['image_class']) ?></td>
        <td style="text-align: right;">
          <a href="pages/product_edit.php?id=<?= $p['id'] ?>" class="btn-outline" style="padding: 0.4rem 1rem; font-size: 0.7rem;">Edit</a>
          <a href="pages/product_delete.php?id=<?= $p['id'] ?>" class="btn-outline btn-danger" style="padding: 0.4rem 1rem; font-size: 0.7rem;" onclick="return confirm('Delete this product permanently?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php include 'includes/layout_bottom.php'; ?>