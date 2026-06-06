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
<title>SAVAGE RIOT — Lookbook</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
<style>
.page-header { padding: 140px 3rem 4rem; text-align: center; }
  .page-header h1 { font-family: 'Pirata One', cursive; font-size: 6rem; line-height: 1; margin-bottom: 1rem; }
  .page-header h1 span { color: var(--red); }
  .page-header p { color: var(--muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }
  .lookbook-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; padding: 0 3rem 5rem; max-width: 1200px; margin: 0 auto; }
  .lookbook-item { background: var(--card-bg); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; aspect-ratio: 3/4; display: flex; align-items: center; justify-content: center; }
  .lookbook-item .placeholder { color: var(--muted); font-family: 'Barlow Condensed', sans-serif; font-size: 1rem; letter-spacing: 0.1em; text-transform: uppercase; }
  .lookbook-item:nth-child(1) { background: linear-gradient(135deg, #1a1a1a, #2a1a1a); }
  .lookbook-item:nth-child(2) { background: linear-gradient(135deg, #1a1a2a, #1a1a1a); }
  .lookbook-item:nth-child(3) { background: linear-gradient(135deg, #2a1a1a, #1a1a1a); }
  .lookbook-item:nth-child(4) { background: linear-gradient(135deg, #1a1a1a, #1a2a1a); }
  .lookbook-item:nth-child(5) { background: linear-gradient(135deg, #2a2a1a, #1a1a1a); }
  .lookbook-item:nth-child(6) { background: linear-gradient(135deg, #1a1a1a, #2a1a2a); }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 3rem; } .page-header h1 { font-size: 3.5rem; } .lookbook-grid { grid-template-columns: repeat(2, 1fr); padding: 0 1.25rem 3rem; gap: 1rem; } }
  @media (max-width: 480px) { .lookbook-grid { grid-template-columns: 1fr; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>Full <span>Lookbook</span></h1>
  <p>Spring / Summer 2025 collection captured in its natural habitat. Each piece tells a story of rebellion and craftsmanship.</p>
</section>

<section class="lookbook-grid">
  <div class="lookbook-item"><span class="placeholder">Look 01</span></div>
  <div class="lookbook-item"><span class="placeholder">Look 02</span></div>
  <div class="lookbook-item"><span class="placeholder">Look 03</span></div>
  <div class="lookbook-item"><span class="placeholder">Look 04</span></div>
  <div class="lookbook-item"><span class="placeholder">Look 05</span></div>
  <div class="lookbook-item"><span class="placeholder">Look 06</span></div>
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
