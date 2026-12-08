# RentalEase – Bike Rental Platform

RentalEase is a bike rental web application designed for a Bengaluru-based bike rental startup. It aims to make browsing bikes and booking rentals simple and convenient.

## Project Overview

The application is being developed using Laravel and modern frontend tools.

### Current Features – Week 1

- Home page with introductory content.
- Browse Bikes page with sample bike listings.
- Bike cards displaying images, rental prices and booking buttons.
- Account page with Sign In and Create Account forms.
- Responsive layouts for desktop and mobile screens.
- Laravel routing and Blade-based page structure.

### Planned Features

- User registration and authentication.
- Database-backed bike listings.
- Date-based bike availability.
- Booking creation and confirmation emails.
- Prevention of double bookings.
- Admin dashboard for managing bikes and bookings.

*Planned features are not yet implemented.*

## Tech Stack

- PHP 8.5
- Laravel 13
- Blade
- HTML
- CSS
- JavaScript
- Vite
- SQLite (current local development database)

## Getting Started

### Prerequisites

- PHP 8.5 or compatible version
- Composer
- Node.js and npm

### Installation

1. Clone the repository:

   ```bash
   git clone YOUR_REPOSITORY_URL
   cd rental_ease
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell, use:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Install frontend dependencies:

   ```bash
   npm install
   ```

6. Build frontend assets:

   ```bash
   npm run build
   ```

7. Start the development server:

   ```bash
   php artisan serve
   ```

8. Open `http://127.0.0.1:8000` in your browser.

## Project Status

**Week 1 – Project Setup and UI Skeleton: Completed**

Development and integration of backend functionality will continue in subsequent milestones.

## License

This project is developed as part of an internship client project.