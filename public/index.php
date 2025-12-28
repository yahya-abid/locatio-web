<?php
/**
 * Public Home Page - Car Rental System
 */

require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/services/car_service.php';

startSession();

// Get search parameters
$pickupDate = $_GET['pickup_date'] ?? date('Y-m-d', strtotime('+1 day'));
$returnDate = $_GET['return_date'] ?? date('Y-m-d', strtotime('+3 days'));
$locationId = $_GET['location_id'] ?? null;
$minPrice = $_GET['min_price'] ?? null;
$maxPrice = $_GET['max_price'] ?? null;
$brandId = $_GET['brand_id'] ?? null;

// Get locations and brands for filters
$locations = fetchAll("SELECT * FROM locations WHERE is_active = 1 ORDER BY city, name");
$brands = fetchAll("SELECT * FROM car_brands ORDER BY name");

// Get available cars
$filters = [];
if ($minPrice) $filters['min_price'] = $minPrice;
if ($maxPrice) $filters['max_price'] = $maxPrice;
if ($brandId) $filters['brand_id'] = $brandId;

$cars = CarService::getAvailableCars($pickupDate, $returnDate, $locationId, $filters);

$pageTitle = 'Car Rental - Find Your Perfect Ride';
include __DIR__ . '/../views/public/header.php';
include __DIR__ . '/../views/public/home.php';
include __DIR__ . '/../views/public/footer.php';

