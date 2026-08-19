# DriveZA

DriveZA is a modern car rental and mobility web application built with Laravel. It provides a customer-facing vehicle browsing and booking experience together with an authenticated account area and an admin workflow for managing vehicles and rental history.

The project focuses on a clean, responsive interface, straightforward booking flow, and a Laravel-based backend for vehicle management and rental records.

## Features

### Customer Experience

- Responsive landing page with featured vehicles
- Browse available cars
- Search cars by name
- Filter cars by rental rate, vehicle type, and fuel type
- View detailed vehicle information
- See the current renter when a vehicle is unavailable
- Book an available vehicle with pickup and return dates
- Automatic rental amount calculation based on vehicle rate and rental duration
- View and update account information
- Login and registration through Laravel Fortify
- Responsive light and dark mode UI
- About and contact pages

### Admin / Management

- Admin-only vehicle management area
- Create new vehicles
- Edit existing vehicles
- Upload and replace vehicle images
- Delete vehicles after they have been returned
- Mark rented vehicles as returned
- Mark vehicles as featured
- View rental/booking history
- Paginated vehicle and rental-history listings

### Backend

- Laravel resource controller for vehicle management
- Laravel Fortify authentication
- Form request validation through Laravel validation rules
- PHP backed enums for vehicle and fuel types
- Eloquent relationships for users, cars, and rental history
- Dedicated `UserCar` model for the rental-history pivot table
- Database transactions for booking operations
- Automatic rental amount calculation
- Image upload and replacement handling
- Admin middleware for protected management routes

## Tech Stack

| Technology | Usage |
|---|---|
| PHP 8.3+ | Backend language |
| Laravel 13 | Application framework |
| Laravel Fortify | Authentication |
| Blade | Server-rendered views |
| Tailwind CSS 4 | Styling and responsive UI |
| Alpine.js | Lightweight frontend interactions |
| BladeWind | UI components |
| Vite | Frontend asset bundling |
| SQLite / configurable Laravel database | Local database |
| Eloquent ORM | Database interaction |

## Application Structure

The application is divided into public customer pages and protected management pages.

### Public Pages

- Home
- About
- Car Listing
- Car Details
- Login
- Registration
- Contact

### Authenticated Customer Pages

- Car Booking
- My Account

### Admin Pages

- My Cars
- Add Car
- Edit Car
- Booking History
- Return Car

## Booking Flow

1. A customer browses the available vehicles.
2. The customer opens a vehicle's details.
3. The customer starts the booking process.
4. An available vehicle is selected together with pickup and return dates.
5. The rental duration is calculated from the selected dates.
6. The total rental amount is calculated from the vehicle's daily rate.
7. The booking is stored in the `user_car` rental-history table.
8. The vehicle is marked as currently rented.
9. An administrator can later mark the vehicle as returned.
10. The vehicle becomes available for another booking.

## Data Model

The main application entities are:

- `User`
- `Car`
- `UserCar`

`UserCar` represents the rental history between a user and a car and stores booking-specific information such as:

- Pickup date
- Return date
- Rental amount
- Timestamps

This keeps the rental information separate from the base user and vehicle records while still allowing Eloquent relationships to be used from both sides.

## Installation

### Requirements

- PHP 8.3 or higher
- Composer
- Node.js and npm
- A supported Laravel database

### Setup

Clone the repository and install the dependencies:

```bash
git clone <repository-url>
cd driveza

composer install
npm install
```

Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env`.

For a local SQLite setup, create the database file if it does not already exist and configure:

```env
DB_CONNECTION=sqlite
```

Run the migrations:

```bash
php artisan migrate
```

Seed the demo data:

```bash
php artisan db:seed
```

Build the frontend assets:

```bash
npm run build
```

Start the application:

```bash
php artisan serve
```

For frontend development, use:

```bash
npm run dev
```

## Development

The project also includes a Composer development script that can run the application server, queue listener, and Vite development server together:

```bash
composer run dev
```

## Validation and Business Rules

The application validates:

- Required vehicle information
- Unique vehicle names
- Vehicle and fuel types through PHP enums
- Vehicle image uploads
- Rental dates
- User profile information
- Pakistani phone number formats
- Vehicle availability before booking

Booking operations are wrapped in a database transaction so the rental record and vehicle availability state are updated together.

## Screenshots

Project screenshots are stored in the [`docs/screenshots`](docs/screenshots) directory.

### Customer Experience

**Home / Landing Page**

![Home](docs/screenshots/home.png)

**Car Listing**

![Car Listing](docs/screenshots/car-listing.png)

**Car Details**

![Car Details](docs/screenshots/car-details.png)

**Car Booking**

![Car Booking](docs/screenshots/car-booking.png)

**My Account**

![My Account](docs/screenshots/my-account.png)

### Management

**My Cars**

![My Cars](docs/screenshots/my-cars.png)

**Add Car**

![Add Car](docs/screenshots/add-car.png)

**Edit Car**

![Edit Car](docs/screenshots/edit-car.png)

**Booking History**

![Booking History](docs/screenshots/booking-history.png)

### Dark Mode

Dark-mode screenshots are available in the [`docs/screenshots/dark`](docs/screenshots/dark) directory.

## Project Highlights

DriveZA demonstrates practical Laravel development concepts including:

- MVC architecture
- Eloquent relationships
- Many-to-many relationships with a custom pivot model
- Database transactions
- Authentication and authorization
- Resource controllers
- Enum casting
- Server-side validation
- File uploads
- Pagination
- Query filtering
- Blade components
- Responsive Tailwind UI
- Dark mode
- Fortify-based profile management

## License

This project is available under the MIT License.
