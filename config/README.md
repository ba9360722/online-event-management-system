# Online Event Management System

A web application to create, approve, and book events online.
BSc IT final year project.

## Features
- User registration (Gmail only), login, change password, profile
- Search, filter, sort and pagination for events
- Event booking, cancellation, and printable ticket with QR code
- Reviews and ratings, wishlist, notifications
- Users can add events, and the admin approves or rejects them with a reason
- Admin dashboard, booking search and date filter, CSV export, user management
- Security: password hashing, login attempt limit, auto logout, CSRF protection
- Dark mode

## Technologies
HTML, CSS, JavaScript, PHP, MySQL, XAMPP

## How to run
1. Install XAMPP and start Apache and MySQL.
2. Copy this project folder into `C:\xampp\htdocs\event_system`.
3. Create a database named `event_db`.
4. Import `database_structure.sql` into `event_db`.
5. Open `http://localhost/event_system/register.php` and register an account.
6. To make it an admin, run in MySQL:
   `UPDATE users SET role='admin' WHERE email='your-email@gmail.com';`
7. Login at `http://localhost/event_system/login.php`.