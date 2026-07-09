# 🍽️ DineFlow

> Modern Food Marketplace Website built with Laravel 11.

DineFlow is a web-based food marketplace platform that connects buyers and sellers in one integrated system. The application provides a modern shopping experience with secure authentication, product management, online ordering, payment verification, customer reviews, and an administration dashboard.

---

## ✨ Features

### 👤 Buyer

- User Registration & Login
- Email OTP Authentication
- Browse Products
- Search & Category Filter
- Wishlist
- Shopping Cart
- Checkout
- Upload Payment Proof
- Order History
- Invoice
- Product Reviews & Ratings
- Responsive Interface

---

### 🛍 Seller

- Seller Registration
- Admin Verification
- Seller Dashboard
- Product CRUD
- Image Upload / URL
- Incoming Orders
- Order Status Management
- Sales Statistics

---

### 🛡 Admin

- Dashboard Analytics
- User Management
- Seller Verification
- Product Moderation
- Payment Verification
- Order Monitoring
- Revenue Analytics

---

## 🔐 Security Features

- Password Hashing (Laravel Hash)
- Email OTP Authentication
- CSRF Protection
- Form Validation
- Role-Based Access Control (RBAC)
- Authorization Middleware
- Suspended Account Protection
- Seller Approval Workflow
- Secure File Upload Validation

---

## 🛠 Tech Stack

### Backend

- Laravel 11
- PHP 8.3
- MySQL

### Frontend

- Blade Template Engine
- Tailwind CSS
- JavaScript (ES6)
- Alpine.js
- AJAX (Fetch API)

### Libraries

- SweetAlert2
- Anime.js
- Swiper.js
- Lucide Icons
- Auto Animate
- Lenis Smooth Scroll
- Chart.js

---

## 🗄 Database

Main Tables

- users
- categories
- products
- orders
- order_items
- payments
- reviews
- wishlists
- carts
- cart_items

---

## 📷 Main Modules

- Authentication
- Product Management
- Shopping Cart
- Wishlist
- Checkout
- Payment Verification
- Reviews
- Dashboard Analytics
- Order Management

---

## 🚀 Installation

Clone repository

```bash
git clone https://github.com/your-username/dineflow.git
```

Go to project

```bash
cd dineflow
```

Install dependencies

```bash
composer install
npm install
```

Copy environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure database inside

```
.env
```

Run migration

```bash
php artisan migrate --seed
```

Create storage link

```bash
php artisan storage:link
```

Run Vite

```bash
npm run dev
```

Start server

```bash
php artisan serve
```

---

## 📁 Project Structure

```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
vendor/
```

---

## 👥 User Roles

| Role | Description |
|------|-------------|
| Admin | Manage marketplace |
| Seller | Manage products & orders |
| Buyer | Purchase products |

---

## 📈 System Workflow

Buyer
↓
Browse Products
↓
Add to Cart
↓
Checkout
↓
Upload Payment Proof
↓
Admin Verification
↓
Seller Processes Order
↓
Delivered
↓
Review Product

---

## 🌐 Live Demo

Website

https://dineflow.my.id

---

## 👨‍💻 Author

**Muhammad Andrew Bima**

Student Project

Faculty of Computer Science

---

## 📄 License

This project was developed for educational purposes.
