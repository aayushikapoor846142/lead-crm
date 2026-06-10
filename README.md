# CRM Portal

A modern CRM portal built with Laravel 12 and Tailwind CSS.

## Features

- User Management (Admin, Manager, Sales roles)
- Lead Management with categories
- Category Management
- Authentication (Web & API)
- RESTful API with Sanctum

## Setup Instructions

1. Install dependencies:
```bash
composer install
npm install
```

2. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

3. Update `.env` with your database credentials

4. Run migrations and seeders:
```bash
php artisan migrate --seed
```

5. Build assets:
```bash
npm run build
```

6. Start the development server:
```bash
php artisan serve
```

## Default Users

After running seeders, you can login with:

- **Admin**: admin@crm.com / password
- **Manager**: manager@crm.com / password
- **Employee**: employee@crm.com / password

## API Endpoints

### Authentication
- `POST /api/login` - Login and get token
- `POST /api/logout` - Logout (requires auth)
- `GET /api/me` - Get current user (requires auth)

### Categories (requires auth)
- `GET /api/categories` - List all categories
- `POST /api/categories` - Create category
- `GET /api/categories/{id}` - Show category
- `PUT /api/categories/{id}` - Update category
- `DELETE /api/categories/{id}` - Delete category

### Users (requires auth)
- `GET /api/users` - List all users
- `POST /api/users` - Create user
- `GET /api/users/{id}` - Show user
- `PUT /api/users/{id}` - Update user
- `DELETE /api/users/{id}` - Delete user

### Leads (requires auth)
- `GET /api/leads` - List all leads (supports filters: status, priority, assigned_to, category_id)
- `POST /api/leads` - Create lead
- `GET /api/leads/{id}` - Show lead
- `PUT /api/leads/{id}` - Update lead
- `DELETE /api/leads/{id}` - Delete lead

## Web Routes

- `/login` - Login page
- `/dashboard` - Dashboard (requires auth)

## Lead Statuses
- new
- contacted
- qualified
- converted
- lost

## Lead Priorities
- low
- medium
- high

## User Roles
- admin
- manager
- employee
