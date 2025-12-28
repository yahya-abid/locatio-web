<?php
/**
 * Cancel Reservation
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/reservation_service.php';

startSession();
requireRole('client');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/client/reservations.php');
}

if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    setFlashMessage('error', 'Invalid security token.');
    redirect(BASE_URL . '/client/reservations.php');
}

$reservationId = $_POST['reservation_id'] ?? null;
if (!$reservationId) {
    setFlashMessage('error', 'Reservation ID required.');
    redirect(BASE_URL . '/client/reservations.php');
}

$result = ReservationService::cancelReservation($reservationId, $_SESSION['user_id'], $_SESSION['role']);

if ($result['success']) {
    setFlashMessage('success', 'Reservation cancelled successfully.');
} else {
    setFlashMessage('error', $result['error'] ?? 'Failed to cancel reservation.');
}

redirect(BASE_URL . '/client/reservations.php');

