# SimplyConnect Backend

# SimplyConnect Backend – Development Game Plan

This document outlines the backend architecture, data flow, and phased development plan for the SimplyConnect Order Management System. The backend serves as the central orchestration layer between the frontend application, Acumatica ERP, and external product asset sources.

---

## 1. Backend Responsibilities

The SimplyConnect backend is responsible for:

- Acting as the middleware between frontend clients and Acumatica ERP
- Managing authentication, authorization, and user roles
- Handling offline order drafts and sync queues
- Normalizing and caching product, customer, and pricing data
- Writing finalized orders back to Acumatica
- Pulling and managing product images from a WordPress repository
- Providing a stable API for frontend consumption

---

## 2. System Architecture Overview

### Core Systems

- **Frontend (Web / PWA)**
  - Consumes backend APIs
  - Supports offline-first behavior
- **SimplyConnect Backend**
  - API layer
  - Business logic
  - Sync engine
  - Data cache
- **Acumatica ERP**
  - System of record for products, pricing, inventory, customers, and orders
- **WordPress Product Repository**
  - Image and marketing asset source only

---

## 3. Technology Stack (Suggested)

- Backend Framework: Laravel / Node.js (NestJS) / .NET (TBD)
- Database: PostgreSQL or MySQL
- Cache Layer: Redis
- Queue System: Redis Queue / SQS
- Auth: JWT + Refresh Tokens
- Storage: S3-compatible object storage (for image caching)
- Scheduler: Cron / Queue Workers

---

## 4. Database Design

### Core Tables

#### Users
- id
- name
- email
- role
- status
- created_at
- updated_at

#### Customers
- id
- acumatica_id
- name
- address
- contact_info
- last_synced_at

#### Products
- id
- acumatica_id
- sku
- name
- description
- price
- inventory_qty
- last_synced_at

#### Product Images
- id
- product_id
- source_url
- cached_url
- updated_at

#### Orders
- id
- acumatica_order_id (nullable)
- customer_id
- status (draft, pending_sync, synced, failed)
- total
- created_by
- created_at

#### Order Items
- id
- order_id
- product_id
- quantity
- price

#### Sync Queue
- id
- entity_type (order, customer, product)
- entity_id
- action (create, update)
- status (queued, processing, failed)
- attempts
- last_error

---

## 5. Acumatica Integration Strategy

### Authentication
- OAuth / API token-based authentication
- Token refresh handled by backend service

### Data Sync (Inbound)

Pulled from Acumatica:
- Products
- Pricing
- Inventory
- Customers

Sync behavior:
- Scheduled incremental syncs
- Delta-based updates using `last_modified` timestamps
- Full resync available via admin trigger

### Data Sync (Outbound)

Pushed to Acumatica:
- Orders
- New customers (optional, rules-based)

Order flow:
1. Order created in SimplyConnect
2. Stored as draft or pending_sync
3. Validated on sync attempt
4. Written to Acumatica
5. acumatica_order_id stored locally

---

## 6. Offline & Sync Queue Handling

### Offline Order Creation
- Orders created offline are stored locally on the frontend
- On reconnect, orders are sent to backend as `pending_sync`

### Backend Sync Engine
- Processes sync queue in FIFO order
- Retries with exponential backoff
- Captures validation and API errors
- Supports manual requeue via admin UI

Conflict handling:
- Price and inventory revalidated before submission
- Failed orders marked with error details

---

## 7. Product Image Integration (WordPress)

### Image Source
- WordPress site acts as image repository
- Images matched by SKU or product slug

### Image Sync Process
1. Fetch image metadata from WordPress REST API
2. Match image to product record
3. Cache image to object storage/CDN
4. Store cached URL in `product_images` table

### Image Refresh Strategy
- Nightly image sync
- Manual refresh per product
- Fallback to WordPress URL if cache fails

---

## 8. API Design

### Authentication
- POST /auth/login
- POST /auth/refresh
- POST /auth/logout

### Products
- GET /products
- GET /products/{id}
- GET /products/{id}/images

### Customers
- GET /customers
- POST /customers
- PUT /customers/{id}

### Orders
- POST /orders
- PUT /orders/{id}
- POST /orders/{id}/submit
- GET /orders/{id}/status

### Admin / Sync
- POST /sync/products
- POST /sync/customers
- POST /sync/images
- GET /sync/queue

---

## 9. Security & Permissions

- Role-based access control (Admin, Manager, Sales Rep)
- API rate limiting
- Request validation
- Audit logs for order submissions
- Encrypted credentials and secrets

---

## 10. Phased Backend Development Plan

### Phase 1 – Core Backend
- Project setup
- Auth & roles
- Database schema
- Acumatica product & customer sync
- Order creation & submission

### Phase 2 – Sync Engine & Offline Support
- Sync queue processing
- Retry logic
- Error handling
- Offline order submission support

### Phase 3 – Image Management & Optimization
- WordPress image integration
- Caching & CDN
- Image refresh tools

### Phase 4 – Hardening & Scaling
- Performance tuning
- Monitoring & logging
- Backup & recovery
- Load testing

---

## 11. Future Enhancements

- Promotions & pricing rules
- Advanced reporting endpoints
- Webhooks for Acumatica events
- Multi-warehouse inventory support
- Full audit trail & history

---

## 12. Success Criteria

- Orders reliably sync to Acumatica
- Offline orders sync without data loss
- Product data stays consistent
- Images load fast and reliably
- Backend scales with sales growth

---

## 13. Database Seeding Information

The SimplyConnect backend includes comprehensive database seeders for local development and testing. These seeders generate realistic sample data that mimics production scenarios without requiring an Acumatica connection.

### Running the Seeders

To seed the database with sample data:

```bash
# Fresh migration with all seeders
php artisan migrate:fresh --seed

# Run a specific seeder
php artisan db:seed --class=CustomerTypeSeeder
```

### Test Credentials

The following test accounts are created by the UserSeeder:

| Role      | Email             | Password  |
|-----------|-------------------|-----------|
| Admin     | admin@test.com    | password  |
| Manager   | manager1@test.com | password  |
| Manager   | manager2@test.com | password  |
| Sales Rep | rep1@test.com     | password  |
| Sales Rep | rep2@test.com     | password  |
| Sales Rep | rep3@test.com     | password  |

### Seeded Customer Types

The following customer types are created by the CustomerTypeSeeder:

| Name                   | Acumatica Value | Payment Term   | Credit Limit |
|------------------------|-----------------|----------------|--------------|
| Government Entity      | GOV             | Net 45         | $100,000.00  |
| Commercial             | COM             | Net 30         | $50,000.00   |
| Residential            | RES             | Due on Receipt | $5,000.00    |
| Distributor            | DIS             | Net 60         | $150,000.00  |
| Non-Profit             | NPO             | Net 30         | $25,000.00   |
| Educational Institution| EDU             | Net 45         | $75,000.00   |
| Healthcare Provider    | HLT             | Net 30         | $80,000.00   |

### Sample Data Generated

The seeders create the following sample data:

- **Territories**: North, South, East, West, Central
- **Customers**: 10-20 customers with varied customer types
- **Products**: 30-50 products across 8 categories
- **Orders**: Multiple orders per sales rep in various states (draft, submitted, processing, completed)
- **Transactions**: Payment and refund transactions for customers

### Sample Order Numbers

Orders are generated with predictable order numbers in the format `SC-######`. You can use these in API testing.

---

End of Document
