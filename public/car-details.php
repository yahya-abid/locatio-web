<?php
/**
 * Car Details Page
 */

require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/services/car_service.php';

startSession();

$carId = $_GET['id'] ?? null;
if (!$carId) {
    redirect(BASE_URL . '/index.php');
}

$car = CarService::getCarDetails($carId);
if (!$car) {
    redirect(BASE_URL . '/index.php?error=car_not_found');
}

// Get reviews
$reviews = fetchAll(
    "SELECT r.*, u.first_name, u.last_name 
     FROM reviews r
     INNER JOIN users u ON r.client_id = u.user_id
     WHERE r.car_id = ? AND r.is_approved = 1
     ORDER BY r.created_at DESC
     LIMIT 10",
    [$carId]
);

// Get pickup/return dates from query or default
$pickupDate = $_GET['pickup_date'] ?? date('Y-m-d', strtotime('+1 day'));
$returnDate = $_GET['return_date'] ?? date('Y-m-d', strtotime('+3 days'));

// Check availability
$isAvailable = CarService::isCarAvailable($carId, $pickupDate, $returnDate);

$pageTitle = $car['brand_name'] . ' ' . $car['model_name'] . ' - Car Details';
include __DIR__ . '/../views/public/header.php';
include __DIR__ . '/../views/public/car-details.php';
include __DIR__ . '/../views/public/footer.php';

