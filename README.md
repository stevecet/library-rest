# Library API

A RESTful API built with Symfony 7.4 for managing a library system with books and authors. The API features JWT authentication, comprehensive CRUD operations, and follows modern PHP development practices.

##  Features

-   **RESTful API** with JSON responses
-   **JWT Authentication** using LexikJWTAuthenticationBundle
-   **Entity Management**:
    -   Books (title, cover text, author relationship)
    -   Authors (first name, last name, books collection)
    -   Users (email-based authentication with roles)
-   **CRUD Operations** for Books and Authors
-   **Data Validation** with Symfony Validator
-   **Database Migrations** with Doctrine
-   **Test Fixtures** for development and testing
-   **PHPUnit Tests** for controllers
-   **Docker Support** for containerized deployment

## Requirements

-   PHP 8.2 or higher
-   Composer
-   MySQL (or modify `DATABASE_URL` for other databases)
-   OpenSSL (for JWT key generation)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd Library
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

Copy the `.env` file and configure your database connection:

```bash
cp .env .env.local
```

Edit `.env.local` and update the `DATABASE_URL`:

```env
DATABASE_URL="mysql://username:password@127.0.0.1:5432/library_db?serverVersion=16&charset=utf8"
```

### 4. Generate JWT Keys

```bash
php bin/console lexik:jwt:generate-keypair
```

This will create private and public keys in `config/jwt/`:

-   `private.pem` (private key)
-   `public.pem` (public key)

### 5. Create Database and Run Migrations

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 6. Load Fixtures (Optional)

Load sample data including users, authors, and books:

```bash
php bin/console doctrine:fixtures:load
```

This creates:

-   **User**: `user@bookapi.com` (password: `password`) - Role: `ROLE_USER`
-   **Admin**: `admin@bookapi.com` (password: `password`) - Role: `ROLE_ADMIN`
-   **10 Authors** with sample data
-   **20 Books** with random author assignments

### 7. Start the Development Server

```bash
symfony server:start
```

Or use PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

## Authentication

The API uses JWT (JSON Web Tokens) for authentication. All API endpoints (except login) require a valid JWT token.

### Login

**Endpoint**: `POST /api/login_check`

**Request Body**:

```json
{
    "username": "user@bookapi.com",
    "password": "password"
}
```

**Response**:

```json
{
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### Using the Token

Include the token in the `Authorization` header for all subsequent requests:

```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

## API Endpoints

### Books

| Method | Endpoint          | Description         | Auth Required |
| ------ | ----------------- | ------------------- | ------------- |
| GET    | `/api/books`      | Get all books       | Yes           |
| GET    | `/api/books/{id}` | Get a specific book | Yes           |
| POST   | `/api/books`      | Create a new book   | Yes           |
| PUT    | `/api/books/{id}` | Update a book       | Yes           |
| DELETE | `/api/books/{id}` | Delete a book       | Yes           |

#### Create Book Example

**Request**: `POST /api/books`

```json
{
    "title": "The Great Gatsby",
    "coverText": "A classic American novel set in the Jazz Age"
}
```

**Response**: `201 Created`

```json
{
    "id": 1,
    "title": "The Great Gatsby",
    "coverText": "A classic American novel set in the Jazz Age",
    "author": null
}
```

#### Update Book Example

**Request**: `PUT /api/books/1`

```json
{
    "title": "The Great Gatsby - Updated",
    "coverText": "An updated description"
}
```

### Authors

| Method | Endpoint           | Description           | Auth Required |
| ------ | ------------------ | --------------------- | ------------- |
| GET    | `/api/author`      | Get all authors       | Yes           |
| GET    | `/api/author/{id}` | Get a specific author | Yes           |
| POST   | `/api/author`      | Create a new author   | Yes           |
| PUT    | `/api/author/{id}` | Update an author      | Yes           |
| DELETE | `/api/author/{id}` | Delete an author      | Yes           |

#### Create Author Example

**Request**: `POST /api/author`

```json
{
    "firstName": "F. Scott",
    "lastName": "Fitzgerald"
}
```

**Response**: `201 Created`

```json
[
    {
        "id": 1,
        "firstName": "F. Scott",
        "lastName": "Fitzgerald"
    },
    {
        "message": "user updated successfully"
    }
]
```

## Database Schema

### Entities

**User**

-   `id` (int, primary key)
-   `email` (string, unique)
-   `roles` (array)
-   `password` (string, hashed)

**Author**

-   `id` (int, primary key)
-   `firstName` (string, max 255, required)
-   `lastName` (string, max 255, required)
-   `Books` (one-to-many relationship)

**Book**

-   `id` (int, primary key)
-   `title` (string, max 255)
-   `coverText` (text, nullable)
-   `author` (many-to-one relationship)

## Testing

Run the test suite using PHPUnit:

```bash
./bin/phpunit
```

Or using Composer:

```bash
composer test
```

The test configuration is defined in `phpunit.dist.xml` and tests are located in the `tests/` directory.

## Docker Support

A Dockerfile is included for containerized deployment:

```bash
docker build -t library-api .
docker run -p 8000:8000 library-api
```

## Project Structure

```
Library/
├── bin/                    # Console scripts
├── config/                 # Configuration files
│   ├── packages/          # Bundle configurations
│   ├── routes/            # Routing configurations
│   └── jwt/               # JWT keys (gitignored)
├── migrations/            # Database migrations
├── public/                # Web root
│   └── index.php         # Front controller
├── src/
│   ├── Controller/       # API Controllers
│   ├── DataFixtures/     # Test data fixtures
│   ├── Domain/           # Domain logic (CQRS/DDD structure)
│   ├── Entity/           # Doctrine entities
│   ├── EventSubscriber/  # Event subscribers
│   └── Repository/       # Doctrine repositories
├── tests/                # PHPUnit tests
├── var/                  # Cache and logs (gitignored)
├── vendor/               # Composer dependencies (gitignored)
├── .env                  # Environment variables template
├── composer.json         # PHP dependencies
├── dockerfile            # Docker configuration
└── phpunit.dist.xml      # PHPUnit configuration
```

## Development

### Code Style

The project follows Symfony coding standards. An `.editorconfig` file is included for consistent code formatting.

### Adding New Entities

1. Create the entity using Symfony Maker:

    ```bash
    php bin/console make:entity
    ```

2. Generate a migration:

    ```bash
    php bin/console make:migration
    ```

3. Run the migration:
    ```bash
    php bin/console doctrine:migrations:migrate
    ```

### Creating Controllers

Use Symfony Maker to generate controllers:

```bash
php bin/console make:controller
```

## Security

-   Passwords are hashed using Symfony's password hasher
-   JWT tokens are used for API authentication
-   Access control is configured in `config/packages/security.yaml`
-   All API endpoints require authentication except `/api/login_check`
-   JWT keys are gitignored and must be generated locally

## Environment Variables

Key environment variables (defined in `.env`):

-   `APP_ENV` - Application environment (dev, prod, test)
-   `APP_SECRET` - Application secret key
-   `DATABASE_URL` - Database connection string
-   `JWT_SECRET_KEY` - Path to JWT private key
-   `JWT_PUBLIC_KEY` - Path to JWT public key
-   `JWT_PASSPHRASE` - JWT passphrase

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is proprietary software.

## Acknowledgments

Built with:

-   [Symfony 7.4](https://symfony.com/)
-   [Doctrine ORM](https://www.doctrine-project.org/)
-   [LexikJWTAuthenticationBundle](https://github.com/lexik/LexikJWTAuthenticationBundle)
-   [PHPUnit](https://phpunit.de/)

---

**Note**: This is a learning/development project. For production use, ensure proper security measures, error handling, and performance optimizations are in place.
