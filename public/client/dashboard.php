<?php
/**
 * Client Dashboard
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';

startSession();
requireRole('client');

$user = getCurrentUser();
$notifications = getUserNotifications($_SESSION['user_id'], 5, true);

// Get recent reservations
require_once __DIR__ . '/../../app/services/reservation_service.php';
$recentReservations = ReservationService::getUserReservations($_SESSION['user_id'], null);

// Get active contracts
require_once __DIR__ . '/../../app/services/contract_service.php';
$activeContracts = ContractService::getUserContracts($_SESSION['user_id'], 'active');

$pageTitle = 'Client Dashboard';
include __DIR__ . '/../../views/client/header.php';
include __DIR__ . '/../../views/client/dashboard.php';
include __DIR__ . '/../../views/public/footer.php';

