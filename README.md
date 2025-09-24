# AyurLeaf Cart (PHP + MySQL + Bootstrap)

## Requirements
- XAMPP (PHP 8+, MySQL)
- Enable `file_uploads` in php.ini
- Make `/uploads/products` writable

## Setup
1. Copy the folder to `htdocs/ayur-ecommerce`.
2. Create DB `ayur_ecommerce` and import `schema` below.
3. Start Apache + MySQL. Open `http://localhost/ayur-ecommerce/`.
4. Register a user, then set their `role` to `admin` in the `users` table (or insert one in SQL).

## Notes
- Use `admin` panel for products/orders/customers.
- Cart is session-based.
- Image uploads go to `/uploads/products`.
