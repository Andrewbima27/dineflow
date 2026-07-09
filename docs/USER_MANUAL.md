# 📖 DineFlow User Manual

## Overview

DineFlow is a web-based food marketplace application that connects buyers and sellers through a single integrated platform. The system provides three user roles:

- Buyer
- Seller
- Admin

Each role has different permissions and features.

---

# Buyer Guide

## Register

1. Open the website.
2. Click **Register**.
3. Fill in:
   - Name
   - Email
   - Password
   - Confirm Password
4. Select **Buyer**.
5. Click **Create Account**.
6. Enter the OTP sent to your email.

---

## Login

1. Open Login page.
2. Enter email and password.
3. Click Login.
4. Enter Email OTP.
5. You will be redirected to the Home page.

---

## Browse Products

Buyer can:

- Browse all foods
- Search products
- Filter by category
- View product details
- View ratings
- View reviews

---

## Wishlist

Buyer can:

- Add product to wishlist
- Remove wishlist
- Add wishlist product directly into cart

---

## Shopping Cart

Buyer can:

- Add product
- Increase quantity
- Decrease quantity
- Remove product
- View total price

---

## Checkout

Buyer fills:

- Recipient Name
- Phone Number
- Shipping Address
- Notes
- Shipping Method
- Payment Method

Then click **Place Order**.

---

## Payment

If using Bank Transfer:

1. Open My Orders.
2. Upload payment proof.
3. Wait for admin verification.

If using Cash On Delivery:

No payment proof is required.

---

## Order Tracking

Buyer can monitor:

- Pending
- Processed
- Shipped
- Delivered

---

## Review Product

Reviews are available only after:

- Order status is Delivered.
- Product has not been reviewed before.

Buyer can:

- Give rating
- Write review
- Upload review images

---

# Seller Guide

## Register

Register as Seller.

The account requires Admin verification before access is granted.

---

## Seller Dashboard

Seller can monitor:

- Total Products
- Active Products
- Out of Stock Products

---

## Product Management

Seller can:

- Create Product
- Edit Product
- Delete Product

Product image can be added by:

- Upload Image

OR

- Image URL

Only one image source may be used.

---

## Incoming Orders

Seller can:

- View customer orders
- View payment status
- Update order status

Order status:

- Pending
- Processed
- Shipped
- Delivered

---

# Admin Guide

## Dashboard

Admin Dashboard displays:

- Total Users
- Sellers
- Buyers
- Products
- Orders
- Revenue
- Monthly Revenue Chart
- Recent Orders
- Recent Users
- Top Products

---

## Seller Verification

Admin can:

- Approve seller registration
- Reject seller registration

Only approved sellers can access Seller Dashboard.

---

## Product Moderation

Admin can:

- Activate product
- Deactivate product
- Delete product

---

## Payment Verification

Admin can:

- View uploaded payment proof
- Accept payment
- Reject payment

---

## User Management

Admin can:

- Suspend account
- Activate account

Suspended users cannot log in.

---

# Security Features

The system implements:

- Password Hashing
- Email OTP Authentication
- Role Based Access Control
- Middleware Authorization
- CSRF Protection
- Form Validation
- Secure File Upload Validation
- Seller Verification Workflow
- Account Suspension

---

# User Roles

| Role | Access |
|------|--------|
| Buyer | Shopping Features |
| Seller | Product & Order Management |
| Admin | Marketplace Management |

---

# Supported Browsers

Recommended browsers:

- Google Chrome
- Microsoft Edge
- Mozilla Firefox

---

# Responsive Design

The application supports:

- Desktop
- Tablet
- Mobile

---

# Troubleshooting

## OTP not received

- Check Spam folder.
- Wait approximately one minute before requesting another OTP.

---

## Seller cannot login

Possible causes:

- Account has not been verified by Admin.
- Account has been suspended.

---

## Payment rejected

Buyer should upload a new payment proof from the My Orders page.

---

## Cannot review product

Review is available only after the order has been marked as Delivered.

---

# Contact

DineFlow Marketplace

Educational Project

Faculty of Computer Science
