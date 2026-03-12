# SimplyConnect Backend Architecture

The SimplyConnect backend serves as the orchestration layer between the frontend application, Acumatica ERP, and external asset repositories.

---

## System Overview

Core responsibilities:
- API gateway for frontend clients
- Business logic and validation
- Offline order reconciliation
- ERP data synchronization
- Asset caching and normalization

---

## Core Systems

- Frontend (Web / PWA)
- SimplyConnect Backend
- Acumatica ERP (System of Record)
- WordPress Product Image Repository

---

## Data Ownership

| Entity | Source of Truth | Sync Direction |
|------|----------------|----------------|
| Products | Acumatica | One-way |
| Pricing | Acumatica | One-way |
| Inventory | Acumatica | One-way |
| Customers | Acumatica | Bi-directional |
| Orders | SimplyConnect | Write-back |
| Images | WordPress | One-way |

---

## High-Level Flow

1. Backend syncs products/customers from Acumatica
2. Frontend consumes cached backend data
3. Orders created offline or online
4. Orders validated and written to Acumatica
5. Status returned to frontend

---

## Non-Goals

- No pricing logic outside Acumatica
- No inventory reservations offline
- No direct frontend-to-ERP access
