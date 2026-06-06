<?php
session_start();
require '../config/config.php';
require '../includes/cart_db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && (password_verify($_POST['password'], $user['password']) || $user['password'] === md5($_POST['password']))) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        cart_load_from_db($pdo);
        if ($user['role'] === 'admin') {
            header('Location: /admin/index.php');
        } else {
            header('Location: index.php');
        }
        exit;
    } else {
        $error = "Invalid username or password";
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


<section class="products" style="min-height: 80vh; padding-top: 120px; display: flex; align-items: center; justify-content: center;">
  <div style="width: 100%; max-width: 400px; background: var(--card-bg); padding: 3rem; border: 1px solid var(--border);">
    <h2 style="font-family: 'Pirata One', cursive; font-size: 3rem; color: var(--white); text-align: center; margin-bottom: 2rem;">LOGIN</h2>
    <?php if ($error): ?>
      <p style="color: var(--red); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; text-align: center; margin-bottom: 1rem;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST">
      <div style="margin-bottom: 1.5rem;">
        <label style="display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem;">Username</label>
        <input type="text" name="username" required style="width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif;">
      </div>
      <div style="margin-bottom: 2rem;">
        <label style="display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem;">Password</label>
        <input type="password" name="password" required style="width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif;">
      </div>
      <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">Enter</button>
    </form>
    <div style="text-align: center; margin-top: 2rem;">
      <a href="register.php" style="color: var(--muted); font-size: 0.85rem; text-decoration: none; transition: color 0.2s;">Don't have an account? Register</a>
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
