# Task Manager Application

A simple Task Management Application built with Laravel 10.

## Features

- User Authentication (Register/Login/Logout)
- Create, Read, Update, Delete Projects
- Create, Read, Update, Delete Tasks within Projects
- Search functionality for Projects and Tasks
- Task status tracking (Pending/Completed)

## Requirements

- PHP 8.1+
- Composer
- SQLite or MySQL/MariaDB

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd task-manager-app
```

2. Install dependencies:
```bash
composer install
```

3. Copy the environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Create SQLite database:
```bash
touch database/database.sqlite
```

Or configure your database in `.env`

6. Run migrations:
```bash
php artisan migrate
```

7. Start the development server:
```bash
php artisan serve
```

8. Visit `http://localhost:8000` in your browser

## Usage

1. Register a new account
2. Login with your credentials
3. Create a new project
4. Add tasks to your project
5. Mark tasks as completed
6. Use search to find projects/tasks

## License

MIT License
