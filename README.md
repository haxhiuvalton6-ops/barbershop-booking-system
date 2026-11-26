# BarberPro

BarberPro is a PHP-based barbershop appointment booking system. It includes a public website, online appointment booking, real-time availability checks, and an administration panel for managing appointments, barbers, and services.

## Features

- Browse barbershop services, prices, and barbers
- Book appointments online and check available time slots
- Manage appointments, barbers, and services from the admin panel
- Responsive interface built with Bootstrap
- MySQL/MariaDB database access through PDO

## Technologies

- PHP 8+
- MariaDB/MySQL
- HTML5 and CSS3
- JavaScript
- Bootstrap 5
- PDO

## Local Setup

1. Install XAMPP or an equivalent environment with PHP and MariaDB/MySQL.
2. Clone or copy this project into your web server's document root (for example, `htdocs`), or run PHP's built-in development server from the project directory.
3. Create and seed the database by importing `sql/database.sql` into MySQL/MariaDB.
4. Copy `.env.example` to `.env` and update the database connection settings.
5. Start Apache and MySQL, then open the website in your browser.

To run PHP's built-in development server:

```powershell
php -S 127.0.0.1:8080
```

Open the site at <http://127.0.0.1:8080/index.php>.

## Admin Panel

Open <http://127.0.0.1:8080/admin/login.php>.

Default credentials:

- Username: `admin`
- Password: `admin123`

Change the default administrator password before deploying this application to a public or production environment.

## Database Configuration

Create a local `.env` file based on `.env.example`:

```env
DB_HOST=localhost
DB_NAME=barber_shop
DB_USER=root
DB_PASS=
```

Never commit `.env` or other secrets to GitHub.

## Project Structure

```text
actions/     Form processing
admin/       Admin panel
api/         Available appointment slots
assets/      CSS and JavaScript
config/      Database configuration
includes/    Shared components and functions
sql/         Database schema and seed data
```

## License

See [LICENSE](LICENSE).
