# Quick Setup Guide

## Prerequisites
- PHP 8.0 or higher
- Composer
- MySQL 5.7+
- Git

## Installation Steps

### 1. Clone & Enter Directory
```bash
cd d:\Projects\PHP_23CSR123
```

### 2. Install Composer Dependencies
```bash
composer install
```

### 3. Create Environment File
```bash
cp .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Configure Database
Edit `.env` file and update:
```env
DB_DATABASE=chat_app
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Seed Demo Users (Optional)
```bash
php artisan db:seed
```

### 8. Start Application
```bash
php artisan serve
```

Visit: http://localhost:8000

## Demo Accounts
- user1@example.com / password
- user2@example.com / password
- user3@example.com / password

## Troubleshooting

**Port 8000 in use:**
```bash
php artisan serve --port=8001
```

**Clear cache:**
```bash
php artisan cache:clear
```

**Recreate database:**
```bash
php artisan migrate:refresh --seed
```
