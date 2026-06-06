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
<title>SAVAGE RIOT — Stockists</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
<style>
.page-header { padding: 140px 3rem 3rem; text-align: center; }
  .page-header h1 { font-family: 'Pirata One', cursive; font-size: 6rem; line-height: 1; margin-bottom: 1rem; }
  .page-header h1 span { color: var(--red); }
  .page-header p { color: var(--muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }
  .stockists-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1000px; margin: 0 auto; padding: 2rem 3rem 5rem; }
  .stockist-card { background: var(--card-bg); border: 1px solid var(--border); padding: 2rem; border-radius: 4px; }
  .stockist-card h3 { font-family: 'Barlow Condensed', sans-serif; font-size: 1.1rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--white); margin-bottom: 0.5rem; }
  .stockist-card p { color: var(--muted); font-size: 0.85rem; line-height: 1.6; }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 2rem; } .page-header h1 { font-size: 3.5rem; } .stockists-grid { grid-template-columns: 1fr 1fr; padding: 2rem 1.25rem 3rem; } }
  @media (max-width: 480px) { .stockists-grid { grid-template-columns: 1fr; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>Find Us <span>Worldwide</span></h1>
  <p>Discover Savage Riot at these select stockists around the globe.</p>
</section>

<section class="stockists-grid">
  <div class="stockist-card">
    <h3>Dover Street Market</h3>
    <p>Los Angeles, CA<br>doverstreetmarket.com</p>
  </div>
  <div class="stockist-card">
    <h3>RSVP Gallery</h3>
    <p>Chicago, IL<br>rsvpgallery.com</p>
  </div>
  <div class="stockist-card">
    <h3>UNDEFEATED</h3>
    <p>Tokyo, Japan<br>undefeated.com</p>
  </div>
  <div class="stockist-card">
    <h3>Slam Jam</h3>
    <p>Milan, Italy<br>slamjam.com</p>
  </div>
  <div class="stockist-card">
    <h3>Goodhood</h3>
    <p>London, UK<br>goodhoodstore.com</p>
  </div>
  <div class="stockist-card">
    <h3>CONCEPTS</h3>
    <p>New York, NY<br>cncpts.com</p>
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
