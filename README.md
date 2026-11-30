A comprehensive `README.md` is essential for SDE assignments. It demonstrates your ability to document your work, which is a key "Good Coding Practice" mentioned in your PDF.

Create a file named `README.md` in your root `car_rental/` folder and paste the following content:

***

# Car Rental Agency System

A fully functional Web Application built with **Core PHP** and **MySQL** that allows Car Agencies to manage a fleet and Customers to book vehicles for specific durations.

## 🚀 Features

### Public Access
* **Available Cars Gallery:** View all listed vehicles (Model, Number, Capacity, Rent) without logging in.
* **Unified Login:** Single entry point for both Customers and Agencies.

### Car Rental Agency (Provider)
* **Registration:** Dedicated sign-up for business entities.
* **Fleet Management:** Add new vehicles with specific details (Model, Plate Number, Seats, Daily Rent).
* **Booking Overview:** View a detailed list of customers who have booked their specific vehicles, including contact info and rental dates.
* **Access Control:** Restricted pages ensured via backend session validation.

### Customer (User)
* **Registration:** Dedicated sign-up for individuals.
* **Dynamic Booking:** Logged-in customers see a "Start Date" picker and "Duration" dropdown on the home page.
* **Personal Dashboard:** "My Bookings" page to track their own rental history and total costs.
* **Security:** Password recovery using a 4-digit Secret PIN.

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3 (Custom), JavaScript (ES6), Bootstrap 5.
* **Backend:** Core PHP (PDO for Database Abstraction).
* **Database:** MySQL / MariaDB.
* **Environment:** Compatible with XAMPP / MAMP / WAMP.

## 📋 Prerequisites
* **Local Server:** XAMPP (Recommended) or MAMP installed on macOS/Windows.
* **PHP Version:** 7.4 or higher.
* **Database Manager:** MySQL Workbench or phpMyAdmin.

## 🔧 Installation & Setup

1. **Clone/Extract Project:**
   * Place the `car_rental` folder into your local server's root directory:
     * **Mac (XAMPP):** `/Applications/XAMPP/xamppfiles/htdocs/car_rental`
     * **Windows (XAMPP):** `C:\xampp\htdocs\car_rental`

2. **Database Setup:**
   * Open MySQL Workbench or phpMyAdmin.
   * Create a new database named `car_rental_db`.
   * Import the `database.sql` file located in the project root.

3. **Configure Connection:**
   * Open `config/db.php`.
   * Update the `$user` and `$pass` variables if your local MySQL configuration differs from the default (Default: user='root', pass='').

4. **Permissions (Mac Users Only):**
   * Open Terminal and run the following to ensure the server has full access:
     ```bash
     sudo chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/car_rental
     ```

## 📂 Project Structure
```text
car_rental/
├── actions/        # Backend logic (Process Login, Register, Booking)
├── assets/         # Static files (CSS, JS)
├── config/         # Database connection settings
├── includes/       # Modular components (Header, Footer, Auth-Check)
├── views/          # UI Pages (Forms, Dashboards)
├── index.php       # Home page (Available Cars)
├── logout.php      # Session termination
└── database.sql    # Database schema & sample data
```

## 🧪 Testing Credentials
You can use these pre-configured accounts included in the SQL file:

* **Agency Account:**
  * **Email:** `agency@test.com`
  * **Password:** `password123`
* **Customer Account:**
  * **Email:** `customer@test.com`
  * **Password:** `password123`
* **Default Reset PIN:** `1234`

## 🛡️ Security Measures Implemented
* **SQL Injection Prevention:** All queries use PDO Prepared Statements.
* **XSS Protection:** User-generated content is escaped using `htmlspecialchars()`.
* **Password Security:** One-way encryption using `PASSWORD_BCRYPT`.
* **Role Validation:** Server-side middleware checks user roles before granting access to sensitive pages.

***

### Final Instructions for Submission:
1. Ensure your `database.sql` is updated with the latest table changes.
2. Right-click the `car_rental` folder and select **Compress "car_rental"**.
3. Upload the `.zip` file to your Google Drive and share the link as requested in the assignment PDF.