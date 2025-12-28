<?php
/**
 * Manage Cars
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/car_service.php';

startSession();
requireAnyRole(['employee', 'admin']);

$page = $_GET['page'] ?? 1;
$filters = [
    'status' => $_GET['status'] ?? null,
    'location_id' => $_GET['location_id'] ?? null,
    'brand_id' => $_GET['brand_id'] ?? null
];

$cars = CarService::getAllCars($page, $filters);
$totalCars = CarService::getTotalCarsCount($filters);
$totalPages = getTotalPages($totalCars);

// Get locations and brands for filters
$locations = fetchAll("SELECT * FROM locations WHERE is_active = 1 ORDER BY city, name");
$brands = fetchAll("SELECT * FROM car_brands ORDER BY name");

$pageTitle = 'Manage Cars';
include __DIR__ . '/../../views/employee/header.php';
include __DIR__ . '/../../views/employee/cars.php';
include __DIR__ . '/../../views/public/footer.php';

