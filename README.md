# Product Orders Manager

This package provides an Admin Product Orders Manager for managing customer orders within your Laravel application.

---

## Features

- List, filter, and sort orders
- View order details and items
- Change order status with confirmation
- User permissions and access control
- Configurable order statuses
- Soft deletes for orders and items

---

## Usage

1. **View Orders**: Access a paginated list of customer orders with details such as order ID, customer name, status, and total amount.
2. **Filter & Sort**: Filter orders by status, date range, customer, or other criteria. Sort orders by date, amount, or status.
3. **Order Details**: Click on an order to view its items, shipping information, and payment status.
4. **Update Status**: Change the status of an order (e.g., Pending, Processing, Completed, Cancelled) with confirmation prompts.
5. **Soft Delete & Restore**: Soft delete orders or items, and restore them if needed.
6. **Permissions**: Manage access to order management features using user roles and permissions.

## Example Endpoints

| Method | Endpoint               | Description              |
|--------|------------------------|--------------------------|
| GET    | `/orders`              | List all orders          |
| GET    | `/orders/{id}`         | View order details       |
| POST   | `/orders/updateStatus` | Update order status      |

---

## Requirements

- PHP 8.2+
- Laravel Framework

## Update `composer.json` file

Add the following to your `composer.json` to use the package from a local path:

```json
"repositories": [
    {
        "type": "vcs",
        "url": "https://github.com/pavanraj92/admin-product-orders.git"
    }
]
```

## Installation

```bash
composer require admin/product_orders:@dev
```

## Usage

1. Publish the configuration and migration files:
    ```bash    
    php artisan product_orders:publish --force

    composer dump-autoload

    php artisan migrate
    ```
2. Access the Order manager from your admin dashboard.


## Customization

You can customize views, routes, and permissions by editing the package's configuration file.


## License

This package is open-sourced software licensed under the Dotsquares.write code in the readme.md file regarding to the admin/product_orders manager