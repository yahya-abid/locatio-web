<?php
/**
 * Create Contract from Reservation
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/contract_service.php';

startSession();
requireAnyRole(['employee', 'admin']);

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $reservationId = $_POST['reservation_id'] ?? null;
        $insuranceType = $_POST['insurance_type'] ?? 'basic';
        $additionalFees = floatval($_POST['additional_fees'] ?? 0);
        $discount = floatval($_POST['discount'] ?? 0);
        
        if (!$reservationId) {
            $error = 'Reservation ID required.';
        } else {
            $result = ContractService::createContractFromReservation(
                $reservationId,
                $_SESSION['user_id'],
                $insuranceType,
                $additionalFees,
                $discount
            );
            
            if ($result['success']) {
                setFlashMessage('success', 'Contract created successfully.');
                redirect(BASE_URL . '/employee/contracts.php');
            } else {
                $error = $result['error'] ?? 'Failed to create contract.';
            }
        }
    }
}

if ($error && $_SERVER['REQUEST_METHOD'] === 'POST') {
    setFlashMessage('error', $error);
    redirect(BASE_URL . '/employee/reservations.php');
}

// GET request - show form
$reservationId = $_GET['reservation_id'] ?? $_POST['reservation_id'] ?? null;
if (!$reservationId) {
    redirect(BASE_URL . '/employee/reservations.php');
}

$reservation = fetchOne(
    "SELECT r.*, 
     u.first_name, u.last_name, u.email, u.phone,
     c.license_plate, c.color,
     cm.name as model_name,
     cb.name as brand_name
     FROM reservations r
     INNER JOIN users u ON r.client_id = u.user_id
     INNER JOIN cars c ON r.car_id = c.car_id
     INNER JOIN car_models cm ON c.model_id = cm.model_id
     INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
     WHERE r.reservation_id = ? AND r.status = 'confirmed'",
    [$reservationId]
);

if (!$reservation) {
    setFlashMessage('error', 'Reservation not found or not confirmed.');
    redirect(BASE_URL . '/employee/reservations.php');
}

$error = getFlashMessage('error');
$pageTitle = 'Create Contract';
include __DIR__ . '/../../views/employee/header.php';
include __DIR__ . '/../../views/employee/create-contract.php';
include __DIR__ . '/../../views/public/footer.php';
