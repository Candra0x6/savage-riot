<?php
require '../../config/config.php';
require '../../config/auth.php';
require_admin();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];

    try {
        $stmt = $pdo->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
        $stmt->execute([$name, $description, $id]);
        header('Location: categories.php');
        exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
?>
<?php include '../includes/layout_top.php'; ?>
  <div class="admin-header">
    <h1 class="admin-title">Edit Category</h1>
    <a href="categories.php" class="btn-outline">Back to Categories</a>
  </div>

  <div class="admin-form">
    <?php if(isset($error)): ?>
        <p style="color: var(--red); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem; border: 1px solid var(--red); padding: 1rem; background: rgba(232,35,42,0.1);"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <form method="POST">
      <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars($category['description']) ?></textarea>
      </div>
      <div style="margin-top: 2rem;">
        <button type="submit" class="btn-primary">Update Category</button>
      </div>
    </form>
  </div>
<?php include '../includes/layout_bottom.php'; ?>