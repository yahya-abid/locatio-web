<?php
/**
 * Employee/Admin Dashboard
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';

startSession();
requireAnyRole(['employee', 'admin']);

// Get statistics
$totalCars = fetchOne("SELECT COUNT(*) as total FROM cars")['total'];
$availableCars = fetchOne("SELECT COUNT(*) as total FROM cars WHERE status = 'available'")['total'];
$activeContracts = fetchOne("SELECT COUNT(*) as total FROM contracts WHERE status = 'active'")['total'];
$pendingReservations = fetchOne("SELECT COUNT(*) as total FROM reservations WHERE status = 'pending'")['total'];

// Get recent reservations
require_once __DIR__ . '/../../app/services/reservation_service.php';
$recentReservations = ReservationService::getAllReservations('pending', 1);

$pageTitle = 'Employee Dashboard';
include __DIR__ . '/../../views/employee/header.php';
include __DIR__ . '/../../views/employee/dashboard.php';
include __DIR__ . '/../../views/public/footer.php';

