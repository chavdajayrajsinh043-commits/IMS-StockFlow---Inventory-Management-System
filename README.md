# Stock Flow Inventory Management System (IMS)

A comprehensive web-based inventory management system built with PHP and MySQL, designed to help businesses efficiently manage their products, customers, suppliers, purchases, and sales.

## Features

### User Management
- Multi-role authentication (Admin, Manager, Staff)
- Secure login system
- User profile management

### Product Management
- Add, edit, and delete products
- Track product details (name, brand, category, pricing)
- Inventory tracking with stock levels

### Customer Management
- Customer database with contact information
- Purchase history tracking
- Customer details and editing

### Supplier Management
- Supplier information management
- Contact person details
- Purchase tracking from suppliers

### Purchase Management
- Record purchases from suppliers
- Track payment status
- Purchase history and details

### Sales Management
- Record sales to customers
- Track payment and order status
- Sales reporting

### Inventory Tracking
- Real-time stock monitoring
- Reorder level alerts
- Stock updates with purchases and sales

### Reporting
- Comprehensive reports on sales, purchases, and inventory
- Dashboard with key metrics

## Requirements

- PHP 7.0 or higher
- MySQL 5.6 or higher
- Web server (Apache recommended)
- XAMPP/WAMP for local development

## Installation

1. **Clone or Download the Project**
   - Place the project files in your web server's root directory (e.g., `htdocs` for XAMPP)

2. **Database Setup**
   - Create a new MySQL database named `db_sf_ims`
   - Import the `database_setup.sql` file to create tables and insert sample data
   - Update database connection settings in `config/db_conn.php` if needed

3. **Configuration**
   - Ensure your web server is running
   - Access the application through your browser (e.g., `http://localhost/project/ims`)

## Default Login Credentials

- **Admin**: username: `admin`, password: `admin123`
- **Manager**: username: `manager`, password: `manager123`
- **Staff**: username: `staff`, password: `staff123`

## Project Structure

```
ims/
├── assets/           # CSS, JS, Images
├── config/           # Database and authentication helpers
├── includes/         # Header, footer, navbar components
├── pages/            # Main application pages
├── database_setup.sql # Database schema and sample data
├── index.php         # Main entry point
└── README.md         # This file
```

## Usage

1. Login with appropriate credentials
2. Navigate through the dashboard
3. Use the sidebar to access different modules:
   - Dashboard: Overview of key metrics
   - Products: Manage inventory items
   - Customers: Customer database
   - Suppliers: Supplier management
   - Purchases: Record and track purchases
   - Sales: Record and track sales
   - Reports: View detailed reports
   - Settings: System configuration

## Security Notes

- Change default passwords after first login
- Ensure proper file permissions on the server
- Keep the application updated with security patches

## Contributing

Feel free to contribute to the project by submitting issues or pull requests.

## License

This project is open-source. Please check individual files for license information.