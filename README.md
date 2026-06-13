# My Pokemon Collectibles Shop System

A PHP + MySQL web-based shop management system built progressively across four assignments (PT1–PT4).

## Project Structure

```
shop_system/
├── myPT1/   # Static HTML tables — Products, Customers, Staffs, Orders, Invoice
├── myPT2/   # Dynamic PHP + MySQL — CRUD operations added
├── myPT3/   # Bootstrap UI — Responsive design with Bootstrap 3
└── myPT4/   # Login & Auth — Session-based login, role-based access (Admin/Staff)
```
## Screenshots

<p align="center">
  <img src="images/page_2.png" width="80%">
  <br><em>Product Details Page</em>
</p>

<p align="center">
  <img src="images/page_1.png" width="80%">
  <br><em>Create Order Page</em>
</p>

<p align="center">
  <img src="images/page_3.png" width="80%">
  <br><em>Create Staff Page</em>
</p>

<p align="center">
  <img src="images/page_4.png" width="80%">
  <br><em>Create Product Page</em>
</p>

### Feature Progression

| Feature | PT1 | PT2 | PT3 | PT4 |
|---|:---:|:---:|:---:|:---:|
| Products listing | ✅ | ✅ | ✅ | ✅ |
| Customers management | ✅ | ✅ | ✅ | ✅ |
| Staffs management | ✅ | ✅ | ✅ | ✅ |
| Orders & Invoice | ✅ | ✅ | ✅ | ✅ |
| MySQL database (PDO) | ❌ | ✅ | ✅ | ✅ |
| CRUD operations | ❌ | ✅ | ✅ | ✅ |
| Bootstrap 3 UI | ❌ | ❌ | ✅ | ✅ |
| Login / Logout | ❌ | ❌ | ❌ | ✅ |
| Role-based access (Admin/Staff) | ❌ | ❌ | ❌ | ✅ |

## Requirements

- PHP 7.4 or newer
- MySQL 5.7 or newer
- A local server such as [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/)

## Setup

**1. Clone the repository**
```bash
git clone https://github.com/<your-username>/shop_system.git
```

**2. Configure the database**

Open `myPT2/database.php` (or `myPT3/`, `myPT4/`) and fill in your own MySQL credentials:

```php
$servername = "localhost";
$username   = "your_db_username";
$password   = "your_db_password";
$dbname     = "your_db_name";
```

> ⚠️ Never commit real credentials to GitHub. The `database.php` files in this repo contain placeholder values only.

**3. Import the database**

Create a MySQL database and import your schema. Example table used:
- `tbl_products_XXXXXX`
- `tbl_customers_XXXXXX`
- `tbl_staffs_XXXXXX`
- `tbl_orders_XXXXXX`
- `tbl_orders_details_XXXXXX`

**4. Place under your local server's web root**

For XAMPP, copy the folder to `C:/xampp/htdocs/shop_system/`

Then open in browser:
```
http://localhost/shop_system/myPT4/login.php
```

## Default Login (PT4)

Set up a staff account in the database with an MD5-hashed password.  
Admin accounts have access to Customers and Staffs management pages.

## Technologies Used

- PHP (PDO for database)
- MySQL
- Bootstrap 3
- HTML / CSS
- Session-based authentication (PT4)
