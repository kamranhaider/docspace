
# DocSpace

A lightweight collaborative document editor inspired by Google Docs, built with Laravel, Bootstrap, and Tiptap.

## Features

- User registration and authentication
- Create, edit, and save documents
- Rich-text editing with Tiptap
- Bold, italic, and underline formatting
- Headings and paragraph formatting
- Bullet and numbered lists
- Share documents with registered users
- Document access permissions:
  - Viewer: Read-only access
  - Editor: Can edit and save documents
- Dashboard for owned and shared documents

## Technology Stack

- Backend: PHP / Laravel 8
- Frontend: Blade, Bootstrap 5, JavaScript
- Rich Text Editor: Tiptap
- Database: MySQL
- Build Tool: Laravel Mix / Webpack
- Authentication: Laravel UI

## Requirements

- PHP 8.0 or compatible version for Laravel 8
- Composer
- Node.js and npm
- MySQL
- Git

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/docspace.git
cd docspace
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment configuration

Copy the example environment file:

```bash
copy .env.example .env
```

Configure your database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=docspace
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Create database and run migrations

Create a MySQL database named `docspace`, then run:

```bash
php artisan migrate
```

### 6. Install frontend dependencies

```bash
npm install
npm run dev
```

### 7. Start the development server

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000

## Document Sharing

Users can share documents with other registered users by email.

Two permission levels are supported:

- Viewer: Can open and read documents.
- Editor: Can modify and save documents.

Document owners retain full control over sharing permissions.

## Project Structure

- `app/Models` - Eloquent models
- `app/Http/Controllers` - Application controllers
- `resources/views` - Blade templates
- `resources/js` - JavaScript and Tiptap initialization
- `database/migrations` - Database schema
- `routes/web.php` - Application routes

## Security

- Authentication-protected application routes
- Owner-based document sharing management
- Server-side document permission checks
- Environment credentials excluded from version control

## Author

Developed as a Full Stack Product Engineer assignment.
