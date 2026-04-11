# Watch Store CMS

Laravel-style scaffold for a web bán đồng hồ project.

## Domain

- Product management for watches
- Category management
- Order management
- Dashboard statistics
- Soft delete and restore flows
- Search, filter, sort, and eager loading

## Core Models

- `Product`
- `Category`
- `Customer`
- `Order`
- `OrderItem`

## Setup

1. Install Laravel dependencies with Composer.
2. Configure `.env` for your database.
3. Run migrations.
4. Link storage if you use product images.

Typical commands in a real Laravel install:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

## Notes

- This scaffold is organized to match a course-management style assignment, but adapted for watch retail.
- Product listing supports eager loading and count aggregations to reduce N+1 issues.
- Orders and order items model the many-to-many relationship between watches and customer purchases.