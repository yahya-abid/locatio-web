# Car Rental Management System

A complete web-based car rental management system built with PHP 8+, MySQL, and Bootstrap 5.

## Features

### Public Website
- Home page with car search and filtering
- Car listing with availability checking
- Car details page with reviews
- Reservation request system

### Client Dashboard
- View and manage reservations
- Track contracts and payments
- Payment history
- Notifications
- Leave reviews

### Employee/Admin Dashboard
- Manage cars, locations, and users
- Process reservations and create contracts
- Handle payments and insurance
- Maintenance management
- Incident reports
- Audit logs (admin only)

## Tech Stack

- **Backend**: PHP 8+ (Procedural + Service-based architecture)
- **Database**: MySQL (InnoDB)
- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **UI Framework**: Bootstrap 5
- **Security**: PDO prepared statements, password hashing, CSRF protection, role-based access control

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Web server (Apache/Nginx) with PHP support

### Setup Steps

1. **Clone or extract the project**
   ```bash
   cd auto2
   ```

2. **Configure Database**
   - Create a MySQL database
   - Update database credentials in `app/config/config.php`:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'car_rental');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     ```

3. **Import Database Schema**
   ```bash
   mysql -u your_username -p car_rental < database/schema.sql
   mysql -u your_username -p car_rental < database/seed_data.sql
   ```

4. **Configure Base URL**
   - Update `BASE_URL` in `app/config/config.php` to match your setup
   - Example: `define('BASE_URL', 'http://localhost/auto2/public');`

5. **Set Permissions**
   - Ensure the web server can read/write to the project directory
   - Create upload directory if needed: `public/assets/images/uploads/`

6. **Access the Application**
   - Navigate to your configured BASE_URL
   - Default login credentials (from seed data):
     - **Admin**: admin@carrental.com / password123
     - **Employee**: employee1@carrental.com / password123
     - **Client**: client1@example.com / password123

## Project Structure

```
auto2/
├── app/
│   ├── config/          # Configuration files
│   ├── core/            # Core functionality (db, auth, helpers)
│   ├── models/          # Data models (if needed)
│   ├── controllers/     # Request handlers
│   └── services/        # Business logic services
├── public/              # Public web root
│   ├── assets/          # CSS, JS, images
│   ├── client/          # Client dashboard pages
│   ├── employee/        # Employee/Admin dashboard pages
│   └── index.php        # Public entry point
├── views/               # View templates
│   ├── auth/            # Authentication views
│   ├── client/          # Client dashboard views
│   ├── employee/        # Employee dashboard views
│   └── public/          # Public website views
└── database/           # Database files
    ├── schema.sql       # Database schema
    └── seed_data.sql    # Sample data
```

## Security Features

- **Prepared Statements**: All database queries use PDO prepared statements
- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **CSRF Protection**: Token-based CSRF protection on all forms
- **Session Security**: Secure session configuration
- **Role-Based Access**: Three-tier role system (client, employee, admin)
- **Input Validation**: Server-side validation on all inputs
- **SQL Injection Prevention**: PDO prepared statements
- **XSS Prevention**: Output escaping with `htmlspecialchars()`

## Business Logic

### Car Availability
- Checks active contracts
- Checks confirmed reservations
- Checks maintenance schedules
- Real-time availability calculation

### Price Calculation
- Automatic daily rate calculation
- Insurance fee calculation
- Additional fees and discounts
- Total amount computation

### Contract Workflow
1. Client creates reservation (pending)
2. Employee confirms reservation
3. Employee creates contract from reservation
4. Contract activated when car is picked up
5. Contract completed when car is returned

## Database Schema

The database includes the following main tables:
- `users` - Clients, employees, and admins
- `locations` - Rental locations
- `cars` - Vehicle inventory
- `car_brands` - Car manufacturers
- `car_models` - Car models
- `reservations` - Reservation requests
- `contracts` - Rental contracts
- `payments` - Payment records
- `insurance` - Insurance records
- `maintenance` - Maintenance records
- `incidents` - Incident reports
- `reviews` - Customer reviews
- `notifications` - User notifications
- `audit_logs` - System audit trail

## Development Notes

### Adding New Features
1. Create service class in `app/services/`
2. Create controller/entry point in `public/`
3. Create view template in `views/`
4. Update navigation if needed

### Database Changes
1. Update `database/schema.sql`
2. Create migration script if needed
3. Update seed data if applicable

### Security Considerations
- Always use prepared statements
- Validate and sanitize all inputs
- Use CSRF tokens on forms
- Check user permissions
- Log important actions

## License

This project is provided as-is for educational and commercial use.

## Support

For issues or questions, please review the code comments and documentation within the project files.

