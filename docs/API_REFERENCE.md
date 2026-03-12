# Backend API Reference

---

## Authentication
- POST /auth/login
- POST /auth/refresh
- POST /auth/logout

---

## Products
- GET /products
- GET /products/{id}
- GET /products/{id}/images

---

## Customers
- GET /customers
- POST /customers
- PUT /customers/{id}

---

## Orders
- POST /orders
- PUT /orders/{id}
- POST /orders/{id}/submit
- GET /orders/{id}/status

---

## Sync / Admin
- POST /sync/products
- POST /sync/customers
- POST /sync/images
- GET /sync/queue
