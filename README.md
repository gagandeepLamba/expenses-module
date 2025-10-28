# 🧾 Expense Module — Laravel Assessment

## Overview

This module implements a **self-contained Expense Management system** built using **modular architecture principles** in **Laravel 11+**.
It allows creating, listing, updating, and deleting expenses, and demonstrates **clean, scalable practices** suitable for ERP or enterprise-grade backend systems.


## Features

* Structure under `Expense`
* CRUD operations for Expense entity
* Enum-based categories (no external module required)
* Date-range and category filters
* Service layer with repository pattern
* Form Request validation
* Laravel API Resources for response formatting
* Event (`ExpenseCreated`) + Listener + Notification example
* Feature test using PHPUnit
* Scribe-based API Documentation (+ OpenAPI/Swagger export)


### Design Layers

| Layer                     | Purpose                                      |
| **Controller**            | Handles HTTP API requests and responses      |
| **Request**               | Validates input data using Form Requests     |
| **Service**               | Core business logic, handles transactions    |
| **Repository (optional)** | Data access abstraction for Eloquent         |
| **Event/Listener**        | Demonstrates decoupled notification logic    |
| **Resource**              | Formats API output cleanly                   |
| **Notification**          | Sends database/email alerts (optional bonus) |



## Installation & Setup

### Prerequisites

* PHP 8.2+
* Laravel 11.x or 12.x
* Composer

### Steps

1. **Clone repository**

   ```bash
   git clone https://github.com/your-username/expenses-module.git
   cd expenses-module
   ```

2. **Install dependencies**

   ```bash
   composer install
   ```

3. **Setup .env**

   ```bash
   .env

   ```

4. **Run migrations**

   ```bash
   php artisan migrate
   ```



5. **Serve the application**

   ```bash
   php artisan serve
   ```

---

## API Endpoints

| Method   | Endpoint             | Description                          |
| -------- | -------------------- | ------------------------------------ |
| `GET`    | `/api/expenses`      | List all expenses (supports filters) |
| `POST`   | `/api/expenses`      | Create a new expense                 |
| `GET`    | `/api/expenses/{id}` | View expense details                 |
| `PUT`    | `/api/expenses/{id}` | Update expense                       |
| `DELETE` | `/api/expenses/{id}` | Delete expense                       |

### Optional Filters

* `category` → filter by enum value (e.g. `travel`)
* `start_date`, `end_date` → filter by expense date range

---

## Example Request

```bash
POST /api/expenses
Content-Type: application/json

{
  "title": "Team Lunch",
  "amount": 250.00,
  "category": "food",
  "expense_date": "2025-10-26",
  "notes": "Client meeting"
}
```

---

## API Documentation (Scribe)

### Generate Docs

```bash
php artisan scribe:generate
```

Docs will be available at:
 `http://localhost:8000/docs`


```bash
php artisan scribe:export --type=openapi
```

Output file:
`public/docs/openapi.yaml`

You can import this into **Postman**, **Swagger UI**, or **Redoc**.

---

## Testing

A sample feature test is included under:

```
/tests/Feature/ExpenseFeatureTest.php
```

Run tests with:

```bash
php artisan test
```

---

## Events & Notifications

Example event flow:

```
ExpenseCreated → ExpenseCreatedListener → ExpenseCreatedNotification
```

This demonstrates Laravel’s **event-driven architecture** and **notification** system.

---



## Time Spent

Approx. **6–8 hours** total:

* 2 hrs architecture setup
* 2 hrs coding CRUD + validation
* 1 hr tests + event/notification
* 1 hr API documentation (Scribe)
* 1–2 hrs cleanup & README

---

## Author

**Gagandeep Lamba**
Backend Developer (Laravel / Node.js)
 [[gaganlmb@example.com](mailto:gaganlmb@example.com)]
Dubai, UAE

---

## Notes

* No authentication required (per instructions)
* Designed for easy integration into ERP systems
* Clean modular structure allows drop-in reuse across projects
* Built and tested on Laravel 12.x
