# E-Commerce Platform

A full-featured e-commerce platform built with Laravel, featuring customer authentication, admin panel, product management, shopping cart, checkout, and order tracking.

## Features

### Customer Features
- ✅ User registration, login, and password reset
- ✅ Browse products with categories and filters
- ✅ Product detail pages with variations
- ✅ Shopping cart management
- ✅ Checkout process with address management
- ✅ Order history and tracking
- ✅ Customer dashboard

### Admin Features
- ✅ Admin dashboard with statistics
- ✅ Product Management (CRUD) with variations
- ✅ Category Management (CRUD)
- ✅ Order Management with status updates and tracking
- ✅ User Management with roles (Admin, Sub-admin, Customer)

## Tech Stack

- **Backend**: Laravel 12
- **Database**: MySQL
- **Frontend**: Blade Templates with Tailwind CSS
- **Authentication**: Laravel Breeze

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- MySQL
- Node.js & NPM

### Setup Steps

1. **Clone the repository** (or navigate to project directory)
   ```bash
   cd ecomm-app
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Update `.env` file with your database credentials**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecomm_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Create storage link**
   ```bash
   php artisan storage:link
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Build assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

## Creating Admin User

After running migrations, create an admin user using Tinker:

```bash
php artisan tinker
```

Then run:
```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@example.com';
$user->password = Hash::make('password');
$user->role = 'admin';
$user->save();
```

Or use the admin panel to create users after logging in as admin.

## Default Routes

### Storefront
- `/` - Home page
- `/products` - Product listing
- `/products/{slug}` - Product detail
- `/cart` - Shopping cart
- `/checkout` - Checkout page
- `/dashboard` - Customer dashboard
- `/orders` - Order history

### Admin Panel
- `/admin/dashboard` - Admin dashboard
- `/admin/categories` - Category management
- `/admin/products` - Product management
- `/admin/orders` - Order management
- `/admin/users` - User management

## Database Structure

### Main Tables
- `users` - User accounts with roles
- `categories` - Product categories
- `products` - Products
- `product_variations` - Product variations (size, color, etc.)
- `addresses` - User shipping/billing addresses
- `cart_items` - Shopping cart items
- `orders` - Orders
- `order_items` - Order line items

## User Roles

- **customer** - Regular customers (default)
- **sub_admin** - Sub-administrators with limited access
- **admin** - Full administrative access

## Features in Detail

### Product Management
- Create, edit, delete products
- Add product variations (size, color, etc.)
- Upload multiple product images
- Set featured products
- Manage stock quantities

### Order Management
- View all orders
- Update order status (pending, processing, shipped, delivered, cancelled)
- Add tracking numbers
- View order details

### Shopping Cart
- Add products to cart
- Update quantities
- Remove items
- View cart total

### Checkout
- Shipping and billing address forms
- Order summary
- Payment method selection (placeholder)
- Order confirmation

## Notes

- Payment processing is a placeholder - integrate with your preferred payment gateway
- Image uploads are stored in `storage/app/public`
- Make sure to run `php artisan storage:link` to create the symbolic link
- The application uses Laravel Breeze for authentication

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
