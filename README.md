# RentalEase - Bike Rental Platform

RentalEase is a Laravel-based bike rental web application designed for a Bengaluru-based startup. Customers can browse bikes, check availability, make bookings, and manage rentals.

## Features

### Customer Features
- User registration, login, and logout.
- Browse bikes with images and rental prices.
- Check bike availability for selected dates.
- Create rental bookings.
- Automatic rental price calculation.
- View booking history.
- Prevention of overlapping bookings.
- Booking confirmation email functionality.

### Admin Features
- Admin dashboard and authentication.
- Add, update, and delete bikes.
- Block specific dates for individual bikes.
- Unblock previously blocked dates.
- Prevent bookings on admin-blocked dates.

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/bikes` | Retrieve bike listings |
| GET | `/api/bikes/{bikeId}/availability` | Check bike availability |

## Technology Stack
- PHP
- Laravel
- SQLite
- Blade Templates
- HTML5, CSS3, JavaScript
- PHPUnit

## Installation

1. Clone the repository:
   `git clone https://github.com/Rimjhim9739/rental-ease.git`

2. Install dependencies:
   `composer install`

3. Create your environment file:
   `Copy-Item .env.example .env`

4. Generate the application key:
   `php artisan key:generate`

5. Configure your database in `.env`.

6. Run migrations:
   `php artisan migrate`

7. Start the development server:
   `php artisan serve`

## Testing

Run the automated tests:

`php artisan test`

Latest verified result: **19 tests passed**.

Tests cover booking functionality, API availability, admin-blocked dates, and booking confirmation email dispatch.

## Email Configuration

Configure valid SMTP credentials in the deployment environment to enable actual email delivery.

## Project Status

Implemented:
- Customer authentication and booking workflows.
- Bike availability API.
- Double-booking prevention.
- Admin dashboard and bike management.
- Admin date blocking.
- Booking confirmation email functionality.
- Automated tests.

Production deployment and environment verification are pending.

## Repository

https://github.com/Rimjhim9739/rental-ease
