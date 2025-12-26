# Books API - Postman Testing Guide

This document provides instructions for testing the Books RESTful API using Postman.

## Base URL
```
http://localhost:8000/api
```

## API Endpoints

All endpoints are prefixed with `/api/books`

### 1. Create a Book (POST)
**Endpoint:** `POST /api/books`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body (JSON):**
```json
{
    "title": "The Great Gatsby",
    "author": "F. Scott Fitzgerald",
    "isbn": "978-0-7432-7356-5",
    "published_year": 1925,
    "price": 12.99
}
```

**Expected Response (201 Created):**
```json
{
    "success": true,
    "message": "Book created successfully",
    "data": {
        "id": 1,
        "title": "The Great Gatsby",
        "author": "F. Scott Fitzgerald",
        "isbn": "978-0-7432-7356-5",
        "published_year": 1925,
        "price": "12.99",
        "created_at": "2024-01-01T12:00:00.000000Z",
        "updated_at": "2024-01-01T12:00:00.000000Z"
    }
}
```

**Test Data Samples:**
```json
// Book 1
{
    "title": "To Kill a Mockingbird",
    "author": "Harper Lee",
    "isbn": "978-0-06-112008-4",
    "published_year": 1960,
    "price": 14.99
}

// Book 2
{
    "title": "1984",
    "author": "George Orwell",
    "isbn": "978-0-452-28423-4",
    "published_year": 1949,
    "price": 13.50
}

// Book 3
{
    "title": "Pride and Prejudice",
    "author": "Jane Austen",
    "isbn": "978-0-14-143951-8",
    "published_year": 1813,
    "price": 9.99
}
```

---

### 2. Get All Books (GET)
**Endpoint:** `GET /api/books`

**Headers:**
```
Accept: application/json
```

**Expected Response (200 OK):**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "The Great Gatsby",
            "author": "F. Scott Fitzgerald",
            "isbn": "978-0-7432-7356-5",
            "published_year": 1925,
            "price": "12.99",
            "created_at": "2024-01-01T12:00:00.000000Z",
            "updated_at": "2024-01-01T12:00:00.000000Z"
        },
        {
            "id": 2,
            "title": "To Kill a Mockingbird",
            "author": "Harper Lee",
            "isbn": "978-0-06-112008-4",
            "published_year": 1960,
            "price": "14.99",
            "created_at": "2024-01-01T12:05:00.000000Z",
            "updated_at": "2024-01-01T12:05:00.000000Z"
        }
    ]
}
```

---

### 3. Get Single Book (GET by ID)
**Endpoint:** `GET /api/books/{id}`

**Example:** `GET /api/books/1`

**Headers:**
```
Accept: application/json
```

**Expected Response (200 OK):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "The Great Gatsby",
        "author": "F. Scott Fitzgerald",
        "isbn": "978-0-7432-7356-5",
        "published_year": 1925,
        "price": "12.99",
        "created_at": "2024-01-01T12:00:00.000000Z",
        "updated_at": "2024-01-01T12:00:00.000000Z"
    }
}
```

**Error Response (404 Not Found):**
```json
{
    "success": false,
    "message": "Book not found"
}
```

---

### 4. Update a Book (PUT/PATCH)
**Endpoint:** `PUT /api/books/{id}` or `PATCH /api/books/{id}`

**Example:** `PUT /api/books/1`

**Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body (JSON) - Full Update (PUT):**
```json
{
    "title": "The Great Gatsby (Updated)",
    "author": "F. Scott Fitzgerald",
    "isbn": "978-0-7432-7356-5",
    "published_year": 1925,
    "price": 15.99
}
```

**Request Body (JSON) - Partial Update (PATCH):**
```json
{
    "price": 16.99
}
```

**Expected Response (200 OK):**
```json
{
    "success": true,
    "message": "Book updated successfully",
    "data": {
        "id": 1,
        "title": "The Great Gatsby (Updated)",
        "author": "F. Scott Fitzgerald",
        "isbn": "978-0-7432-7356-5",
        "published_year": 1925,
        "price": "15.99",
        "created_at": "2024-01-01T12:00:00.000000Z",
        "updated_at": "2024-01-01T12:10:00.000000Z"
    }
}
```

**Error Response (404 Not Found):**
```json
{
    "success": false,
    "message": "Book not found"
}
```

**Validation Error Response (422 Unprocessable Entity):**
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "title": ["The title field is required."],
        "price": ["The price must be a number."]
    }
}
```

---

### 5. Delete a Book (DELETE)
**Endpoint:** `DELETE /api/books/{id}`

**Example:** `DELETE /api/books/1`

**Headers:**
```
Accept: application/json
```

**Expected Response (200 OK):**
```json
{
    "success": true,
    "message": "Book deleted successfully"
}
```

**Error Response (404 Not Found):**
```json
{
    "success": false,
    "message": "Book not found"
}
```

---

## Testing Steps in Postman

### Step 1: Setup
1. Open Postman
2. Create a new Collection named "Books API"
3. Set the base URL variable: `{{base_url}}` = `http://localhost:8000/api`

### Step 2: Test POST (Create)
1. Create a new request: **POST** `{{base_url}}/books`
2. Go to **Headers** tab and add:
   - `Content-Type: application/json`
   - `Accept: application/json`
3. Go to **Body** tab, select **raw** and **JSON**
4. Paste one of the test data samples above
5. Click **Send**
6. Verify you get a 201 status with the created book data
7. **Save the book ID** from the response for later tests

### Step 3: Test GET All (Index)
1. Create a new request: **GET** `{{base_url}}/books`
2. Go to **Headers** tab and add:
   - `Accept: application/json`
3. Click **Send**
4. Verify you get a 200 status with an array of books

### Step 4: Test GET Single (Show)
1. Create a new request: **GET** `{{base_url}}/books/{id}`
   - Replace `{id}` with the ID from Step 2 (e.g., `{{base_url}}/books/1`)
2. Go to **Headers** tab and add:
   - `Accept: application/json`
3. Click **Send**
4. Verify you get a 200 status with the single book data

### Step 5: Test PUT/PATCH (Update)
1. Create a new request: **PUT** `{{base_url}}/books/{id}`
   - Replace `{id}` with the ID from Step 2
2. Go to **Headers** tab and add:
   - `Content-Type: application/json`
   - `Accept: application/json`
3. Go to **Body** tab, select **raw** and **JSON**
4. Paste the update JSON (modify price or title)
5. Click **Send**
6. Verify you get a 200 status with updated book data

### Step 6: Test DELETE (Destroy)
1. Create a new request: **DELETE** `{{base_url}}/books/{id}`
   - Replace `{id}` with the ID from Step 2
2. Go to **Headers** tab and add:
   - `Accept: application/json`
3. Click **Send**
4. Verify you get a 200 status with success message
5. Try to GET the same book again - should return 404

---

## Validation Rules

The API validates the following:

- **title**: Required, string, max 255 characters
- **author**: Required, string, max 255 characters
- **isbn**: Required, string, unique, max 255 characters
- **published_year**: Required, integer, between 1000 and current year
- **price**: Required, numeric, minimum 0

---

## Error Responses

### 404 Not Found
When a book with the given ID doesn't exist:
```json
{
    "success": false,
    "message": "Book not found"
}
```

### 422 Validation Error
When validation fails:
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "field_name": ["Error message"]
    }
}
```

---

## Database Setup

Before testing, make sure to:

1. Configure your `.env` file with database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

2. Run migrations:
```bash
php artisan migrate
```

3. Start the Laravel development server:
```bash
php artisan serve
```

The API will be available at: `http://localhost:8000/api/books`

---

## Postman Collection JSON

You can import this collection directly into Postman:

```json
{
    "info": {
        "name": "Books API",
        "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    },
    "item": [
        {
            "name": "Create Book",
            "request": {
                "method": "POST",
                "header": [
                    {
                        "key": "Content-Type",
                        "value": "application/json"
                    }
                ],
                "body": {
                    "mode": "raw",
                    "raw": "{\n    \"title\": \"The Great Gatsby\",\n    \"author\": \"F. Scott Fitzgerald\",\n    \"isbn\": \"978-0-7432-7356-5\",\n    \"published_year\": 1925,\n    \"price\": 12.99\n}"
                },
                "url": {
                    "raw": "{{base_url}}/books",
                    "host": ["{{base_url}}"],
                    "path": ["books"]
                }
            }
        },
        {
            "name": "Get All Books",
            "request": {
                "method": "GET",
                "url": {
                    "raw": "{{base_url}}/books",
                    "host": ["{{base_url}}"],
                    "path": ["books"]
                }
            }
        },
        {
            "name": "Get Single Book",
            "request": {
                "method": "GET",
                "url": {
                    "raw": "{{base_url}}/books/1",
                    "host": ["{{base_url}}"],
                    "path": ["books", "1"]
                }
            }
        },
        {
            "name": "Update Book",
            "request": {
                "method": "PUT",
                "header": [
                    {
                        "key": "Content-Type",
                        "value": "application/json"
                    }
                ],
                "body": {
                    "mode": "raw",
                    "raw": "{\n    \"title\": \"The Great Gatsby (Updated)\",\n    \"author\": \"F. Scott Fitzgerald\",\n    \"isbn\": \"978-0-7432-7356-5\",\n    \"published_year\": 1925,\n    \"price\": 15.99\n}"
                },
                "url": {
                    "raw": "{{base_url}}/books/1",
                    "host": ["{{base_url}}"],
                    "path": ["books", "1"]
                }
            }
        },
        {
            "name": "Delete Book",
            "request": {
                "method": "DELETE",
                "url": {
                    "raw": "{{base_url}}/books/1",
                    "host": ["{{base_url}}"],
                    "path": ["books", "1"]
                }
            }
        }
    ],
    "variable": [
        {
            "key": "base_url",
            "value": "http://localhost:8000/api"
        }
    ]
}
```

Save this as `Books_API.postman_collection.json` and import it into Postman.




