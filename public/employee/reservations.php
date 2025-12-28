<?php
/**
 * Manage Reservations
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/reservation_service.php';

startSession();
requireAnyRole(['employee', 'admin']);

$status = $_GET['status'] ?? null;
$page = $_GET['page'] ?? 1;
$reservations = ReservationService::getAllReservations($status, $page);

$pageTitle = 'Manage Reservations';
include __DIR__ . '/../../views/employee/header.php';
include __DIR__ . '/../../views/employee/reservations.php';
include __DIR__ . '/../../views/public/footer.php';

