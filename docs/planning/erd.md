# ERD: Starter Application

Source of truth: `database/migrations`. The activity log and IP blocking added `activity_logs` and `blocked_ips`; the other screens in the [PRD](prd.md) need no tables of their own.

## 1. Application Tables

```mermaid
erDiagram
    users ||--o{ projects : "owns"
    users ||--o{ activity_logs : "has"
    users ||--o{ blocked_ips : "blocks"
    users ||--o{ sessions : "has"
    users ||--o{ passkeys : "registers"
    users ||--o| password_reset_tokens : "requests (by email)"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password "hashed"
        text two_factor_secret "nullable"
        text two_factor_recovery_codes "nullable"
        timestamp two_factor_confirmed_at "nullable"
        string remember_token "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    projects {
        bigint id PK
        bigint user_id FK "cascade on delete"
        string name
        string category
        string status
        tinyint progress "0 to 100"
        date due_date
        string owner
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    site_settings {
        bigint id PK
        string title
        string meta_description "nullable"
        string meta_keywords "nullable"
        string logo_path "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    activity_logs {
        bigint id PK
        bigint user_id FK "cascade on delete"
        string event
        string ip_address "nullable"
        text user_agent "nullable"
        timestamp created_at
    }

    blocked_ips {
        bigint id PK
        bigint user_id FK "cascade on delete"
        string ip_address "unique per user"
        timestamp created_at
    }

    sessions {
        string id PK
        bigint user_id "nullable, indexed, no FK"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        int last_activity "indexed"
    }

    passkeys {
        bigint id PK
        bigint user_id FK "cascade on delete"
        string name
        string credential_id UK
        json credential
        timestamp last_used_at "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    password_reset_tokens {
        string email PK
        string token
        timestamp created_at "nullable"
    }
```

## 2. Relationships

| Relationship                      | Type               | Enforced by                                              |
| --------------------------------- | ------------------ | -------------------------------------------------------- |
| `users` → `passkeys`              | One to many        | Foreign key, cascade on delete                           |
| `users` → `projects`              | One to many        | Foreign key, cascade on delete                           |
| `users` → `activity_logs`         | One to many        | Foreign key, cascade on delete                           |
| `users` → `blocked_ips`           | One to many        | Foreign key, cascade on delete                           |
| `users` → `sessions`              | One to many        | Application only (`user_id` is indexed, not constrained) |
| `users` → `password_reset_tokens` | One to zero or one | Application only, matched on `email`                     |

## 3. Infrastructure Tables

Used by the framework, with no relationship to application data.

| Table                                | Purpose              |
| ------------------------------------ | -------------------- |
| `cache`, `cache_locks`               | Database cache store |
| `jobs`, `job_batches`, `failed_jobs` | Database queue       |
| `migrations`                         | Migration history    |

## 4. Fields Used by Each Screen

| Screen             | Reads                           | Writes                             |
| ------------------ | ------------------------------- | ---------------------------------- |
| Landing            | Current session only            | —                                  |
| Login              | `users.email`, `users.password` | `sessions`, `users.remember_token` |
| Password reset     | `users.email`                   | `password_reset_tokens`, `users`   |
| Dashboard overview | `users.name`, `users.email`     | —                                  |
| Logout             | —                               | `sessions`, `users.remember_token` |
| Projects           | `projects`                      | `projects`                         |
| Settings           | `users.name`, `users.email`     | `users` (name, email, password)    |

Dashboard metrics (except the project total), chart and activity are static sample data and have no tables. The workspace, notification, photo and display name fields in the settings mockup are out of scope, so they need no columns.

Two-factor authentication and passkeys are disabled (see the PRD). The `passkeys` table and the `two_factor_*` columns stay in the migrations, unused, so the features can be turned back on.

## 5. Seed Data

`DatabaseSeeder` creates one verified user, `test@example.com`, with the factory's default password (see `database/factories/UserFactory.php`). It is for local development only and must not be seeded in production.
