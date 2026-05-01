# 📒 Laravel Contacts

A simple Contact List CRUD built with Laravel, Tailwind CSS and MySQL.

## 📋 About

This project is a contact management application where anyone can view the contact list, but only authenticated users can create, edit and delete contacts.

## ✨ Features

- List all contacts (public)
- Create new contacts (authenticated only)
- Edit existing contacts (authenticated only)
- Delete contacts (authenticated only)
- Form validation with error messages
- Flash messages for user feedback

## 🛠️ Technologies

- **[Laravel](https://laravel.com/)** - PHP Framework
- **[Tailwind CSS](https://tailwindcss.com/)** - Utility-first CSS Framework
- **[MySQL](https://www.mysql.com/)** - Relational Database

## ⚙️ Installation

### Requirements
- PHP 8.1+
- Composer
- MySQL


## 🔐 Authentication

Authentication is required to create, edit and delete contacts. A default admin user is created via seeder:

| Field    | Value           |
|----------|-----------------|
| Email    | admin@admin.com |
| Password | 123456          |

## 🧪 Tests

The project includes feature tests for form validation when creating and editing contacts.

```bash
php artisan test --filter ContactValidationTest
```

### Test Coverage

| Test | Description |
|------|-------------|
| `without name` | Cannot create contact without name |
| `with incorrect format email` | Cannot create contact with invalid email |
| `can create contact with valid data` | Successfully creates a contact |
| `empty name update` | Cannot edit contact without name |
| `empty email update` | Cannot edit contact without email |
| `empty contact update` | Cannot edit contact without contact number |
| `empty fields update` | Cannot edit contact with all fields empty |
| `can edit contact with valid data` | Successfully edits a contact |
