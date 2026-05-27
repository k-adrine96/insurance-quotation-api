# AIRO Insurance Quotation API (Laravel)

This project is a simple Laravel-based API that generates insurance quotations based on user input (age, trip dates, and currency). It also includes a basic Blade frontend with Axios integration for testing the API.

---

# Business Logic Summary

- Fixed rate per day: 3
- Age load depends on configured age brackets
- Trip duration is inclusive (start and end date included)
- Formula: ``Total = Fixed Rate × Age Load × Trip days``

# Features

- REST API for quotation calculation
- FormRequest validation
- Service-based architecture
- Config-driven business rules
- JWT-like middleware protection (simplified for demo)
- Axios-based frontend form

*JWT authentication is simplified for demo purposes

---

# Tech Stack

- PHP 8+
- Laravel
- MySQL
- Axios
- Blade Templates
- Vite

---

# API Documentation

``Method`` POST

``Endpoint`` /api/quotation

``Headers``
| Key           | Value             |
| ------------- | ----------------- |
| Content-Type  | application/json  |
| Accept        | application/json  |
| Authorization | Bearer demo-token |

``Request Body (raw JSON)`` 
{
  "age": "28,35",
  "currency_id": "EUR",
  "start_date": "2026-05-28",
  "end_date": "2026-05-30"
}

``Success Response (200)``
{
  "total": "11.70",
  "currency_id": "EUR",
  "quotation_id": 1
}

---

# Installation Guide

1. Clone the repository

git clone <repo-url>
cd <repo-name>

2. Install PHP dependencies

composer install

3. Install frontend dependencies

npm install

4. Environment setup

cp .env.example .env
php artisan key:generate

5. Configure database

```Update .env file: ```

DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password

```Run migrations:```

php artisan migrate

6. Run the application

```Start Laravel server```

php artisan serve

```Start frontend assets (Vite)```

npm run dev

```Open in browser``` http://127.0.0.1:8000