# Library Management REST API

Simple REST API for Library Management System built with Laravel.

## Prerequisites

- PHP >= 8.2
- Composer
- MySQL

## Installation

1.  Clone the repository (if applicable) or navigate to the project directory.
2.  Install dependencies:
    ```bash
    composer install
    ```
3.  Copy `.env.example` to `.env` and configure your database settings:
    ```bash
    cp .env.example .env
    ```
    Update `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`.
4.  Generate application key:
    ```bash
    php artisan key:generate
    ```
5.  Serve the application:
    ```bash
    php artisan serve
    ```
6.  **Access the UI**: Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.
    -   Login with any registered user (use API or Tinker to create one if needed, or register route if added).
    -   *Note: Registration is not implemented in UI, stick to API or seed data.*

## API Endpoints

### Authentication

-   **POST** `/api/login`
    -   Body: `{ "email": "user@example.com", "password": "password" }`
-   **POST** `/api/logout` (Requires Auth)

### Books (Requires Auth)

-   **GET** `/api/books` - List all books
-   **POST** `/api/books` - Create new book
    -   Body:
        ```json
        {
            "judul": "Laravel Mastery",
            "penulis": "Taylor Otwell",
            "penerbit": "Laravel LLC",
            "tahun_terbit": 2024,
            "stok": 10
        }
        ```
-   **GET** `/api/books/{id}` - Details of a book
-   **PUT** `/api/books/{id}` - Update a book
-   **DELETE** `/api/books/{id}` - Delete a book

### Transactions (Requires Auth)

-   **GET** `/api/transactions` - List all transactions
-   **POST** `/api/borrow` - Borrow a book
    -   Body:
        ```json
        {
            "book_id": 1,
            "borrow_date": "2024-01-01" // Optional, default to today
        }
        ```
-   **POST** `/api/return/{id}` - Return a borrowed book (by Transaction ID)

## Testing with Postman

1.  **Login**: Send POST to `/api/login`. Copy the `access_token` from the response.
2.  **Authorization**: For all other requests, go to **Authorization** tab, select **Bearer Token**, and paste the token.
3.  **Stock Logic**:
    -   Borrowing a book decreases `stok` in `books` table.
    -   Returning a book increases `stok`.
    -   Borrowing fails if `stok` is 0.

## Logic Implementation

-   **Stock Management**: Handled in `TransactionController`.
-   **Validation**: Uses Form Request classes (`StoreBookRequest`, `BorrowBookRequest`, etc.).
-   **Database**: MySQL with `users`, `books`, `transactions` tables.
