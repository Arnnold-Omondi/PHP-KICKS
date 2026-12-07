# PHP-KICKS

A full-stack sneaker storefront and inventory management web application built with **Laravel 12**, **Bootstrap 5**, and **MySQL** for **CSIS3280** by **R & A**.

## Features

- **Storefront & Catalog:** Browse available sneakers with product photos, brand details, and pricing.
- **Authentication & Role-Based Access:** User registration and login (`laravel/ui`) with automatic redirection to the storefront home page.
- **Admin Dashboard:** Admin-only inventory management (create, edit, delete shoes) and user management.

## Local Setup Instructions

1. **Clone the repository**
   ```bash
   git clone git@github.com:Arnnold-Omondi/PHP-KICKS.git
   cd PHP-KICKS

   //follow these steps.
   1. Install PHP and frontend dependencies
   composer install
   npm install
   npm run build

   2. Configure environment variables
    cp .env.example .env
php artisan key:generate

3.Open .env and update your local MySQL database credentials:
APP_NAME="PHP-KICKS"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=php_kicks
DB_USERNAME=root
DB_PASSWORD=

3. Run database migrations and seeders
php artisan migrate --seed

4.Start the development server
php artisan serve

5. to access the admin.
email:admin@phpkicks.test
password:Admin12345!

