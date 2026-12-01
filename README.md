# Linkora

**Linkora** is a contact management application built with Laravel that helps users organise, manage, and maintain their professional and personal contacts in one place.

The application provides tools for managing contact information, organising contacts through companies and tags, tracking activities, and keeping additional notes associated with individual contacts.

## Features

- **Contact Management** – Create, view, update, and delete contacts with details such as names, email addresses, phone numbers, and physical addresses.
- **Company Management** – Associate contacts with companies to keep related information organised.
- **Tags** – Organise and categorise contacts for easier management.
- **Contact Notes** – Add and manage notes associated with individual contacts.
- **Activity Management** – Keep track of activities within the application.
- **Search and Filtering** – Search contacts by name or email and filter them by company.
- **Sorting** – Sort contact records using supported fields, including first name, last name, email, and ID.
- **Pagination** – Navigate contact records in manageable pages.
- **Soft Deletes** – Restore deleted contacts or permanently remove them when necessary.
- **Authentication** – Secure access to application features through user authentication.
- **Profile and Password Settings** – Manage account information and password settings.

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP 8.3 | Backend programming language |
| Laravel 13 | Backend framework |
| Laravel Fortify | Authentication |
| MySQL / SQLite | Database |
| Tailwind CSS 4 | Styling |
| Vite | Frontend asset bundling |


## Installation

### Prerequisites

Make sure you have the following installed:

- PHP 8.3 or later
- Composer
- Node.js and npm
- MySQL or SQLite

### 1. Clone the repository

```bash
git clone https://github.com/kalonjic34/contact-management-app.git
```

```bash
cd contact-management-app
```

### 2. Install dependencies

```bash
composer install
```

```bash
npm install
```

### 3. Configure environment variables

Create your environment file:

```bash
cp .env.example .env
```

Generate an application key:

```bash
php artisan key:generate
```

Configure your database credentials in the `.env` file.

### 4. Run database migrations

```bash
php artisan migrate
```

### 5. Build frontend assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 6. Start the application

```bash
php artisan serve
```

Visit:

```text
http://127.0.0.1:8000
```

## Future Improvements

The following improvements are planned to extend Linkora's functionality and improve its overall performance.

- **Data Import and Export** – Allow users to export their contacts into CSV or Excel files and import existing contact lists into the application.
- **Query Optimisation** – Improve database query efficiency, reduce unnecessary data retrieval, and optimise relationships and pagination for better performance as contact records grow.
- **Advanced Search** – Introduce more flexible search options and additional filtering criteria.
- **Dashboard Analytics** – Display useful statistics, such as total contacts, companies, and recently added contacts.
- **Automated Testing** – Expand test coverage to improve application reliability and maintainability.

## Project Status

Linkora is an ongoing development project. New features and improvements will be introduced as the application evolves.


