CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4;
USE ecommerce;

CREATE TABLE admin_table (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  admin_name VARCHAR(100) NOT NULL UNIQUE,
  admin_password VARCHAR(255) NOT NULL
);
CREATE TABLE user_table (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  user_email VARCHAR(150) NOT NULL UNIQUE,
  user_password VARCHAR(255) NOT NULL,
  user_image VARCHAR(255) NOT NULL DEFAULT '',
  user_address VARCHAR(255) NOT NULL,
  user_mobile VARCHAR(20) NOT NULL
);
CREATE TABLE categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  category_title VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE brands (
  brand_id INT AUTO_INCREMENT PRIMARY KEY,
  brand_title VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  brand_id INT NOT NULL,
  product_title VARCHAR(150) NOT NULL,
  product_description TEXT NOT NULL,
  product_keywords VARCHAR(255) NOT NULL,
  product_image1 VARCHAR(255) NOT NULL,
  product_image2 VARCHAR(255) NOT NULL DEFAULT '',
  product_image3 VARCHAR(255) NOT NULL DEFAULT '',
  product_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(category_id),
  FOREIGN KEY (brand_id) REFERENCES brands(brand_id)
);
CREATE TABLE cart_details (
  cart_key CHAR(32) NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  PRIMARY KEY (cart_key, product_id),
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);
CREATE TABLE user_orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  amount_due DECIMAL(10,2) NOT NULL,
  invoice_number VARCHAR(30) NOT NULL UNIQUE,
  total_products INT NOT NULL,
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  order_status ENUM('Pending','Paid') NOT NULL DEFAULT 'Pending',
  FOREIGN KEY (user_id) REFERENCES user_table(user_id) ON DELETE CASCADE
);
CREATE TABLE orders_pending (
  item_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_title VARCHAR(150) NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES user_orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE SET NULL
);
CREATE TABLE user_payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL UNIQUE,
  amount DECIMAL(10,2) NOT NULL,
  payment_mode VARCHAR(30) NOT NULL,
  payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES user_orders(order_id) ON DELETE CASCADE
);

INSERT INTO categories (category_title) VALUES ('Fruits'),('Food'),('Books'),('Clothing');
INSERT INTO brands (brand_title) VALUES ('FarmFresh'),('HomeKitchen'),('PageTurner'),('UrbanWear');
INSERT INTO products (category_id,brand_id,product_title,product_description,product_keywords,product_image1,product_image2,product_image3,product_price) VALUES
(1,1,'Fresh Apples','Crisp red apples, 1 kg pack.','apple,fruit','apple1.svg','apple2.svg','apple3.svg',200),
(1,1,'Pineapple Juice','Cold pressed pineapple juice, 1 litre.','juice,pineapple,drink','juice1.svg','juice2.svg','juice3.svg',120),
(2,2,'Veg Biryani','Aromatic rice with vegetables and spices.','biryani,rice,food','biryani1.svg','biryani2.svg','biryani3.svg',250),
(3,3,'Story Books Set','Set of three story books.','books,reading','book1.svg','book2.svg','book3.svg',300),
(4,4,'Blue Jeans','Regular fit denim jeans.','jeans,denim,clothes','jeans1.svg','jeans2.svg','jeans3.svg',900),
(4,4,'Summer Frock','Light cotton frock for children.','frock,dress,clothes','frock1.svg','frock2.svg','frock3.svg',500);
