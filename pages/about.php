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
<title>SAVAGE RIOT — About</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
<style>
.page-header { padding: 140px 3rem 3rem; text-align: center; }
  .page-header h1 { font-family: 'Pirata One', cursive; font-size: 6rem; line-height: 1; margin-bottom: 1rem; }
  .page-header h1 span { color: var(--red); }
  .content-section { max-width: 800px; margin: 0 auto; padding: 2rem 3rem 5rem; }
  .content-section p { color: var(--muted); font-size: 1.05rem; line-height: 1.8; margin-bottom: 1.5rem; }
  .content-section h2 { font-family: 'Barlow Condensed', sans-serif; font-size: 1.8rem; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 1.5rem; color: var(--white); }
  .values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-top: 3rem; }
  .value-card { background: var(--card-bg); border: 1px solid var(--border); padding: 2rem; border-radius: 4px; text-align: center; }
  .value-card h3 { font-family: 'Barlow Condensed', sans-serif; font-size: 1.2rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--red); margin-bottom: 0.75rem; }
  .value-card p { font-size: 0.9rem; color: var(--muted); }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 2rem; } .page-header h1 { font-size: 3.5rem; } .content-section { padding: 2rem 1.25rem 3rem; } .values-grid { grid-template-columns: 1fr; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>About <span>Savage Riot</span></h1>
  <p>Born on the streets. Built for those who refuse to conform.</p>
</section>

<section class="content-section reveal">
  <h2>Our Story</h2>
  <p>Savage Riot was founded in 2020 with a single mission: to create streetwear that challenges the status quo. Every stitch, every cut, every drop is intentional — designed for individuals who move through the world on their own terms.</p>
  <p>What started as a small run of 50 hand-printed tees has grown into a movement. We collaborate with underground artists, musicians, and skaters who share our ethos of raw, unfiltered self-expression.</p>
  <p>We are not a trend. We are a riot.</p>

  <div class="values-grid">
    <div class="value-card">
      <h3>Quality</h3>
      <p>280gsm heavyweight cotton. Double-stitched seams. Garments built to outlast every season.</p>
    </div>
    <div class="value-card">
      <h3>Scarcity</h3>
      <p>Every drop is capped at 200 units. Once it's gone, it's gone forever.</p>
    </div>
    <div class="value-card">
      <h3>Community</h3>
      <p>Built by the streets for the streets. Every purchase supports independent creators.</p>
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
