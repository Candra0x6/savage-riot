<?php
session_start();
require '../config/config.php';
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if ($name && $email && $message) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $success = 'Thank you for reaching out. We\'ll get back to you soon.';
        } catch (PDOException $e) {
            $error = 'Something went wrong. Please try again.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SAVAGE RIOT — Contact</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
<style>
.page-header { padding: 140px 3rem 3rem; text-align: center; }
  .page-header h1 { font-family: 'Pirata One', cursive; font-size: 6rem; line-height: 1; margin-bottom: 1rem; }
  .page-header h1 span { color: var(--red); }
  .page-header p { color: var(--muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }
  .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 900px; margin: 0 auto; padding: 3rem 3rem 5rem; }
  .contact-form { display: flex; flex-direction: column; gap: 1.5rem; }
  .contact-form input, .contact-form textarea { width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif; font-size: 0.95rem; border-radius: 0; outline: none; }
  .contact-form input:focus, .contact-form textarea:focus { border-color: var(--red); }
  .contact-form textarea { min-height: 140px; resize: vertical; }
  .contact-form label { font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); }
  .contact-info { display: flex; flex-direction: column; gap: 2rem; }
  .contact-info-item h3 { font-family: 'Barlow Condensed', sans-serif; font-size: 1rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--red); margin-bottom: 0.5rem; }
  .contact-info-item p { color: var(--muted); font-size: 0.9rem; }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 2rem; } .page-header h1 { font-size: 3.5rem; } .contact-grid { grid-template-columns: 1fr; padding: 2rem 1.25rem 3rem; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>Get in <span>Touch</span></h1>
  <p>Questions, collaborations, or just want to say hi — we'd love to hear from you.</p>
</section>

<section class="contact-grid">
  <?php if ($success): ?>
    <div style="grid-column: 1/-1; text-align: center; padding: 3rem; background: var(--card-bg); border: 1px solid var(--border);">
      <p style="color: var(--red); font-size: 1.2rem; font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.1em; text-transform: uppercase;"><?= htmlspecialchars($success) ?></p>
    </div>
  <?php else: ?>
  <form class="contact-form" method="POST" action="">
    <?php if ($error): ?>
      <p style="color: var(--red); font-size: 0.85rem;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <div>
      <label for="name">Your Name</label>
      <input type="text" name="name" id="name" placeholder="Enter your name" required>
    </div>
    <div>
      <label for="email">Email Address</label>
      <input type="email" name="email" id="email" placeholder="Enter your email" required>
    </div>
    <div>
      <label for="message">Message</label>
      <textarea name="message" id="message" placeholder="What's on your mind?" required></textarea>
    </div>
    <button type="submit" class="cart-btn" style="justify-content: center; width: 100%; padding: 1rem;">Send Message</button>
  </form>
  <?php endif; ?>
  <div class="contact-info">
    <div class="contact-info-item">
      <h3>Email</h3>
      <p>hello@savageriot.com</p>
    </div>
    <div class="contact-info-item">
      <h3>Social</h3>
      <p>Instagram: @savageriot<br>Twitter: @savageriot</p>
    </div>
    <div class="contact-info-item">
      <h3>Studio</h3>
      <p>Los Angeles, CA<br>By appointment only</p>
    </div>
  </div>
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
</script>
</body>
</html>
