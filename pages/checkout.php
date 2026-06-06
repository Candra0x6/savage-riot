<?php
session_start();
require '../config/config.php';
require '../includes/cart_db.php';
cart_load_from_db($pdo);

$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
$cart_items = $_SESSION['cart'] ?? [];

if (empty($cart_items)) {
    header('Location: catalog.php');
    exit;
}

$cart_total = 0;
foreach ($cart_items as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $zip_code = $_POST['zip_code'] ?? '';

    try {
        $pdo->beginTransaction();
        
        $user_id = $_SESSION['user_id'] ?? null;
        
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, first_name, last_name, address, city, zip_code, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $first_name, $last_name, $address, $city, $zip_code, $cart_total]);
        $order_id = $pdo->lastInsertId();

        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $stmt_item->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
        }

        $pdo->commit();

        $_SESSION['cart'] = [];
        cart_save_to_db($pdo);

        header('Location: checkout_success.php');
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Error processing order: " . $e->getMessage();
    }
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


<section class="products" style="min-height: 80vh; padding-top: 120px;">
  <div class="section-header reveal reveal-1">
    <span class="section-label">Final Step</span>
    <h2 class="section-title">Checkout</h2>
    <div class="section-line"></div>
    <span class="section-label">Secure</span>
  </div>

  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; max-width: 1200px; margin: 0 auto;" class="reveal reveal-2">
    
    <!-- Billing Form -->
    <div style="background: var(--card-bg); padding: 3rem; border: 1px solid var(--border);">
      <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.2rem; margin-bottom: 2rem; color: var(--red);">Shipping Details</h3>
      <form method="POST" id="checkoutForm">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
          <div>
            <label style="display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem;">First Name</label>
            <input type="text" name="first_name" required style="width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif;">
          </div>
          <div>
            <label style="display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem;">Last Name</label>
            <input type="text" name="last_name" required style="width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif;">
          </div>
        </div>
        <div style="margin-bottom: 1.5rem;">
          <label style="display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem;">Address</label>
          <input type="text" name="address" required style="width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif;">
        </div>
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 3rem;">
          <div>
            <label style="display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem;">City</label>
            <input type="text" name="city" required style="width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif;">
          </div>
          <div>
            <label style="display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem;">ZIP Code</label>
            <input type="text" name="zip_code" required style="width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif;">
          </div>
        </div>

        <div style="margin-bottom: 2rem; padding: 1.5rem; background: var(--off-black); border: 1px solid var(--border); border-radius: 4px;">
          <p style="color: var(--muted); font-size: 0.9rem; line-height: 1.6;">
            <span style="color: var(--red); font-weight: 600;">&#9654;</span> Payment will be collected upon order confirmation. You will receive an invoice via email with payment instructions.
          </p>
        </div>
        
        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 1.2rem; margin-top: 1rem;">Complete Purchase &bull; $<?= number_format($cart_total, 2) ?></button>
      </form>
    </div>

    <!-- Order Summary -->
    <div style="background: var(--off-black); padding: 3rem; border: 1px solid var(--border); align-self: start;">
      <h3 style="font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; font-size: 1.2rem; margin-bottom: 2rem;">Order Summary</h3>
      
      <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
        <?php foreach ($cart_items as $item): ?>
          <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.04); padding-bottom: 1rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
              <span style="color: var(--muted); font-family: 'Barlow Condensed', sans-serif;"><?= $item['quantity'] ?>x</span>
              <span style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase; font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.05em;"><?= htmlspecialchars($item['name']) ?></span>
            </div>
            <span style="font-size: 0.9rem;">$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--muted); font-size: 0.9rem;">
        <span>Subtotal</span>
        <span>$<?= number_format($cart_total, 2) ?></span>
      </div>
      <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; color: var(--muted); font-size: 0.9rem;">
        <span>Shipping</span>
        <span>Free</span>
      </div>
      <div style="display: flex; justify-content: space-between; font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em; color: var(--red); font-size: 1.4rem; border-top: 1px solid var(--border); padding-top: 1rem;">
        <span>Total</span>
        <span>$<?= number_format($cart_total, 2) ?></span>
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
