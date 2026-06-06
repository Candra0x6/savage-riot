<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — SAVAGE RIOT</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --red: #E8232A; --red-dark: #B51A20; --black: #0D0D0D; --off-black: #141414;
    --card-bg: #1A1A1A; --white: #F5F5F0; --muted: #666; --border: rgba(255,255,255,0.08);
  }
  body {
    background: var(--black); color: var(--white); font-family: 'Barlow', sans-serif;
    font-size: 16px; line-height: 1.6; cursor: none; overflow-x: hidden;
  }
  .cursor { width: 12px; height: 12px; background: var(--red); border-radius: 50%; position: fixed; top: 0; left: 0; pointer-events: none; z-index: 9999; transform: translate(-50%, -50%); transition: transform 0.1s, width 0.2s, height 0.2s; mix-blend-mode: normal; }
  .cursor-ring { width: 36px; height: 36px; border: 1.5px solid rgba(232,35,42,0.5); border-radius: 50%; position: fixed; top: 0; left: 0; pointer-events: none; z-index: 9998; transform: translate(-50%, -50%); transition: transform 0.18s ease, width 0.2s, height 0.2s, opacity 0.2s; }
  body:hover .cursor-ring { opacity: 1; }
  body::before { content: ''; position: fixed; inset: 0; background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E"); pointer-events: none; z-index: 1000; opacity: 0.6; }
  nav { position: fixed; top: 0; left: 0; right: 0; z-index: 900; display: flex; align-items: center; justify-content: space-between; padding: 0 2.5rem; height: 64px; border-bottom: 1px solid var(--border); background: rgba(13,13,13,0.85); backdrop-filter: blur(20px); }
  .nav-brand { font-family: 'Pirata One', cursive; font-size: 1.5rem; color: var(--white); text-decoration: none; letter-spacing: 0.02em; }
  .nav-brand span { color: var(--red); }
  .nav-links { display: flex; gap: 2.5rem; list-style: none; }
  .nav-links a { font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted); text-decoration: none; transition: color 0.2s; }
  .nav-links a:hover, .nav-links a.active { color: var(--white); }
  
  /* Admin specific styles */
  .admin-content { padding: 120px 2.5rem 5rem; max-width: 1200px; margin: 0 auto; min-height: 80vh; position: relative; z-index: 10; }
  .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem; }
  .admin-title { font-family: 'Pirata One', cursive; font-size: 3rem; color: var(--white); line-height: 1; margin: 0; }
  
  .btn-primary { background: var(--red); color: var(--white); border: none; cursor: none; font-family: 'Barlow Condensed', sans-serif; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; padding: 0.8rem 1.5rem; transition: background 0.2s, transform 0.15s; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
  .btn-primary:hover { background: var(--red-dark); transform: translateY(-2px); }
  .btn-outline { background: transparent; color: var(--white); border: 1px solid var(--border); cursor: none; font-family: 'Barlow Condensed', sans-serif; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; padding: 0.8rem 1.5rem; transition: border-color 0.2s, transform 0.15s; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
  .btn-outline:hover { border-color: var(--white); transform: translateY(-2px); }
  .btn-danger { color: var(--red); border-color: rgba(232,35,42,0.3); }
  .btn-danger:hover { border-color: var(--red); background: rgba(232,35,42,0.1); transform: translateY(-2px); }

  .admin-table { width: 100%; border-collapse: collapse; margin-bottom: 3rem; background: var(--card-bg); border: 1px solid var(--border); }
  .admin-table th { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border); font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.1em; color: var(--muted); font-size: 0.8rem; }
  .admin-table td { padding: 1rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-family: 'Barlow', sans-serif; font-size: 0.9rem; }
  .admin-table tr:hover td { background: rgba(255,255,255,0.02); }

  .admin-form { background: var(--card-bg); padding: 3rem; border: 1px solid var(--border); max-width: 800px; }
  .form-group { margin-bottom: 1.5rem; }
  .form-group label { display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.5rem; }
  .form-control { width: 100%; padding: 1rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif; outline: none; transition: border-color 0.2s; }
  .form-control:focus { border-color: var(--red); }
  select.form-control { appearance: none; cursor: none; }
</style>
</head>
<body>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<nav>
  <a href="/admin/index.php" class="nav-brand">SAVAGE <span>ADMIN</span></a>
  <ul class="nav-links">
    <li><a href="/admin/pages/orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'orders.php' || strpos(basename($_SERVER['PHP_SELF']), 'order_') !== false ? 'active' : '' ?>">Orders</a></li>
    <li><a href="/admin/index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' || strpos(basename($_SERVER['PHP_SELF']), 'product_') !== false ? 'active' : '' ?>">Products</a></li>
    <li><a href="/admin/pages/categories.php" class="<?= basename($_SERVER['PHP_SELF']) == 'categories.php' || strpos(basename($_SERVER['PHP_SELF']), 'category_') !== false ? 'active' : '' ?>">Categories</a></li>
    <li><a href="/pages/index.php">Back to Site</a></li>
    <li><a href="/pages/logout.php" style="color: var(--red);">Logout</a></li>
  </ul>
</nav>

<div class="admin-content">
