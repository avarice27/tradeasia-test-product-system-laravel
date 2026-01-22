# Tradeasia Product API

Laravel 10 REST API for Product CRUD with admin authentication.

## Requirements
- PHP 8.1+
- MySQL 5.7+
- Composer

## Installation

```bash
cd tradeasia-product-api
composer install
cp .env.example .env
php artisan key:generate
```

## Database Setup

1. Create MySQL database:
```sql
CREATE DATABASE tradeasia_product CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Update `.env` with your database credentials:
```
DB_DATABASE=tradeasia_product
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. Run migrations and seed:
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

## Default Admin Credentials
- Email: admin@tradeasia.com
- Password: password123

## Run Server
```bash
php artisan serve
```
