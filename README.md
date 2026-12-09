# RentalEase - Bike Rental Platform

RentalEase is a Laravel-based bike rental web application designed for a Bengaluru-based startup. Customers can browse bikes, check availability and submit rental bookings.

## Project Overview

The application allows customers to explore available bikes, select rental dates and manage their bookings.

## Features

### Frontend
- Home page with introductory content.
- Browse Bikes page with bike listings.
- Bike cards with images and rental prices.
- Sign In and Create Account pages.
- Responsive page layouts.

### Backend
- User registration, login and logout.
- Database-backed bike listings.
- Bike and Booking models.
- Date-based bike availability checking.
- Authenticated booking creation.
- Automatic rental price calculation.
- Customer booking history.
- Prevention of overlapping bookings.

Week 2 - Backend Implementation`n`n- User registration, login and logout.`n- Database-backed bike listings.`n- Bike availability API: GET /api/bikes/{bikeId}/availability`n- Bike listing API: GET /api/bikes`n- Authenticated booking creation and booking history.`n- Prevention of overlapping bookings.`n- Automated tests: 8 passed.`n`n### Pending Features`n- Booking confirmation emails.`n- Admin dashboard and date blocking.`n- Further mobile responsiveness verification."
## API Endpoints

- GET /api/bikes - List available bikes.
- GET /api/bikes/{bikeId}/availability - Check bike availability.

## Testing

Run tests using: php artisan test

Latest verified result: 8 tests passed.

## Pending Features

- Booking confirmation emails.
- Admin dashboard and date blocking.
- Mobile responsiveness verification.
