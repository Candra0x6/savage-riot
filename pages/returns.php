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
<title>SAVAGE RIOT — Returns</title>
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
  <h1>Returns &amp; <span>Exchanges</span></h1>
</section>

<section class="content-section reveal">
  <h2>Return Policy</h2>
  <p>We accept returns within 30 days of delivery. Items must be unworn, unwashed, and in their original packaging with all tags attached.</p>

  <h2>How to Return</h2>
  <ul>
    <li>Email us at returns@savageriot.com with your order number</li>
    <li>We will provide a return authorization and shipping instructions</li>
    <li>Pack the item securely in its original packaging</li>
    <li>Ship the item back using the provided label</li>
  </ul>

  <h2>Refunds</h2>
  <p>Refunds are processed within 5-10 business days after we receive and inspect the returned item. The refund will be issued to the original payment method. Shipping costs are non-refundable.</p>

  <h2>Exchanges</h2>
  <p>We offer size exchanges subject to availability. Contact us within 14 days of delivery to initiate an exchange.</p>

  <h2>Final Sale Items</h2>
  <p>Items marked as "Final Sale" or purchased during promotional events are not eligible for return or exchange.</p>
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
