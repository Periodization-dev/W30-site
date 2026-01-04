# w30.fit - Premium Fitness Platform

A high-performance, dark-themed fitness brand website built with **Laravel 11**, **FilamentPHP v4**, and **Tailwind CSS v4**.

## 🚀 Key Features

*   **Premium Aesthetic**: Custom "Gravity" Design System featuring deep dark modes and neon accents.
*   **Dynamic CMS**: Fully integrated Filament Admin Panel for managing content.
    *   **Testimonials**: Manage user stories with avatar uploads and visibility toggles.
    *   **Pricing Plans**: Dynamic pricing tables with JSON-based feature lists.
    *   **FAQs**: Manageable questions and answers.
*   **Performance**: Optimized Blade components and Vite-powered assets.
*   **Responsive**: Mobile-first design using Tailwind's utility-first approach.

## 🛠 Tech Stack

*   **Framework**: Laravel 11
*   **Admin Panel**: FilamentPHP v4
*   **Styling**: Tailwind CSS v4 (Custom Configuration)
*   **Frontend**: Blade Templates + Alpine.js
*   **Bundler**: Vite

## ⚙️ Installation & Setup

1.  **Clone the repository**
    ```bash
    git clone https://github.com/your-username/w30.fit.git
    cd w30.fit
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Setup**
    *   Configure your database credentials in `.env`.
    *   Run migrations:
    ```bash
    php artisan migrate
    ```

5.  **Storage Setup** (Critical for Images)
    ```bash
    php artisan storage:link
    ```

6.  **Admin User Creation**
    Create your first admin user to access the CMS:
    ```bash
    php artisan make:filament-user
    ```

## ⚠️ Important Configuration

### APP_URL setting
For images to display correctly in the Admin Panel and on the Frontend while running locally, you **MUST** set the `APP_URL` in your `.env` file to match your local server address (usually port 8000).

```ini
APP_URL=http://127.0.0.1:8000
```
*If this is set to `http://localhost`, image uploads may link to the wrong path.*

## 🏃‍♂️ Running Locally

1.  **Start the Vite Dev Server** (for CSS/JS assets)
    ```bash
    npm run dev
    ```

2.  **Start the Laravel Server**
    ```bash
    php artisan serve
    ```

3.  Access the site at `http://127.0.0.1:8000`.
4.  Access the admin panel at `http://127.0.0.1:8000/admin`.

## 🎨 Gravity Design System

The project uses a set of custom Blade components located in `resources/views/components/gravity/`.

*   `<x-gravity.layout>`: Main application wrapper with Nav and Footer.
*   `<x-gravity.section>`: Standard vertical spacing wrapper.
*   `<x-gravity.card>`: Dark, bordered card component.
*   `<x-gravity.button>`: Primary (Neon) and Secondary buttons.
*   `<x-gravity.heading>`: Standardized typography.

## 📂 Project Structure

*   `app/Filament/Resources`: Defines the Admin Panel CRUD interfaces.
*   `app/Models`: Eloquent models (Testimonial, PricingPlan, Faq).
*   `resources/views/pages`: Public-facing website pages.
*   `routes/web.php`: Route definitions injecting dynamic data.
