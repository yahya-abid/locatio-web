<?php
/**
 * Client Contracts
 */

require_once __DIR__ . '/../../app/core/auth.php';
require_once __DIR__ . '/../../app/core/helpers.php';
require_once __DIR__ . '/../../app/services/contract_service.php';

startSession();
requireRole('client');

$status = $_GET['status'] ?? null;
$contracts = ContractService::getUserContracts($_SESSION['user_id'], $status);

$pageTitle = 'My Contracts';
include __DIR__ . '/../../views/client/header.php';
include __DIR__ . '/../../views/client/contracts.php';
include __DIR__ . '/../../views/public/footer.php';

