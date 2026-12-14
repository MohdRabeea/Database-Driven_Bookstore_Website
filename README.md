# Database-Driven Bookstore Website

An online bookstore built with PHP and MySQL. Customers browse the catalog, manage a cart and place orders. Administrators approve new accounts and orders and manage the book inventory. Built as a team project for ITCS330 at the University of Bahrain.

![Book catalog](docs/screenshots/catalog.png)

## Features

**Customers**
- Sign up with a password policy: at least 8 characters, starting with a capital letter, with at least one digit and one special character
- New accounts wait for admin approval before they can log in
- Browse books with cover, author, description, price and live stock count
- Add books to a cart, change quantities or remove items. Quantities are limited to the stock available.
- Check out with a shipping address and cash on delivery. The order is saved and the stock reduced in one database transaction.

**Administrators**
- Approve or deny pending user accounts
- Approve or deny pending orders. Denying an order returns its items to stock.
- Add, update and delete books, with a check against duplicate ISBNs

**Under the hood**
- PHP with PDO for database access
- Passwords hashed with `password_hash` (bcrypt)
- Session-based login for customers and administrators
- Shared stylesheet in `style/style.css`

## Screenshots

| Cart | Checkout |
|---|---|
| ![Cart](docs/screenshots/cart.png) | ![Checkout](docs/screenshots/checkout.png) |

| Admin dashboard | Add a book |
|---|---|
| ![Admin dashboard](docs/screenshots/admin_dashboard.png) | ![Add a book](docs/screenshots/admin_add_book.png) |

## Database

`bookstore.sql` creates six tables and sample data:

| Table | Contents |
|---|---|
| `books` | ISBN as primary key, title, author, description, image path, price, quantity in stock |
| `users` | Approved customer accounts |
| `pendingusers` | Sign-ups waiting for admin approval |
| `admins` | Administrator accounts |
| `orders` | One row per order: customer, total, date, shipping address, payment method, status |
| `orderdetails` | Books in each order, with the price at the time of purchase |

## Running locally

The project was developed with [XAMPP](https://www.apachefriends.org/) on Windows.

1. Copy the repository into `C:\xampp\htdocs\bookstore`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`, create a database named `bookstore` and import `bookstore.sql`.
4. Open `http://localhost/bookstore/UserLogin.php`.

`DB_Connection.php` connects as `root` with an empty password, which is the XAMPP default. Change it there if your setup is different.

**Accounts:** create an administrator on the admin sign-up page, then sign up as a customer and approve that account from the admin dashboard.

**Linux or macOS:** file names and MySQL table names are case-sensitive there, while some of the code uses different capitalisation, for example `Users` and `users`. Set `lower_case_table_names=1` in MySQL, or run the project on Windows.

## Project structure

| Files | Purpose |
|---|---|
| `UserLogin.php`, `UserSignUp.php`, `UserLogout.php` | Customer accounts |
| `Home.php`, `addtocart.php`, `ViewCart.php`, `RemoveCart.php` | Catalog and cart |
| `ProcessCart.php`, `PlaceOrder.php` | Checkout and order placement |
| `AdminLogin.php`, `AdminSignUp.php`, `AdminLogOut.php` | Administrator accounts |
| `AdminDashboard.php`, `AdminManageOrders.php` | Account and order approval, inventory overview |
| `AdminAddBook.php`, `AdminUpdateDetails.php` | Book management |
| `CheckUserLoggedIn.php`, `CheckAdminLoggedIn.php` | Session guards for protected pages |
| `DB_Connection.php` | PDO database connection |
| `style/style.css`, `footer.php` | Shared styling and footer |
| `img/` | Book cover images |

## Limitations

This is a course project meant to run locally, and it is not hardened for deployment on the public internet. In particular, the admin sign-up page is open to anyone, and some queries are still built by inserting values into the SQL string instead of using prepared statements.
