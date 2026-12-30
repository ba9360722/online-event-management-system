# Online Event Management System

A web-based event management system built with PHP, MySQL, HTML, CSS and JavaScript. Users can browse events, book tickets, and manage their bookings. Admins can approve pending events, manage users and bookings, and export booking data.

This project was built as a final-year BSc IT college project.

## Screenshots

### Home Page
![Home Page](screenshots/home.png)

### Login Page
![Login Page](screenshots/login.png)

### Events Listing
![Events Listing](screenshots/events.png)

### Event Details and Booking
![Event Details](screenshots/event-details.png)

### My Bookings
![My Bookings](screenshots/my-bookings.png)

### Admin Panel
![Admin Panel](screenshots/admin.png)

## Features

- User registration and login
- Browse events and view event details
- Book event tickets and view the ticket
- View and cancel your bookings
- Create, edit and delete your events
- Admin review and approval of pending events
- Mark events as featured
- Manage users and bookings (admin)
- Export bookings
- Notifications
- Edit profile and change password
- Light and dark theme

## Security Features

- **Auto logout:** Users are logged out automatically after 15 minutes of inactivity.
- **CSRF protection:** Every POST form includes a secret token, and requests without a valid token are rejected. This is added automatically by `config/db.php`.
- **Session handling:** Sessions are started centrally in `config/db.php`.

## Technologies Used

- HTML5, CSS3, JavaScript
- PHP 8
- MySQL (phpMyAdmin)
- XAMPP (Apache + MySQL)
- VS Code
- Git and GitHub

## Project Structure

    event_system/
    ├── config/              Database connection (db.php) and notifications (notify.php)
    ├── uploads/             Uploaded event images
    ├── screenshots/         Screenshots used in this README
    ├── home.php / login.php / register.php / logout.php
    ├── events.php / event_details.php / book.php
    ├── my_bookings.php / cancel_booking.php / ticket.php / my_events.php
    ├── add_event.php / edit_event.php / delete_event.php
    ├── pending_events.php / review.php / toggle_featured.php
    ├── admin_bookings.php / manage_users.php / export_bookings.php
    ├── profile.php / change_password.php / notifications.php
    ├── style.css / theme.js / qrcode.min.js
    ├── database_structure.sql
    └── event_db.sql

## Installation and Setup

1. Install XAMPP and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the project folder to `C:\xampp\htdocs\event_system`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`, create a database, and import `event_db.sql` (or `database_structure.sql`).
4. Check the database settings in `config/db.php` and update them if needed.
5. (Optional) Open `http://localhost/event_system/seed_demo.php` once to create demo accounts. Do not use this on a live server.
6. Open the application in the browser:

       http://localhost/event_system/home.php

## Author

Your Name
BSc IT, Final Year
Your College Name
