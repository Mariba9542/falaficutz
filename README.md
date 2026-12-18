# Cuts & Hair Styling — Barbershop Appointment System

A simple full-stack web application that allows customers to book haircut and styling appointments online. Built with HTML, CSS, JavaScript, PHP, and MySQL.

## Features
- *Appointment Booking Form:* Customers can select their preferred service, date/time, and enter their contact details.
- *Client-Side Validation:* JavaScript validates user input before submission.
- *Database Storage:* Bookings are processed with PHP and saved directly into a MySQL database.

## Tech Stack
- *Frontend:* HTML, CSS, JavaScript
- *Backend:* PHP
- *Database:* MySQL (via phpMyAdmin / XAMPP)

## How to Run Locally (XAMPP)
1. *Clone or download* this repository and place the project folder inside C:\xampp\htdocs\ (e.g., C:\xampp\htdocs\barbershop-booking\).
2. *Start XAMPP:* Open the XAMPP Control Panel and click *Start* next to *Apache* and *MySQL*.
3. *Set up the database:*
   - Open http://localhost/phpmyadmin in your browser.
   - Create a new database (e.g., barbershop_db).
   - Create your appointments table with columns matching your form fields (including an auto-incrementing id primary key).
4. *Configure db.php:* Open db.php and make sure $dbname matches the exact name of the database you created.
5. *Run the app:* Open your browser and go to http://localhost/your-folder-name/.

## Project Structure
- index.html — Main booking page and form
- style.css — Styling and layout
- script.js — Form validation and interactivity
- db.php — MySQL database connection
- process.php — Handles form submission and inserts records into the database
-
