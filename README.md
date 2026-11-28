# Hotellium — Hotel Reservation System

Hotellium is a Laravel-based hotel reservation web application. It provides customer booking workflows and administrative tools for managing rooms, reservations, booking statuses, and contact inquiries.

> This repository represents an academic / portfolio project. Review the application's validation, authorization, payment workflow, and deployment configuration before using it with real customers or production data.

## Features

### Customer features

- Register and sign in to an account
- Browse available rooms and view room details
- Submit a reservation with check-in date, check-out date, and guest count
- Validate booking dates and room guest capacity
- Calculate a booking total from the room price and number of nights
- View booking details and reservation status
- Cancel eligible pending or confirmed bookings
- Submit a review for a completed booking
- Send a contact inquiry

### Administration features

- View a dashboard with room, booking, user, inquiry, and revenue summaries
- Add, view, update, and delete room listings
- Review customer bookings
- Update booking and payment-status fields
- View contact inquiries and mark inquiries as read

Payment status is tracked in the application. The source currently does not document an integrated third-party payment gateway.

## Technology stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.3, Laravel 13 |
| Authentication | Laravel Jetstream, Fortify, Sanctum |
| UI / server-rendered views | Blade, Livewire |
| Frontend tooling | Vite, Tailwind CSS |
| Database | Laravel-supported database configured in .env |
| Automated tests | PHPUnit |

## Application structure

~~~text
.
├── app/
│   ├── Actions/                # Authentication and profile actions
│   ├── Http/Controllers/        # Booking, room, review, and inquiry logic
│   └── Models/                  # User, Room, Booking, Review, ContactInquiry
├── database/
│   ├── migrations/              # Database schema
│   └── seeders/                 # Development seed data
├── resources/
│   ├── views/                   # Blade templates
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   └── api.php
├── public/
├── package.json
└── composer.json
~~~

## Getting started

### Prerequisites

- PHP 8.3 or compatible version
- Composer
- Node.js and npm
- A database supported by the Laravel configuration

### 1. Install PHP dependencies

~~~bash
composer install
~~~

### 2. Configure the environment

~~~bash
cp .env.example .env
php artisan key:generate
~~~

On Windows PowerShell, use Copy-Item .env.example .env instead of cp.

Update the database settings in .env before running migrations.

### 3. Create the database schema

~~~bash
php artisan migrate --seed
~~~

Review the seeders before running them against any database containing important data.

### 4. Install and build frontend assets

~~~bash
npm install
npm run build
~~~

### 5. Start the application

~~~bash
php artisan serve
~~~

For frontend asset hot-reloading during development, run this in a separate terminal:

~~~bash
npm run dev
~~~

Open the local address printed by Artisan, normally http://127.0.0.1:8000.

## Useful commands

| Command | Purpose |
| --- | --- |
| php artisan migrate | Apply database migrations |
| php artisan migrate:rollback | Roll back the latest migration batch |
| php artisan test | Run the automated test suite |
| npm run dev | Start Vite in development mode |
| npm run build | Build frontend assets for production |

## Data model

The main application models are:

- **User** — customer and administrator accounts
- **Room** — room details, pricing, capacity, and availability data
- **Booking** — reservation dates, guest count, price, booking status, and payment status
- **Review** — customer feedback associated with a booking
- **ContactInquiry** — messages submitted through the contact form

## Security and production notes

- Keep .env private and never commit production credentials.
- Configure a production database and secure application key before deployment.
- Review authorization for every administrative action.
- Connect a payment provider before describing the application as supporting online payments.
- Add and run tests for booking overlap, cancellation, authorization, and payment-status changes.
- Do not use development seed accounts or sample data in production.
