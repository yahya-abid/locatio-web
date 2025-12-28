# Installation Guide

## Quick Start

### 1. Database Setup

1. Create a MySQL database:
   ```sql
   CREATE DATABASE car_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import the schema:
   ```bash
   mysql -u root -p car_rental < database/schema.sql
   ```

3. Import seed data (optional, for testing):
   ```bash
   mysql -u root -p car_rental < database/seed_data.sql
   ```

### 2. Configuration

Edit `app/config/config.php`:

```php
// Database settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'car_rental');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Base URL - adjust to your setup
define('BASE_URL', 'http://localhost/auto2/public');
```

### 3. Web Server Setup

#### Apache
- Point document root to `public/` directory
- Ensure mod_rewrite is enabled
- `.htaccess` file is included

#### Nginx
Add to your server block:
```nginx
root /path/to/auto2/public;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
    fastcgi_index index.php;
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
}
```

### 4. Permissions

```bash
# Make sure web server can read files
chmod -R 755 /path/to/auto2

# Create upload directory if needed
mkdir -p public/assets/images/uploads
chmod 755 public/assets/images/uploads
```

### 5. Test Installation

1. Navigate to your BASE_URL
2. You should see the home page
3. Try logging in with:
   - **Admin**: admin@carrental.com / password123
   - **Employee**: employee1@carrental.com / password123
   - **Client**: client1@example.com / password123

## Troubleshooting

### Database Connection Error
- Check database credentials in `app/config/config.php`
- Verify MySQL service is running
- Ensure database exists

### 404 Errors
- Check BASE_URL configuration
- Verify web server document root points to `public/`
- Check .htaccess is being read (Apache)

### Session Issues
- Check PHP session directory is writable
- Verify session configuration in `app/config/config.php`

### Permission Denied
- Check file permissions (755 for directories, 644 for files)
- Verify web server user has read access

## Production Deployment

1. **Security**:
   - Change all default passwords
   - Set `display_errors` to 0 in `app/config/config.php`
   - Use HTTPS
   - Restrict database user permissions

2. **Performance**:
   - Enable PHP OPcache
   - Use MySQL query cache
   - Consider using a CDN for static assets

3. **Backup**:
   - Regular database backups
   - Backup uploaded files
   - Keep code in version control

