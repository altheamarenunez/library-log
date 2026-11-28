<div align="center">
    <a href="https://php.net">
        <img
            alt="PHP"
            src="https://www.php.net/images/logos/new-php-logo.svg"
            width="150">
    </a>
</div>

# Library Book Borrowing Log

## Project Description
The Library Book Borrowing Log is a Laravel-based web application designed to manage library books and borrowing transactions. It allows users to add, view, edit, and delete books, record borrowings, process returns, and monitor overdue transactions.

## Features
- Book management (Create, Read, Update, Delete)
- Book borrowing and returning
- Automatic available-copy updates
- Borrowing history
- Overdue transaction monitoring
- Borrowing status filters
- Form validation and success messages

## Technologies Used
- PHP
- Laravel 12
- SQLite
- Bootstrap 5
- HTML and CSS

## Group Members
- Rhian Louise Mamayabay
- Althea Marie Nunez
- Charlie Andre Reyes

## Installation and Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/altheamarenunez/library-log.git
   ```

2. Open the project folder:

   ```bash
   cd library-log
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Create the environment file:

   ```bash
   copy .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Create the SQLite database file if it does not exist:

   ```bash
   type nul > database/database.sqlite
   ```

7. Run migrations and seeders:

   ```bash
   php artisan migrate --seed
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

9. Open the application:

   http://127.0.0.1:8000

## Screenshots

## Screenshots

### 1. Book Collection
![Book Collection](Screenshoots/Day 1.png)

### 2. Add Book
![Add Book](Screenshoots/Screenshot (634).png)

### 3. Edit Book
![Edit Book](Screenshoots/Screenshot (635).png)

### 4. Book Details
![Book Details](Screenshoots/Screenshot (636).png)

### 5. Borrow a Book
![Borrow a Book](Screenshoots/Screenshot (637).png)

### 6. Borrowing Log
![Borrowing Log](Screenshoots/Screenshot (638).png)

### 7. Overdue Records
![Overdue Records](Screenshoots/Screenshot (639).png)
