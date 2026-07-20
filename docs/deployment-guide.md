# Deployment Guide

## 1. Server preparation
- Provision a VPS or Docker host with Ubuntu 22.04+
- Install PHP 8.2, Composer, Nginx, MySQL, Redis, and Supervisor

## 2. Environment configuration
- Copy .env.example to .env
- Set APP_ENV=production, APP_DEBUG=false
- Configure DB credentials, APP_URL, CACHE_DRIVER=redis, QUEUE_CONNECTION=database

## 3. Application deployment
```bash
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:work --daemon
```

## 4. Nginx and PHP-FPM
- Point the webroot to public/
- Enable SSL and configure reverse proxy if needed

## 5. Optional Docker
- Build and start the containers with docker compose up -d
