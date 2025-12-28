<?php
/**
 * Confirm Reservation
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/reservation_service.php';

startSession();
requireAnyRole(['employee', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/employee/reservations.php');
}

if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlashMessage('error', 'Invalid security token.');
    redirect(BASE_URL . '/employee/reservations.php');
}

$reservationId = $_POST['reservation_id'] ?? null;
if (!$reservationId) {
    setFlashMessage('error', 'Reservation ID required.');
    redirect(BASE_URL . '/employee/reservations.php');
}

$result = ReservationService::confirmReservation($reservationId, $_SESSION['user_id']);

if ($result['success']) {
    setFlashMessage('success', 'Reservation confirmed successfully.');
} else {
    setFlashMessage('error', $result['error'] ?? 'Failed to confirm reservation.');
}

redirect(BASE_URL . '/employee/reservations.php');

