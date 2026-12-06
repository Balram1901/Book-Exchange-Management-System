# Book Exchange Management System (B.Tech CSE Minor Project)

## Features
- User registration and login (passwords are hashed)
- Add/list books and browse/search available books
- Send exchange requests
- Book owner can accept/reject; requester can cancel pending requests
- Dashboard and request history

## Requirements
- PHP 8.0+ with PDO MySQL extension
- MySQL 5.7+ / MariaDB
- XAMPP or equivalent local PHP/MySQL environment
- Browser and VS Code (optional)

## Run locally with XAMPP
1. Install and open XAMPP. Start **Apache** and **MySQL**.
2. Copy the `book_exchange_project` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql` (select the file and click Import).
5. If your MySQL password is not blank, edit `config.php` and update `$username` and `$password`.
6. Open `http://localhost/book_exchange_project/`.
7. Register a user account, then add books and test exchange requests using a second account/browser session.

## Make an admin account
Register normally, then run this SQL in phpMyAdmin (replace the email):
`UPDATE users SET role='admin' WHERE email='your-email@example.com';`
The current minor-project build includes the database role field but does not yet include a separate admin dashboard.

## Suggested demonstration
1. Register User A and add a book.
2. Log out; register User B.
3. Search and open User A's book; send an exchange request.
4. Log in as User A; accept or reject the request.
5. Show the updated request status.

## Important
This is an educational prototype. For production use, add CSRF protection, email verification, rate limiting, stronger authorization tests, pagination, image upload validation, and deployment security. Exchange of physical books and delivery/payment arrangements happen offline and are outside this prototype.
