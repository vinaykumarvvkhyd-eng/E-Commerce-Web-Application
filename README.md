# QuickBasket: e-commerce website in PHP and MySQL

## Run it with XAMPP
1. Copy the `quickbasket` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, choose **Import**, select `database.sql`, click **Go**.
4. Shop: http://localhost/quickbasket/
5. Admin: http://localhost/quickbasket/admin/ (the first visit asks you to create the admin account).

Needs PHP 8.1 or newer. If your MySQL root user has a password, set it in `config.php`.

## Features
- Customer: browse, search, filter by category and brand, product page, cart, register, login, order, pay (demo), edit address
- Admin: add/edit/delete products, categories, brands; view and delete orders, payments, users
- Security: prepared statements, hashed passwords, CSRF tokens, escaped output, checked image uploads

Payments are simulated. It is a learning project, not ready to take real money.

## Tables
admin_table, user_table, categories, brands, products, cart_details, user_orders, orders_pending (items of each order), user_payments
