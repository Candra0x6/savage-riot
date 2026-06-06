<?php
require '../../config/config.php';
require '../../config/auth.php';
require_admin();

$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();
?>
<?php include '../includes/layout_top.php'; ?>
  <div class="admin-header">
    <h1 class="admin-title">Manage Categories</h1>
    <a href="category_add.php" class="btn-primary">+ Add New Category</a>
  </div>

  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Category Name</th>
        <th>Description</th>
        <th style="text-align: right;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $c): ?>
      <tr>
        <td>#<?= $c['id'] ?></td>
        <td style="font-weight: 600; text-transform: uppercase; font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.05em;"><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['description']) ?></td>
        <td style="text-align: right;">
          <a href="category_edit.php?id=<?= $c['id'] ?>" class="btn-outline" style="padding: 0.4rem 1rem; font-size: 0.7rem;">Edit</a>
          <a href="category_delete.php?id=<?= $c['id'] ?>" class="btn-outline btn-danger" style="padding: 0.4rem 1rem; font-size: 0.7rem;" onclick="return confirm('Delete this category permanently?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php include '../includes/layout_bottom.php'; ?>