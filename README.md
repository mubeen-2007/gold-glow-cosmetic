# 🌟 Gold Glow Cosmetic Website

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)]()
[![MySQL](https://img.shields.io/badge/MySQL-Database-orange)]()
[![Bootstrap](https://img.shields.io/badge/Bootstrap-Frontend-purple)]()
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A full-stack **PHP + MySQL** eCommerce-style web application for a cosmetic and imitation jewelry business.  
Customers can browse products, add to cart, checkout, and place orders.  
Admins can manage products, categories, customers, and generate reports.  

---

## 📖 Problem Statement
Jenny runs a cosmetics & imitation jewelry business from home.  
With growing customers, she needs a **website** to:  

- Show products by category  
- Allow customers to order and provide details (name, address, phone, DOB, etc.)  
- Search products by name  
- Maintain a customer database  

**Admin requirements:**  
- Manage categories & products  
- Manage customers & orders  
- Backup database  
- Generate reports (Top 10 products, Top 10 customers)  

---

## ✨ Features

### 🛒 Customer
- Browse products by category  
- Add products to cart  
- Checkout and place orders  
- Provide personal details (address, phone, DOB, remarks)  
- Search products by name  

### 🛠️ Admin
- Secure login/logout  
- Dashboard with product & order management  
- Add / update / delete products, categories, customers  
- Export reports (best selling products, top customers)  
- Backup database  

---

## 🛠 Tech Stack
- **Frontend:** HTML, CSS, Bootstrap, JavaScript  
- **Backend:** PHP (procedural)  
- **Database:** MySQL  
- **Server:** Apache (XAMPP/LAMP)  
- **Dependencies:** Composer (vendor folder included)  

---

## ⚙️ Installation Guide

### 1. Clone Repository
```bash
git clone https://github.com/mubeen-2007/gold-glow-cosmetic.git
cd gold-glow-cosmetic
2. Setup Database

Open phpMyAdmin → Create a new database (e.g., goldglow_db)

Import the SQL file:

SQL_backup/your_database.sql

3. Configure Database Connection

Copy conntection.php → rename to config.php (or update existing)

Add your DB credentials:

<?php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "goldglow_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


(Important: Add config.php to .gitignore so real passwords are not pushed to GitHub.)

4. Run Project

Move the project folder into your XAMPP htdocs/ directory

Start Apache & MySQL in XAMPP Control Panel

Visit in browser:
👉 http://localhost/gold-glow-cosmetic

📸 Screenshots

Save screenshots in assets/screenshots/ folder and link them here:

Homepage

Product Details

Cart / Checkout

Admin Dashboard

📂 Project Structure
gold-glow-cosmetic/
 ├── Dashboard/              # Admin-related files
 ├── SQL_backup/             # Database dump (SQL file)
 ├── assets/                 # Images, CSS, JS
 │   ├── images/product/     # Product images
 │   └── screenshots/        # Project screenshots
 ├── includes/               # Reusable includes
 ├── uploads/                # File uploads
 ├── vendor/                 # Composer dependencies
 ├── about.php               # About page
 ├── add-to-cart.php         # Add to cart functionality
 ├── admin-dashboard.php     # Admin dashboard
 ├── admin-login.php         # Admin login
 ├── admin-logout.php        # Admin logout
 ├── cart.php                # Cart page
 ├── categories.php          # Categories page
 ├── checkout.php            # Checkout flow
 ├── conntection.php         # DB connection (use config.php locally)
 ├── customers.php           # Customer listing
 ├── delete-*.php            # Delete operations (admin)
 ├── index.php               # Homepage
 ├── login.php               # User login
 ├── logout.php              # Logout
 ├── order_manage.php        # Order management
 ├── place-order.php         # Place order
 ├── product-details.php     # Product detail page
 ├── products.php            # Products listing
 ├── report_export.php       # Export reports
 ├── shop.php                # Shop page
 ├── update-*.php            # Update operations
 ├── README.md               # Project documentation
 └── LICENSE                 # License file

📜 License

MIT License

MIT License

Copyright (c) 2025 Muhammad Mubeen

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.

🙌 Author

Muhammad Mubeen

💼 LinkedIn: Muhammad Mubeen

📧 Email: mubi1477@gmail.com


---

⚡ Yeh **full polished README.md** hai — tum bas isse **copy karke apne repo me paste** kar do.  

👉 Kya tum chahte ho ke main tumhare liye **`.gitignore` file ka ready content** bhi bana du (jo `config.php`, `vendor/`, `uploads/` ko ignore kare)?

You said:
this is your response Samajh gaya bhai 🙌 tum keh rahe ho ke jo README.md main ne diya tha wo tumhe **incomplete lag raha hai / fully ready-made nahin lag raha**.

Chalo main tumhare liye ek **super-polished, fully ready, professional README.md** bana deta hoon jo:

* ⚡ Hero section (project intro + badges)
* 📖 Problem statement
* ✨ Features (customer + admin)
* 🛠 Tech stack
* ⚙️ Installation guide (step by step)
* 📸 Screenshots section (ready placeholders)
* 📂 Project structure diagram
* 📜 License (MIT full text)
* 🙌 Author info

Yani **sab kuch ek hi jagah**, tumhe sirf copy–paste karna hai.

---

## 🚀 Final Complete README.md


`markdown
# 🌟 Gold Glow Cosmetic Website

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)]()
[![MySQL](https://img.shields.io/badge/MySQL-Database-orange)]()
[![Bootstrap](https://img.shields.io/badge/Bootstrap-Frontend-purple)]()
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A full-stack **PHP + MySQL** eCommerce-style web application for a cosmetic and imitation jewelry business.  
Customers can browse products, add to cart, checkout, and place orders.  
Admins can manage products, categories, customers, and generate reports.  

---

## 📖 Problem Statement
Jenny runs a cosmetics & imitation jewelry business from home.  
With growing customers, she needs a **website** to:  

- Show products by category  
- Allow customers to order and provide details (name, address, phone, DOB, etc.)  
- Search products by name  
- Maintain a customer database  

**Admin requirements:**  
- Manage categories & products  
- Manage customers & orders  
- Backup database  
- Generate reports (Top 10 products, Top 10 customers)  

---

## ✨ Features

### 🛒 Customer
- Browse products by category  
- Add products to cart  
- Checkout and place orders  
- Provide personal details (address, phone, DOB, remarks)  
- Search products by name  

### 🛠️ Admin
- Secure login/logout  
- Dashboard with product & order management  
- Add / update / delete products, categories, customers  
- Export reports (best selling products, top customers)  
- Backup database  

---

## 🛠 Tech Stack
- **Frontend:** HTML, CSS, Bootstrap, JavaScript  
- **Backend:** PHP (procedural)  
- **Database:** MySQL  
- **Server:** Apache (XAMPP/LAMP)  
- **Dependencies:** Composer (vendor folder included)  

---

## ⚙️ Installation Guide

### 1. Clone Repository
bash
git clone https://github.com/mubeen-2007/gold-glow-cosmetic.git
cd gold-glow-cosmetic

`

### 2. Setup Database

* Open phpMyAdmin → Create a new database (e.g., `goldglow_db`)
* Import the SQL file:

  SQL_backup/your_database.sql
  
### 3. Configure Database Connection

* Copy `conntection.php` → rename to `config.php` (or update existing)
* Add your DB credentials:
php
<?php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "goldglow_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

*(Important: Add `config.php` to `.gitignore` so real passwords are not pushed to GitHub.)*

### 4. Run Project

* Move the project folder into your XAMPP `htdocs/` directory
* Start Apache & MySQL in XAMPP Control Panel
* Visit in browser:
  👉 [http://localhost/gold-glow-cosmetic](http://localhost/gold-glow-cosmetic)

---

## 📸 Screenshots

Save screenshots in `assets/screenshots/` folder and link them here:

### Homepage

![Homepage](assets/screenshots/homepage.png)

### Product Details

![Product](assets/screenshots/product.png)

### Cart / Checkout

![Cart](assets/screenshots/cart.png)

### Admin Dashboard

![Admin Dashboard](assets/screenshots/admin.png)

---

## 📂 Project Structure

gold-glow-cosmetic/
 ├── Dashboard/              # Admin-related files
 ├── SQL_backup/             # Database dump (SQL file)
 ├── assets/                 # Images, CSS, JS
 │   ├── images/product/     # Product images
 │   └── screenshots/        # Project screenshots
 ├── includes/               # Reusable includes
 ├── uploads/                # File uploads
 ├── vendor/                 # Composer dependencies
 ├── about.php               # About page
 ├── add-to-cart.php         # Add to cart functionality
 ├── admin-dashboard.php     # Admin dashboard
 ├── admin-login.php         # Admin login
 ├── admin-logout.php        # Admin logout
 ├── cart.php                # Cart page
 ├── categories.php          # Categories page
 ├── checkout.php            # Checkout flow
 ├── conntection.php         # DB connection (use config.php locally)
 ├── customers.php           # Customer listing
 ├── delete-*.php            # Delete operations (admin)
 ├── index.php               # Homepage
 ├── login.php               # User login
 ├── logout.php              # Logout
 ├── order_manage.php        # Order management
 ├── place-order.php         # Place order
 ├── product-details.php     # Product detail page
 ├── products.php            # Products listing
 ├── report_export.php       # Export reports
 ├── shop.php                # Shop page
 ├── update-*.php            # Update operations
 ├── README.md               # Project documentation
 └── LICENSE                 # License file

---

## 📜 License

MIT License

MIT License

Copyright (c) 2025 Muhammad Mubeen

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.

---

## 🙌 Author

**Muhammad Mubeen**

* 💼 LinkedIn: [Muhammad Mubeen](https://www.linkedin.com/in/muhammad-mubeen-a9a41a352)
* 📧 Email: [mubi1477@gmail.com](mailto:mubi1477@gmail.com)


---