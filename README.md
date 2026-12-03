# DocSpace

A lightweight collaborative document editor built with Laravel, Bootstrap, MySQL, and Tiptap.

## Features

- User registration and authentication
- Create, edit, save, and reopen documents
- Rich text editing with bold, italic, underline, headings, and lists
- Document ownership
- Share documents with other registered users
- View-only and edit permissions
- Separate My Documents and Shared with Me sections
- Server-side permission validation

## Technology Stack

- PHP / Laravel 8
- MySQL
- Blade
- Bootstrap 5
- Tiptap
- Laravel UI Authentication

## Demo Accounts

Two demo accounts are provided for reviewing the document-sharing functionality.

| Role | Email | Password |
|---|---|---|
| Document Owner | owner@docspace.test | Demo@12345 |
| Collaborator | collaborator@docspace.test | Demo@12345 |

A sample document named **Welcome to DocSpace** is created for the owner and shared with the collaborator with edit permission.

### Suggested Review Workflow

1. Log in using the Document Owner account.
2. Open the sample document.
3. Visit the sharing page to review collaborator access.
4. Log out and log in using the Collaborator account.
5. Open the shared document and test editing.
6. Save changes and verify persistence.

## Local Installation

### Requirements
- PHP
- Composer
- MySQL
- Node.js and npm

### Setup

```bash
git clone [GITHUB_REPOSITORY_URL]
cd docspace

composer install

copy .env.example .env

php artisan key:generate
```

Create a MySQL database named `docspace` and configure `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=docspace
DB_USERNAME=root
DB_PASSWORD=
```

Run database migrations and seed demo data:

```bash
php artisan migrate
php artisan db:seed
```

Install frontend dependencies:

```bash
npm install
npm run dev
```

Start the application:

```bash
php artisan serve
```

Visit http://127.0.0.1:8000

## Documentation

- `ARCHITECTURE.md` – Application architecture and database design
- `AI_WORKFLOW.md` – AI-assisted development workflow
- `SUBMISSION.md` – Assignment submission details

## Current Limitations

- TXT, Markdown, and DOCX import is not implemented.
- Automated test coverage is not yet implemented.
- Real-time collaboration, comments, version history, and export are not implemented.