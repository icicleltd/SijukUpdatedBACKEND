# Restaurant Management System - Technical Documentation

## Project Overview

A comprehensive restaurant management system integrated into a travel super application. The system allows managing multiple restaurants with complete operational features including inventory, food items, table bookings, orders, staff, and POS.

---

## User Roles & Permissions

### 1. Super Admin

- ✅ Full system access
- ✅ Create and manage restaurants
- ✅ Auto-create restaurant owner accounts
- ✅ View all restaurants and analytics
- ✅ System-wide settings management

### 2. Restaurant Owner

- ✅ Full access to their restaurant(s)
- ✅ Manage food items and menu
- ✅ Manage inventory and stock
- ✅ Manage tables and bookings
- ✅ View and manage all orders
- ✅ Create and assign staff accounts
- ✅ View restaurant analytics and reports
- ✅ Configure restaurant settings

### 3. Staff

- ✅ Access to specific restaurant only
- ✅ View inventory (read-only)
- ✅ Access POS system
- ✅ Create and manage orders
- ✅ View assigned tables
- ✅ Basic dashboard view
- ❌ Cannot manage staff or settings

---

## System Features

### 🏢 Restaurant Management

**Status:** ⬜ Not Started

#### Features:

- [ ] Create restaurant with details (name, address, contact, logo)
- [ ] Auto-generate restaurant owner account
- [ ] Edit restaurant information
- [ ] View restaurant list (Super Admin)
- [ ] Restaurant settings and configurations
- [ ] Multi-restaurant support

#### Database Tables:

- `restaurants` - Main restaurant information
- `restaurant_settings` - Restaurant-specific settings

---

### 🍕 Food Items Management

**Status:** ⬜ Not Started

#### Features:

- [ ] CRUD operations for food items
- [ ] Categories (Appetizers, Main Course, Desserts, Beverages, etc.)
- [ ] Item details (name, description, price, image)
- [ ] Item availability toggle
- [ ] Item variants (size, add-ons)
- [ ] Recipe ingredients tracking
- [ ] Nutrition information (optional)

#### Database Tables:

- `food_categories` - Food categories
- `food_items` - Food item details
- `food_item_variants` - Item variations (size, type)
- `food_item_images` - Multiple images per item

---

### 📦 Inventory Management

**Status:** ⬜ Not Started

#### Features:

- [ ] Add inventory items (ingredients, supplies)
- [ ] Track stock levels
- [ ] Low stock alerts
- [ ] Stock in/out transactions
- [ ] Supplier management
- [ ] Purchase orders
- [ ] Stock reports and analytics
- [ ] Expiration date tracking

#### Database Tables:

- `inventory_items` - Inventory master data
- `inventory_transactions` - Stock movements
- `suppliers` - Supplier information
- `purchase_orders` - Purchase order tracking

---

### 🪑 Table Management & Booking

**Status:** ⬜ Not Started

#### Features:

- [ ] Define tables (number, capacity, location)
- [ ] Table status (available, occupied, reserved)
- [ ] Online table booking system
- [ ] Booking management (confirm, cancel)
- [ ] Table assignment to orders
- [ ] Floor plan view
- [ ] Booking calendar

#### Database Tables:

- `tables` - Table definitions
- `table_bookings` - Reservation records
- `table_areas` - Restaurant areas/sections

---

### 📋 Order Management

**Status:** ⬜ Not Started

#### Features:

- [ ] Create orders (dine-in, takeaway, delivery)
- [ ] Add items to order
- [ ] Order status tracking (pending, preparing, ready, served, completed)
- [ ] Order modifications
- [ ] Split bills
- [ ] Order history
- [ ] Kitchen display system (KDS)
- [ ] Order notifications

#### Database Tables:

- `orders` - Order master
- `order_items` - Order line items
- `order_status_history` - Status change tracking

---

### 💳 Point of Sale (POS)

**Status:** ⬜ Not Started

#### Features:

- [ ] Quick order creation interface
- [ ] Menu item selection
- [ ] Table assignment
- [ ] Order customization
- [ ] Multiple payment methods (cash, card, digital)
- [ ] Split payment
- [ ] Receipt generation
- [ ] Discount application
- [ ] Tax calculation
- [ ] Tip handling
- [ ] Refund management

#### Database Tables:

- `payments` - Payment records
- `payment_methods` - Available payment options
- `transactions` - Financial transactions
- `receipts` - Receipt data

---

### 👥 Staff Management

**Status:** ⬜ Not Started

#### Features:

- [ ] Create staff accounts
- [ ] Assign staff to restaurant
- [ ] Role assignment
- [ ] Staff shifts management
- [ ] Performance tracking
- [ ] Staff activity logs
- [ ] Commission tracking (optional)

#### Database Tables:

- `staff_assignments` - Staff-restaurant relationship
- `staff_shifts` - Work schedule
- `staff_activities` - Activity logging

---

### 📊 Dashboard & Analytics

**Status:** ⬜ Not Started

#### Features:

- [ ] Revenue overview (daily, weekly, monthly)
- [ ] Order statistics
- [ ] Top-selling items
- [ ] Inventory status
- [ ] Table occupancy rate
- [ ] Staff performance
- [ ] Customer analytics
- [ ] Real-time order tracking
- [ ] Sales reports
- [ ] Profit/loss reports

#### Components:

- [ ] Dashboard widgets
- [ ] Charts and graphs
- [ ] Quick action buttons
- [ ] Real-time updates
- [ ] Export reports (PDF, Excel)

---

## Database Schema

### Core Tables

#### `restaurants`

```sql
- id (bigint, PK)
- name (string)
- slug (string, unique)
- description (text, nullable)
- email (string)
- phone (string)
- address (text)
- city (string)
- state (string)
- country (string)
- postal_code (string)
- latitude (decimal, nullable)
- longitude (decimal, nullable)
- logo (string, nullable)
- cover_image (string, nullable)
- owner_id (bigint, FK -> users)
- status (enum: active, inactive, suspended)
- opening_time (time, nullable)
- closing_time (time, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `food_categories`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- name (string)
- slug (string)
- description (text, nullable)
- image (string, nullable)
- sort_order (integer, default 0)
- is_active (boolean, default true)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `food_items`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- category_id (bigint, FK -> food_categories)
- name (string)
- slug (string)
- description (text, nullable)
- price (decimal)
- cost_price (decimal, nullable)
- image (string, nullable)
- preparation_time (integer, nullable) // minutes
- calories (integer, nullable)
- is_available (boolean, default true)
- is_featured (boolean, default false)
- is_vegetarian (boolean, default false)
- is_vegan (boolean, default false)
- spice_level (enum: none, mild, medium, hot, extra_hot, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `inventory_items`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- name (string)
- sku (string, unique)
- unit (string) // kg, liter, piece, etc.
- current_stock (decimal)
- minimum_stock (decimal)
- maximum_stock (decimal, nullable)
- unit_price (decimal)
- supplier_id (bigint, FK -> suppliers, nullable)
- expiry_date (date, nullable)
- location (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `inventory_transactions`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- inventory_item_id (bigint, FK -> inventory_items)
- transaction_type (enum: in, out, adjustment)
- quantity (decimal)
- unit_price (decimal, nullable)
- total_amount (decimal, nullable)
- reference_type (string, nullable) // Order, PurchaseOrder, etc.
- reference_id (bigint, nullable)
- notes (text, nullable)
- created_by (bigint, FK -> users)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `tables`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- table_number (string)
- capacity (integer)
- area (string, nullable) // Indoor, Outdoor, VIP, etc.
- status (enum: available, occupied, reserved, maintenance)
- qr_code (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `table_bookings`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- table_id (bigint, FK -> tables)
- customer_name (string)
- customer_email (string, nullable)
- customer_phone (string)
- guest_count (integer)
- booking_date (date)
- booking_time (time)
- duration (integer) // minutes
- status (enum: pending, confirmed, seated, completed, cancelled, no_show)
- special_requests (text, nullable)
- created_by (bigint, FK -> users, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `orders`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- order_number (string, unique)
- order_type (enum: dine_in, takeaway, delivery)
- table_id (bigint, FK -> tables, nullable)
- customer_name (string, nullable)
- customer_phone (string, nullable)
- status (enum: pending, confirmed, preparing, ready, served, completed, cancelled)
- subtotal (decimal)
- tax_amount (decimal)
- discount_amount (decimal, default 0)
- tip_amount (decimal, default 0)
- total_amount (decimal)
- payment_status (enum: unpaid, partial, paid, refunded)
- notes (text, nullable)
- created_by (bigint, FK -> users)
- served_by (bigint, FK -> users, nullable)
- created_at (timestamp)
- updated_at (timestamp)
- completed_at (timestamp, nullable)
```

#### `order_items`

```sql
- id (bigint, PK)
- order_id (bigint, FK -> orders)
- food_item_id (bigint, FK -> food_items)
- quantity (integer)
- unit_price (decimal)
- subtotal (decimal)
- special_instructions (text, nullable)
- status (enum: pending, preparing, ready, served, cancelled)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `payments`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- order_id (bigint, FK -> orders)
- payment_method (enum: cash, card, digital_wallet, bank_transfer)
- amount (decimal)
- transaction_id (string, nullable)
- status (enum: pending, completed, failed, refunded)
- paid_at (timestamp, nullable)
- created_by (bigint, FK -> users)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `staff_assignments`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- user_id (bigint, FK -> users)
- role (enum: manager, waiter, chef, cashier, delivery)
- is_active (boolean, default true)
- hired_date (date)
- hourly_rate (decimal, nullable)
- commission_rate (decimal, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### `suppliers`

```sql
- id (bigint, PK)
- restaurant_id (bigint, FK -> restaurants)
- name (string)
- contact_person (string, nullable)
- email (string, nullable)
- phone (string)
- address (text, nullable)
- notes (text, nullable)
- is_active (boolean, default true)
- created_at (timestamp)
- updated_at (timestamp)
```

---

## API Endpoints

### Restaurant Management

```
GET    /api/restaurants              - List all restaurants (Super Admin)
POST   /api/restaurants              - Create restaurant (Super Admin)
GET    /api/restaurants/{id}         - Get restaurant details
PUT    /api/restaurants/{id}         - Update restaurant
DELETE /api/restaurants/{id}         - Delete restaurant (Super Admin)
GET    /api/restaurants/{id}/stats   - Get restaurant statistics
```

### Food Items

```
GET    /api/restaurants/{id}/food-items         - List food items
POST   /api/restaurants/{id}/food-items         - Create food item
GET    /api/restaurants/{id}/food-items/{item}  - Get food item
PUT    /api/restaurants/{id}/food-items/{item}  - Update food item
DELETE /api/restaurants/{id}/food-items/{item}  - Delete food item
POST   /api/restaurants/{id}/food-items/{item}/toggle - Toggle availability
```

### Categories

```
GET    /api/restaurants/{id}/categories     - List categories
POST   /api/restaurants/{id}/categories     - Create category
PUT    /api/restaurants/{id}/categories/{cat} - Update category
DELETE /api/restaurants/{id}/categories/{cat} - Delete category
```

### Inventory

```
GET    /api/restaurants/{id}/inventory              - List inventory
POST   /api/restaurants/{id}/inventory              - Add inventory item
GET    /api/restaurants/{id}/inventory/{item}       - Get inventory item
PUT    /api/restaurants/{id}/inventory/{item}       - Update inventory item
DELETE /api/restaurants/{id}/inventory/{item}       - Delete inventory item
POST   /api/restaurants/{id}/inventory/transaction  - Record transaction
GET    /api/restaurants/{id}/inventory/low-stock    - Get low stock items
```

### Tables

```
GET    /api/restaurants/{id}/tables        - List tables
POST   /api/restaurants/{id}/tables        - Create table
PUT    /api/restaurants/{id}/tables/{table} - Update table
DELETE /api/restaurants/{id}/tables/{table} - Delete table
GET    /api/restaurants/{id}/tables/availability - Check availability
```

### Bookings

```
GET    /api/restaurants/{id}/bookings           - List bookings
POST   /api/restaurants/{id}/bookings           - Create booking
GET    /api/restaurants/{id}/bookings/{booking} - Get booking
PUT    /api/restaurants/{id}/bookings/{booking} - Update booking
DELETE /api/restaurants/{id}/bookings/{booking} - Cancel booking
POST   /api/restaurants/{id}/bookings/{booking}/confirm - Confirm booking
```

### Orders

```
GET    /api/restaurants/{id}/orders         - List orders
POST   /api/restaurants/{id}/orders         - Create order
GET    /api/restaurants/{id}/orders/{order} - Get order
PUT    /api/restaurants/{id}/orders/{order} - Update order
DELETE /api/restaurants/{id}/orders/{order} - Cancel order
POST   /api/restaurants/{id}/orders/{order}/status - Update status
GET    /api/restaurants/{id}/orders/active  - Get active orders
```

### POS

```
POST   /api/restaurants/{id}/pos/create-order  - Create POS order
POST   /api/restaurants/{id}/pos/checkout      - Process payment
POST   /api/restaurants/{id}/pos/print-receipt - Print receipt
GET    /api/restaurants/{id}/pos/menu          - Get POS menu
```

### Staff

```
GET    /api/restaurants/{id}/staff        - List staff
POST   /api/restaurants/{id}/staff        - Assign staff
PUT    /api/restaurants/{id}/staff/{user} - Update staff
DELETE /api/restaurants/{id}/staff/{user} - Remove staff
```

### Dashboard

```
GET    /api/restaurants/{id}/dashboard/overview - Dashboard overview
GET    /api/restaurants/{id}/dashboard/sales    - Sales analytics
GET    /api/restaurants/{id}/dashboard/orders   - Order statistics
GET    /api/restaurants/{id}/dashboard/inventory - Inventory status
GET    /api/restaurants/{id}/dashboard/revenue  - Revenue reports
```

---

## Implementation Plan

### Phase 1: Foundation (Days 1-2)

- [x] Create technical documentation
- [ ] Set up database migrations
- [ ] Create models with relationships
- [ ] Configure roles and permissions

### Phase 2: Core Features (Days 3-5)

- [ ] Restaurant management module
- [ ] Food items and categories
- [ ] Basic inventory management
- [ ] User authentication and authorization

### Phase 3: Operations (Days 6-8)

- [ ] Table management
- [ ] Order management system
- [ ] POS system basics
- [ ] Payment processing

### Phase 4: Advanced Features (Days 9-11)

- [ ] Advanced inventory with transactions
- [ ] Table booking system
- [ ] Staff management
- [ ] Kitchen display system

### Phase 5: Analytics & Polish (Days 12-14)

- [ ] Dashboard with analytics
- [ ] Reports and exports
- [ ] Real-time updates
- [ ] Testing and bug fixes

---

## Technology Stack

### Backend

- **Framework:** Laravel 12
- **Database:** PostgreSQL
- **Authentication:** Laravel Sanctum
- **Authorization:** Tyro Role System
- **Queue:** Laravel Queue (Database driver)

### Frontend

- **Framework:** Blade Templates
- **UI Library:** Tyro Dashboard Components
- **CSS:** Tailwind CSS
- **JavaScript:** Alpine.js / Vue.js (for interactive components)

### Additional Packages

- Laravel Excel - Report exports
- Laravel PDF - Receipt and report generation
- Laravel Websockets - Real-time updates (optional)
- Intervention Image - Image processing

---

## Security Considerations

1. **Role-based Access Control (RBAC)**
    - Middleware protection on all routes
    - Policy-based authorization
    - Restaurant-scoped data access

2. **Data Validation**
    - Form Request validation
    - Input sanitization
    - Database constraints

3. **Financial Security**
    - Transaction logging
    - Payment verification
    - Audit trails

4. **Multi-tenancy**
    - Restaurant data isolation
    - User-restaurant relationship validation
    - Cross-restaurant access prevention

---

## Testing Strategy

### Unit Tests

- Model relationships
- Business logic
- Calculations (pricing, tax, discounts)

### Feature Tests

- API endpoints
- Authorization
- Order processing
- Payment handling

### Integration Tests

- Complete order flow
- POS system
- Inventory transactions

---

## Deployment Considerations

1. **Database Optimization**
    - Indexes on foreign keys
    - Indexes on frequently queried fields
    - Query optimization

2. **Caching**
    - Menu caching
    - Restaurant settings cache
    - User permissions cache

3. **File Storage**
    - Images stored in cloud storage (AWS S3, etc.)
    - Receipt PDFs
    - Report exports

4. **Performance**
    - Eager loading relationships
    - Pagination on large datasets
    - Background jobs for heavy tasks

---

## Future Enhancements

- [ ] Mobile app for customers
- [ ] Kitchen display system app
- [ ] Online ordering integration
- [ ] Delivery tracking
- [ ] Customer loyalty program
- [ ] Reviews and ratings
- [ ] Integration with third-party delivery services
- [ ] Multi-language support
- [ ] Advanced analytics with AI insights
- [ ] Automated inventory replenishment

---

## Change Log

| Date       | Feature                | Status         | Notes                                      |
| ---------- | ---------------------- | -------------- | ------------------------------------------ |
| 2026-01-19 | Documentation Created  | ✅ Completed   | Initial technical documentation            |
| 2026-01-19 | Database Migrations    | ✅ Completed   | All 13 tables created successfully         |
| 2026-01-19 | Models & Relationships | ✅ Completed   | All Eloquent models with relationships     |
| 2026-01-19 | User Roles Setup       | ✅ Completed   | super-admin, restaurant-owner, staff roles |
| 2026-01-19 | Controllers Created    | ✅ Completed   | All resource controllers scaffolded        |
| -          | Restaurant Management  | 🔄 In Progress | -                                          |
| -          | Food Items Management  | ⬜ Pending     | -                                          |
| -          | Inventory Management   | ⬜ Pending     | -                                          |
| -          | Table Management       | ⬜ Pending     | -                                          |
| -          | Order Management       | ⬜ Pending     | -                                          |
| -          | POS System             | ⬜ Pending     | -                                          |
| -          | Staff Management       | ⬜ Pending     | -                                          |
| -          | Dashboard & Analytics  | ⬜ Pending     | -                                          |

---

**Document Version:** 1.0  
**Last Updated:** January 19, 2026  
**Author:** Development Team  
**Project:** Sijuk Travel Super Application - Restaurant Module
