# Personal Finance Management System

A web-based expense and income tracker built with a custom PHP MVC architecture and MySQL. Users can register, manage categories, record transactions, and view dashboard analytics including net balance (income − expenses).

## Features

- **Authentication** — User registration, login, logout (session-based)
- **Categories** — Create and list categories for transactions
- **Expenses** — Full CRUD (create, read, update, delete)
- **Income** — Full CRUD with category linking
- **Dashboard** — Total/monthly income & expenses, net balance, expense charts
- **Security** — Password hashing, CSRF tokens, prepared SQL, `.env` config, secure session settings

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | PHP (custom MVC) |
| Database | MySQL |
| Frontend | Bootstrap 5, Chart.js, Bootstrap Icons |
| Server | IIS (web.config rewrite) or compatible PHP host |

## Project structure
expense-system/ ├── index.php # Front controller ├── src/ │ ├── app/ │ │ ├── controllers/ # HTTP handlers │ │ ├── models/ # Database access │ │ ├── views/ # PHP templates │ │ ├── routes/web.php # Route definitions │ │ └── settings/ # App config │ └── system/ # Core (router, session, DB, validation) ├── storage/schema.sql # Database schema ├── public/assets/ # CSS, JS └── .env # Local secrets (not committed)


## Requirements

- PHP 8.0+ (mysqli extension enabled)
- MySQL 5.7+ / MariaDB
- Web server (IIS with URL Rewrite, or Apache/Nginx + PHP)

## Installation

1. **Clone the repository**
   git clone <your-repo-url>
   cd expense-system

2.Configure environment

DB_HOST=127.0.0.1
DB_PORT=3306
DB_USER=your_user
DB_PASS=your_password
DB_NAME=expense_db
DB_CHARSET=utf8mb4
APP_DEBUG=true

3.Create database

Create database expense_db (or your chosen name)
Import storage/schema.sql (or run the SQL in phpMyAdmin)

4.Point web server document root to the project folder (where index.php lives).

5.Open in browser
http://localhost/login
Register a new account and start using the app.

