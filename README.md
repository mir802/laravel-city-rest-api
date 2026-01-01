# Laravel City REST API (In-Memory CRUD)

A simple Laravel REST API demonstrating CRUD operations using an in-memory array (no database).

## Features
- RESTful CRUD for City resource
- No database required
- Ideal for learning and teaching REST APIs
- Laravel 10 / 11 compatible

## Endpoints

| Method | Endpoint | Description |
|------|---------|------------|
| GET | /api/cities | List cities |
| GET | /api/cities/{id} | Show city |
| POST | /api/cities | Create city |
| PUT | /api/cities/{id} | Update city |
| DELETE | /api/cities/{id} | Delete city |

## Installation

```bash
git clone https://github.com/mir802/laravel-city-api.git
cd laravel-city-api
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
