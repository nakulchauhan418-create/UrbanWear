# Urban Wear — Minimal Fashion E-Commerce Platform

A modern, minimal fashion e-commerce web application built with **PHP**, **MySQL**, **Bootstrap 4**, and custom editorial CSS. Features a clean customer storefront, cart and checkout workflow, printable invoices, user accounts, and an admin management portal.

## Highlights

- **Editorial Minimal Design**: Neutral palette (`#171717`, `#FAF9F6`, `#E8E3DB`, `#827363`, `#FFFFFF`, `#6B6B6B`, `#E5E5E5`), `Manrope` headings, `Inter` body text, and consistent `4:5` portrait product cards.
- **Customer Storefront**: Dynamic product catalog, category and brand filtering, keyword search with history, stock status badges, and restock notifications.
- **Shopping Cart & Checkout**: Session/IP-based cart (`cart_detalis`), live quantity updates, line subtotals, UPI/online and offline order placement, and printable invoices.
- **User Accounts**: Registration, hashed password authentication (`password_hash` / `password_verify`), profile management, avatar uploads, order history, and account deletion.
- **Admin Dashboard**: Overview statistics (categories, brands, products, users), product creation with image upload, inline stock restocking, category/brand management, and order fulfillment status updates.
- **Responsive Layout**: Optimized for mobile, tablet, and desktop viewports.

## Tech Stack

- **Backend**: PHP 8+ (MySQLi)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3 (`Manrope` & `Inter`), Bootstrap 4.4, Font Awesome 6.5

## Project Structure

```text
UrbanWear/
├── index.php                 # Editorial storefront homepage
├── display_all.php           # Full product catalog
├── search_product.php        # Search results & history
├── product_details.php       # Product gallery & details
├── cart.php                  # Shopping bag & summary
├── style.css                 # Urban Wear design system
├── includes/
│   ├── connect.php           # MySQL connection config
│   ├── navbar.php            # Shared white navbar & top bar
│   └── footer.php            # Shared editorial footer
├── functions/
│   └── common_function.php   # Catalog, cart, search & notification helpers
├── users_area/               # Auth, checkout, payments, orders, profile & invoice
├── admin area/               # Admin dashboard, CRUD & order fulfillment
│   └── product_images/       # Product catalog photography
├── images/
│   ├── favicon.svg           # Minimal UW monogram favicon
│   └── upi.jpg               # Checkout payment graphic
└── database/
    └── mystore.sql           # Full schema + sample catalog (no personal data)
```

## Local Setup (XAMPP)

1. **Copy the project folder** into your XAMPP web root:
   ```text
   C:\xampp\htdocs\UrbanWear
   ```
2. **Start Apache & MySQL** in the XAMPP Control Panel.
3. **Import the database**:
   - Open `http://localhost/phpmyadmin`
   - Import `database/mystore.sql` (this creates the `mystore` database, all tables, and sample categories, brands, and products).
4. **Verify DB credentials** in `includes/connect.php` (defaults to `localhost`, `root`, empty password, database `mystore`).
5. **Open the site**:
   - Storefront: `http://localhost/UrbanWear/`
   - Admin Portal: `http://localhost/UrbanWear/admin%20area/admin_registration.php` (create your first admin account, then sign in at `admin_login.php`).

## Notes

- Sample database dump includes schema for all 11 tables and seed data for `categories`, `brands`, and `products` only — no personal user accounts, orders, or payment records are included.
- User profile avatars uploaded locally under `users_area/user_images/` are ignored by `.gitignore`.
