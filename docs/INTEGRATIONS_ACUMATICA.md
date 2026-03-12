# Acumatica Integration

Acumatica ERP is the system of record for products, pricing, inventory, customers, and finalized orders.

---

## Authentication

- OAuth / API token authentication
- Token refresh handled server-side
- Credentials stored securely

---

## Inbound Sync (Acumatica → SimplyConnect)

Entities:
- Products
- Customers
- Pricing
- Inventory

Sync Strategy:
- Scheduled incremental syncs
- Delta updates using timestamps
- Full resync available via admin trigger

---

## Outbound Sync (SimplyConnect → Acumatica)

Entities:
- Orders
- Customers (optional)

Order Flow:
1. Order validated
2. Inventory & pricing rechecked
3. Order created in Acumatica
4. acumatica_order_id stored locally

---

## Error Handling

- Validation errors returned to frontend
- API failures queued for retry
- Sync failures logged with context
