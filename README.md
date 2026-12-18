# RentalEase — Bike Rental Platform

RentalEase is a Laravel-based bike rental application built for a Bengaluru startup. Customers can explore the available fleet, check date availability, submit rental requests and review their bookings. Administrators can manage the bike fleet and blocked dates.

## Application

- Live application: https://rental-ease-production.up.railway.app/
- Source code: https://github.com/Rimjhim9739/rental-ease

## Main features

### Customer experience
- Responsive home page and bike catalogue.
- Search bikes by name and filter by bike category and location.
- Customer registration, login and logout.
- Date selection with rental duration and price estimate.
- Availability check before a booking can be submitted.
- Booking history with status, dates and payment information.
- Clear empty states when there are no featured bikes, no catalogue results or no customer bookings.

### Booking feedback and validation
- Availability checks show a visible loading message and disable the check button while the request is in progress.
- Successful availability checks and unavailable dates show distinct status messages.
- Network/server errors are caught and displayed with a retry path.
- Changing dates invalidates the previous availability confirmation; stale responses cannot enable submission for different dates.
- The booking submit button stays disabled until the current date selection has been confirmed as available.
- Server-side validation and booking-conflict checks remain in place when a booking is submitted.

### Administrator experience
- Protected admin login and dashboard.
- Bike fleet management.
- Blocked-date management to prevent bookings on unavailable dates.

## Responsive design and accessibility

The shared layout includes the mobile viewport setting and an accessible navigation toggle. The stylesheet contains responsive breakpoints for tablet and mobile widths, including a narrow-screen layout. Bike cards and form layouts adapt to smaller screens. Status feedback uses live regions, and reduced-motion preferences are respected.

## Technology

- Laravel / PHP
- Blade templates
- HTML, CSS and JavaScript
- Vite asset bundling
- Database-backed Eloquent models
- Railway deployment using Docker

## API endpoints

- `GET /api/bikes` — retrieve bike listings.
- `GET /api/bikes/{bikeId}/availability` — check availability for a bike and date range.

## Verification

Run the automated test suite from the project directory:

```bash
php artisan test
```

Build frontend assets:

```bash
npm install
npm run build
```

Before release, verify the home page, catalogue search/filter, mobile navigation, empty catalogue and booking-history states, availability loading/success/error states, and the customer booking flow at desktop and mobile widths.

## Demo walkthrough

The short screen-recorded walkthrough demonstrates the deployed application and the customer journey from browsing bikes to checking dates and reviewing bookings.
