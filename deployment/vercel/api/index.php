<?php
session_start();
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
// Hardcode some mock products for the Vercel landing page deployment
$products = [
    [
        'id' => 1,
        'name' => 'Savage Riot Heavyweight Tee',
        'price' => 45.00,
        'image' => '',
        'image_class' => 'prod-bg-1',
        'category_name' => 'Tees'
    ],
    [
        'id' => 2,
        'name' => 'Riot Signature Hoodie',
        'price' => 85.00,
        'image' => '',
        'image_class' => 'prod-bg-2',
        'category_name' => 'Hoodies'
    ],
    [
        'id' => 3,
        'name' => 'Chaos Cargo Pants',
        'price' => 95.00,
        'image' => '',
        'image_class' => 'prod-bg-3',
        'category_name' => 'Bottoms'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SAVAGE RIOT — Streetwear</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --red: #E8232A;
    --red-dark: #B51A20;
    --black: #0D0D0D;
    --off-black: #141414;
    --card-bg: #1A1A1A;
    --white: #F5F5F0;
    --muted: #666;
    --border: rgba(255,255,255,0.08);
  }

  html { scroll-behavior: smooth; }

  body {
    background: var(--black);
    color: var(--white);
    font-family: 'Barlow', sans-serif;
    font-size: 16px;
    line-height: 1.6;
    cursor: none;
    overflow-x: hidden;
  }

  /* Custom Cursor */
  .cursor {
    width: 12px; height: 12px;
    background: var(--red);
    border-radius: 50%;
    position: fixed; top: 0; left: 0;
    pointer-events: none;
    z-index: 9999;
    transform: translate(-50%, -50%);
    transition: transform 0.1s, width 0.2s, height 0.2s;
    mix-blend-mode: normal;
  }
  .cursor-ring {
    width: 36px; height: 36px;
    border: 1.5px solid rgba(232,35,42,0.5);
    border-radius: 50%;
    position: fixed; top: 0; left: 0;
    pointer-events: none;
    z-index: 9998;
    transform: translate(-50%, -50%);
    transition: transform 0.18s ease, width 0.2s, height 0.2s, opacity 0.2s;
  }
  body:hover .cursor-ring { opacity: 1; }

  /* Noise Overlay */
  body::before {
    content: '';
    position: fixed; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
    pointer-events: none; z-index: 1000; opacity: 0.6;
  }

  /* ── NAV ── */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 900;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 2.5rem;
    height: 64px;
    border-bottom: 1px solid var(--border);
    background: rgba(13,13,13,0.85);
    backdrop-filter: blur(20px);
  }
  .nav-brand {
    font-family: 'Pirata One', cursive;
    font-size: 1.5rem;
    color: var(--white);
    text-decoration: none;
    letter-spacing: 0.02em;
  }
  .nav-brand span { color: var(--red); }
  .nav-links {
    display: flex; gap: 2.5rem; list-style: none;
  }
  .nav-links a {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.8rem; font-weight: 600;
    letter-spacing: 0.14em; text-transform: uppercase;
    color: var(--muted); text-decoration: none;
    transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--white); }
  .nav-right { display: flex; gap: 1.2rem; align-items: center; }
  .nav-icon {
    background: none; border: none; cursor: none;
    color: var(--muted); font-size: 1.1rem;
    transition: color 0.2s; padding: 4px;
  }
  .nav-icon:hover { color: var(--white); }
  .cart-btn {
    background: var(--red); color: var(--white);
    border: none; cursor: none;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.75rem; font-weight: 700;
    letter-spacing: 0.12em; text-transform: uppercase;
    padding: 0.5rem 1.2rem;
    display: flex; align-items: center; gap: 6px;
    transition: background 0.2s, transform 0.15s;
  }
  .cart-btn:hover { background: var(--red-dark); transform: translateY(-1px); }

  /* ── HERO ── */
  .hero {
    min-height: 100vh;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    position: relative; overflow: hidden;
    padding-top: 64px;
  }

  /* Diagonal red stripe */
  .hero::after {
    content: '';
    position: absolute;
    top: -20%; right: -10%;
    width: 55%; height: 140%;
    background: var(--red);
    transform: skewX(-8deg);
    opacity: 0.06;
    pointer-events: none;
  }

  .hero-eyebrow {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.72rem; font-weight: 700;
    letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--red);
    margin-bottom: 1.8rem;
    display: flex; align-items: center; gap: 1rem;
  }
  .hero-eyebrow::before, .hero-eyebrow::after {
    content: ''; flex: 1; max-width: 60px;
    height: 1px; background: var(--red); opacity: 0.5;
  }

  .hero-logo {
    font-family: 'Pirata One', cursive;
    font-size: clamp(6rem, 16vw, 14rem);
    color: var(--red);
    line-height: 0.88;
    text-align: center;
    letter-spacing: -0.01em;
    animation: fadeUp 0.9s ease both;
  }
  .hero-sub {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(1rem, 2.5vw, 2rem);
    font-weight: 700;
    letter-spacing: 0.55em;
    text-transform: uppercase;
    color: var(--white);
    margin-top: 0.4rem;
    display: flex; align-items: center; gap: 1rem;
    animation: fadeUp 0.9s 0.15s ease both;
  }
  .hero-sub::before, .hero-sub::after {
    content: ''; flex: 1; height: 1.5px;
    background: linear-gradient(90deg, transparent, var(--white) 50%, transparent);
    max-width: 120px;
  }

  .hero-cta {
    margin-top: 3.5rem;
    display: flex; gap: 1rem;
    animation: fadeUp 0.9s 0.3s ease both;
  }
  .btn-primary {
    background: var(--red);
    color: var(--white);
    border: none; cursor: none;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.82rem; font-weight: 700;
    letter-spacing: 0.18em; text-transform: uppercase;
    padding: 1rem 2.5rem;
    transition: background 0.2s, transform 0.15s;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: 8px;
  }
  .btn-primary:hover { background: var(--red-dark); transform: translateY(-2px); }
  .btn-outline {
    background: transparent;
    color: var(--white);
    border: 1.5px solid rgba(255,255,255,0.25); cursor: none;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.82rem; font-weight: 700;
    letter-spacing: 0.18em; text-transform: uppercase;
    padding: 1rem 2.5rem;
    transition: border-color 0.2s, transform 0.15s;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: 8px;
  }
  .btn-outline:hover { border-color: var(--white); transform: translateY(-2px); }

  .hero-scroll {
    position: absolute; bottom: 2.5rem; left: 50%;
    transform: translateX(-50%);
    display: flex; flex-direction: column; align-items: center; gap: 8px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--muted); animation: fadeIn 1s 0.8s both;
  }
  .scroll-line {
    width: 1px; height: 48px;
    background: linear-gradient(to bottom, var(--muted), transparent);
    animation: scrollPulse 2s ease-in-out infinite;
  }

  /* ── TICKER ── */
  .ticker-wrap {
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    background: var(--red);
    overflow: hidden; white-space: nowrap;
    padding: 0.9rem 0;
  }
  .ticker {
    display: inline-flex; gap: 0;
    animation: ticker 22s linear infinite;
  }
  .ticker-item {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.78rem; font-weight: 700;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: rgba(255,255,255,0.9);
    padding: 0 2rem;
  }
  .ticker-sep { color: rgba(255,255,255,0.4); }

  /* ── SECTION HEADERS ── */
  .section-header {
    display: flex; align-items: baseline; gap: 1.5rem;
    margin-bottom: 3rem;
  }
  .section-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.68rem; font-weight: 700;
    letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--red);
  }
  .section-title {
    font-family: 'Pirata One', cursive;
    font-size: clamp(2.5rem, 5vw, 4.5rem);
    line-height: 1;
    color: var(--white);
  }
  .section-line {
    flex: 1; height: 1px;
    background: var(--border);
    margin-bottom: 4px;
  }

  /* ── PRODUCTS ── */
  .products { padding: 7rem 2.5rem; max-width: 1400px; margin: 0 auto; }

  .products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5px;
  }

  .product-card {
    position: relative; overflow: hidden;
    background: var(--card-bg);
    cursor: none;
  }
  .product-card:first-child { grid-column: span 2; }

  .product-img {
    width: 100%; aspect-ratio: 1;
    object-fit: cover;
    background: var(--card-bg);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
    transition: transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94);
  }
  .product-card:first-child .product-img { aspect-ratio: 2/1; }

  .product-img-inner {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    transition: transform 0.6s cubic-bezier(0.25,0.46,0.45,0.94);
  }

  .product-card:hover .product-img-inner { transform: scale(1.06); }

  /* SVG placeholder products */
  .product-visual {
    width: 100%; height: 100%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 1rem;
    padding: 2rem;
    position: relative;
  }

  .prod-bg-1 { background: #1C1C1C; }
  .prod-bg-2 { background: #E8232A; }
  .prod-bg-3 { background: #181818; }
  .prod-bg-4 { background: #111; }
  .prod-bg-5 { background: #1E1E1E; }

  .product-info {
    position: absolute; bottom: 0; left: 0; right: 0;
    padding: 1.5rem;
    background: linear-gradient(transparent, rgba(0,0,0,0.85));
    transform: translateY(4px);
    transition: transform 0.3s;
  }
  .product-card:hover .product-info { transform: translateY(0); }

  .product-tag {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.62rem; font-weight: 700;
    letter-spacing: 0.22em; text-transform: uppercase;
    color: var(--red); margin-bottom: 4px;
  }
  .product-name {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1.3rem; font-weight: 700;
    letter-spacing: 0.04em; text-transform: uppercase;
    color: var(--white); line-height: 1.1;
  }
  .product-price {
    font-family: 'Barlow', sans-serif;
    font-size: 0.9rem; font-weight: 500;
    color: rgba(255,255,255,0.55);
    margin-top: 4px;
  }

  .add-btn {
    position: absolute; top: 1.2rem; right: 1.2rem;
    width: 38px; height: 38px;
    background: var(--red);
    color: var(--white); border: none; cursor: none;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
    opacity: 0; transform: scale(0.8);
    transition: opacity 0.25s, transform 0.25s;
  }
  .product-card:hover .add-btn { opacity: 1; transform: scale(1); }

  /* ── LOGO VARIANTS ── */
  .logos-section {
    padding: 5rem 2.5rem;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1.5px;
    max-width: 1400px; margin: 0 auto;
  }
  .logo-card {
    padding: 4rem 3rem;
    display: flex; align-items: center; justify-content: center;
    flex-direction: column; gap: 0.5rem;
  }
  .logo-card-light { background: #F5F5F0; }
  .logo-card-red { background: var(--red); }

  .logo-display {
    font-family: 'Pirata One', cursive;
    font-size: clamp(3rem, 6vw, 6rem);
    line-height: 0.9;
    text-align: center;
  }
  .logo-card-light .logo-display { color: #1A1A1A; }
  .logo-card-red .logo-display { color: #1A1A1A; }

  .logo-sub-display {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.9rem; font-weight: 700;
    letter-spacing: 0.6em; text-transform: uppercase;
    display: flex; align-items: center; gap: 0.7rem;
  }
  .logo-card-light .logo-sub-display { color: #1A1A1A; }
  .logo-card-red .logo-sub-display { color: #1A1A1A; }
  .logo-sub-display::before, .logo-sub-display::after {
    content: ''; height: 1.5px; width: 40px;
    background: currentColor; opacity: 0.4;
  }

  /* ── FEATURES ── */
  .features {
    padding: 5rem 2.5rem;
    max-width: 1400px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 1.5px;
    border-top: 1px solid var(--border);
  }
  .feature-item {
    padding: 2.5rem 2rem;
    border-right: 1px solid var(--border);
  }
  .feature-item:last-child { border-right: none; }
  .feature-icon {
    width: 44px; height: 44px;
    border: 1.5px solid var(--red);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 1.4rem; color: var(--red); font-size: 1.1rem;
  }
  .feature-title {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1rem; font-weight: 700;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: var(--white); margin-bottom: 0.5rem;
  }
  .feature-text {
    font-size: 0.85rem; color: var(--muted);
    line-height: 1.65;
  }

  /* ── EDITORIAL STRIP ── */
  .editorial {
    background: var(--red);
    padding: 6rem 2.5rem;
    text-align: center; position: relative; overflow: hidden;
  }
  .editorial::before {
    content: 'SS25';
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    font-family: 'Pirata One', cursive;
    font-size: 30vw; line-height: 1;
    color: rgba(0,0,0,0.07);
    pointer-events: none; white-space: nowrap;
  }
  .editorial-tag {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.72rem; font-weight: 700;
    letter-spacing: 0.3em; text-transform: uppercase;
    color: rgba(255,255,255,0.6); margin-bottom: 1.5rem;
  }
  .editorial-title {
    font-family: 'Pirata One', cursive;
    font-size: clamp(3.5rem, 8vw, 8rem);
    color: var(--white);
    line-height: 0.9; margin-bottom: 2rem;
  }
  .editorial-copy {
    font-size: 1rem; color: rgba(255,255,255,0.75);
    max-width: 480px; margin: 0 auto 2.5rem;
    line-height: 1.7;
  }

  /* ── TYPOGRAPHY SECTION ── */
  .type-section {
    padding: 6rem 2.5rem;
    max-width: 1400px; margin: 0 auto;
    border-top: 1px solid var(--border);
  }
  .type-block { margin-bottom: 3rem; }
  .type-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.62rem; font-weight: 700;
    letter-spacing: 0.3em; text-transform: uppercase;
    color: var(--muted); margin-bottom: 0.8rem;
  }
  .type-display-1 {
    font-family: 'Pirata One', cursive;
    font-size: clamp(2.5rem, 5vw, 5rem);
    color: var(--white); line-height: 1;
  }
  .type-display-2 {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(1.8rem, 3.5vw, 3rem);
    font-weight: 700; text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--white); line-height: 1;
  }

  /* ── FOOTER ── */
  footer {
    border-top: 1px solid var(--border);
    padding: 4rem 2.5rem 2rem;
    max-width: 1400px; margin: 0 auto;
  }
  .footer-top {
    display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 3rem; padding-bottom: 3rem;
    border-bottom: 1px solid var(--border);
    margin-bottom: 2rem;
  }
  .footer-brand {
    font-family: 'Pirata One', cursive;
    font-size: 2.2rem; color: var(--white);
    margin-bottom: 1rem; line-height: 1;
  }
  .footer-brand span { color: var(--red); }
  .footer-desc {
    font-size: 0.85rem; color: var(--muted);
    line-height: 1.7; max-width: 260px;
  }
  .footer-col-title {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.72rem; font-weight: 700;
    letter-spacing: 0.22em; text-transform: uppercase;
    color: var(--white); margin-bottom: 1.2rem;
  }
  .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.6rem; }
  .footer-links a {
    font-size: 0.85rem; color: var(--muted);
    text-decoration: none; transition: color 0.2s;
  }
  .footer-links a:hover { color: var(--white); }
  .footer-bottom {
    display: flex; justify-content: space-between; align-items: center;
    font-size: 0.75rem; color: var(--muted);
    font-family: 'Barlow Condensed', sans-serif;
    letter-spacing: 0.1em; text-transform: uppercase;
  }

  /* ── ANIMATIONS ── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeIn {
    from { opacity: 0; } to { opacity: 1; }
  }
  @keyframes ticker {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
  }
  @keyframes scrollPulse {
    0%, 100% { opacity: 0.4; transform: scaleY(1); }
    50% { opacity: 1; transform: scaleY(1.15); }
  }
  @keyframes reveal {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .reveal {
    opacity: 0;
    animation: reveal 0.7s ease forwards;
    animation-play-state: paused;
  }
  .reveal.visible { animation-play-state: running; }
  .reveal-1 { animation-delay: 0.05s; }
  .reveal-2 { animation-delay: 0.15s; }
  .reveal-3 { animation-delay: 0.25s; }
  .reveal-4 { animation-delay: 0.35s; }

  /* Product SVG illustrations */
  .tee-graphic {
    width: 65%; max-width: 220px;
    filter: drop-shadow(0 8px 32px rgba(0,0,0,0.5));
  }
  .tag-badge {
    position: absolute; top: 1rem; left: 1rem;
    background: var(--red); color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.6rem; font-weight: 700;
    letter-spacing: 0.15em; text-transform: uppercase;
    padding: 3px 8px;
  }

  /* ── HAMBURGER ── */
  .hamburger {
    display: none;
    flex-direction: column; justify-content: center; gap: 5px;
    width: 40px; height: 40px;
    background: none; border: none; cursor: pointer; padding: 4px;
  }
  .hamburger span {
    display: block; width: 24px; height: 1.5px;
    background: var(--white);
    transition: transform 0.3s, opacity 0.3s;
    transform-origin: center;
  }
  .hamburger.open span:nth-child(1) { transform: translateY(6.5px) rotate(45deg); }
  .hamburger.open span:nth-child(2) { opacity: 0; }
  .hamburger.open span:nth-child(3) { transform: translateY(-6.5px) rotate(-45deg); }

  /* ── MOBILE NAV DRAWER ── */
  .mobile-menu {
    display: none;
    position: fixed; top: 64px; left: 0; right: 0; bottom: 0;
    background: rgba(13,13,13,0.97);
    backdrop-filter: blur(20px);
    z-index: 850;
    flex-direction: column;
    align-items: center; justify-content: center; gap: 2.5rem;
    opacity: 0; pointer-events: none;
    transition: opacity 0.3s;
  }
  .mobile-menu.open { opacity: 1; pointer-events: all; }
  .mobile-menu a {
    font-family: 'Pirata One', cursive;
    font-size: 2.5rem; color: var(--white);
    text-decoration: none; transition: color 0.2s;
  }
  .mobile-menu a:hover { color: var(--red); }
  .mobile-menu .mobile-cart {
    margin-top: 1rem;
    background: var(--red); color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.82rem; font-weight: 700;
    letter-spacing: 0.18em; text-transform: uppercase;
    padding: 1rem 2.5rem; border: none; cursor: pointer;
    display: flex; align-items: center; gap: 8px;
  }

  /* ── TABLET — 1024px ── */
  @media (max-width: 1024px) {
    .nav-links { gap: 1.8rem; }
    .products-grid { grid-template-columns: repeat(2, 1fr); }
    .product-card:first-child { grid-column: span 2; }
    .features { grid-template-columns: repeat(2, 1fr); }
    .feature-item { border-right: none; border-bottom: 1px solid var(--border); }
    .feature-item:nth-child(odd) { border-right: 1px solid var(--border); }
    .feature-item:last-child { border-bottom: none; }
    .footer-top { grid-template-columns: 1fr 1fr; gap: 2.5rem; }
    .type-section > div:last-child { grid-template-columns: 1fr; }
  }

  /* ── MOBILE — 768px ── */
  @media (max-width: 768px) {
    body { cursor: auto; }
    .cursor, .cursor-ring { display: none; }

    nav { padding: 0 1.25rem; }
    .nav-links { display: none; }
    .nav-icon { display: none; }
    .cart-btn { display: none; }
    .hamburger { display: flex; }

    .hero { padding: 100px 1.5rem 5rem; text-align: center; }
    .hero-logo { font-size: clamp(4.5rem, 22vw, 7rem); }
    .hero-sub { font-size: clamp(0.85rem, 3.5vw, 1.2rem); letter-spacing: 0.4em; }
    .hero-eyebrow { font-size: 0.65rem; }
    .hero-cta { flex-direction: column; width: 100%; max-width: 320px; }
    .btn-primary, .btn-outline { width: 100%; justify-content: center; padding: 1rem 1.5rem; }
    .hero-scroll { display: none; }

    .products { padding: 4rem 1.25rem; }
    .products-grid { grid-template-columns: 1fr; gap: 1.5px; }
    .product-card:first-child { grid-column: span 1; }
    .product-card:first-child .product-img { aspect-ratio: 1; }
    .product-info { transform: translateY(0); }
    .add-btn { opacity: 1; transform: scale(1); }

    .logos-section { grid-template-columns: 1fr; padding: 0; }
    .logo-card { padding: 3rem 2rem; }
    .logo-display { font-size: clamp(2.5rem, 14vw, 4rem); }

    .editorial { padding: 4rem 1.5rem; }
    .editorial-title { font-size: clamp(3rem, 14vw, 5rem); }
    .editorial::before { font-size: 40vw; }

    .features { grid-template-columns: 1fr; padding: 3rem 1.5rem; gap: 0; }
    .feature-item { border-right: none; border-bottom: 1px solid var(--border); padding: 2rem 1.5rem; }
    .feature-item:last-child { border-bottom: none; }
    .feature-item:nth-child(odd) { border-right: none; }

    .type-section { padding: 4rem 1.5rem; }
    .type-section > div:last-child { grid-template-columns: 1fr; gap: 2rem; }
    .type-display-1 { font-size: clamp(1.6rem, 6vw, 2.5rem); }
    .type-display-2 { font-size: clamp(1.4rem, 5vw, 2rem); }

    .section-header { flex-wrap: wrap; gap: 0.6rem; }
    .section-line { display: none; }

    footer { padding: 3rem 1.25rem 1.5rem; }
    .footer-top { grid-template-columns: 1fr 1fr; gap: 2rem; padding-bottom: 2rem; margin-bottom: 1.5rem; }
    .footer-top > div:first-child { grid-column: span 2; }
    .footer-bottom { flex-direction: column; gap: 0.5rem; text-align: center; }
  }

  /* ── SMALL MOBILE — 480px ── */
  @media (max-width: 480px) {
    nav { height: 56px; }
    .mobile-menu { top: 56px; }
    .hero { padding-top: 80px; }
    .hero-logo { font-size: clamp(3.8rem, 24vw, 5.5rem); }

    .products { padding: 3rem 1rem; }
    .products-grid { gap: 1px; }

    .footer-top { grid-template-columns: 1fr; }
    .footer-top > div:first-child { grid-column: span 1; }

    .ticker-item { font-size: 0.7rem; padding: 0 1.2rem; }

    .logos-section { gap: 1px; }
    .logo-card { padding: 2.5rem 1.5rem; }
  }
</style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAV -->
<nav>
  <a href="index.php" class="nav-brand">SAVAGE <span>RIOT</span></a>
  <ul class="nav-links">
    <li><a href="catalog.php">Catalog</a></li>
    <li><a href="catalog.php">Collections</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li><a href="/admin/index.php">Dashboard</a></li>
        <?php else: ?>
            <li style="font-size: 0.8rem; font-weight: 600; font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: 0.14em;"><a href="profile.php" style="color: var(--red);"><?= htmlspecialchars($_SESSION['username']) ?></a></li>
        <?php endif; ?>
        <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
    <?php endif; ?>
  </ul>
  <div class="nav-right">
    <button class="nav-icon" id="searchToggle" aria-label="Search">⌕</button>
    <button class="cart-btn" onclick="window.location.href='cart.php'">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
      Cart (<span class="cart-counter"><?= $cart_count ?></span>)
    </button>
    <button class="hamburger" id="hamburger" aria-label="Open menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>


<style>
  .search-overlay { position: fixed; inset: 0; background: rgba(13,13,13,0.96); z-index: 9999; display: none; align-items: center; justify-content: center; padding: 2rem; }
  .search-overlay.open { display: flex; }
  .search-overlay .close-search { position: absolute; top: 2rem; right: 2rem; background: none; border: none; color: var(--white); font-size: 2rem; cursor: pointer; }
  .search-overlay form { width: 100%; max-width: 600px; display: flex; gap: 1rem; }
  .search-overlay input { flex: 1; padding: 1.25rem; background: var(--off-black); border: 1px solid var(--border); color: var(--white); font-family: 'Barlow', sans-serif; font-size: 1.2rem; outline: none; }
  .search-overlay input:focus { border-color: var(--red); }
  .search-overlay button[type="submit"] { padding: 1.25rem 2rem; background: var(--red); border: none; color: white; font-family: 'Barlow Condensed', sans-serif; font-size: 1rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; cursor: pointer; }
</style>

<div class="search-overlay" id="searchOverlay">
  <button class="close-search" id="closeSearch">&times;</button>
  <form action="catalog.php" method="GET">
    <input type="text" name="search" placeholder="Search products..." autofocus>
    <button type="submit">Search</button>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchToggle = document.getElementById('searchToggle');
  const searchOverlay = document.getElementById('searchOverlay');
  const closeSearch = document.getElementById('closeSearch');
  if (searchToggle && searchOverlay) {
    searchToggle.addEventListener('click', function() {
      searchOverlay.classList.add('open');
      searchOverlay.querySelector('input').focus();
    });
    closeSearch.addEventListener('click', function() { searchOverlay.classList.remove('open'); });
    searchOverlay.addEventListener('click', function(e) { if (e.target === this) searchOverlay.classList.remove('open'); });
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') searchOverlay.classList.remove('open'); });
  }
});
</script>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <a href="catalog.php" onclick="closeMobile()">Catalog</a>
  <a href="catalog.php" onclick="closeMobile()">Collections</a>
  <?php if (isset($_SESSION['user_id'])): ?>
      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <a href="/admin/index.php" onclick="closeMobile()">Dashboard</a>
      <?php else: ?>
          <a href="profile.php" onclick="closeMobile()" style="font-family: 'Pirata One', cursive; font-size: 2.5rem; color: var(--red);"><?= htmlspecialchars($_SESSION['username']) ?></a>
      <?php endif; ?>
      <a href="logout.php" onclick="closeMobile()">Logout</a>
  <?php else: ?>
      <a href="login.php" onclick="closeMobile()">Login</a>
      <a href="register.php" onclick="closeMobile()">Register</a>
  <?php endif; ?>
<button class="mobile-cart" onclick="window.location.href='cart.php'">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
    Cart (<span class="cart-counter"><?= $cart_count ?></span>)
  </button>
</div>

<!-- HERO -->
<section class="hero">
  <p class="hero-eyebrow">Spring / Summer 2025 Collection</p>
  <h1 class="hero-logo">SAVAGE</h1>
  <p class="hero-sub">RIOT</p>
  <div class="hero-cta">
    <a href="catalog.php" class="btn-primary">
      Shop Now
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
    </a>
    <a href="catalog.php" class="btn-outline">Shop All</a>
  </div>
  <div class="hero-scroll">
    <div class="scroll-line"></div>
    <span>Scroll</span>
  </div>
</section>

<!-- TICKER -->
<div class="ticker-wrap" aria-hidden="true">
  <div class="ticker">
    <span class="ticker-item">New Drop SS25</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Limited Edition</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Streetwear Culture</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Savage Riot 2025</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Free Shipping Over $150</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">New Drop SS25</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Limited Edition</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Streetwear Culture</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Savage Riot 2025</span><span class="ticker-item ticker-sep">✦</span>
    <span class="ticker-item">Free Shipping Over $150</span><span class="ticker-item ticker-sep">✦</span>
  </div>
</div>

<!-- PRODUCTS -->
<section class="products" id="products">
  <div class="section-header reveal reveal-1">
    <span class="section-label">Collection</span>
    <h2 class="section-title">New Drops</h2>
    <div class="section-line"></div>
    <span class="section-label">SS25</span>
  </div>

  <div class="products-grid">
    <?php foreach ($products as $p): ?>
    <div class="product-card reveal reveal-1">
      <div class="product-img">
        <?php if (!empty($p['image'])): ?>
          <div class="product-img-inner">
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        <?php else: ?>
          <div class="product-img-inner product-visual <?= htmlspecialchars($p['image_class'] ?? 'prod-bg-3') ?>">
            <svg style="width:60%; max-width:180px;" viewBox="0 0 200 240" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="200" height="240" fill="transparent" />
              <text x="100" y="120" font-family="serif" font-size="20" font-weight="900" fill="#E8232A" text-anchor="middle" transform="skewX(-2)">SAVAGE</text>
              <text x="100" y="140" font-family="sans-serif" font-size="8" font-weight="700" fill="#888" text-anchor="middle" letter-spacing="5">RIOT</text>
            </svg>
          </div>
        <?php endif; ?>
      </div>
      <button class="add-btn" aria-label="Add to cart" data-id="<?= $p['id'] ?>">+</button>
      <div class="product-info">
        <p class="product-tag"><?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?></p>
        <p class="product-name"><?= htmlspecialchars($p['name']) ?></p>
        <p class="product-price">$<?= number_format($p['price'], 2) ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- LOGO VARIANTS -->
<section class="logos-section reveal">
  <div class="logo-card logo-card-light">
    <div class="logo-display">SAVAGE</div>
    <div class="logo-sub-display">RIOT</div>
  </div>
  <div class="logo-card logo-card-red">
    <div class="logo-display">SAVAGE</div>
    <div class="logo-sub-display">RIOT</div>
  </div>
</section>

<!-- EDITORIAL STRIP -->
<section class="editorial">
  <p class="editorial-tag">Spring / Summer 2025</p>
  <h2 class="editorial-title">Wear the<br>Chaos</h2>
  <p class="editorial-copy">Born on the streets, built for those who refuse to conform. Savage Riot is more than a brand — it's a declaration.</p>
  <a href="lookbook.php" class="btn-outline" style="border-color: rgba(255,255,255,0.4); color: white; display: inline-flex;">
    View Full Lookbook
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-left:8px"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
  </a>
</section>

<!-- FEATURES -->
<section style="background: var(--off-black);">
  <div class="features">
    <div class="feature-item reveal reveal-1">
      <div class="feature-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </div>
      <p class="feature-title">Free Shipping</p>
      <p class="feature-text">Complimentary worldwide shipping on all orders over $150.</p>
    </div>
    <div class="feature-item reveal reveal-2">
      <div class="feature-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
      </div>
      <p class="feature-title">Premium Fabric</p>
      <p class="feature-text">280gsm heavyweight cotton. Built to outlast every season.</p>
    </div>
    <div class="feature-item reveal reveal-3">
      <div class="feature-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
      </div>
      <p class="feature-title">Limited Runs</p>
      <p class="feature-text">Every drop is capped at 200 units. Once it's gone, it's gone.</p>
    </div>
    <div class="feature-item reveal reveal-4">
      <div class="feature-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
      </div>
      <p class="feature-title">Easy Returns</p>
      <p class="feature-text">30-day hassle-free returns. No questions asked.</p>
    </div>
  </div>
</section>

<!-- TYPOGRAPHY SECTION -->
<section class="type-section reveal">
  <div class="section-header">
    <span class="section-label">Identity</span>
    <h2 class="section-title">Typography</h2>
    <div class="section-line"></div>
  </div>
  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
    <div class="type-block">
      <p class="type-label">Pirata One — Display</p>
      <p class="type-display-1">AaBbCcDdEe FfGgHhIiJj KkLlMmNnOo PpQqRrSsTt UuVvWwXxYyZz</p>
    </div>
    <div class="type-block">
      <p class="type-label">Barlow Condensed — Headline</p>
      <p class="type-display-2">ABCDEFGHIJKLM NOPQRSTUVWXYZ 0123456789</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-top">
    <div>
      <p class="footer-brand">SAVAGE <span>RIOT</span></p>
      <p class="footer-desc">Born in the streets. Worn by those who move different. Streetwear for the unapologetic.</p>
    </div>
    <div>
      <p class="footer-col-title">Shop</p>
      <ul class="footer-links">
        <li><a href="new-arrivals.php">New Arrivals</a></li>
        <li><a href="catalog.php?category=1">Tees &amp; Tops</a></li>
        <li><a href="catalog.php?category=2">Headwear</a></li>
        <li><a href="catalog.php?category=3">Accessories</a></li>
      </ul>
    </div>
    <div>
      <p class="footer-col-title">Brand</p>
      <ul class="footer-links">
        <li><a href="about.php">About</a></li>
        <li><a href="lookbook.php">Lookbook</a></li>
        <li><a href="stockists.php">Stockists</a></li>
        <li><a href="collaborations.php">Collaborations</a></li>
      </ul>
    </div>
    <div>
      <p class="footer-col-title">Support</p>
      <ul class="footer-links">
        <li><a href="shipping.php">Shipping Info</a></li>
        <li><a href="returns.php">Returns</a></li>
        <li><a href="size-guide.php">Size Guide</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2025 Savage Riot. All rights reserved.</span>
    <span><a href="privacy.php" style="color: inherit; text-decoration: none;">Privacy Policy</a> · <a href="terms.php" style="color: inherit; text-decoration: none;">Terms of Service</a></span>
  </div>
</footer>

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
      
      fetch('api/cart/add_to_cart.php', {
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