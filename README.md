# Prime Offers - Backend (Laravel 12)

This is the REST API and Admin Panel for the Prime Offers platform. It handles user authentication, offer management, dynamic home screen configuration, and secure API communication.

## Prerequisites

-   **PHP**: >= 8.2
-   **Composer**: Dependency Manager
-   **Database**: MySQL or SQLite
-   **Node.js & NPM**: For building Admin Panel assets (Tailwind CSS)

## Installation & Setup

1.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```
    *Note: If using the local `composer.phar` in root, run `php ../composer.phar install`.*

2.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

3.  **Database Configuration**
    Update your `.env` file with your database credentials:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=prime_offers
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    *Or use SQLite by creating a `database/database.sqlite` file and setting `DB_CONNECTION=sqlite`.*

4.  **Migrations & Seeding**
    Run migrations and seed the database with initial data (Roles, Admin User, Categories, Banks, Cards):
    ```bash
    php artisan migrate --seed
    ```

5.  **Build Assets**
    Compile the frontend assets for the Admin Panel:
    ```bash
    npm run build
    ```

## Running the Server

Start the local development server:
```bash
php artisan serve
```
The server will run on `http://127.0.0.1:8000`.

## Admin Panel Access

-   **URL**: `http://127.0.0.1:8000/admin/login`
-   **Default Super Admin**:
    -   Email: `admin@primeoffers.com`
    -   Password: `password`

## Key Features

-   **RBAC (Role-Based Access Control)**:
    -   `Super Admin`: Full access.
    -   `Company Admin`: Can only manage their assigned company's offers.
    -   `Content Manager`: Can manage general content but restricted from system configs.
-   **Dynamic Home Screen**: Configure the mobile app's home layout (Banners, Grids, Carousels) from `Admin > Home Designer`.
-   **Global Locations**: Manage supported locations. Offers can be filtered by these locations.

## API Documentation

The API endpoints are prefixed with `/api`.
-   **Auth**: `/api/auth/login`, `/api/auth/register`
-   **Home**: `/api/home` (Returns dynamic sections)
-   **Offers**: `/api/offers` (Supports filters: category, bank, location, trending)
-   **Config**: `/api/config` (Returns bootstrap data like banks, locations, splash settings)
