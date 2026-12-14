# Visit Flow

**Visit Flow** is a web-based application designed to help field teams manage, record, and monitor their business visits to different entities. The application provides visit tracking, search, filtering, and visit status management through an integrated frontend and backend.

## Features

- **Authentication** — Login system to access the application.
- **Visit Management** — Create, view, and update visit records.
- **Entity Management** — Retrieve entity information from master data.
- **Visit Status Tracking** — Track visit statuses, including `NOT_VISITED` and `VISITED`.
- **Search** — Search visit records by entity name.
- **Filtering** — Filter records by segment, status, and date range.
- **Dashboard Summary** — View visit summaries based on available records.
- **Seed Data** — Includes fictional sample data for testing and demonstration.

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| Laravel | Backend framework and application architecture |
| Laravel Blade | Server-side rendering and frontend templating |
| Tailwind CSS | Utility-first styling |
| Vite | Frontend asset bundling and development server |
| MySQL | Relational database |
| Eloquent ORM | Database interaction and relationship management |

## Technical Decisions

### 1. Laravel

Laravel was selected because it provides a structured MVC architecture, built-in authentication support, routing, validation, database migrations, and Eloquent ORM. These features help keep the application maintainable and reduce the need to implement common backend functionality from scratch.

### 2. Laravel Blade

Blade was used to build the frontend directly within the Laravel application. Since Visit Flow primarily handles CRUD operations, search, filtering, and status updates, server-side rendering provides a straightforward way to integrate the frontend with the backend without introducing a separate frontend application.

### 3. Tailwind CSS

Tailwind CSS was chosen to build a consistent and responsive user interface using utility classes. It also allows styling to be managed efficiently without maintaining a large amount of custom CSS.

### 4. Vite

Vite handles frontend asset compilation and provides a development server for the application's CSS and JavaScript assets. It integrates with Laravel and supports an efficient frontend development workflow.

### 5. MySQL

MySQL was selected as the relational database because the application manages structured data, including entities and visit records. It supports relational data management and is suitable for the application's querying and filtering requirements.

### 6. Eloquent ORM

Eloquent ORM simplifies database interactions through Laravel models and relationships. It helps keep database queries readable and makes it easier to manage related records.

## Application Architecture

Visit Flow uses Laravel's MVC (Model-View-Controller) architecture.

- **Model:** Handles database records and relationships.
- **View:** Renders the user interface using Laravel Blade.
- **Controller:** Handles application requests, business logic, validation, and responses.

The frontend and backend are integrated within the Laravel application.

## API Endpoints

The application provides endpoints for managing activities and retrieving entity data.

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/activities` | Retrieve visit/activity records |
| POST | `/api/activities` | Create a new visit/activity |
| PATCH | `/api/activities/{id}` | Update an existing visit/activity |
| GET | `/api/entities` | Retrieve available entities |

## Database

The application uses MySQL as its primary database.

The database contains the core data required to manage entities and their associated visit activities.

Fictional seed data is provided to make the application easier to test and demonstrate without requiring real business data.

## Installation and Setup

### Prerequisites

Make sure the following tools are installed:

- PHP (version compatible with the Laravel project)
- Composer
- Node.js and npm
- MySQL
- Git

### 1. Clone the Repository

```bash
git clone <repository-url>
cd visit_flow
```

### 2. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 3. Configure Environment Variables

Copy the example environment file:

**Windows:**

```bash
copy .env.example .env
```

**Linux/macOS:**

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the Database

Create a MySQL database named `visit_flow`, then update the database configuration in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=visit_flow
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the username and password according to your local MySQL configuration.

### 5. Run Migrations and Seeders

```bash
php artisan migrate --seed
```

This command creates the required database tables and inserts fictional sample data.

### 6. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

Start the Vite development server in a separate terminal:

```bash
npm run dev
```

Open the application at:

```text
http://127.0.0.1:8000
```

## Demo Account

Use the following credentials to access the application:

| Field | Value |
|---|---|
| Email | `<demo-email>` |
| Password | `<demo-password>` |

Replace these placeholders with the actual credentials generated by your seeder.

## Testing

Visit Flow includes feature tests to verify application behavior and API functionality.

The test files are located in `tests/Feature/`:

| Test File | Purpose |
|---|---|
| `ActivityTest.php` | Tests related to activity/visit functionality |
| `FilterQueryTest.php` | Tests related to filtering and query behavior |
| `FullApiTest.php` | Tests for API functionality |
| `SanctumProtectionTest.php` | Tests related to API authentication and protection using Laravel Sanctum |
| `ExampleTest.php` | Laravel example feature test |

Run the test suite using:

```bash
php artisan test
```

## AI Usage Disclosure

AI tools were used during the development process, with an estimated contribution of **35%**.

AI assistance was primarily used for:

- Debugging and troubleshooting development issues.
- Assisting with some frontend code implementation.
- README documentation and technical explanations.

The estimated percentage represents the overall assistance received during development. It is not a direct measurement of the percentage of AI-generated source code. The implementation was reviewed and adjusted as part of the development process.

## Known Limitations

- The application uses fictional data for demonstration purposes.
- The application is intended as a technical assessment prototype and is not currently presented as a production deployment.
- Authentication and access control are implemented within the scope of this assessment.

## Project Structure

The application follows Laravel's standard directory structure:

```text
visit_flow/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
├── public/
├── .env.example
└── composer.json
```

---

**Visit Flow** — A visit management prototype built with Laravel, Blade, Tailwind CSS, and MySQL.
