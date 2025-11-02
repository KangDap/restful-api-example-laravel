### RESTful API Example with Laravel 12

#### List Endpoint
**Base URL:** http://127.0.0.1:8000

| Method | Endpoint | Description | Status Code |
|:-------|:----------|:-----------|:-------------|
| GET | `/api/customers` | Get list of all customers  | `200` |
| GET | `/api/customers/{id}` | Get customers by ID | `200` / `404` |
| POST | `/api/customers` | Create new customer data | `201` / `422` |
| PUT / PATCH | `/api/customers/{id}` | Update customer data by ID | `200` / `404` / `422` |
| DELETE | `/api/customers/{id}` | Delete customer data by ID | `200` / `404` |

#### How to Use
**NOTE:** Use **Postman Desktop App** or **Postman Web with Postman Agent** to test locally. 

- Clone this repository.

- Change current directory to project's folder
    ```bash
    cd repo-name
    ```

- Import database from [`dbcustomer.sql`](dbcustomer.sql)

- Config your own `.env` file.

- Run local server

    ```bash
    php artisan serve
    ```
- Open Postman Desktop App (or Postman Web with Postman Agent installed).

- Test every endpoint that has been described before.
