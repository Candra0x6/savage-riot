<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/cart_db.php';
cart_load_from_db($pdo);
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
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
