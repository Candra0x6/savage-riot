<?php
session_start();
require '../config/config.php';
require '../includes/cart_db.php';
cart_load_from_db($pdo);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
$user_id = $_SESSION['user_id'];

$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    header('Location: profile.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: profile.php');
    exit;
}

$stmt_items = $pdo->prepare("SELECT oi.*, p.name, p.image_class, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();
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


<section class="products" style="min-height: 80vh; padding-top: 120px;">
  <div class="section-header reveal reveal-1">
    <span class="section-label">Order Details</span>
    <h2 class="section-title">Order #<?= $order['id'] ?></h2>
    <div class="section-line"></div>
    <span class="section-label"><?= htmlspecialchars(strtoupper($order['status'])) ?></span>
  </div>

  <div style="max-width: 1000px; margin: 0 auto;" class="reveal reveal-2">
    <div style="margin-bottom: 2rem;">
        <a href="profile.php" class="btn-outline" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">&larr; Back to Profile</a>
    </div>
    
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
        <div>
            <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.2rem; margin-bottom: 1.5rem; color: var(--red);">Items in Order</h3>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <?php foreach ($items as $item): ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; background: var(--card-bg); border: 1px solid var(--border); padding: 1.5rem;">
                        <div style="display: flex; align-items: center; gap: 1.5rem;">
                            <?php if (!empty($item['image'])): ?>
                                <div style="width: 70px; height: 70px; border: 1px solid var(--border); overflow: hidden; background: var(--off-black);">
                                    <img src="../public/<?= htmlspecialchars($item['image']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            <?php else: ?>
                                <div class="product-visual <?= htmlspecialchars($item['image_class'] ?? 'prod-bg-3') ?>" style="width: 70px; height: 70px; padding: 0.5rem; border: 1px solid var(--border);">
                                    <svg viewBox="0 0 200 240" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%; height:100%;">
                                        <text x="100" y="140" font-family="serif" font-size="30" font-weight="900" fill="#E8232A" text-anchor="middle"><?= strtoupper(substr($item['name'], 0, 1)) ?></text>
                                    </svg>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h4 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.05em; font-size: 1.1rem; margin-bottom: 0.2rem;"><?= htmlspecialchars($item['name']) ?></h4>
                                <span style="color: var(--muted); font-size: 0.9rem;">Qty: <?= $item['quantity'] ?> &times; $<?= number_format($item['price'], 2) ?></span>
                            </div>
                        </div>
                        <div style="font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: 1.2rem;">
                            $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div>
            <div style="background: var(--off-black); padding: 2rem; border: 1px solid var(--border); margin-bottom: 2rem;">
                <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.1rem; margin-bottom: 1.5rem; color: var(--red);">Order Summary</h3>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--muted); font-size: 0.9rem;">
                    <span>Date Placed</span>
                    <span><?= date('M j, Y', strtotime($order['created_at'])) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--muted); font-size: 0.9rem;">
                    <span>Status</span>
                    <span style="color: <?= $order['status'] == 'Pending' ? 'var(--red)' : 'var(--white)' ?>;"><?= htmlspecialchars($order['status']) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em; color: var(--red); font-size: 1.4rem; border-top: 1px solid var(--border); padding-top: 1rem; margin-top: 1rem;">
                    <span>Total</span>
                    <span>$<?= number_format($order['total_amount'], 2) ?></span>
                </div>
            </div>
            
            <div style="background: var(--off-black); padding: 2rem; border: 1px solid var(--border);">
                <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.1rem; margin-bottom: 1.5rem; color: var(--red);">Shipping Address</h3>
                <p style="margin-bottom: 0.3rem; font-weight: 600;"><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></p>
                <p style="margin-bottom: 0.3rem; color: var(--muted); font-size: 0.9rem;"><?= htmlspecialchars($order['address']) ?></p>
                <p style="margin-bottom: 0; color: var(--muted); font-size: 0.9rem;"><?= htmlspecialchars($order['city'] . ', ' . $order['zip_code']) ?></p>
            </div>
        </div>
    </div>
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
