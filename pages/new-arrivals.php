<?php
session_start();
require '../config/config.php';
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;

$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 8");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SAVAGE RIOT — New Arrivals</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
<style>
.page-header { padding: 140px 3rem 3rem; text-align: center; }
  .page-header h1 { font-family: 'Pirata One', cursive; font-size: 6rem; line-height: 1; margin-bottom: 0.5rem; }
  .page-header h1 span { color: var(--red); }
  .page-header p { color: var(--muted); font-size: 1.1rem; }
  .catalog-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; padding: 2rem 3rem 5rem; max-width: 1200px; margin: 0 auto; }
  .product-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; transition: border-color 0.3s; }
  .product-card:hover { border-color: var(--red); }
  .product-img { height: 260px; display: flex; align-items: center; justify-content: center; font-size: 3rem; }
  .product-info { padding: 1.25rem; }
  .product-info h3 { font-family: 'Barlow Condensed', sans-serif; font-size: 1rem; font-weight: 600; letter-spacing: 0.05em; margin-bottom: 0.3rem; }
  .product-info .category { font-size: 0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.3rem; }
  .product-info .price { font-size: 1.1rem; font-weight: 600; color: var(--red); margin-bottom: 1rem; }
  .product-info .add-btn { width: 100%; padding: 0.7rem; background: none; border: 1px solid var(--border); color: var(--white); font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer; transition: all 0.3s; }
  .product-info .add-btn:hover { background: var(--red); border-color: var(--red); }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 2rem; } .page-header h1 { font-size: 3.5rem; } .catalog-grid { grid-template-columns: repeat(2, 1fr); padding: 2rem 1.25rem 3rem; } }
  @media (max-width: 480px) { .catalog-grid { grid-template-columns: 1fr; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>New <span>Arrivals</span></h1>
  <p>The latest drops before they're gone.</p>
</section>

<section class="catalog-grid">
  <?php if (empty($products)): ?>
    <p style="color: var(--muted); grid-column: 1/-1; text-align: center; padding: 4rem 0;">No new arrivals yet. Check back soon.</p>
  <?php else: ?>
    <?php foreach ($products as $product): ?>
      <div class="product-card reveal">
        <div class="product-img prod-bg-<?= $product['image_class'] ?? '1' ?>">
          <?php if ($product['image']): ?>
            <img src="../public/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
            <?= strtoupper(substr($product['name'], 0, 1)) ?>
          <?php endif; ?>
        </div>
        <div class="product-info">
          <h3><?= htmlspecialchars($product['name']) ?></h3>
          <p class="category"><?= htmlspecialchars($product['category_name'] ?? '') ?></p>
          <p class="price">$<?= number_format($product['price'], 2) ?></p>
          <button class="add-btn" data-id="<?= $product['id'] ?>">Add to Cart</button>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

<?php require '../includes/footer.php'; ?>

<script>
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
  document.querySelectorAll('a, button').forEach(el => {
    el.addEventListener('mouseenter', () => { cursor.style.width = '20px'; cursor.style.height = '20px'; ring.style.width = '52px'; ring.style.height = '52px'; });
    el.addEventListener('mouseleave', () => { cursor.style.width = '12px'; cursor.style.height = '12px'; ring.style.width = '36px'; ring.style.height = '36px'; });
  });
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  hamburger.addEventListener('click', () => {
    const open = hamburger.classList.toggle('open');
    mobileMenu.style.display = open ? 'flex' : 'none';
    setTimeout(() => mobileMenu.classList.toggle('open', open), 10);
    document.body.style.overflow = open ? 'hidden' : '';
  });
  function closeMobile() { hamburger.classList.remove('open'); mobileMenu.classList.remove('open'); document.body.style.overflow = ''; setTimeout(() => { mobileMenu.style.display = 'none'; }, 300); }
  const reveals = document.querySelectorAll('.reveal');
  const obs = new IntersectionObserver(entries => { entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } }); }, { threshold: 0.12 });
  reveals.forEach(el => obs.observe(el));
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
