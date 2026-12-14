
# 💊 PharmaCare

### Online Pharmacy Management System

PharmaCare is a web-based pharmacy management system developed using Laravel. It provides customers with an easy way to browse healthcare products, manage their shopping carts, place orders, and write product reviews.

The system also includes an administration interface for managing products, categories, brands, inventory, and customer orders.

---

## 📌 Project Overview

PharmaCare aims to simplify the online pharmacy shopping experience while providing administrators with tools to manage the store efficiently.

The application supports two main roles:

- **Customer:** Browse products, add products to favorites and cart, place orders, and submit reviews.
- **Administrator:** Manage products, categories, brands, inventory, and customer orders through an admin dashboard.

---

## ✨ Features

### 👤 Authentication and User Management
- User registration and login.
- Role-based access control (Customer / Admin).
- User profile management.
- Secure logout.

### 🛍️ Product Management
- Browse available products.
- Search products by name.
- Filter by category and brand.
- Sort products by price and name.
- View detailed product information.
- Product image uploads.
- Admin product creation, editing, and deletion.
- Stock management.

### 📂 Categories and Brands
- Browse product categories.
- Browse product brands.
- View products by category or brand.
- Admin management of categories and brands.
- Prevent deletion when related products exist.

### 🛒 Shopping Cart
- Add products to the cart.
- Update product quantities.
- Remove products from the cart.
- Clear the cart.
- Validate product availability and stock.

### ❤️ Favorites
- Add products to favorites.
- Remove products from favorites.
- Browse favorite products.

### ⭐ Reviews and Ratings
- Submit product ratings (1–5 stars).
- Write product comments.
- Display average ratings.
- Prevent users from reviewing the same product more than once.
- Delete personal reviews.

### 📦 Order Management
- Checkout with a delivery address.
- Automatic order total calculation.
- Automatic stock reduction after checkout.
- View personal orders and order details.
- Admin order management and status updates.
- Restore stock when an order is cancelled.

### 📊 Admin Dashboard
- View store statistics.
- Manage products, categories, and brands.
- View and manage customer orders.
- Update order statuses.

---

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2 | Backend programming |
| Laravel 12 | PHP framework |
| MySQL / MariaDB | Database |
| Blade | Template engine |
| HTML5 | Page structure |
| Tailwind CSS | Styling |
| JavaScript | Frontend interactions |
| Alpine.js | Interactive components |
| Vite | Asset compilation |
| Composer | PHP dependency management |
| NPM | Frontend dependency management |
| Git & GitHub | Version control |

---

## ⚙️ Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/M0UNIB/Pharmac_Care.git
```

### 2. Navigate to the project directory

```bash
cd Pharmac_Care
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Install frontend dependencies

```bash
npm install
```

### 5. Configure environment variables

Copy the example environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 6. Configure the database

Create a database named:

```text
pharmacare_db
```

Update your `.env` file with your database credentials.

Change the port and credentials according to your local MySQL/MariaDB configuration.

### 7. Run database migrations

```bash
php artisan migrate
```

If the project includes seeders, you can populate the database with:

```bash
php artisan db:seed
```

### 8. Create the storage link

```bash
php artisan storage:link
```

### 9. Compile frontend assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 10. Start the Laravel server

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

---

## 🔐 User Roles

| Role | Permissions |
|---|---|
| Customer | Browse products, manage cart and favorites, checkout, review products, manage profile |
| Administrator | Access admin dashboard and manage products, categories, brands, inventory, and orders |

An administrator account must be assigned the `admin` role in the database.

---

## 📁 Project Structure

```text
PharmaCare/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   └── storage/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── package.json
```

---

## 🔒 Security and Data Integrity

- Authentication and authorization.
- Role-based access restrictions.
- CSRF protection.
- Server-side validation.
- Database transactions during checkout.
- Stock validation before purchasing.
- Protection against unauthorized order modifications.
- Prevention of invalid deletion of related records.

---

## 🚀 Future Improvements

- Online payment integration.
- Email notifications for orders.
- Order tracking.
- Advanced sales reports.
- Product recommendations.
- Improved administration analytics.

---

## 👨‍💻 Authors

**PharmaCare Development Team**

Developed as an academic project by Mounib AZZAZ. 

---

## 📄 License

This project was developed for educational purposes.
