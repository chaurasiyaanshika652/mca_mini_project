# Smart Library Management System (CodeIgniter 3)

A simple, clean, and user-friendly **Smart Library Management System** built with **PHP (CodeIgniter 3)**, **MySQL**, and **Bootstrap 5**.

## Features / Modules
1. **Admin Login & Dashboard**: Summary cards for Total Books, Total Members, Issued Books, Overdue Books, and Collected Fines.
2. **Book Management**: Add, edit, delete, and view books with shelf location and copy counts.
3. **Book Search**: Search books by title, author, category, or ISBN.
4. **Member Management**: Register, edit, delete, and search student/member records.
5. **Book Issue & Return**: Issue available books to active members with due dates and process returns.
6. **Availability Tracking**: Automatically updates `available_copies` when books are issued or returned.
7. **Fine Management**: Automatically calculates overdue fines at **Rs. 10 per day** after the due date and tracks fine payment status.

## Setup Instructions (XAMPP)
1. Copy this project folder (`mca_mini_project`) into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the **XAMPP Control Panel**.
3. Open `http://localhost/phpmyadmin/` in your browser.
4. Click **Import** and select `database/smart_library.sql` (this creates the `smart_library_db` database, tables, and sample data).
5. Open `http://localhost/mca_mini_project/` in your browser.

## Default Admin Login
- **Username**: `admin`
- **Password**: `admin123`
