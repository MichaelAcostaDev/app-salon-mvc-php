# 💈 App Salon MVC PHP

A salon management web application built with **PHP using the MVC (Model-View-Controller) architecture**.

The application allows users to create accounts, log in, book appointments, and select salon services. It also includes an administrator area for managing users, appointments, and services.

## ⭐ Live Demo

[Live Application](https://appsalon-phpmvc-michaelacostadev.mnz.dom.my.id/)

[GitHub Repository](https://github.com/MichaelAcostaDev/app-salon-mvc-php)

## ✅ Features

* User registration and authentication
* Administrator authentication and management
* Appointment scheduling
* Salon service management
* User and appointment management
* Session handling
* Password hashing
* Email functionality
* MySQL/MariaDB database integration
* Responsive frontend

## 👾 Technologies

* PHP
* MVC
* MySQL / MariaDB
* HTML5
* CSS3
* JavaScript
* Sass
* Gulp
* NPM
* Composer

## 📌 Demo Accounts

### 🤵 Admin

```text
Email: admin@admin.com
Password: adminpassword
```

### 🙍 User

```text
Email: correo@correo.com
Password: password
```

These accounts are available for testing the live application.

Demo accounts have the same application permissions as regular users and administrators.

## 📌 Private Accounts

### 🤵 Administrator

```text
Email: admin2@admin.com
Password: adminpassword2
```

### 🙍 User

```text
Email: correo2@correo.com
Password: password2
```

## 🚀 Installation

### Requirements

* PHP 8 or newer
* MySQL or MariaDB
* Composer
* Node.js and npm

### 1. Clone the repository

```bash
git clone https://github.com/MichaelAcostaDev/app-salon-mvc-php.git
cd app-salon-mvc-php
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

Copy `includes/.env.example` to `includes/.env`, then configure your database and email settings:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=app_salon

EMAIL_HOST=smtp.example.com
EMAIL_PORT=587
EMAIL_USER=user@example.com
EMAIL_PASS=your-email-password

APP_URL=http://localhost:3000
```

Create the `app_salon` database and import the project's SQL schema before starting the application. The database credentials must match `includes/.env`.

### 4. Build frontend assets

For a one-time build:

```bash
npm run build
```

For development with automatic asset compilation:

```bash
npm run dev
```

### 5. Start the application

Serve the project from the `public` directory, for example:

```bash
php -S localhost:3000 -t public
```

Open `http://localhost:3000` in your browser.

### 6. Create the private demo accounts

To create or update `admin2@admin.com` and `correo2@correo.com` in the configured database:

```bash
php scripts/crear-cuentas.php
```

## 🧑‍💻 Author

**Michael Acosta**

* GitHub: [MichaelAcostaDev](https://github.com/MichaelAcostaDev)
* LinkedIn: [Michael Acosta](https://www.linkedin.com/in/michael-acosta-dev/)
