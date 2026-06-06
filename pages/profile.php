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
$username = $_SESSION['username'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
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
    <span class="section-label">Account</span>
    <h2 class="section-title">Your Profile</h2>
    <div class="section-line"></div>
    <span class="section-label"><?= htmlspecialchars(strtoupper($username)) ?></span>
  </div>

  <div style="max-width: 1000px; margin: 0 auto;" class="reveal reveal-2">
    <div style="margin-bottom: 3rem;">
        <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--red);">Order History</h3>
        
        <?php if (empty($orders)): ?>
            <div style="text-align: center; padding: 4rem; background: var(--card-bg); border: 1px solid var(--border);">
                <p style="color: var(--muted); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.2rem; margin-bottom: 1rem;">You haven't placed any orders yet.</p>
                <a href="catalog.php" class="btn-primary">Shop Now</a>
            </div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; background: var(--card-bg); border: 1px solid var(--border);">
                <thead style="border-bottom: 1px solid var(--border); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; color: var(--muted); font-size: 0.8rem; background: rgba(0,0,0,0.3);">
                <tr>
                    <th style="padding: 1.5rem; text-align: left;">Order ID</th>
                    <th style="padding: 1.5rem; text-align: left;">Date</th>
                    <th style="padding: 1.5rem; text-align: left;">Status</th>
                    <th style="padding: 1.5rem; text-align: right;">Total Amount</th>
                    <th style="padding: 1.5rem; text-align: right;">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                    <td style="padding: 1.5rem; font-family: 'Barlow', sans-serif; font-weight: 600;">#<?= $order['id'] ?></td>
                    <td style="padding: 1.5rem; color: var(--muted);"><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                    <td style="padding: 1.5rem;">
                        <span style="background: <?= $order['status'] == 'Pending' ? 'var(--red)' : 'var(--off-black)' ?>; padding: 6px 12px; border-radius: 2px; font-size: 0.8rem; border: 1px solid var(--border); font-weight: 600; font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block;">
                            <?= htmlspecialchars($order['status']) ?>
                        </span>
                    </td>
                    <td style="padding: 1.5rem; text-align: right; font-weight: 600; font-family: 'Barlow Condensed', sans-serif; font-size: 1.1rem; letter-spacing: 0.05em;">$<?= number_format($order['total_amount'], 2) ?></td>
                    <td style="padding: 1.5rem; text-align: right;">
                        <a href="profile_order.php?id=<?= $order['id'] ?>" class="btn-outline" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">View Details</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <div style="text-align: right;">
        <a href="logout.php" class="btn-outline" style="border-color: var(--red); color: var(--red);">Logout from Account</a>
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
