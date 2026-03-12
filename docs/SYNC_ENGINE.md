# Sync Engine & Offline Handling

This document outlines how SimplyConnect handles offline orders and synchronization.

---

## Sync Queue

- FIFO processing
- Entity-based actions
- Retry with exponential backoff
- Manual requeue support

---

## Offline Order Flow

1. Order created offline on frontend
2. Submitted when connection restored
3. Stored as pending_sync
4. Validated and written to Acumatica

---

## Conflict Handling

- Pricing revalidated at sync time
- Inventory checked before submission
- Orders fail gracefully with error detail
