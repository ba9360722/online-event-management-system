# Online Event Management System

A web-based event management system built with PHP, MySQL, HTML, CSS and JavaScript. Users can browse and book events, leave reviews, and manage their bookings. Admins can approve or reject submitted events, manage users and bookings, and export booking data.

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

- User registration (Gmail accounts only), login, and profile editing
- Change password
- Browse events with search, filter, sort and pagination
- Event details, booking, and cancellation
- Printable ticket with QR code
- Reviews and ratings for events
- Wishlist to save events for later
- Notifications
- Create, edit and delete your own events
- Admin approves or rejects pending events, with a reason for rejection
- Mark events as featured
- Admin dashboard with booking search, date filter and CSV export
- Manage users (admin)
- Dark mode

## Security Features

- **Password hashing:** Passwords are stored using `password_hash()` and checked with `password_verify()`.
- **Login attempt limit:** An account is locked for 5 minutes after 5 wrong passwords.
- **Blocked accounts:** Admins can block a user, and blocked users cannot log in.
- **Auto logout:** Users are logged out automatically after 15 minutes of inactivity.
- **CSRF protection:** Every POST form includes a secret token, and requests without a valid token are rejected. This is added automatically by `config/db.php`.

## Technologies Used

- HTML5, CSS3, JavaScript
- PHP 8
- MySQL (phpMyAdmin)
- XAMPP (Apache + MySQL)
- VS Code
- Git and GitHub

## Project Structure

    event_system/
    ├── config/              Database connection and security (db.php), notifications (notify.php)
    ├── uploads/             Uploaded event images
    ├── screenshots/         Screenshots used in this README
    ├── home.php / login.php / register.php / logout.php
    ├── events.php / event_details.php / book.php
    ├── my_bookings.php / cancel_booking.php / ticket.php / my_events.php
    ├── add_event.php / edit_event.php / delete_event.php
    ├── review.php / wishlist.php / toggle_wishlist.php
    ├── pending_events.php / toggle_featured.php
    ├── admin_bookings.php / manage_users.php / export_bookings.php
    ├── profile.php / change_password.php / notifications.php
    ├── style.css / theme.js / qrcode.min.js
    ├── database_structure.sql
    └── seed_demo.php

## Installation and Setup

1. Install XAMPP and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the project folder to `C:\xampp\htdocs\event_system`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and create a database named `event_db`.
4. Import `database_structure.sql` into `event_db`.
5. Check the database settings in `config/db.php` and update them if needed.
6. Open `http://localhost/event_system/register.php` and register an account using a Gmail address.
7. To make an account an admin, run this SQL in phpMyAdmin:

       UPDATE users SET role='admin' WHERE email='your-email@gmail.com';

8. Log in at `http://localhost/event_system/login.php`.

Optional: open `http://localhost/event_system/seed_demo.php` once to create demo accounts. Do not use this on a live server.

## Author

Your Name
BSc IT, Final Year
Your College Name
