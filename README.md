# Laravel + Nuxt Blog

A full-stack blogging application built with Laravel 12, Nuxt 4,
Vue 3, and TypeScript.

This project explores modern full-stack application development using
Laravel as a REST API backend and Nuxt as an independent frontend,
with a focus on server-side rendering, authentication, reusable
components, and maintainable application architecture.

## Technology Stack

### Backend

- Laravel 12
- PHP 8.2+
- Laravel Sanctum
- Eloquent ORM
- REST API
- SQLite / MySQL

### Frontend

- Nuxt 4
- Vue 3 Composition API
- TypeScript
- Nuxt UI
- Tailwind CSS 4
- Lucide Icons

## Features

### Implemented

- User registration
- User authentication
- Session-based authentication using Laravel Sanctum
- Login and logout
- Protected routes
- Guest middleware
- User dashboard
- Responsive user interface
- Light and dark mode
- Laravel API validation
- Shared authentication state

### Planned

- Blog post management
- Blog categories
- Public author profiles
- Article comments
- Post favorites
- Search and filtering
- Pagination
- Image uploads
- Rich text editor
- Dynamic SEO metadata
- Server-side rendering of blog content

## Requirements

Before installing the application, make sure the following
software is installed:

| Software | Version |
|----------|---------|
| PHP | 8.2 or higher |
| Composer | 2.x |
| Node.js | 22.x recommended |
| npm | Compatible with Node.js |
| SQLite or MySQL | Laravel-compatible version |
| Git | 2.x |

Node Version Manager (NVM) is recommended for managing Node.js.

## Project Structure

The application uses a monorepo structure, with Laravel in the
project root and Nuxt in the `frontend` directory.

```text
laravel-nuxt-blog/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
│   ├── api.php
│   └── web.php
├── storage/
├── tests/
├── frontend/
│   ├── app/
│   │   ├── assets/
│   │   ├── components/
│   │   ├── composables/
│   │   ├── layouts/
│   │   ├── middleware/
│   │   ├── pages/
│   │   └── app.vue
│   ├── public/
│   ├── nuxt.config.ts
│   ├── package.json
│   └── .env.example
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/laravel-nuxt-blog.git
cd laravel-nuxt-blog
```

### 2. Install Laravel Dependencies

From the project root:

```bash
composer install
```

### 3. Configure Laravel

Create the Laravel environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Update the following values in the root `.env` file:

```dotenv
APP_NAME="Laravel Nuxt Blog"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

FRONTEND_URL=http://localhost:3000

SANCTUM_STATEFUL_DOMAINS=localhost:3000

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=false
SESSION_SAME_SITE=lax
```

### 4. Configure the Database

#### Option A: SQLite

Create the SQLite database file:

```bash
touch database/database.sqlite
```

Update the Laravel `.env` file:

```dotenv
DB_CONNECTION=sqlite
```

Remove or comment out any existing `DB_DATABASE` value
if it points to another database.

#### Option B: MySQL

Create a MySQL database named `laravel_nuxt_blog`.

Update the Laravel `.env` file:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_nuxt_blog
DB_USERNAME=root
DB_PASSWORD=
```

Update the database credentials to match your local environment.

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Install Nuxt Dependencies

Navigate to the frontend directory:

```bash
cd frontend
```

If using NVM:

```bash
nvm install 22
nvm use 22
```

Install the frontend dependencies:

```bash
npm ci
```

### 7. Configure Nuxt

Create a `.env` file inside the `frontend` directory:

```dotenv
NUXT_PUBLIC_API_BASE=http://localhost:8000
```

The Nuxt application uses runtime configuration to communicate
with the Laravel API.

## Running the Application

The Laravel backend and Nuxt frontend run as separate
development servers.

### Terminal 1: Laravel Backend

From the project root:

```bash
php artisan serve --host=localhost --port=8000
```

Laravel will be available at:

http://localhost:8000

### Terminal 2: Nuxt Frontend

From the project root:

```bash
cd frontend
npm run dev
```

Nuxt will be available at:

http://localhost:3000

Open the Nuxt URL in your browser to access the application.

Both development servers must remain running.

## Authentication

Authentication is handled using Laravel Sanctum with
session-based authentication and HTTP cookies.

The authentication process includes:

1. Requesting a CSRF cookie from Laravel.
2. Submitting login or registration credentials.
3. Creating an authenticated Laravel session.
4. Retrieving the authenticated user.
5. Maintaining authentication state within Nuxt.

The frontend sends authenticated requests using cookies rather
than storing API tokens in local storage.

### Authentication Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/sanctum/csrf-cookie` | Initialize CSRF protection |
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Authenticate a user |
| GET | `/api/user` | Retrieve authenticated user |
| POST | `/api/logout` | End authenticated session |

### Frontend Routes

| Route | Access |
|-------|--------|
| `/` | Public |
| `/login` | Guests only |
| `/register` | Guests only |
| `/dashboard` | Authenticated users |

Laravel remains responsible for enforcing API authentication
and authorization.

## CORS Configuration

Laravel must allow requests from the Nuxt frontend.

The Laravel CORS configuration should include:

```php
'paths' => [
    'api/*',
    'sanctum/csrf-cookie',
],

'allowed_methods' => ['*'],

'allowed_origins' => [
    env('FRONTEND_URL', 'http://localhost:3000'),
],

'allowed_headers' => ['*'],

'supports_credentials' => true,
```

Use `localhost` consistently for both applications to avoid
cookie and authentication issues.

## Useful Commands

### Laravel

```bash
# Start development server
php artisan serve

# Run database migrations
php artisan migrate

# Run database seeders
php artisan db:seed

# Clear application caches
php artisan optimize:clear

# Display API routes
php artisan route:list --path=api

# Run automated tests
php artisan test

# Format PHP code
./vendor/bin/pint
```

### Nuxt

Run these commands from the `frontend` directory.

```bash
# Start development server
npm run dev

# Build for production
npm run build

# Preview production build
npm run preview

# Install dependencies
npm ci
```

## Production Build

Build the Nuxt frontend:

```bash
cd frontend
npm run build
```

Start the generated Nuxt Node.js server:

```bash
node .output/server/index.mjs
```

The Laravel backend must be deployed separately and configured
with the appropriate production environment variables.

Production deployment requires additional configuration for
HTTPS, database credentials, CORS, session cookies, and
Sanctum stateful domains.

## Security

- Never commit `.env` files.
- Never commit database credentials or application keys.
- Validate incoming requests on the Laravel backend.
- Enforce authorization using Laravel Policies.
- Protect authenticated API endpoints using Sanctum.
- Use HTTPS in production.
- Disable Laravel debug mode in production.

## Development Roadmap

- [x] Laravel installation
- [x] Nuxt installation
- [x] Laravel Sanctum authentication
- [x] User registration
- [x] Login and logout
- [x] Authentication middleware
- [x] User dashboard
- [x] Nuxt UI integration
- [x] Light and dark mode
- [ ] Blog models and migrations
- [ ] Database factories and seeders
- [ ] Blog API endpoints
- [ ] Public blog listing
- [ ] Individual article pages
- [ ] Category management
- [ ] Post management
- [ ] Comments
- [ ] Favorites
- [ ] Search and pagination
- [ ] Image uploads
- [ ] Automated tests
- [ ] Production deployment

## Author

Walter Prorok

Full Stack Software Developer specializing in Laravel,
PHP, Vue.js, and modern web application development.

## Project Status

This project is under active development and serves as a
practical exploration of Laravel and Nuxt application architecture.
