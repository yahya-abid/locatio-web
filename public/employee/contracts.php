<?php
/**
 * Manage Contracts
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';

startSession();
requireAnyRole(['employee', 'admin']);

$status = $_GET['status'] ?? null;
$contracts = fetchAll(
    "SELECT c.*, 
     u.first_name as client_first_name, u.last_name as client_last_name,
     car.license_plate, car.color,
     cm.name as model_name,
     cb.name as brand_name
     FROM contracts c
     INNER JOIN users u ON c.client_id = u.user_id
     INNER JOIN cars car ON c.car_id = car.car_id
     INNER JOIN car_models cm ON car.model_id = cm.model_id
     INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
     " . ($status ? "WHERE c.status = ?" : "") . "
     ORDER BY c.created_at DESC",
    $status ? [$status] : []
);

$pageTitle = 'Manage Contracts';
include __DIR__ . '/../../views/employee/header.php';
include __DIR__ . '/../../views/employee/contracts.php';
include __DIR__ . '/../../views/public/footer.php';

