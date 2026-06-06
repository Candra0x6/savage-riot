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
<title>SAVAGE RIOT — Shipping Info</title>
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
  .ship-table { width: 100%; border-collapse: collapse; margin: 2rem 0; }
  .ship-table th, .ship-table td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
  .ship-table th { font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); }
  .ship-table td { color: var(--white); }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 2rem; } .page-header h1 { font-size: 3rem; } .content-section { padding: 2rem 1.25rem 3rem; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>Shipping <span>Info</span></h1>
</section>

<section class="content-section reveal">
  <h2>Delivery Times</h2>
  <table class="ship-table">
    <tr><th>Destination</th><th>Estimated Time</th></tr>
    <tr><td>United States</td><td>3-7 business days</td></tr>
    <tr><td>Canada</td><td>5-10 business days</td></tr>
    <tr><td>Europe</td><td>7-14 business days</td></tr>
    <tr><td>Asia / Australia</td><td>10-20 business days</td></tr>
    <tr><td>Rest of World</td><td>10-25 business days</td></tr>
  </table>

  <h2>Shipping Rates</h2>
  <p>Complimentary worldwide shipping on all orders over $150 USD. Standard shipping rates apply for orders under $150 and vary by destination.</p>

  <h2>Order Processing</h2>
  <p>Orders are processed within 1-3 business days after payment confirmation. You will receive a tracking number via email once your order has shipped.</p>

  <h2>Customs & Duties</h2>
  <p>International orders may be subject to import duties, taxes, and customs fees. These are the responsibility of the customer and vary by country.</p>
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
