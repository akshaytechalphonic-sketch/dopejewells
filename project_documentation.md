# Ecommerce Platform Documentation

## 1. Project Overview
This project is a full-fledged, multi-vendor e-commerce platform backend built with **Laravel 12** and **Bootstrap 5.3**. It supports multi-guard authentication for three distinct user types:
- **Admin**: Platform managers with full access.
- **Seller (Vendor)**: Store owners managing their products, inventory, and orders.
- **Buyer (Customer)**: End-users browsing products, adding to cart, and placing orders.

The UI is built with raw Blade templates styled with Bootstrap 5.3, supporting responsive design and light/dark mode toggling.

---

## 2. Database Entities & Relationships

The database is built on **MySQL** with the following core entities. All primary keys (`id`) are `BIGINT UNSIGNED AUTO_INCREMENT`.

### 2.1 Core Entities

| Entity | Description | Foreign Keys |
|---|---|---|
| **Vendors** | Store owners / sellers | - |
| **Brands** | Product brands | - |
| **Categories** | Product categories | `parent_category_id` -> `categories.id`, `slug` (unique) |
| **Products** | Base products sold by vendors | `vendor_id` -> `vendors.id`, `brand_id` -> `brands.id`, `slug` (unique) |
| **Product Variants** | Specific variations (SKU, price, stock) | `product_id` -> `products.id` |
| **Product Categories** | Pivot table for products and categories | `product_id`, `category_id` |
| **Product Galleries** | Base product images | `product_id` -> `products.id` |
| **Variant Galleries** | Variant-specific images | `variant_id` -> `product_variants.id` |
| **Tags** | Flexible labels for products and categories | `slug` (unique) |
| **Category Tag** | Pivot table for categories and tags | `category_id`, `tag_id` |
| **Product Tag** | Pivot table for products and tags | `product_id`, `tag_id` |

### 2.2 Customer & Cart

| Entity | Description | Foreign Keys |
|---|---|---|
| **Customers** | Registered buyers | - |
| **Addresses** | Shipping/Billing addresses | `customer_id` -> `customers.id` |
| **Shopping Carts** | Active carts for customers | `customer_id` -> `customers.id` |
| **Cart Items** | Items inside a shopping cart | `cart_id` -> `shopping_carts.id`, `variant_id` -> `product_variants.id` |
| **Wishlists** | Customer product wishlists | `customer_id` -> `customers.id` |
| **Wishlist Items** | Items saved in a wishlist | `wishlist_id` -> `wishlists.id`, `product_id` -> `products.id` |

### 2.3 Orders & Fulfillment

| Entity | Description | Foreign Keys |
|---|---|---|
| **Orders** | Placed customer orders | `customer_id` -> `customers.id`, `shipping_address_id` -> `addresses.id` |
| **Order Items** | Line items in an order | `order_id` -> `orders.id`, `variant_id` -> `product_variants.id` |
| **Payments** | Payment transactions | `order_id` -> `orders.id` |
| **Shipments** | Fulfillment tracking | `order_id` -> `orders.id` |

### 2.4 Promotions & Attributes

| Entity | Description | Foreign Keys |
|---|---|---|
| **Promotions** | Discount codes and rules | - |
| **Order Promotions** | Pivot for applied discounts | `order_id` -> `orders.id`, `promotion_id` -> `promotions.id` |
| **Attributes** | Attribute types (e.g., Size, Material) | - |
| **Attribute Values** | Specific values (e.g., XL, Cotton) | `attribute_id` -> `attributes.id` |
| **Category Attributes** | Mapping attributes to categories | `category_id`, `attribute_id` |
| **Product Attribute Values** | Mapping variants to attribute values | `variant_id` -> `product_variants.id`, `attribute_value_id` -> `attribute_values.id` |

---

## 3. Web Endpoints (Multi-Guard UI)

The platform provides distinct web interfaces for different stakeholders, all utilizing Laravel's session-based authentication.

### 3.1 Admin & Seller Portal (Backend)
- `GET /admin/login` - Unified login view for Admins and Sellers (uses `admin` or `seller` guards).
- `POST /admin/login` - Authenticate and redirect based on user type.
- `GET /admin/dashboard` - Main metrics and recent orders.
- `CRUD /admin/products`, `/admin/categories`, etc.

### 3.2 Buyer Frontend (Customer UI)
A dedicated frontend experience using the same layout as the public site, powered by the `buyer` guard and `Customer` model.

**Authentication & Account**
- `GET /login` - Premium customer login view.
- `GET /register` - Customer registration with immediate login.
- `POST /logout` - Terminate customer session and redirect to home.
- `GET /account/dashboard` - Customer overview with recent orders and quick stats.
- `GET /account/profile` - Profile management (Name, Phone, Password).
- `GET /account/addresses` - Manage shipping and billing addresses (CRUD).
- `GET /wishlist` - View favorite products (Persistent list).
- `POST /wishlist/toggle` - AJAX toggle for wishlist heart icons.

**Shopping Experience**
- `GET /` - Homepage with featured products and categories.
- `GET /products` - Advanced product listing with dynamic filtering.
- `GET /products/{id}` - Detailed product view with variant selections.
- `GET /cart` - Interactive shopping cart with quantity controls and item removal.
- `POST /cart/add` - Add specific variant to cart (handles both guest and logged-in users).
- `POST /cart/update` - AJAX/Interactive quantity increment/decrement.
- `POST /cart/remove` - Interactive item deletion from cart.

---

## 4. Key Functional Logic

### 4.1 Guest Cart & Transfer Logic
The platform supports a seamless shopping experience for unauthenticated users:
- **Guest Cart**: If a user is not logged in, a temporary "Guest Customer" record is created and stored in the session.
- **Cart Transfer**: Upon successful login or registration, the system automatically migrates all items from the guest cart to the permanent customer's account, ensuring no loss of selected items.

### 4.2 Variant Management
Products are structured as a base `Product` with multiple `ProductVariants`. 
- **Attributes**: Variants are linked to specific attribute values (e.g., Size: M, Color: Blue).
- **Inventory/Pricing**: Each variant maintains its own SKU, price, and stock levels.
- **Galleries**: Supports both base product galleries and variant-specific image galleries.

---

## 5. API Endpoints (Frontend Consumer API)

These JSON endpoints power external consumer applications. Prefix all with `/api/v1/`.

### Catalog (Public)
- `GET /products` - Browse all active products (paginated, with filters).
- `GET /products/{id}` - Fetch single product with variants, options, and gallery.
- `GET /categories` - Fetch category tree.

### Customer Auth (Sanctum)
- `POST /auth/register` - Create customer account.
- `POST /auth/login` - Authenticate customer (issues Sanctum token).
- `POST /auth/logout` - Revoke token.

### Cart & Checkout (Protected)
- `GET /cart` - Fetch active cart and items.
- `POST /cart/items` - Add variant to cart.
- `PUT /cart/items/{id}` - Update item quantity.
- `DELETE /cart/items/{id}` - Remove item from cart.

### Wishlist (Protected)
- `GET /wishlist` - Fetch customer wishlist.
- `POST /wishlist/toggle` - Toggle product in wishlist.

---

## 6. Return & Refund Management System

This system handles the end-to-end lifecycle of customer return and replacement requests, including reverse logistics and automated financial settlement.

### 6.1 Data Entities

| Entity | Description | Foreign Keys |
|---|---|---|
| **Return Requests** | Master record for a return/replacement claim | `order_id`, `customer_id`, `vendor_id`, `reason_id`, `order_item_id` |
| **Return Request Items** | Specific product variants included in the return | `return_request_id`, `variant_id` |
| **Return Status History** | Audit trail of all status transitions | `return_request_id`, `updated_by` (admin/vendor/system) |
| **Return Shipments** | Reverse logistics tracking for pickups | `return_request_id`, `logistic_type` (manual/api) |
| **Refund Transactions** | Successful refund settlements | `return_request_id`, `customer_id` |

### 6.2 Return Lifecycle (States)

1.  **Requested**: The customer submits a claim from their dashboard.
2.  **Approved**: The vendor accepts the claim. Automations:
    *   Creates a `ReturnShipment` with a unique `RP-` tracking number.
    *   Updates `OrderItem` status to `returned`.
    *   Recalculates `SubOrder` and `Master Order` status to `returned`.
3.  **Received**: The vendor marks the item as physically received at the warehouse.
4.  **QC Processed**:
    *   **Pass**: Leads to **Settlement**.
    *   **Fail**: Leads to **Rejected** state.
5.  **Settled**:
    *   **Refund type**: Creates a `RefundTransaction` and updates item to `refunded`.
    *   **Replacement type**: Generates a new `Order` and `SubOrder` (prefixed `REPL-`) with ₹0 pricing.
6.  **Rejected**: The claim is denied (either initially or after QC fail). `OrderItem` status reverts to `delivered`.

### 6.3 Technical Implementation

-   **ReturnService**: The core logic engine. Handles atomic operations using DB transactions.
-   **Status Propagation**: Integrated with `OrderServices` to ensure parent orders correctly reflect return progress.
-   **Vendor Dashboard**: An action-oriented interface with contextual panels that evolve based on the current return status.
-   **Multi-Role Audit**: All status changes are attributed to the specific actor (Admin, Vendor, or System) in the history logs.
