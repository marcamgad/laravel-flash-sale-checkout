# Flash Sale API – Laravel 12

## Requirements & Guarantees
- Atomic stock control with `SELECT ... FOR UPDATE`
- No overselling under concurrency
- 2-minute expiring holds
- Orders only valid with a non-expired hold
- Idempotent payment webhook (duplicate-safe)
- Webhook can arrive before client receives order
- Expired holds auto-release via scheduler
- MySQL InnoDB, Laravel Cache (any driver)

## Setup
composer install  
php artisan migrate --seed  
php artisan serve

## Endpoints
GET    /api/products/{id}  
POST   /api/holds  
POST   /api/orders  
POST   /api/payments/webhook  

## Concurrency Protection
- Holds are created inside `DB::transaction()` with `SELECT ... FOR UPDATE`
- Expired holds cleaned before availability checks
- Stock = product.stock – active holds

## Webhook Idempotency
- `payment_logs` table ensures each idempotency_key applies once
- Duplicate webhooks return current final state with no side effects

## Tests
Run:

php artisan test

Tests cover:
- Parallel holds at stock boundary
- Expiry restores stock
- Webhook idempotency
- Duplicate/out-of-order webhooks
