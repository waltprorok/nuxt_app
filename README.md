# DevKnowledge — Laravel + Nuxt Developer Knowledge Base

A full-stack developer knowledge-sharing platform built with Laravel 12,
Nuxt 4, Vue 3, and TypeScript.

DevKnowledge provides a platform for developers to discover programming
tutorials, practical code examples, troubleshooting guides, and
development best practices.

Registered users can contribute articles, participate in discussions,
reply to comments, and bookmark useful content for future reference.

This project serves as a practical exploration of modern full-stack
application development using Laravel as a REST API backend and Nuxt
as an independent frontend.

## Technology Stack

### Backend

- Laravel 12
- PHP 8.2+
- Laravel Sanctum
- Eloquent ORM
- Laravel Policies
- Laravel Form Requests
- Laravel API Resources
- Laravel Services
- REST API
- PHPUnit
- Laravel Pint
- SQLite / MySQL

### Frontend

- Nuxt 4
- Vue 3 Composition API
- TypeScript
- Nuxt UI
- Tailwind CSS 4
- VueUse
- Markdown-it
- Highlight.js
- Lucide Icons
- Simple Icons
- Nitro Server

## Application Features

### Authentication

- User registration
- User login and logout
- Session-based authentication using Laravel Sanctum
- CSRF protection
- Protected dashboard routes
- Guest middleware
- Persistent authentication state
- Laravel API validation
- Login rate limiting

### Public Knowledge Base

- Public landing page
- Public article listing
- Individual article pages
- Server-side rendering
- Dynamic SEO metadata
- Article search
- Category filtering
- Technology tag filtering
- Pagination
- Author information
- Publication dates
- Comment counts
- Markdown rendering
- Code syntax highlighting

### Article Management

- Authenticated user dashboard
- Create articles
- Edit articles
- Delete articles
- Draft articles
- Published articles
- Archived articles
- Article ownership and authorization
- Category assignment
- Multiple technology tags
- Optional article excerpts
- Enable or disable comments
- Automatic article slug generation
- Soft deletion

### Markdown Editor

- Markdown formatting toolbar
- Write mode
- Preview mode
- Split-screen editing
- Live Markdown preview
- Syntax-highlighted code blocks
- Headings
- Bold and italic formatting
- Ordered and unordered lists
- Blockquotes
- Links and images
- Keyboard shortcuts
- Word and character counts

### Comments and Discussions

- Public article comments
- Authenticated comment creation
- One-level threaded replies
- Markdown comment formatting
- Comment preview
- Edit personal comments
- Delete personal comments
- Comment pagination
- Comment ownership authorization
- Comment validation
- Comment rate limiting

### Favorites and Bookmarks

- Bookmark published articles
- Remove bookmarks
- Persistent bookmark status
- Private user favorites
- My Favorites dashboard
- Favorites pagination
- Duplicate bookmark prevention

### User Interface

- Responsive desktop and mobile layouts
- Branded application header
- Responsive mobile navigation
- User dashboard navigation
- Light and dark mode
- Reusable Vue components
- Loading indicators
- Skeleton loading states
- Empty states
- Error handling
- Toast notifications
- Confirmation dialogs
- Accessible form controls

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

## Application Architecture

The application uses a separated frontend and backend architecture.

```text
Browser
    |
    v
Nuxt 4 / Vue 3
    |
    | REST API
    | Session Cookies
    | CSRF Protection
    |
    v
Laravel 12
    |
    +-- Sanctum Authentication
    +-- Controllers
    +-- Form Requests
    +-- Policies
    +-- Services
    +-- API Resources
    +-- Eloquent ORM
    |
    v
SQLite / MySQL
```

Laravel is responsible for authentication, authorization,
validation, business logic, and database persistence.

Nuxt is responsible for rendering the user interface,
frontend routing, reactive state, API communication,
and server-side rendering of public content.

## Project Structure

The application uses a monorepo structure, with Laravel in
the project root and Nuxt in the `frontend` directory.

```text
nuxt_app/
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   ├── Policies/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
├── routes/
│   ├── api.php
│   └── web.php
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
├── frontend/
│   ├── app/
│   │   ├── assets/
│   │   ├── components/
│   │   │   ├── blog/
│   │   │   ├── comments/
│   │   │   ├── dashboard/
│   │   │   └── editor/
│   │   ├── composables/
│   │   ├── layouts/
│   │   ├── middleware/
│   │   ├── pages/
│   │   │   ├── blog/
│   │   │   ├── dashboard/
│   │   │   ├── index.vue
│   │   │   ├── login.vue
│   │   │   └── register.vue
│   │   ├── types/
│   │   └── app.vue
│   ├── public/
│   ├── nuxt.config.ts
│   ├── package.json
│   └── tsconfig.json
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## Database Structure

| Table | Purpose |
|-------|---------|
| users | Registered developers |
| categories | Article classifications |
| posts | Developer articles |
| comments | Article comments and replies |
| tags | Programming technologies and topics |
| post_tag | Article and tag relationships |
| favorites | User bookmarks |
| sessions | Laravel authentication sessions |

### Eloquent Relationships

| Model | Relationships |
|-------|---------------|
| User | Posts, comments, favorites |
| Post | Author, category, tags, comments, favorited users |
| Category | Posts |
| Tag | Posts |
| Comment | Author, post, parent, replies |

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/waltprorok/nuxt_app.git
cd nuxt_app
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
APP_NAME="DevKnowledge"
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

### 5. Run Database Migrations and Seeders

Create the database tables and populate the application
with initial development data:

```bash
php artisan migrate --seed
```

The database seeders populate the application with:

- Demo developer accounts
- Article categories
- Technology tags
- Programming articles
- Article comments
- Comment replies
- User favorites

This allows the application to be explored immediately
without manually creating content.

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

## Database Seeders

The application includes dedicated seeders for development
and demonstration data.

| Seeder | Purpose |
|--------|---------|
| DatabaseSeeder | Coordinates database seeding |
| UserSeeder | Creates demo developer accounts |
| CategorySeeder | Creates article categories |
| TagSeeder | Creates technology tags |
| PostSeeder | Creates programming articles |
| CommentSeeder | Creates comments and replies |
| FavoriteSeeder | Creates user bookmarks |

### Seed the Existing Database

```bash
php artisan db:seed
```

### Run a Specific Seeder

```bash
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=TagSeeder
php artisan db:seed --class=PostSeeder
php artisan db:seed --class=CommentSeeder
php artisan db:seed --class=FavoriteSeeder
```

### Reset and Seed the Database

For a clean local development installation:

```bash
php artisan migrate:fresh --seed
```

**Warning:** This command deletes all existing database tables
and their data before rebuilding the database.

Never run this command against a production database.

## Demo Accounts

The following accounts are available when the development
database seeders have been executed.

| Name | Email | Password |
|------|-------|----------|
| Alex Morgan | alex@example.com | password |
| Sarah Mitchell | sarah@example.com | password |
| James Wilson | james@example.com | password |
| Emily Chen | emily@example.com | password |
| Michael Brooks | michael@example.com | password |

Demo accounts are intended for local development and testing only.

Do not create these accounts in a production environment.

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
6. Sending authenticated API requests using session cookies.
7. Invalidating the session when the user logs out.

The frontend uses cookies rather than storing API tokens
in local storage.

Public articles support server-side rendering, while authenticated
dashboard requests are currently performed on the client.

Laravel remains responsible for enforcing API authentication
and resource authorization.

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/sanctum/csrf-cookie` | Initialize CSRF protection |
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Authenticate a user |
| GET | `/api/user` | Retrieve authenticated user |
| POST | `/api/logout` | End authenticated session |

### Public Articles

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/posts` | List published articles |
| GET | `/api/posts/{slug}` | Retrieve a published article |
| GET | `/api/categories` | List active categories |
| GET | `/api/tags` | List technology tags |

### Article Management

Authentication required.

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/my-posts` | List authenticated user's articles |
| POST | `/api/my-posts` | Create an article |
| GET | `/api/my-posts/{id}` | Retrieve an owned article |
| PUT | `/api/my-posts/{id}` | Update an owned article |
| DELETE | `/api/my-posts/{id}` | Delete an owned article |

### Comments

| Method | Endpoint | Access |
|--------|----------|--------|
| GET | `/api/posts/{slug}/comments` | Public |
| POST | `/api/posts/{slug}/comments` | Authenticated |
| PUT | `/api/comments/{id}` | Comment owner |
| DELETE | `/api/comments/{id}` | Comment owner |

### Favorites

Authentication required.

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/favorites` | List personal favorites |
| GET | `/api/favorites/{id}` | Check bookmark status |
| POST | `/api/favorites/{id}` | Bookmark an article |
| DELETE | `/api/favorites/{id}` | Remove a bookmark |

## API Search and Filtering

The public articles endpoint supports search, category filtering,
technology filtering, and pagination.

Examples:

```text
/api/posts?search=laravel
/api/posts?category=tutorials
/api/posts?tag=vuejs
/api/posts?page=2
/api/posts?per_page=12
/api/posts?category=tutorials&tag=laravel
```

The authenticated article management endpoint supports searching
and filtering articles by publication status.

```text
/api/my-posts?search=nuxt
/api/my-posts?status=draft
/api/my-posts?status=published
/api/my-posts?status=archived
```

## Frontend Routes

### Public Routes

| Route | Description |
|-------|-------------|
| `/` | Application landing page |
| `/blog` | Public knowledge base |
| `/blog/{slug}` | Individual article |

### Guest Routes

| Route | Description |
|-------|-------------|
| `/login` | User login |
| `/register` | User registration |

### Authenticated Routes

| Route | Description |
|-------|-------------|
| `/dashboard` | Dashboard overview |
| `/dashboard/posts` | My Articles |
| `/dashboard/posts/create` | Create an article |
| `/dashboard/posts/{id}/edit` | Edit an article |
| `/dashboard/favorites` | My Favorites |

## Nuxt Composables

The application uses composables to organize reusable frontend
logic and API communication.

| Composable | Responsibility |
|------------|----------------|
| useApi | Authenticated API requests |
| useAuth | Authentication and shared user state |
| usePosts | Public article retrieval |
| useMyPosts | Article management |
| useCategories | Category retrieval |
| useTags | Technology tag retrieval |
| useComments | Comments and replies |
| useFavorites | Article bookmarks |
| useMarkdown | Markdown rendering |
| useMarkdownEditor | Markdown editor functionality |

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

Laravel's stateful API middleware must also be enabled
in `bootstrap/app.php`.

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->statefulApi();
})
```

Use `localhost` consistently for both applications to avoid
cookie and authentication issues.

## Automated Testing

Laravel feature tests cover application functionality,
validation, and resource authorization.

### Run All Tests

```bash
php artisan test
```

### Run Article Management Tests

Run the relevant article management feature test class.

### Run Comment Tests

```bash
php artisan test --filter=CommentTest
```

### Run Favorites Tests

```bash
php artisan test --filter=FavoriteTest
```

### Testing Database

A separate testing database should be used when running
automated tests.

For SQLite in-memory testing, configure `phpunit.xml`:

```xml
<env name="APP_ENV" value="testing"/>
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
<env name="CACHE_STORE" value="array"/>
<env name="MAIL_MAILER" value="array"/>
<env name="QUEUE_CONNECTION" value="sync"/>
<env name="SESSION_DRIVER" value="array"/>
```

This prevents automated tests using `RefreshDatabase`
from modifying the development database.

## Useful Commands

### Laravel

Run these commands from the project root.

```bash
# Start development server
php artisan serve

# Run database migrations
php artisan migrate

# Run migrations and seeders
php artisan migrate --seed

# Run database seeders
php artisan db:seed

# Reset and seed the development database
php artisan migrate:fresh --seed

# Clear application caches
php artisan optimize:clear

# Display API routes
php artisan route:list --path=api

# Run automated tests
php artisan test

# Check PHP code formatting
./vendor/bin/pint --test

# Format PHP code
./vendor/bin/pint

# Audit Composer dependencies
composer audit

# Open Laravel Tinker
php artisan tinker
```

### Nuxt

Run these commands from the `frontend` directory.

```bash
# Install dependencies
npm ci

# Start development server
npm run dev

# Generate Nuxt configuration
npx nuxt prepare

# Run TypeScript validation
npx nuxt typecheck

# Build for production
npm run build

# Preview production build
npm run preview

# Audit npm dependencies
npm audit
```

## Production Build

Build the Nuxt frontend:

```bash
cd frontend
npm run build
```

Start the generated Nuxt Node.js server:

```bash
NUXT_PUBLIC_API_BASE=https://api.example.com \
node .output/server/index.mjs
```

The production build is generated inside:

```text
frontend/.output/
├── public/
├── server/
│   └── index.mjs
└── nitro.json
```

The Laravel backend must be deployed separately and configured
with the appropriate production environment variables.

Production deployment requires additional configuration for:

- HTTPS
- Database credentials
- CORS
- Secure session cookies
- Sanctum stateful domains
- Nuxt runtime configuration
- Laravel application optimization
- Node.js process management
- Database backups

The Laravel API and Nuxt frontend should use compatible
domains for Sanctum session-based authentication.

## Security

The application incorporates the following security practices:

- Laravel password hashing
- Session-based authentication
- CSRF protection
- Restricted CORS origins
- Laravel Form Request validation
- Laravel Policy authorization
- Protected API endpoints
- Login and comment rate limiting
- Article ownership validation
- Comment ownership validation
- Private user favorites
- Database foreign key constraints
- Duplicate bookmark prevention
- Disabled raw HTML in Markdown rendering

Additional production requirements:

- Never commit `.env` files.
- Never commit database credentials or application keys.
- Never seed demo accounts in production.
- Use HTTPS in production.
- Enable secure session cookies in production.
- Disable Laravel debug mode in production.
- Review Composer and npm security audits.
- Keep application dependencies updated.
- Maintain regular database backups.

## Nuxt Learning Objectives

This project demonstrates the following Nuxt and Vue concepts:

- Nuxt file-based routing
- Dynamic routes
- Nested routes
- Server-side rendering
- Client-side hydration
- Automatic component imports
- Automatic composable imports
- Vue 3 Composition API
- TypeScript interfaces
- Reactive state management
- Shared authentication state
- Route middleware
- Application layouts
- Runtime configuration
- Dynamic SEO metadata
- REST API integration
- Reusable UI components
- Production builds using Nitro

### Nuxt and Vue APIs

```typescript
useFetch()
useAsyncData()
$fetch()
useState()
useRuntimeConfig()
useRoute()
useCookie()
useSeoMeta()
definePageMeta()
defineNuxtRouteMiddleware()
navigateTo()
createError()
ref()
reactive()
computed()
watch()
onMounted()
```

## Development Roadmap

### Completed

- [x] Laravel 12 installation
- [x] Nuxt 4 installation
- [x] Laravel Sanctum authentication
- [x] User registration
- [x] Login and logout
- [x] Authentication middleware
- [x] User dashboard
- [x] Nuxt UI integration
- [x] Light and dark mode
- [x] Blog models and migrations
- [x] Eloquent relationships
- [x] Database factories and seeders
- [x] Blog API endpoints
- [x] Laravel API Resources
- [x] Laravel Form Requests
- [x] Laravel Policies
- [x] Laravel Services
- [x] Public blog listing
- [x] Individual article pages
- [x] Article categories
- [x] Technology tags
- [x] Article management
- [x] Draft and archived articles
- [x] Markdown editor
- [x] Live Markdown preview
- [x] Code syntax highlighting
- [x] Comments and replies
- [x] Favorites and bookmarks
- [x] Search and filtering
- [x] Pagination
- [x] Dynamic SEO metadata
- [x] Public article server-side rendering
- [x] Automated feature test implementation
- [x] Responsive application header
- [x] Responsive mobile navigation
- [x] Public landing page
- [x] Demo developer accounts

### Optional Future Enhancements

- [ ] Public author profiles
- [ ] Featured article image uploads
- [ ] User profile management
- [ ] Password reset
- [ ] Email verification enforcement
- [ ] Administrative moderation
- [ ] Article reporting
- [ ] Full SSR authentication
- [ ] Full-text database search
- [ ] Automated frontend tests
- [ ] Continuous integration
- [ ] Production deployment

## Author

Walter Prorok

Full Stack Software Developer specializing in Laravel,
PHP, Vue.js, and modern web application development.

## Project Status

Core feature development is complete.

DevKnowledge serves as a practical reference application
for modern Laravel and Nuxt application architecture,
REST API development, authentication, authorization,
server-side rendering, TypeScript, and reusable
frontend components.

The application is intended for professional development,
technical experimentation, and demonstrating full-stack
software development capabilities.

Production deployment and additional enhancements are optional.
