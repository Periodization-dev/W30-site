# w30.fit

A fitness platform built with Laravel 11, Filament v4, and Tailwind CSS v4.

## Overview

This project provides a dark-themed, high-performance web presence for fitness brands. It includes a fully functional content management system powered by Filament to handle testimonials, pricing plans, and FAQs dynamically. The frontend leverages custom Blade components styled with Tailwind CSS for mobile responsiveness and optimized performance.

## Technology Stack

- Framework: Laravel 11
- Admin Panel: FilamentPHP v4
- Styling: Tailwind CSS v4
- Frontend: Blade Templates and Alpine.js
- Assets: Vite

## Getting Started

Follow these instructions to set up the project locally.

### Prerequisites

Ensure you have PHP, Composer, Node.js, and a database server installed.

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/Periodization-dev/W30-site
   cd W30-site
   ```

2. Install PHP and Node dependencies:
   ```bash
   composer install
   npm install
   ```

3. Configure your environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Set up the database:
   Update `.env` with your database credentials, then run the migrations.
   ```bash
   php artisan migrate
   ```

5. Link storage directory:
   This step is required for image uploads to work properly.
   ```bash
   php artisan storage:link
   ```

6. Create an admin user:
   You will need an admin account to access the Filament dashboard.
   ```bash
   php artisan make:filament-user
   ```

### Important: Local Image Configuration

To ensure images load correctly locally, verify that the `APP_URL` in your `.env` matches your local server address (e.g., `http://127.0.0.1:8000`). Using `http://localhost` can cause pathing issues with uploaded files.

```ini
APP_URL=http://127.0.0.1:8000
```

## Running the Application

You will need two terminal tabs to run both the asset bundler and the PHP server.

1. Start Vite to compile frontend assets:
   ```bash
   npm run dev
   ```

2. Start the local Laravel development server:
   ```bash
   php artisan serve
   ```

The application will be available at `http://127.0.0.1:8000`.
You can access the admin dashboard at `http://127.0.0.1:8000/admin`.

## Gravity Design System

The frontend relies on a custom design system implemented as Blade components in `resources/views/components/gravity/`. Key components include:

- `<x-gravity.layout>`: The primary layout wrapper containing the navigation bar and footer.
- `<x-gravity.section>`: Standardized section wrapper for vertical spacing.
- `<x-gravity.card>`: A dark-themed, bordered card component.
- `<x-gravity.button>`: Buttons available in primary (neon) and secondary variants.
- `<x-gravity.heading>`: Standardized typography elements.

## Project Structure

- `app/Filament/Resources`: Contains the logic for the Filament Admin Panel CRUD operations.
- `app/Models`: The core Eloquent models (Testimonial, PricingPlan, Faq).
- `resources/views/pages`: The public-facing views of the website.
- `routes/web.php`: Defines the routes and binds them to the dynamic data provided by the CMS.
