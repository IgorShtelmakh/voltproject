# VoltProject - Laravel Product Comparison Platform

A Laravel-based product comparison platform with separate admin panel and user-facing frontend. Users can browse manufacturers, distributors, products, and compare offers from different distributors.

## Tech Stack

- Laravel 12
- Laravel Breeze (Authentication)
- Filament v4 (Admin Panel)
- Livewire
- SQLite
- Tailwind CSS

## Installation & Setup

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
The project uses SQLite. Make sure the database path is configured in `.env`:
```
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

### 4. Run Migrations & Seed Database
```bash
php artisan migrate
php artisan db:seed
```

This will create test data including:
- 20 users + 1 test user
- 1 admin account
- 15 manufacturers
- 10 distributors
- Multiple products and offers

### 5. Build Assets
```bash
npm run build
# or for development
npm run dev
```

### 6. Start Development Server
```bash
php artisan serve
```

## Default Access Accounts

### User Account
- URL: `/login`
- Email: `test@example.com`
- Password: `password`

### Admin Account
- URL: `/admin`
- Email: `admin@example.com`
- Password: `password`

## Features

### Admin Panel (`/admin`)
- Manage Admins, Users, Manufacturers, Distributors, Products, and Items
- Full CRUD operations with search and filtering
- Separate authentication from user frontend

### User Frontend
- User authentication (registration/login)
- Browse manufacturers, distributors, and products
- Compare offers from different distributors
- View product details with available offers

## Database Schema

- **Users**: User accounts with first_name, last_name, email
- **Admins**: Administrator accounts for admin panel access
- **Manufacturers**: Product manufacturers
- **Distributors**: Product distributors/retailers
- **Products**: Products with EAN codes, linked to manufacturers
- **Items**: Offers/prices for products from distributors

## Troubleshooting

### Reset Database
```bash
php artisan migrate:fresh --seed
```

### Clear Cache
```bash
php artisan optimize:clear
```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
