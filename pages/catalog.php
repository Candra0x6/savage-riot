<?php
session_start();
require '../config/config.php';
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$where = "";
$params = [];
$cat_id = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;

if ($cat_id && $search) {
    $where = "WHERE p.category_id = ? AND p.name LIKE ?";
    $params[] = $cat_id;
    $params[] = "%$search%";
} elseif ($cat_id) {
    $where = "WHERE p.category_id = ?";
    $params[] = $cat_id;
} elseif ($search) {
    $where = "WHERE p.name LIKE ? OR p.description LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $where ORDER BY p.id DESC");
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SAVAGE RIOT — <?= $search ? 'Search: ' . htmlspecialchars($search) : 'Catalog' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>


<!-- CATALOG SECTION -->
<section class="products" style="min-height: 80vh; padding-top: 120px;">
  <div class="section-header reveal reveal-1">
    <span class="section-label"><?= $search ? 'Search: "' . htmlspecialchars($search) . '"' : 'All Products' ?></span>
    <h2 class="section-title">Catalog</h2>
    <div class="section-line"></div>
    <span class="section-label">SS25</span>
  </div>

  <!-- Filters -->
  <div style="display: flex; gap: 1rem; margin-bottom: 3rem; flex-wrap: wrap;" class="reveal reveal-2">
    <a href="catalog.php" class="btn-outline" style="padding: 0.6rem 1.8rem; font-size: 0.75rem; <?= !isset($_GET['category']) ? 'background: var(--red); border-color: var(--red); color: white;' : '' ?>">All Drops</a>
    <?php foreach($categories as $c): ?>
        <a href="catalog.php?category=<?= $c['id'] ?>" class="btn-outline" style="padding: 0.6rem 1.8rem; font-size: 0.75rem; <?= (isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'background: var(--red); border-color: var(--red); color: white;' : '' ?>"><?= htmlspecialchars($c['name']) ?></a>
    <?php endforeach; ?>
  </div>

  <div class="products-grid">
    <?php if (empty($products)): ?>
      <div style="padding: 4rem 0; color: var(--muted); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.2rem;">
        No products found in this category.
      </div>
    <?php else: ?>
      <?php foreach ($products as $p): ?>
      <div class="product-card reveal reveal-3">
        <div class="product-img">
          <?php if (!empty($p['image'])): ?>
          <div class="product-img-inner">
            <img src="../public/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        <?php else: ?>
          <div class="product-img-inner product-visual <?= htmlspecialchars($p['image_class'] ?? 'prod-bg-3') ?>">
            <svg style="width:60%; max-width:180px;" viewBox="0 0 200 240" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="200" height="240" fill="transparent" />
              <text x="100" y="120" font-family="serif" font-size="20" font-weight="900" fill="#E8232A" text-anchor="middle" transform="skewX(-2)">SAVAGE</text>
              <text x="100" y="140" font-family="sans-serif" font-size="8" font-weight="700" fill="#888" text-anchor="middle" letter-spacing="5">RIOT</text>
            </svg>
          </div>
        <?php endif; ?>
      </div>
        <button class="add-btn" aria-label="Add to cart" data-id="<?= $p['id'] ?>">+</button>
        <div class="product-info">
          <p class="product-tag"><?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?></p>
          <p class="product-name"><?= htmlspecialchars($p['name']) ?></p>
          <p class="product-price">$<?= number_format($p['price'], 2) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php require '../includes/footer.php'; ?>

<script>
  // Custom cursor
  const cursor = document.getElementById('cursor');
  const ring = document.getElementById('cursorRing');
  let mx = 0, my = 0, rx = 0, ry = 0;
  document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
  function animCursor() {
    cursor.style.left = mx + 'px'; cursor.style.top = my + 'px';
    rx += (mx - rx) * 0.12; ry += (my - ry) * 0.12;
    ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
    requestAnimationFrame(animCursor);
  }
  animCursor();

  // Cursor scale on interactive elements
  document.querySelectorAll('a, button').forEach(el => {
    el.addEventListener('mouseenter', () => {
      cursor.style.width = '20px'; cursor.style.height = '20px';
      ring.style.width = '52px'; ring.style.height = '52px';
    });
    el.addEventListener('mouseleave', () => {
      cursor.style.width = '12px'; cursor.style.height = '12px';
      ring.style.width = '36px'; ring.style.height = '36px';
    });
  });

  // Hamburger menu
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  hamburger.addEventListener('click', () => {
    const open = hamburger.classList.toggle('open');
    mobileMenu.style.display = open ? 'flex' : 'none';
    setTimeout(() => mobileMenu.classList.toggle('open', open), 10);
    document.body.style.overflow = open ? 'hidden' : '';
  });
  function closeMobile() {
    hamburger.classList.remove('open');
    mobileMenu.classList.remove('open');
    document.body.style.overflow = '';
    setTimeout(() => { mobileMenu.style.display = 'none'; }, 300);
  }

  // Scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  reveals.forEach(el => obs.observe(el));
  // Add to Cart AJAX
  document.querySelectorAll('.add-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const productId = this.getAttribute('data-id');
      const originalText = this.innerText;
      
      this.innerText = '...';
      
      fetch('/api/cart/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          document.querySelectorAll('.cart-counter').forEach(el => el.innerText = data.cart_count);
          this.innerText = '✓';
          setTimeout(() => this.innerText = originalText, 1500);
        } else {
          this.innerText = '!';
          setTimeout(() => this.innerText = originalText, 1500);
        }
      });
    });
  });

</script>
</body>
</html>
