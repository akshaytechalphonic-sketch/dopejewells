# Agent Task: Convert Multi-Vendor Laravel System to Single Vendor

## 📌 Project Overview
This project is an existing **Laravel-based eCommerce platform** built on a **multi-vendor architecture**.

- Backend: Laravel (Admin + Vendor roles)
- Frontend: Blade templates
- Database: MySQL (existing production data available)

---

## 🎯 Objective
Convert the system into a **single-vendor (admin-only)** platform while:
- Preserving existing database data
- Avoiding major structural rewrites
- Keeping functionality stable

---

## 🔧 Scope of Work

### 1. Remove Vendor System
- Remove vendor authentication (login/register)
- Remove vendor middleware and guards
- Delete or disable vendor routes
- Remove vendor dashboard and related UI

---

### 2. Admin as Sole Vendor
- Assign all products to a single admin
- Replace `vendor_id` / `seller_id` with admin ownership
- Ensure all existing products are mapped to admin

---

### 3. Database Refactoring (Safe Migration)
- Do NOT delete existing data
- Update all `vendor_id` fields to default admin ID
- Update relationships:
  - `products.vendor_id → admin_id`
  - `orders.vendor_id → admin_id`
- Maintain referential integrity
- Modify foreign keys only if necessary

---

### 4. Order Flow Update

#### Current Flow:
User → Order → Vendor → Vendor Action

#### New Flow:
User → Order → Admin → Admin Action

#### Required Changes:
- Orders should appear directly in admin panel
- Admin can:
  - View all orders
  - Update order status:
    - Pending
    - Confirmed
    - Shipped
    - Delivered
    - Cancelled
- Remove vendor-based order assignment logic

---

### 5. Product Management
- Admin can:
  - Create products
  - Update products
  - Delete products
- Remove vendor-specific filtering and ownership checks

---

### 6. Admin Dashboard Update
- Display:
  - Total orders
  - Total revenue
  - Total products
- Remove vendor-specific analytics and widgets

---

### 7. Frontend Changes
- Remove:
  - Vendor profile pages
  - Vendor shop pages
  - “Sold by Vendor” labels
- Convert UI into a single-brand storefront

---

### 8. Authentication Changes
- Only admin authentication should remain
- Remove vendor guard from `config/auth.php`
- Ensure all protected routes use admin guard

---

### 9. Code Refactoring

#### Remove vendor conditions like:
```php
if (auth('vendor')->check())