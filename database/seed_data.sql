-- Seed Data for Car Rental Management System
USE car_rental;

-- Insert car brands
INSERT INTO car_brands (name) VALUES
('Toyota'), ('Honda'), ('Ford'), ('BMW'), ('Mercedes-Benz'),
('Audi'), ('Volkswagen'), ('Nissan'), ('Chevrolet'), ('Hyundai');

-- Insert car models
INSERT INTO car_models (brand_id, name, year) VALUES
-- Toyota
(1, 'Camry', 2023), (1, 'Corolla', 2023), (1, 'RAV4', 2023), (1, 'Prius', 2023),
-- Honda
(2, 'Civic', 2023), (2, 'Accord', 2023), (2, 'CR-V', 2023),
-- Ford
(3, 'F-150', 2023), (3, 'Mustang', 2023), (3, 'Explorer', 2023),
-- BMW
(4, '3 Series', 2023), (4, '5 Series', 2023), (4, 'X5', 2023),
-- Mercedes-Benz
(5, 'C-Class', 2023), (5, 'E-Class', 2023), (5, 'GLE', 2023),
-- Audi
(6, 'A4', 2023), (6, 'A6', 2023), (6, 'Q5', 2023),
-- Volkswagen
(7, 'Jetta', 2023), (7, 'Passat', 2023), (7, 'Tiguan', 2023),
-- Nissan
(8, 'Altima', 2023), (8, 'Sentra', 2023), (8, 'Rogue', 2023),
-- Chevrolet
(9, 'Malibu', 2023), (9, 'Equinox', 2023), (9, 'Silverado', 2023),
-- Hyundai
(10, 'Elantra', 2023), (10, 'Sonata', 2023), (10, 'Tucson', 2023);

-- Insert locations
INSERT INTO locations (name, address, city, state, zip_code, country, phone) VALUES
('Downtown Branch', '123 Main Street', 'New York', 'NY', '10001', 'USA', '555-0101'),
('Airport Branch', '456 Airport Road', 'New York', 'NY', '11430', 'USA', '555-0102'),
('Suburban Branch', '789 Park Avenue', 'Newark', 'NJ', '07102', 'USA', '555-0103'),
('City Center Branch', '321 Broadway', 'Boston', 'MA', '02108', 'USA', '555-0104');

-- Insert users (password is 'password123' hashed with password_hash)
-- Admin
INSERT INTO users (email, password_hash, first_name, last_name, phone, role) VALUES
('admin@carrental.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', '555-0001', 'admin');

-- Employees
INSERT INTO users (email, password_hash, first_name, last_name, phone, role) VALUES
('employee1@carrental.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Employee', '555-1001', 'employee'),
('employee2@carrental.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane', 'Manager', '555-1002', 'employee');

-- Clients
INSERT INTO users (email, password_hash, first_name, last_name, phone, role) VALUES
('client1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Alice', 'Smith', '555-2001', 'client'),
('client2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bob', 'Johnson', '555-2002', 'client'),
('client3@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Charlie', 'Brown', '555-2003', 'client');

-- Insert cars
INSERT INTO cars (model_id, location_id, license_plate, vin, color, mileage, daily_rate, status, fuel_type, transmission, seats, description) VALUES
-- Available cars
(1, 1, 'NYC-001', '1HGBH41JXMN109186', 'Silver', 15000, 45.00, 'available', 'gasoline', 'automatic', 5, 'Comfortable sedan perfect for city driving'),
(2, 1, 'NYC-002', '1HGBH41JXMN109187', 'White', 12000, 40.00, 'available', 'gasoline', 'automatic', 5, 'Economical and fuel-efficient'),
(3, 1, 'NYC-003', '1HGBH41JXMN109188', 'Black', 18000, 55.00, 'available', 'gasoline', 'automatic', 5, 'Spacious SUV for family trips'),
(5, 2, 'NYC-004', '1HGBH41JXMN109189', 'Red', 10000, 42.00, 'available', 'gasoline', 'manual', 5, 'Sporty and fun to drive'),
(6, 2, 'NYC-005', '1HGBH41JXMN109190', 'Blue', 20000, 50.00, 'available', 'gasoline', 'automatic', 5, 'Reliable mid-size sedan'),
(10, 2, 'NYC-006', '1HGBH41JXMN109191', 'Gray', 8000, 75.00, 'available', 'gasoline', 'automatic', 5, 'Luxury sedan with premium features'),
(13, 3, 'NYC-007', '1HGBH41JXMN109192', 'White', 25000, 80.00, 'available', 'gasoline', 'automatic', 5, 'Premium luxury vehicle'),
(16, 3, 'NYC-008', '1HGBH41JXMN109193', 'Black', 15000, 70.00, 'available', 'gasoline', 'automatic', 5, 'Elegant German engineering'),
(4, 1, 'NYC-009', '1HGBH41JXMN109194', 'Green', 5000, 48.00, 'available', 'hybrid', 'automatic', 5, 'Eco-friendly hybrid vehicle'),
(7, 2, 'NYC-010', '1HGBH41JXMN109195', 'Silver', 30000, 65.00, 'available', 'diesel', 'automatic', 7, 'Large SUV perfect for groups');

-- Sample reservation
INSERT INTO reservations (client_id, car_id, pickup_location_id, return_location_id, pickup_date, return_date, daily_rate, total_days, total_amount, status) VALUES
(4, 1, 1, 1, DATE_ADD(NOW(), INTERVAL 2 DAY), DATE_ADD(NOW(), INTERVAL 5 DAY), 45.00, 3, 135.00, 'confirmed');

-- Sample contract
INSERT INTO contracts (reservation_id, client_id, car_id, employee_id, pickup_location_id, return_location_id, pickup_date, return_date, daily_rate, total_days, subtotal, insurance_fee, total_amount, status) VALUES
(1, 4, 1, 2, 1, 1, DATE_ADD(NOW(), INTERVAL 2 DAY), DATE_ADD(NOW(), INTERVAL 5 DAY), 45.00, 3, 135.00, 15.00, 150.00, 'active');

-- Sample payment
INSERT INTO payments (contract_id, client_id, amount, payment_method, payment_status, payment_date) VALUES
(1, 4, 150.00, 'credit_card', 'completed', NOW());

-- Sample insurance
INSERT INTO insurance (contract_id, insurance_type, daily_rate, total_amount, coverage_details) VALUES
(1, 'basic', 5.00, 15.00, 'Basic liability coverage up to $50,000');

-- Sample review
INSERT INTO reviews (contract_id, client_id, car_id, rating, comment, is_approved) VALUES
(1, 4, 1, 5, 'Great car, very clean and comfortable!', TRUE);

-- Sample notification
INSERT INTO notifications (user_id, title, message, type, is_read) VALUES
(4, 'Reservation Confirmed', 'Your reservation for Toyota Camry has been confirmed.', 'success', FALSE);

