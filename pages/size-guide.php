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
<title>SAVAGE RIOT — Size Guide</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/main.css">
<style>
.page-header { padding: 140px 3rem 3rem; text-align: center; }
  .page-header h1 { font-family: 'Pirata One', cursive; font-size: 5rem; line-height: 1; margin-bottom: 1rem; }
  .page-header h1 span { color: var(--red); }
  .content-section { max-width: 800px; margin: 0 auto; padding: 2rem 3rem 5rem; }
  .content-section h2 { font-family: 'Barlow Condensed', sans-serif; font-size: 1.5rem; letter-spacing: 0.08em; text-transform: uppercase; margin-top: 2.5rem; margin-bottom: 1rem; color: var(--white); }
  .size-table { width: 100%; border-collapse: collapse; margin: 2rem 0; }
  .size-table th, .size-table td { padding: 1rem; text-align: center; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
  .size-table th { font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); }
  .size-table td { color: var(--white); }
  .size-table tr:hover td { background: var(--off-black); }
  .content-section p { color: var(--muted); font-size: 0.95rem; line-height: 1.8; margin-bottom: 1rem; }
  @media (max-width: 768px) { .page-header { padding: 120px 1.25rem 2rem; } .page-header h1 { font-size: 3rem; } .content-section { padding: 2rem 1.25rem 3rem; } .size-table th, .size-table td { padding: 0.7rem 0.5rem; font-size: 0.8rem; } }

</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<?php require '../includes/nav.php'; ?>

<section class="page-header reveal">
  <h1>Size <span>Guide</span></h1>
</section>

<section class="content-section reveal">
  <h2>Tops — Body Measurements (inches)</h2>
  <table class="size-table">
    <tr><th>Size</th><th>Chest</th><th>Length</th><th>Sleeve</th></tr>
    <tr><td>XS</td><td>34-36</td><td>27</td><td>32</td></tr>
    <tr><td>S</td><td>36-38</td><td>28</td><td>33</td></tr>
    <tr><td>M</td><td>38-40</td><td>29</td><td>34</td></tr>
    <tr><td>L</td><td>40-42</td><td>30</td><td>35</td></tr>
    <tr><td>XL</td><td>42-44</td><td>31</td><td>36</td></tr>
    <tr><td>XXL</td><td>44-46</td><td>32</td><td>37</td></tr>
  </table>

  <h2>Headwear</h2>
  <p>Our beanies and hats are one-size-fits-most with an adjustable fit. If in doubt, size up for a relaxed look.</p>

  <h2>Fit Notes</h2>
  <p>All Savage Riot garments are cut with a relaxed/oversized fit. If you prefer a more fitted silhouette, we recommend sizing down. For an exaggerated oversized look, size up.</p>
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
