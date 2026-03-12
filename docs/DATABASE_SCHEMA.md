# Database Schema

This document describes the core database models used by the SimplyConnect backend.

---

user
- id
- acumatica_user_id
- first_name
- last_name
- email
- password
- role (ENUM)
- status (BOOLEAN)
- show_mode_enabled (BOOLEAN)
- last_login (TIMESTAMP)

user_territory
- id
- user_id
- territory_id

territory
- id
- territory (VARCHAR)

customer
- id
- acumatica_customer_id
- name
- contact_person
- phone
- territory_id
- type (ENUM)
- payment_term

customer_addresses
- id
- customer_id
- type (ENUM)
- address_1
- address_2
- city
- state
- zip
- country

customer_payment_method
- id
- customer_id
- token
- method_type
- last4
- expiration
- is_default

product
- id
- acumatica_product_id
- category_id
- name
- sku
- description
- default_image_url
- price
- stock
- status (ENUM)

product_image
- id
- product_id
- image_url
- is_default
- wp_media_id

category
- id
- name

order
- id
- order_number
- rep_id
- customer_id
- acumatica_order_id
- total
- sub_total
- pdf_url
- split_ship_preview
- tracking_number
- shipping_date
- delivery_date
- notes
- sync_status
- status (ENUM)

order_item
- id
- order_id
- product_id
- quantity
- unit_price
- total_price

order_split_preview_cache
- id
- order_id
- preview_json
- generated_at

transaction
- id
- customer_id
- type (ENUM)
- reference_id
- reference_number
- amount
- description
- status (ENUM)
- metadata (JSON)

shipment
- id
- order_id
- tracking_number
- courier
- status (ENUM)
- shipped_at
- delivered_at

sync_log
- id
- entity_type (ENUM)
- entity_id
- status (ENUM)
- error_message
- attempt_count
- last_attempt_at

visit_log
- id
- user_id
- customer_id
- notes
- photos (JSON)
- type (ENUM)
- status

acumatica_api_log
- id
- endpoint
- payload
- response
- status

user_preference
- id
- user_id
- language
- date_format
- timezone
- currency
- push_notifications
- email_notifications
- order_updates
- auto_sync