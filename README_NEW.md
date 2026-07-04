# Fitness App

<div align="center">

[![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php)](https://www.php.net)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

A comprehensive **fitness coaching platform** connecting personal trainers with clients through intelligent workout planning, nutrition guidance, and real-time notifications.

[Features](#features) • [Installation](#installation) • [Getting Started](#getting-started) • [API Documentation](#api-documentation) • [Best Practices](#best-practices)

</div>

---

## Overview

Fitness App is a full-stack fitness management system built with **Laravel 12** and **Vite**, enabling:

- 🏋️ **Personalized Workouts** - Dynamic workout plans tailored to client goals
- 🥗 **Nutrition Management** - Customizable food plans and meal tracking
- 💪 **Goal Tracking** - Real-time progress monitoring with milestone celebrations
- 📱 **Smart Notifications** - Contextual alerts for training, motivation, and community engagement
- 💳 **Subscription Management** - Flexible membership tiers and payment processing
- 👥 **Coach-Client Relationships** - Direct communication and plan assignment
- 🔐 **Role-Based Access** - Admin, trainer, and client permission levels

---

## Tech Stack

| Layer              | Technology                                  |
| ------------------ | ------------------------------------------- |
| **Backend**        | Laravel 12 Framework                        |
| **Language**       | PHP 8.2+                                    |
| **Database**       | MySQL/PostgreSQL (Eloquent ORM)             |
| **API**            | RESTful with Laravel Sanctum authentication |
| **Frontend Build** | Vite + Tailwind CSS                         |
| **Testing**        | PHPUnit                                     |
| **Queue System**   | Laravel Queues (configurable backend)       |

---

## Features

### Core Modules

#### 👤 User Management

- Multi-role authentication (Admin, Trainer, Client)
- JWT API tokens via Laravel Sanctum
- User profile management with membership tracking
- Activity logging and audit trails

#### 🏆 Subscription & Billing

- Multiple membership tiers
- Automated payment processing with retry logic
- Membership expiration notifications
- Invoice generation and tracking

#### 🎯 Workout Planning

- Master workout templates with categorization
- Coach-assigned personalized plans
- Completion tracking and analytics
- Progress visualization

#### 🍽️ Nutrition System

- Pre-built and custom food plans
- Meal categorization and macro tracking
- Coach personalization capabilities

#### 🔔 Notification System

- Multi-channel delivery (in-app, email, SMS-ready)
- 6+ notification categories (alerts, training, motivation, reminders, community)
- Scheduled triggers and batch processing
- Read/unread status tracking

#### 💳 Payment Processing

- Secure payment gateway integration
- Subscription lifecycle management
- Transaction history and reconciliation

---

## Installation

### Prerequisites

- **PHP** 8.2 or higher
- **Composer** 2.0+
- **Node.js** 18+
- **MySQL** 8.0+ or PostgreSQL 13+
- **Git**

### Quick Setup

```bash
# Clone the repository
git clone https://github.com/yourusername/fitness-app.git
cd fitness_app

# Run composer setup script (handles everything)
composer run setup

# Start development servers (runs Laravel, queue, Vite, and logs concurrently)
composer run dev
```

The setup script automatically:

- ✅ Installs PHP dependencies
- ✅ Generates `.env` file (copy of `.env.example`)
- ✅ Generates application key
- ✅ Runs database migrations
- ✅ Installs Node dependencies
- ✅ Builds frontend assets

### Manual Setup

```bash
# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan seed:database

# Build assets
npm run build
```

### Environment Configuration

Edit `.env` with your settings:

```env
APP_NAME="fitnessapp"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fitness_app
DB_USERNAME=root
DB_PASSWORD=

MAIL_DRIVER=mailtrap
MAIL_FROM_ADDRESS=noreply@fitness-app.test

QUEUE_CONNECTION=database
```

---

## Getting Started

### Run the Application

```bash
# Development mode (auto-reload, concurrent servers)
composer run dev

# Or run services individually:
php artisan serve                    # Web server: http://localhost:8000
php artisan queue:listen             # Queue worker
php artisan pail                     # Real-time logs
npm run dev                          # Vite dev server
```

### Create Admin User

```bash
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => Hash::make('password'), 'role_id' => User::ROLE_ADMIN])
```

### Database Seeding

```bash
# Seed with sample data
php artisan db:seed

# Specific seeder
php artisan db:seed --class=CoachSeeder
```

---

## API Documentation

### Authentication

All API endpoints (except `/api/auth/*`) require Bearer token:

```bash
curl -H "Authorization: Bearer {token}" https://api.fitness-app.com/api/notifications
```

### Key Endpoints

#### Notifications

- `GET /api/notifications` - List user notifications (paginated)
    - Query params: `category`, `unread`, `per_page`
    - Response: Paginated notification data with read status

#### Subscriptions

- `GET /api/subscriptions` - List active subscriptions
- `POST /api/subscriptions` - Create new subscription
- `PUT /api/subscriptions/{id}` - Update subscription

#### Workouts

- `GET /api/workouts` - List assigned workouts
- `POST /api/workouts/{id}/complete` - Mark workout complete
- `GET /api/progress` - User progress metrics

#### Payments

- `POST /api/payments/process` - Process payment
- `GET /api/payments/history` - Transaction history

See [API Documentation](docs/API.md) for complete endpoint reference.

---

## Project Structure

```
fitness_app/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Request handlers (Admin, Api, Auth)
│   │   ├── Requests/          # Form validation rules
│   │   ├── Resources/         # API response transformers
│   │   └── Middleware/        # HTTP middleware
│   ├── Models/                # Eloquent models
│   ├── Services/              # Business logic layer
│   │   ├── NotificationTriggerService
│   │   ├── NotificationDispatchService
│   │   ├── PaymentService
│   │   └── SubscriptionService
│   ├── Actions/               # Single-responsibility actions
│   ├── DTO/                   # Data transfer objects
│   ├── Enums/                 # PHP enums
│   ├── Jobs/                  # Queued jobs
│   └── Providers/             # Service providers
├── config/                    # Configuration files
├── database/
│   ├── migrations/            # Schema changes
│   ├── seeders/               # Test data
│   └── factories/             # Model factories
├── routes/
│   ├── api.php                # API routes
│   ├── web.php                # Web routes
│   ├── auth.php               # Auth routes
│   └── console.php            # Artisan commands
├── resources/
│   ├── views/                 # Blade templates
│   ├── css/                   # Tailwind stylesheets
│   └── js/                    # Vue/vanilla JS
├── tests/
│   ├── Feature/               # Integration tests
│   └── Unit/                  # Unit tests
├── storage/                   # Uploads, logs, cache
├── docs/                      # Documentation
└── public/                    # Web root (index.php)
```

---

## Testing

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/NotificationTest.php

# Run with code coverage
php artisan test --coverage

# Watch for file changes and re-run tests
php artisan test --watch
```

### Test Structure

- **Unit Tests** (`tests/Unit/`) - Test individual classes/methods in isolation
- **Feature Tests** (`tests/Feature/`) - Test complete workflows and API endpoints

---

## Development Workflow

### Code Standards

This project follows:

- **PSR-12** - PHP coding style
- **Laravel conventions** - Naming, structure, and patterns
- **Clean Code principles** - Single responsibility, readability

### Linting & Formatting

```bash
# Check code style with Pint (Laravel's standard linter)
./vendor/bin/pint --test

# Auto-fix code style
./vendor/bin/pint
```

### Git Workflow

```bash
# Create feature branch
git checkout -b feature/user-management

# Commit with descriptive messages
git commit -m "feat: add user profile editing"

# Push and create pull request
git push origin feature/user-management
```

---

## Best Practices

This project implements Laravel best practices for scalability, maintainability, and performance.

### Key Principles

1. **Service Layer Pattern** - Business logic separated from controllers
2. **Repository Pattern** - Database queries abstracted and reusable
3. **Data Transfer Objects (DTOs)** - Type-safe data passing
4. **Single Responsibility** - Classes do one thing well
5. **Type Hints** - Full PHP 8.2 type declarations
6. **API Resources** - Consistent JSON response formatting

### Architecture Highlights

#### Controllers

- Thin controllers delegating to services
- Type-hinted dependencies via dependency injection
- Request validation through Form Requests
- Consistent response formatting through Resources

#### Services

- Encapsulate complex business logic
- Testable and reusable across controllers
- Constructor injection of dependencies
- Clear, descriptive method names

#### Models

- Define relationships explicitly
- Use accessors/mutators for transformations
- Leverage Eloquent query building
- Implement soft deletes for audit trails

#### Database

- Migrations for schema versioning
- Factories for test data generation
- Seeders for initial data setup
- Query optimization with eager loading

**For comprehensive upgrade guidance, see [BEST_PRACTICES.md](BEST_PRACTICES.md).**

---

## Deployment

### Production Checklist

```bash
# 1. Set production environment
APP_ENV=production
APP_DEBUG=false

# 2. Optimize autoloader
composer install --optimize-autoloader --no-dev

# 3. Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Run migrations
php artisan migrate --force

# 5. Build assets
npm run build

# 6. Start queue worker in background
php artisan queue:work &
```

### Docker Deployment

```bash
docker-compose up -d
docker-compose exec app php artisan migrate
```

See [DEPLOYMENT.md](docs/DEPLOYMENT.md) for detailed production setup.

---

## Performance Optimization

### Database

- ✅ Eager loading with `with()` to prevent N+1 queries
- ✅ Query pagination for large datasets (10K+ records)
- ✅ Database indexes on frequently queried columns
- ✅ Query caching for repetitive queries

### Caching

```bash
php artisan cache:clear
```

### Asset Optimization

```bash
npm run build  # Minified production build
```

---

## Troubleshooting

### Common Issues

| Issue                         | Solution                                                       |
| ----------------------------- | -------------------------------------------------------------- |
| **Queue jobs not running**    | `php artisan queue:work` or check `QUEUE_CONNECTION` in `.env` |
| **Notifications not sent**    | Verify mail config; check `failed_jobs` table                  |
| **API 401 Unauthorized**      | Ensure valid Sanctum token in Authorization header             |
| **Database connection error** | Check `.env` credentials and MySQL service running             |
| **Vite assets missing**       | Run `npm run dev` or `npm run build`                           |

### Debug Mode

Enable detailed error output:

```bash
# View real-time logs
php artisan pail

# Or tail logs manually
tail -f storage/logs/laravel.log
```

---

## Contributing

We welcome contributions! Please follow this process:

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/amazing-feature`)
3. **Commit** your changes (`git commit -m 'feat: add amazing feature'`)
4. **Write** tests for your changes
5. **Run** `./vendor/bin/pint` to fix code style
6. **Push** to your fork and create a Pull Request

### Code Review Checklist

- ✅ Tests written and passing
- ✅ Code follows PSR-12 standards
- ✅ Docblocks for public methods
- ✅ No sensitive data in commits
- ✅ Database migration for schema changes

---

## License

This project is licensed under the [MIT License](LICENSE).

---

## Support & Contact

- 📧 **Email**: support@fitness-app.dev
- 📖 **Documentation**: [docs/](docs/)
- 🐛 **Issues**: [GitHub Issues](https://github.com/yourusername/fitness-app/issues)
- 💬 **Discussions**: [GitHub Discussions](https://github.com/yourusername/fitness-app/discussions)

---

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for release notes and version history.

---

\*_Made with ❤️ by Aleena Jacob_
