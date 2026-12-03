# DocSpace – Architecture

## Overview
DocSpace is a lightweight collaborative document editor built with Laravel. It allows authenticated users to create, edit, save, and share documents with other users.

## Technology Stack
- Backend: PHP, Laravel 8
- Frontend: Blade templates, Bootstrap 5
- Rich Text Editor: Tiptap
- Database: MySQL
- Authentication: Laravel UI authentication

## Application Structure

### Users
Users authenticate before accessing the application. Each user can own documents and access documents shared with them.

### Documents
The `documents` table stores:
- Owner (`user_id`)
- Document title
- Document content
- Created and updated timestamps

Document content is stored as Tiptap JSON.

### Document Sharing
The `document_shares` table manages document access:
- `document_id`
- `user_id`
- `permission` (view or edit)

Document owners can share documents and manage permissions.

## Authorization and Security
- Authentication is required for application routes.
- Only document owners can manage sharing.
- Shared users can access documents shared with them.
- View-only users cannot save changes.
- Edit permissions are validated on the server side, not only in the interface.

## Document Editing Workflow
1. User creates or opens a document.
2. Tiptap loads the document content.
3. Changes are synchronized to the form.
4. Laravel validates and saves the document.
5. The saved content can be reopened for further editing.