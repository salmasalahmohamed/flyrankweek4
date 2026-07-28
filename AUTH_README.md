# FlyRank Authentication API

A Laravel-based RESTful API providing user authentication using Sanctum tokens with Swagger/OpenAPI documentation.

## Features

- User registration with email validation
- User login with token-based authentication
- Protected profile endpoint
- Token-based authentication using Laravel Sanctum
- OpenAPI/Swagger documentation using PHP attributes

## Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run migrations:
   ```bash
   php artisan migrate
   ```

5. Generate Swagger documentation:
   ```bash
   php artisan l5-swagger:generate
   ```

## API Endpoints

### Authentication

#### Register
- **POST** `/api/auth/register`
- **Body:**
  ```json
  {
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123"
  }
  ```
- **Response:**
  ```json
  {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "user@example.com"
    },
    "token": "1|abc123..."
  }
  ```

#### Login
- **POST** `/api/auth/login`
- **Body:**
  ```json
  {
    "email": "user@example.com",
    "password": "password123"
  }
  ```
- **Response:**
  ```json
  {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "user@example.com"
    },
    "token": "1|abc123..."
  }
  ```

#### Logout
- **POST** `/api/auth/logout`
- **Headers:** `Authorization: Bearer {token}`
- **Response:**
  ```json
  {
    "message": "Successfully logged out"
  }
  ```

### Profile

#### Get Profile
- **GET** `/api/profile`
- **Headers:** `Authorization: Bearer {token}`
- **Response:**
  ```json
  {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "created_at": "2026-07-28T12:30:00Z"
  }
  ```

## Authentication

All protected endpoints require a Bearer token in the Authorization header:

```
Authorization: Bearer {your_token}
```

## Swagger Documentation

Access the interactive API documentation at:
- **Local:** `http://localhost:8000/api/documentation`

The documentation uses PHP 8 attributes from `OpenApi\Attributes` namespace.

## Technologies

- Laravel 13
- Laravel Sanctum
- L5 Swagger (OpenAPI 3.0)
- PHP 8.4
- PHP 8 Attributes for OpenAPI annotations

## Project Structure

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php      # Login, Register, Logout endpoints
│   └── ProfileController.php   # Profile endpoint
├── OpenApi/
│   └── OpenApi.php             # Global OpenAPI configuration
└── Models/
    └── User.php                # User model with HasApiTokens trait
```

## License

MIT License
