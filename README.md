# Hotel Booking System

A full-featured hotel booking web application built with **PHP / Laravel**, allowing guests to browse, book, and pay for rooms and leave reviews after their stay.

---

## Features

### Client Side
- Browse available rooms and view details
- Book rooms with check-in / check-out date selection
- Online payment processing
- Submit reviews and ratings after a stay
- User registration and authentication

### Admin Dashboard
- Manage rooms (create, edit, delete)
- View and manage all bookings
- Monitor payments and revenue
- Manage guest reviews
- User management

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP, Laravel |
| Frontend | Blade Templates, HTML, CSS, JS |
| Database | MySQL |
| Auth | Laravel Breeze / Jetstream |
| Payments | (e.g. Stripe / PayPal) |

---

## Requirements

- PHP >= 8.1
- Composer
- MySQL
- Node.js & npm

---

## Installation

```bash
# Clone the repository
git clone https://github.com/your-username/hotel-booking-system.git
cd hotel-booking-system

# Install dependencies
composer install
npm install && npm run build

# Set up environment
cp .env.example .env
php artisan key:generate

# Configure your database in .env, then run migrations
php artisan migrate --seed

# Start the development server
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## Environment Variables

Key variables to configure in your `.env` file:

```
APP_NAME=HotelBooking
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

PAYMENT_KEY=your_payment_gateway_key
```

---

## License

This project is open-source and available under the [MIT License](LICENSE).
