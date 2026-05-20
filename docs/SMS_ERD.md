# Stock Management System (SMS) — Entity Relationship Design

This document matches the Laravel implementation in this repository (tables `users`, `product_in`, `trainers`, `stock_out`).

## Entities and keys

| Entity | Table | Primary key (PK) | Notes |
|--------|--------|------------------|--------|
| **User** (storekeeper) | `users` | `id` | Extended with `username` (unique) for login. |
| **Product_in** | `product_in` | `product_id` | Auto-increment. Each row is one stock-in line. |
| **Trainer** | `trainers` | `trainer_id` | Auto-increment. |
| **Stock_Out** | `stock_out` | `id` | Auto-increment line for each issue. |

## Foreign keys (FK)

| Child table | FK column | References | Relationship |
|-------------|-----------|------------|----------------|
| `product_in` | `user_id` | `users.id` | Storekeeper who recorded the stock-in (User 1—* Product_in). |
| `stock_out` | `product_id` | `product_in.product_id` | Product line issued (Product_in 1—* Stock_Out). |
| `stock_out` | `trainer_id` | `trainers.trainer_id` | Trainer receiving stock (Trainer 1—* Stock_Out). |
| `stock_out` | `user_id` | `users.id` | Storekeeper who recorded the issue (User 1—* Stock_Out). |

`quantity` on `stock_out` is included so **stock balance** can be computed (total in on the product line minus sum of outs).

## ERD (Mermaid)

```mermaid
erDiagram
    users ||--o{ product_in : "records (user_id)"
    users ||--o{ stock_out : "records (user_id)"
    trainers ||--o{ stock_out : "requests (trainer_id)"
    product_in ||--o{ stock_out : "issued (product_id)"

    users {
        bigint id PK
        string username UK
        string name
        string email UK
        string password
    }

    product_in {
        bigint product_id PK
        string name
        text specification
        string unit_of_measurement
        decimal quantity
        decimal unit_price
        decimal total_price
        date in_date
        bigint user_id FK
    }

    trainers {
        bigint trainer_id PK
        string trainer_first_name
        string trainer_last_name
        string trainer_telephone
        string trainer_trade
    }

    stock_out {
        bigint id PK
        bigint product_id FK
        bigint trainer_id FK
        bigint user_id FK
        date out_date
        decimal quantity
    }
```

## MySQL database name

Create a schema named **`SMS`** (or set `DB_DATABASE=SMS` in `.env` for MySQL) before running migrations.

```sql
CREATE DATABASE IF NOT EXISTS SMS CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=SMS
DB_USERNAME=root
DB_PASSWORD=
```

Run:

```bash
php artisan migrate --seed
```

## Default storekeeper (seeded)

- **Username:** `storekeeper`  
- **Password:** `SmsStr0ng!Pass` (meets mixed case, digit, symbol, length ≥ 10; stored hashed via Laravel `bcrypt`)

Change this password immediately in any shared or production environment.
