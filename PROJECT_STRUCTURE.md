# Savage Riot - Project Structure

## Directory Organization

This project follows a clean, organized structure for better maintainability:

### Root Level Structure
```
savage-riot/
├── pages/              # Public-facing PHP pages (user frontend)
├── admin/              # Admin panel
├── api/                # API endpoints
├── config/             # Configuration files
├── includes/           # Shared PHP components (nav, footer)
├── database/           # Database schemas and migrations
├── public/             # Static assets and uploads
├── scripts/            # Docker and deployment scripts
├── deployment/         # Deployment configurations
└── docs/               # Documentation files
```

---

## Detailed Directory Guide

### `/pages` - Public Pages
All user-facing PHP pages. These include:
- `index.php` - Homepage
- `catalog.php` - Product catalog
- `cart.php` - Shopping cart
- `checkout.php` - Checkout page
- `profile.php` - User profile
- `login.php` / `register.php` - Authentication pages
- `about.php`, `contact.php`, `lookbook.php` - Info pages
- And more...

**Note:** These files require `../config/config.php` and use includes from `../includes/`

### `/admin` - Admin Panel
Admin dashboard and management pages.

**Structure:**
- `index.php` - Admin dashboard entry point
- `login.php` - Admin login
- `logout.php` - Admin logout
- `/pages/` - Admin action pages (CRUD operations)
  - `categories.php`, `category_add.php`, `category_edit.php`, `category_delete.php`
  - `orders.php`, `order_details.php`
  - `product_add.php`, `product_edit.php`, `product_delete.php`
- `/includes/` - Admin shared components
  - `layout_top.php` - Page header and navigation
  - `layout_bottom.php` - Page footer
  - `header.php` - HTML head section

### `/api` - API Endpoints
RESTful API endpoints for frontend functionality.

**Structure:**
- `/cart/` - Shopping cart operations
  - `add_to_cart.php` - Add item to cart
  - `remove_cart_item.php` - Remove item from cart
  - `update_cart_qty.php` - Update item quantity

**Usage:** Called via `fetch()` from JavaScript in pages.

### `/config` - Configuration
Core configuration files:
- `config.php` - Database connection and PDO setup
- `auth.php` - Authentication helper functions

### `/includes` - Shared Components
Reusable PHP components included across pages:
- `nav.php` - Navigation menu (header)
- `footer.php` - Footer component

### `/database` - Database
Database schemas and seed data:
- `db_init.sql` - Initial database schema
- `add_orders_tables.sql` - Orders table migrations
- `seed_more.sql` - Sample data

### `/public` - Static Assets
Static files and user-uploaded content:
- `/uploads/` - User-uploaded files (product images, etc.)
- `/assets/css/main.css` - Shared brand stylesheet (21KB, browser-cached)

### `/scripts` - Deployment Scripts
Docker and containerization:
- `Dockerfile` - Container definition
- `docker-compose.yml` - Docker Compose configuration

### `/deployment` - Deployment Configs
Platform-specific deployment configurations:
- `/vercel/` - Vercel deployment configuration
  - `vercel.json` - Vercel routing and runtime config
  - `/api/` - Vercel serverless functions

### `/docs` - Documentation
Documentation and environment templates:
- `.env.infinity.example` - Example environment variables for Infinity hosting

---

## File Include Paths Reference

### From `/pages/` files:
```php
require '../config/config.php';
require '../includes/nav.php';
require '../includes/footer.php';
```

### From `/admin/` files:
```php
require '../config/config.php';
require '../config/auth.php';
```

### From `/admin/pages/` files:
```php
require '../../config/config.php';
require '../../config/auth.php';
require '../includes/layout_top.php';
require '../includes/layout_bottom.php';
```

### From `/api/` files:
```php
require '../config/config.php';
```

---

## Frontend API Calls

JavaScript files in pages make fetch calls to API endpoints:

```javascript
// From /pages/*.php
fetch('api/cart/add_to_cart.php', { ... })
fetch('api/cart/remove_cart_item.php', { ... })
fetch('api/cart/update_cart_qty.php', { ... })
```

---

## Database

Initialize the database by running:
```bash
mysql -u [user] -p [database] < database/db_init.sql
mysql -u [user] -p [database] < database/add_orders_tables.sql
mysql -u [user] -p [database] < database/seed_more.sql
```

---

## Entry Points

- **Root:** `index.php` redirects to `pages/index.php`
- **User Frontend:** `pages/index.php` (homepage)
- **Admin Panel:** `admin/index.php` (requires authentication)
- **API:** `api/cart/*.php` (called via JavaScript)

---

## Upload & Image Paths

Uploaded files are stored in `/public/uploads/` and are referenced from the database as `uploads/filename.jpg`.

**Display paths adjusted for the new structure:**
- From `/pages/` files: `../public/uploads/filename.jpg`
  - Example: `src="../public/<?= htmlspecialchars($item['image']) ?>"`
- From `/admin/` files: `/public/uploads/filename.jpg`
  - Example: `src="/public/<?= htmlspecialchars($p['image']) ?>"`

**Upload scripts (in `/admin/pages/`):**
- `product_add.php`: Uploads to `../../public/uploads/`
- `product_edit.php`: Uploads to `../../public/uploads/`

---

## Best Practices

1. **Keep pages in `/pages`** - All public routes
2. **Use `/includes`** - For shared header/footer components
3. **Admin logic in `/admin`** - Keep separate from public pages
4. **API in `/api`** - Organize by feature (cart, orders, etc.)
5. **Configuration in `/config`** - Never modify per-environment in code
6. **Static assets in `/public`** - Keep separate from logic

---

## Cleanup & Fixes

### Phase 1 — Structure Reorganization
- ✓ Removed unused Python generation scripts (one-time development tools)
- ✓ Organized all public pages into `/pages`
- ✓ Centralized config files in `/config`
- ✓ Organized admin panel with `/pages` and `/includes` structure
- ✓ Grouped API endpoints by feature in `/api/cart/`
- ✓ Moved uploads to `/public`
- ✓ Organized deployment configs in `/deployment`

### Phase 2 — Path Consistency & Entry Points
- ✓ Created root `index.php` entry point (redirects to `/pages/index.php`)
- ✓ Created `.gitignore` (PHP project defaults)
- ✓ Fixed `admin/login.php` redirect path (`/login.php` → `/pages/login.php`)
- ✓ Fixed `admin/index.php` include paths (`layout_top.php` → `includes/layout_top.php`)
- ✓ Fixed image upload paths in `product_add.php` and `product_edit.php` (`../uploads/` → `../../public/uploads/`)
- ✓ Fixed image display paths in user pages (`pages/*.php` → `../public/` prefix)
- ✓ Fixed image display paths in admin pages (`admin/*.php` → `/public/` prefix)
- ✓ Fixed stale `api/add_to_cart.php` fetch path in `deployment/vercel/api/index.php`
- ✓ Verified no remaining broken `require`/`include` paths across all 44 PHP files

### Phase 3 — CSS Externalization & Optimization
- ✓ Created `public/assets/css/main.css` (21KB shared stylesheet)
- ✓ Removed 690-line duplicate inline `<style>` blocks from 8 pages
- ✓ 8 big pages reduced from 36KB to 5-11KB each (saved ~230KB total page weight)
- ✓ Added CSS link to all 20 HTML-rendering pages
- ✓ Shared CSS now cached browser-side after first visit
- ✓ Page-specific CSS kept inline for hero (index.php) and static pages
