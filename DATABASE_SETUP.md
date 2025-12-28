# Database Setup Guide for WSL

## Common Database Connection Issues in WSL

### 1. MySQL on Windows Host

If MySQL is running on your Windows host machine:

**Step 1: Find Windows Host IP from WSL**
```bash
# In WSL, get the Windows host IP
ip route show | grep -i default | awk '{ print $3}'
# Or check /etc/resolv.conf
cat /etc/resolv.conf | grep nameserver | awk '{print $2}'
```

**Step 2: Configure MySQL on Windows to Allow Remote Connections**

1. Edit `my.ini` (usually in `C:\ProgramData\MySQL\MySQL Server X.X\`)
2. Find `bind-address` and change it to:
   ```
   bind-address = 0.0.0.0
   ```
3. Restart MySQL service on Windows

**Step 3: Create MySQL User for Remote Access**
```sql
-- Connect to MySQL on Windows
mysql -u root -p

-- Create user
CREATE USER 'wsl_user'@'%' IDENTIFIED BY 'wsl_password';
GRANT ALL PRIVILEGES ON car_rental.* TO 'wsl_user'@'%';
FLUSH PRIVILEGES;
```

**Step 4: Update config.php**
```php
define('DB_HOST', '172.21.192.1'); // Your Windows host IP from WSL
define('DB_USER', 'wsl_user');
define('DB_PASS', 'wsl_password');
```

### 2. MySQL in WSL

If MySQL is installed in WSL:

**Step 1: Install MySQL in WSL (if not installed)**
```bash
sudo apt update
sudo apt install mysql-server
sudo service mysql start
```

**Step 2: Create Database and User**
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE car_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'wsl_user'@'localhost' IDENTIFIED BY 'wsl_password';
GRANT ALL PRIVILEGES ON car_rental.* TO 'wsl_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

**Step 3: Update config.php**
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'wsl_user');
define('DB_PASS', 'wsl_password');
```

**Step 4: Import Schema**
```bash
mysql -u wsl_user -p car_rental < database/schema.sql
mysql -u wsl_user -p car_rental < database/seed_data.sql
```

### 3. Test Connection

**Option 1: Use the test script**
Visit: `http://localhost:8000/test-db.php`

**Option 2: Test from command line**
```bash
# Test connection
mysql -h 172.21.192.1 -u wsl_user -p car_rental

# Or if MySQL is in WSL
mysql -h localhost -u wsl_user -p car_rental
```

### 4. Common Issues

**Issue: "Access denied for user"**
- Check username and password
- Verify user has privileges: `SHOW GRANTS FOR 'wsl_user'@'%';`
- Try creating user again with proper host

**Issue: "Can't connect to MySQL server"**
- Check if MySQL service is running
- Verify IP address is correct
- Check firewall settings
- Try `telnet <host> 3306` to test port connectivity

**Issue: "Unknown database 'car_rental'"**
- Create the database first
- Import schema: `mysql -u wsl_user -p car_rental < database/schema.sql`

**Issue: Connection timeout**
- Check network connectivity: `ping <host_ip>`
- Verify MySQL is listening on the correct interface
- Check MySQL error log

### 5. Quick Setup Script

If MySQL is in WSL, you can run:

```bash
# Create database and user
sudo mysql <<EOF
CREATE DATABASE IF NOT EXISTS car_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'wsl_user'@'localhost' IDENTIFIED BY 'wsl_password';
GRANT ALL PRIVILEGES ON car_rental.* TO 'wsl_user'@'localhost';
FLUSH PRIVILEGES;
EOF

# Import schema and data
mysql -u wsl_user -pwsl_password car_rental < database/schema.sql
mysql -u wsl_user -pwsl_password car_rental < database/seed_data.sql
```

### 6. Verify Setup

After setup, test with:
```bash
mysql -u wsl_user -pwsl_password car_rental -e "SELECT COUNT(*) FROM users;"
```

You should see a count of users (should be 6 if seed data imported successfully).

