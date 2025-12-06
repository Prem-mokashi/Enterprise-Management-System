# Enterprise Management System (EMS)

A comprehensive Laravel-based enterprise resource planning system integrating HRMS, Billing, Inventory, and Training Management modules.

## Overview

Enterprise Management System is a multi-module business management platform designed to handle various organizational operations including human resources, billing, inventory management, and educational training programs. Built with Laravel 6 and Vue.js, it provides a robust solution for businesses requiring integrated management capabilities.

## Key Features

### HRMS Module
- Employee management with hierarchical structure
- Department and designation management
- Leave management system with approval workflow
- Payroll processing with salary components and deductions
- Attendance tracking
- Holiday and week-off configuration
- Manager assignment and reporting structure

### Billing & Inventory Module
- Quotation generation and management
- Order processing and tracking
- Invoice generation with GST compliance
- Purchase and sales management
- Product master with HSN/SAC codes
- Vendor and customer management
- Payment history and tracking
- Debit/Credit note management
- Multi-company support

### Lift/Elevator Management
- AMC (Annual Maintenance Contract) tracking
- Modernization project management
- Advance payment tracking
- Order copy management

### Registration & Training Module
- Course registration and management
- Workshop organization and tracking
- Internship program management
- Project registration
- Student details management
- Configurable feedback system
- Payment tracking for registrations

### Additional Features
- SMS integration for notifications
- Barcode generation
- Excel import/export functionality
- Comprehensive audit trail for all operations
- Role-based access control
- Multi-company/branch support
- GST-compliant billing (CGST, SGST, IGST)

## Technology Stack

- **Backend**: Laravel 6.2
- **Frontend**: Vue.js 2.5, Bootstrap 4, jQuery
- **Database**: MySQL
- **PHP Version**: 7.2+
- **Build Tool**: Laravel Mix with Webpack
- **Excel Processing**: Maatwebsite Excel 3.1

## Installation

### Prerequisites
- PHP >= 7.2
- Composer
- MySQL
- Node.js & NPM

### Setup Instructions

1. Clone the repository
```bash
git clone <repository-url>
cd enterprise-management-system
```

2. Install PHP dependencies
```bash
composer install
```

3. Install JavaScript dependencies
```bash
npm install
```

4. Configure environment
```bash
copy .env.example .env
```

5. Update `.env` file with your database credentials
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=emp_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

6. Generate application key
```bash
php artisan key:generate
```

7. Import database
```bash
mysql -u root -p emp_management < emp_management.sql
```

8. Compile assets
```bash
npm run dev
```

9. Start development server
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Database Structure

The system includes 100+ tables organized into:
- **Master Tables**: Core configuration and reference data
- **Transaction Tables**: Sales, purchases, payments, registrations
- **Audit Tables**: Complete audit trail for all operations
- **User Management**: Authentication and authorization

## Module Access

The system supports role-based access with the following modules:
- HRMS Module
- Registration Module
- Inventory Module
- Billing Module

Access is controlled through user permissions configured in the admin panel.

## Production Deployment

For production deployment:

1. Set environment to production in `.env`
```
APP_ENV=production
APP_DEBUG=false
```

2. Optimize application
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Compile assets for production
```bash
npm run production
```

4. Configure web server (Apache/Nginx) to point to `/public` directory

## Security

- Uses Laravel's built-in authentication
- CSRF protection enabled
- Password hashing with bcrypt
- SQL injection protection via Eloquent ORM
- XSS protection

## Contributing

Contributions are welcome. Please follow these guidelines:
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is proprietary software. All rights reserved.

## Support

For support and queries, please contact the development team.
