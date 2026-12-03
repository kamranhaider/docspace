# DocSpace – Assignment Submission

## 1. Project Overview

DocSpace is a lightweight collaborative document editor built with Laravel, Bootstrap, MySQL, and Tiptap.

## 2. Project Links

- **GitHub Repository:** [INSERT GITHUB URL]
- **Google Drive Folder:** [INSERT GOOGLE DRIVE FOLDER URL]
- **Live Application:** [INSERT DEPLOYED APPLICATION URL]
- **Walkthrough Video:** [INSERT VIDEO URL, IF AVAILABLE]

## 3. Demo Accounts

Two preconfigured demo accounts are available.

### Document Owner

- Email: `owner@docspace.test`
- Password: `Demo@12345`

### Collaborator

- Email: `collaborator@docspace.test`
- Password: `Demo@12345`

A sample document named **Welcome to DocSpace** is already created and shared with the collaborator with edit permission.

Reviewers can use these accounts to test document ownership, sharing, and editing permissions.

## 4. Implemented Features

- User registration and authentication
- Create, edit, save, and reopen documents
- Rich text editing using Tiptap
- Bold, italic, underline, headings, and lists
- Document ownership
- Share documents with other registered users
- View-only and edit permissions
- Separate My Documents and Shared with Me sections
- Server-side permission validation
- Demo data seeder for reviewer accounts and sample document

## 5. Working and Incomplete Features

### Working

- Authentication
- Document creation and editing
- Document persistence
- Rich text formatting
- Document sharing
- View and edit access permissions
- Server-side authorization
- Demo account and sample document seeding

### Incomplete / Not Implemented

- TXT, Markdown, and DOCX document import
- Automated test coverage
- Real-time collaborative editing
- Document version history
- Comments and document export

### What I Would Build Next (Additional 2–4 Hours)

1. Implement TXT and Markdown document import.
2. Add DOCX text extraction and import.
3. Write automated tests for document ownership, sharing, and permissions.
4. Improve file upload validation and error handling.

## 6. Local Setup Instructions

Requirements:
- PHP
- Composer
- MySQL
- Node.js and npm

Clone and install:

```bash
git clone [GITHUB_REPOSITORY_URL]
cd docspace

composer install
copy .env.example .env
php artisan key:generate
```

Create a MySQL database named `docspace` and configure the database credentials in `.env`.

Run migrations and seed demo data:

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

Open http://127.0.0.1:8000

## 7. Architecture and AI Workflow

- `ARCHITECTURE.md`
- `AI_WORKFLOW.md`

Thank you for taking the time to review DocSpace.