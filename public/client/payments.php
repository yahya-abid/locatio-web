<?php
/**
 * Client Payments
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';

startSession();
requireRole('client');

$payments = fetchAll(
    "SELECT p.*, c.contract_id, c.pickup_date, c.return_date,
     car.license_plate, cm.name as model_name, cb.name as brand_name
     FROM payments p
     INNER JOIN contracts c ON p.contract_id = c.contract_id
     INNER JOIN cars car ON c.car_id = car.car_id
     INNER JOIN car_models cm ON car.model_id = cm.model_id
     INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
     WHERE p.client_id = ?
     ORDER BY p.created_at DESC",
    [$_SESSION['user_id']]
);

$pageTitle = 'Payment History';
include __DIR__ . '/../../views/client/header.php';
include __DIR__ . '/../../views/client/payments.php';
include __DIR__ . '/../../views/public/footer.php';

