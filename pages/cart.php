<?php
session_start();
require '../config/config.php';
require '../includes/cart_db.php';
cart_load_from_db($pdo);
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
$cart_items = $_SESSION['cart'] ?? [];
$cart_total = 0;
foreach ($cart_items as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SAVAGE RIOT — Streetwear</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>


<!-- CART SECTION -->
<section class="products" style="min-height: 70vh; padding-top: 120px;">
  <div class="section-header reveal reveal-1">
    <span class="section-label">Your Selection</span>
    <h2 class="section-title">Shopping Cart</h2>
    <div class="section-line"></div>
    <span class="section-label">SS25</span>
  </div>

  <?php if (empty($cart_items)): ?>
    <div style="text-align: center; padding: 5rem 0; color: var(--muted);">
      <p style="font-family: 'Barlow Condensed', sans-serif; font-size: 1.5rem; letter-spacing: 0.1em; text-transform: uppercase;">Your cart is empty</p>
      <a href="index.php" class="btn-outline" style="margin-top: 2rem;">Return to Shop</a>
    </div>
  <?php else: ?>
    <div style="max-width: 1000px; margin: 0 auto;">
      <table style="width: 100%; border-collapse: collapse; margin-bottom: 3rem;">
        <thead style="border-bottom: 1px solid var(--border); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; color: var(--muted); font-size: 0.8rem;">
          <tr>
            <th style="padding: 1rem; text-align: left;">Product</th>
            <th style="padding: 1rem; text-align: center;">Price</th>
            <th style="padding: 1rem; text-align: center;">Qty</th>
            <th style="padding: 1rem; text-align: right;">Total</th>
            <th style="padding: 1rem; text-align: center;"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cart_items as $index => $item): ?>
          <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
            <td style="padding: 1.5rem 1rem; display: flex; align-items: center; gap: 1rem;">
              <?php if (!empty($item['image'])): ?>
                <div style="width: 60px; height: 60px; border: 1px solid var(--border); overflow: hidden;">
                  <img src="../public/<?= htmlspecialchars($item['image']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
              <?php else: ?>
                <div class="product-visual <?= htmlspecialchars($item['image_class']) ?>" style="width: 60px; height: 60px; padding: 0.5rem;">
                   <svg viewBox="0 0 200 240" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%; height:100%;">
                      <text x="100" y="140" font-family="serif" font-size="30" font-weight="900" fill="#E8232A" text-anchor="middle"><?= strtoupper(substr($item['name'], 0, 1)) ?></text>
                   </svg>
                </div>
              <?php endif; ?>
              <span style="font-family: 'Barlow Condensed', sans-serif; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;"><?= htmlspecialchars($item['name']) ?></span>
            </td>
            <td style="padding: 1.5rem 1rem; text-align: center; color: rgba(255,255,255,0.6);">$<?= number_format($item['price'], 2) ?></td>
            <td style="padding: 1.5rem 1rem; text-align: center;">
              <div class="qty-controls" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <button class="qty-btn" data-id="<?= $item['id'] ?>" data-action="decrease" style="width: 28px; height: 28px; border: 1px solid var(--border); background: transparent; color: var(--white); cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center;">&minus;</button>
                <span style="min-width: 20px; text-align: center; font-family: 'Barlow Condensed', sans-serif;"><?= $item['quantity'] ?></span>
                <button class="qty-btn" data-id="<?= $item['id'] ?>" data-action="increase" style="width: 28px; height: 28px; border: 1px solid var(--border); background: transparent; color: var(--white); cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center;">+</button>
              </div>
            </td>
            <td style="padding: 1.5rem 1rem; text-align: right; font-family: 'Barlow', sans-serif; font-weight: 600;">$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            <td style="padding: 1.5rem 1rem; text-align: center;">
              <button class="remove-btn" data-id="<?= $item['id'] ?>" style="background: transparent; border: none; color: var(--red); cursor: none; font-size: 1.2rem; transition: transform 0.2s;">&times;</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div style="display: flex; justify-content: flex-end;">
        <div style="width: 300px; background: var(--card-bg); padding: 2rem; border: 1px solid var(--border);">
          <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em;">
            <span style="color: var(--muted);">Subtotal</span>
            <span>$<?= number_format($cart_total, 2) ?></span>
          </div>
          <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em; color: var(--red); font-size: 1.2rem;">
            <span>Total</span>
            <span>$<?= number_format($cart_total, 2) ?></span>
          </div>
          <a href="checkout.php" class="btn-primary" style="width: 100%; justify-content: center; text-decoration: none;">Proceed to Checkout</a>
        </div>
      </div>
    </div>
  <?php endif; ?>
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

  // Remove from Cart AJAX
  document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const productId = this.getAttribute('data-id');
      
      fetch('/api/cart/remove_cart_item.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.reload();
        }
      });
    });
  });

  // Cart Quantity AJAX
  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const productId = this.getAttribute('data-id');
      const action = this.getAttribute('data-action');
      
      fetch('/api/cart/update_cart_qty.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId, action: action })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.reload();
        }
      });
    });
  });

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
