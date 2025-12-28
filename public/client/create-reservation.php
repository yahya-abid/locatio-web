<?php
/**
 * Create Reservation
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/reservation_service.php';

startSession();
requireRole('client');

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $data = [
            'client_id' => $_SESSION['user_id'],
            'car_id' => $_POST['car_id'] ?? null,
            'pickup_location_id' => $_POST['pickup_location_id'] ?? null,
            'return_location_id' => $_POST['return_location_id'] ?? $_POST['pickup_location_id'],
            'pickup_date' => $_POST['pickup_date'] ?? null,
            'return_date' => $_POST['return_date'] ?? null,
            'special_requests' => $_POST['special_requests'] ?? null
        ];
        
        if (empty($data['car_id']) || empty($data['pickup_location_id']) || 
            empty($data['pickup_date']) || empty($data['return_date'])) {
            $error = 'Please fill in all required fields.';
        } else {
            $result = ReservationService::createReservation($data);
            
            if ($result['success']) {
                setFlashMessage('success', 'Reservation request submitted successfully!');
                redirect(BASE_URL . '/client/reservations.php');
            } else {
                $error = $result['error'] ?? 'Failed to create reservation.';
            }
        }
    }
}

if ($error) {
    setFlashMessage('error', $error);
    redirect(BASE_URL . '/index.php');
}

