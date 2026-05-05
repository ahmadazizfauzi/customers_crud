# Customer API CRUD Documentation

This documentation explains the CRUD endpoints for the `customer` resource in this Laravel application.

## Setup & Installation

Follow these steps to set up the project locally:

### 1. Clone Repository

```bash
git clone https://github.com/ahmadazizfauzi/customers_crud.git
cd customers_crud
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment File

Copy the `.env.example` file to `.env`:

```bash
copy .env.example .env
```

Or on Linux/Mac:

```bash
cp .env.example .env
```

### 4. Configure Database

Edit the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=customers_crud
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the values according to your database setup.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Migrations and Seeders

```bash
php artisan migrate:refresh --seed
```

This will:

- Create all database tables
- Populate sample data from seeders

### 7. Start Development Server

```bash
php artisan serve
```

The application will run at `http://127.0.0.1:8000`

---

## Base URL

All endpoints are under the prefix:

```text
/api
```

If running locally, an example base URL is typically:

```text
http://127.0.0.1:8000/api
```

## Response Format

All successful and error responses use the following common structure:

```json
{
    "status": "success|error",
    "code": 200,
    "message": "response message",
    "data": {}
}
```

For validation, responses use the `errors` field:

```json
{
    "status": "error",
    "code": 422,
    "message": "...",
    "errors": {
        "field": ["error message"]
    }
}
```

## Customer Data Structure

Field available on customer:

- `id`
- `name`
- `email`
- `phone_number`
- `address`
- `created_at`
- `updated_at`
- `seq` for display order on the list endpoint

## Endpoint List

| Method | URL                   | Description          |
| ------ | --------------------- | -------------------- |
| GET    | `/api/customers`      | Get all customers    |
| GET    | `/api/customers/{id}` | Get customer details |
| POST   | `/api/customers`      | Add new customer     |
| PUT    | `/api/customers/{id}` | Update customer      |
| DELETE | `/api/customers/{id}` | Delete customer      |

## 1. Get All Customers

**Endpoint**

```text
GET /api/customers
```

**Optional query parameters**

- `limit`: number of data per page
- `page`: page number, default `1`

Example:

```text
/api/customers?limit=10&page=1
```

**Example response without pagination**

```json
{
    "status": "success",
    "code": 200,
    "message": "Customer data retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "Budi Santoso",
            "email": "budi@mail.com",
            "phone_number": "081234567890",
            "address": "Jakarta",
            "seq": 1,
            "created_at": "2026-05-05T05:41:33.000000Z",
            "updated_at": "2026-05-05T05:41:33.000000Z"
        }
    ]
}
```

**Example response with pagination**

```json
{
    "status": "success",
    "code": 200,
    "message": "Customer data retrieved successfully",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "name": "Budi Santoso",
                "email": "budi@mail.com",
                "phone_number": "081234567890",
                "address": "Jakarta",
                "seq": 1,
                "created_at": "2026-05-05T05:41:33.000000Z",
                "updated_at": "2026-05-05T05:41:33.000000Z"
            }
        ],
        "per_page": 10,
        "total": 25
    }
}
```

## 2. Get Customer Details

**Endpoint**

```text
GET /api/customers/{id}
```

**Example URL**

```text
/api/customers/1
```

**Example successful response**

```json
{
    "status": "success",
    "code": 200,
    "message": "Customer data retrieved successfully",
    "data": {
        "id": 1,
        "name": "Budi Santoso",
        "email": "budi@mail.com",
        "phone_number": "081234567890",
        "address": "Jakarta",
        "created_at": "2026-05-05T05:41:33.000000Z",
        "updated_at": "2026-05-05T05:41:33.000000Z"
    }
}
```

**Example response if data not found**

```json
{
    "status": "error",
    "code": 404,
    "message": "Customer not found"
}
```

## 3. Add Customer

**Endpoint**

```text
POST /api/customers
```

**Request body**

```json
{
    "name": "Budi Santoso",
    "email": "budi@mail.com",
    "phone_number": "081234567890",
    "address": "Jakarta"
}
```

**Field validation**

- `name` required, string, max 255 characters
- `email` required, valid email format, and must be unique
- `phone_number` required, string, max 20 characters
- `address` optional, string, max 500 characters

**Example successful response**

```json
{
    "status": "success",
    "code": 201,
    "message": "Customer added successfully",
    "data": {
        "id": 2,
        "name": "Budi Santoso",
        "email": "budi@mail.com",
        "phone_number": "081234567890",
        "address": "Jakarta",
        "created_at": "2026-05-05T06:10:00.000000Z",
        "updated_at": "2026-05-05T06:10:00.000000Z"
    }
}
```

**Example validation failed response**

```json
{
    "status": "error",
    "code": 422,
    "message": "The name field is required.\nThe email field is required.\nThe phone number field is required.",
    "errors": {
        "name": ["The name field is required."],
        "email": ["The email field is required."],
        "phone_number": ["The phone number field is required."]
    }
}
```

## 4. Update Customer

**Endpoint**

```text
PUT /api/customers/{id}
```

**Example URL**

```text
/api/customers/1
```

**Request body**

```json
{
    "name": "Budi Santoso Update",
    "email": "budi.update@mail.com",
    "phone_number": "081234567891",
    "address": "Bandung"
}
```

All fields are optional on update, but if sent they are still validated.

**Example successful response**

```json
{
    "status": "success",
    "code": 200,
    "message": "Customer updated successfully",
    "data": {
        "id": 1,
        "name": "Budi Santoso Update",
        "email": "budi.update@mail.com",
        "phone_number": "081234567891",
        "address": "Bandung",
        "created_at": "2026-05-05T05:41:33.000000Z",
        "updated_at": "2026-05-05T06:12:00.000000Z"
    }
}
```

**Example response if data not found**

```json
{
    "status": "error",
    "code": 404,
    "message": "Customer not found"
}
```

**Example validation failed response**

```json
{
    "status": "error",
    "code": 422,
    "message": "The email has already been taken.",
    "errors": {
        "email": ["The email has already been taken."]
    }
}
```

## 5. Delete Customer

**Endpoint**

```text
DELETE /api/customers/{id}
```

**Example URL**

```text
/api/customers/1
```

**Example successful response**

```json
{
    "status": "success",
    "code": 200,
    "message": "Customer deleted successfully",
    "data": null
}
```

**Example response if data not found**

```json
{
    "status": "error",
    "code": 404,
    "message": "Customer not found"
}
```

## Quick Summary

- Main endpoint is at `/api/customers`
- Methods used: `GET`, `POST`, `PUT`, `DELETE`
- Successful responses always use `status: success`
- Error responses use `status: error`
- Validation returns `errors` with detailed message per field
