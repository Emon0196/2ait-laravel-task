# Inventory Management System
This project is an inventory management system built with the TALL (Tailwind CSS, Alpine.js, Laravel, Livewire) stack. This README provides an overview of the core modules that have been implemented to date.

## Supplier Management
- This module allows for the management of all supplier information.

- Purpose: To store and maintain a centralized list of all business suppliers.

### Key Features:

- CRUD Operations: Create, Read, Update, and Delete supplier records.

- Data Fields: Each supplier record includes a name, contact person, email, phone, and address.

- List View: A paginated table view of all suppliers.

## Product Management
- This module is the core of the inventory system, handling product information.

- Purpose: To manage and track the products the business buys and sells.

### Key Features:

- CRUD Operations: Create, Read, Update, and Delete product records.

- Data Fields: Each product has a name, description, unit price, and an initial stock quantity.

- Stock Tracking: The system can track product stock levels, which will be updated by purchase and sales transactions.

- List View: A paginated table view of all products.

## 3. Purchase Management
- This module handles the creation and tracking of all purchase orders from suppliers.

- Purpose: To manage the purchasing process, from creating a new order to recording the transaction.

### Key Features:

- Purchase Order Creation: A dynamic form to create new purchase orders.

- Dynamic Line Items: The form allows for adding and removing multiple product items for a single purchase order.

- Supplier & Product Selection: Uses standard select dropdowns to link a purchase order to a supplier and a product.

- Automatic Calculation: The total price for each item and the entire order are calculated automatically.

- Purchase Order List: A paginated table showing all purchase orders.

- Edit & Delete: Functionality to update existing purchase orders or delete them entirely.

## Getting Started
To set up the project locally, please ensure you have the following installed:

   ```bash

PHP

Composer

Node.js & npm

A database (e.g., MySQL, PostgreSQL, SQLite)

Clone the repository.

Install composer dependencies: composer install

Install npm dependencies and compile assets: npm install && npm run dev

Configure your .env file with your database credentials.

Run the database migrations: php artisan migrate

Seed the database with any initial data (if provided).

Start the development server: php artisan serve