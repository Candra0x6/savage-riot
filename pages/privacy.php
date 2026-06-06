<?php
session_start();
require '../config/config.php';
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SAVAGE RIOT — Privacy Policy</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
<style>
.page-header { padding: 140px 3rem 3rem; text-align: center; }
  .page-header h1 { font-family: 'Pirata One', cursive; font-size: 5rem; line-height: 1; margin-bottom: 1rem; }
  .page-header h1 span { color: var(--red); }
  .content-section { max-width: 800px; margin: 0 auto; padding: 2rem 3rem 5rem; }
  .content-section h2 { font-family: 'Barlow Condensed', sans-serif; font-size: 1.5rem; letter-spacing: 0.08em; text-transform: uppercase; margin-top: 2.5rem; margin-bottom: 1rem; color: var(--white); }
  .content-section p { color: var(--muted); font-size: 0.95rem; line-height: 1.8; margin-bottom: 1rem; }
  .content-section ul { color: var(--muted); font-size: 0.95rem; line-height: 1.8; padding-left: 1.5rem; margin-bottom: 1rem; }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 2rem; } .page-header h1 { font-size: 3rem; } .content-section { padding: 2rem 1.25rem 3rem; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>Privacy <span>Policy</span></h1>
</section>

<section class="content-section reveal">
  <h2>Information We Collect</h2>
  <p>When you make a purchase or create an account on Savage Riot, we collect personal information such as your name, email address, shipping address, and payment details. This information is used solely to process your order and provide customer support.</p>

  <h2>How We Use Your Data</h2>
  <p>Your data is used to fulfill orders, communicate order status, and improve our services. We do not sell, rent, or share your personal information with third parties except as necessary to process payments and deliver shipments.</p>

  <h2>Cookies</h2>
  <p>We use session cookies to maintain your cart and login state. These are essential for the functionality of the store. No tracking or advertising cookies are used.</p>

  <h2>Data Security</h2>
  <p>We implement industry-standard security measures to protect your personal information. However, no method of transmission over the internet is 100% secure.</p>

  <h2>Contact</h2>
  <p>If you have questions about this policy, please <a href="contact.php" style="color: var(--red);">contact us</a>.</p>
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
