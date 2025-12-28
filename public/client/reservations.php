<?php
/**
 * Client Reservations
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/reservation_service.php';

startSession();
requireRole('client');

$status = $_GET['status'] ?? null;
$reservations = ReservationService::getUserReservations($_SESSION['user_id'], $status);

$pageTitle = 'My Reservations';
include __DIR__ . '/../../views/client/header.php';
include __DIR__ . '/../../views/client/reservations.php';
include __DIR__ . '/../../views/public/footer.php';

