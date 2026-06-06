<?php
require '../../config/config.php';
require '../../config/auth.php';
require_admin();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'] ?: null;
    $image_class = $_POST['image_class'];
    $description = $_POST['description'];

    $image_path = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../../public/uploads/' . $filename)) {
            $image_path = 'uploads/' . $filename;
            if ($product['image'] && file_exists('../../public/' . $product['image'])) {
                unlink('../../public/' . $product['image']);
            }
        }
    }

    try {
        $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, category_id=?, image_class=?, image=?, description=? WHERE id=?");
        $stmt->execute([$name, $price, $category_id, $image_class, $image_path, $description, $id]);
        header('Location: ../index.php');
        exit;
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
?>
<?php include '../includes/layout_top.php'; ?>
  <div class="admin-header">
    <h1 class="admin-title">Edit Product</h1>
    <a href="../index.php" class="btn-outline">Back to Products</a>
  </div>

  <div class="admin-form">
    <?php if(isset($error)): ?>
        <p style="color: var(--red); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem; border: 1px solid var(--red); padding: 1rem; background: rgba(232,35,42,0.1);"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category_id" class="form-control">
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
      </div>
      
      <div class="form-group">
        <label>Product Image</label>
        <?php if ($product['image']): ?>
            <div style="margin-bottom: 10px;">
                <img src="/public/<?= htmlspecialchars($product['image']) ?>" alt="Current Image" style="max-height: 100px; border: 1px solid var(--border);">
            </div>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/*">
        <small style="color: var(--muted); display: block; margin-top: 5px;">Leave blank to keep current image</small>
      </div>
      <div class="form-group">
        <label>Image CSS Class (Fallback SVG e.g. prod-bg-1)</label>
        <input type="text" name="image_class" class="form-control" value="<?= htmlspecialchars($product['image_class']) ?>">
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea>
      </div>
      <div style="margin-top: 2rem;">
        <button type="submit" class="btn-primary">Update Product</button>
      </div>
    </form>
  </div>
<?php include '../includes/layout_bottom.php'; ?>