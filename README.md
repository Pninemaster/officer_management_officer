# Officer Management System

Final exam project built with Laravel 13, Blade, Bootstrap 5 and MySQL.

## Features
- Register, login and logout
- Department and officer CRUD
- Search officers by name
- Filter by department, gender and position
- Pagination

## Setup
1. Run `composer install`
2. Run `copy .env.example .env` (Windows)
3. Run `php artisan key:generate`
4. In `.env`, set `DB_CONNECTION=mysql`, `DB_DATABASE=officer_management`, and your MySQL username and password
5. Create the `officer_management` database
6. Run `php artisan migrate --seed`
7. Run `php artisan serve`, then open http://127.0.0.1:8000 and register