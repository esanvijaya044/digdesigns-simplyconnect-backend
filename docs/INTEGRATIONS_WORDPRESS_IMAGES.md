# WordPress Product Image Integration

WordPress is used solely as a product image and marketing asset repository.

---

## Image Source

- Images retrieved via WordPress REST API
- Products matched via SKU or slug

---

## Image Sync Process

1. Fetch image metadata
2. Match to product record
3. Cache image to object storage/CDN
4. Persist cached URL locally

---

## Refresh Strategy

- Nightly scheduled sync
- Manual per-product refresh
- Fallback to source URL on failure
