# 🛒 E-Commerce Backend API

A robust Laravel 12.0 backend API for e-commerce applications with both admin panel and customer-facing REST API.

## 📋 Features

### Admin Panel
- ✅ Product Management (CRUD operations)
- ✅ Category Management
- ✅ Order Management
- ✅ User Management
- ✅ Dashboard with statistics
- ✅ Dual image upload (file upload or external URL)

### Customer API
- ✅ User Registration & Authentication (Sanctum)
- ✅ Product Browsing & Search
- ✅ Shopping Cart Management
- ✅ Wishlist Management
- ✅ Order Processing
- ✅ Review System
- ✅ Category Filtering

## 🚀 Tech Stack

- **Framework**: Laravel 12.0
- **Authentication**: Laravel Sanctum
- **Database**: MySQL/PostgreSQL/SQLite
- **Frontend**: Bootstrap 5.3 (Admin Panel)
- **API**: RESTful API with JSON responses

## 📦 Installation

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Create storage symlink
php artisan storage:link

# Install frontend dependencies (optional, for admin panel)
npm install
npm run build
```

## 🎯 Quick Start

### Start Development Server
```bash
composer run dev
```

This will start:
- Laravel server (http://localhost:8000)
- Queue listener
- Log viewer (Laravel Pail)
- Vite dev server

### Access Points

**Admin Panel:**
- URL: `http://localhost:8000/admin/login`
- Root URL redirects to admin login automatically

**API Base URL:**
- `http://localhost:8000/api`

## 📚 API Documentation

See [API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md) for complete API reference.

## 🗂️ Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/           # Admin panel controllers
│   │   └── Api/             # REST API controllers
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Resources/           # API Resources (JSON transformers)
├── Models/                  # Eloquent models
└── Providers/

database/
├── migrations/              # Database schema
├── factories/               # Model factories
└── seeders/                 # Database seeders

resources/
└── views/admin/            # Admin panel Blade templates

routes/
├── api.php                 # API routes
└── web.php                 # Web routes (admin panel)
```

## 🔧 Configuration

### Environment Variables

Key `.env` variables:

```env
APP_NAME="E-Commerce Backend"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=

# Sanctum configuration
SANCTUM_STATEFUL_DOMAINS=localhost:3000
```

## 🧪 Testing

```bash
# Run all tests
composer test

# Run specific test
php artisan test --filter=ProductTest
```

## 📝 Available Scripts

```bash
composer setup      # Initial project setup
composer dev       # Start development environment
composer test      # Run tests
```

## 🔐 Security Features

- Password hashing (bcrypt)
- API token authentication (Sanctum)
- Admin middleware protection
- Input validation & sanitization
- SQL injection prevention (Eloquent ORM)
- XSS protection

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Author

Built with Laravel 12.0