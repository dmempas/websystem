# DM's Chocolate Shop — E-Commerce Website

PHP and MySQL e-commerce project for a chocolate shop, with customer browsing, cart/checkout, and an admin dashboard.

## Live Demo (GitHub Pages)

Static homepage: **https://dmempas.github.io/websystem/**

> GitHub Pages serves static files only. PHP pages (products, login, admin, orders) require a PHP server such as XAMPP.

## Run Locally (Full App)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this project into `htdocs/ecommerce chocolate/` (or your preferred folder).
3. Import the database in phpMyAdmin:
   - Create a database named `ecommerce`
   - Import `ecommerce (6).sql` (or the latest SQL file in the repo)
4. Open **http://localhost/ecommerce%20chocolate/** in your browser.

## Project Structure

| Folder / File | Description |
|---------------|-------------|
| `index.php` / `index.html` | Homepage |
| `product.php` | Product catalog |
| `login.php` | Customer & admin login |
| `admin.php`, `dashboard.php` | Admin panel |
| `database/` | DB connection and SQL dumps |
| `chocolate/` | Product images |
| `categories/`, `subcategories/` | Category pages |

## Tech Stack

- PHP
- MySQL
- HTML, CSS, JavaScript
- jQuery

## Author

DM Empas — [GitHub](https://github.com/dmempas)
