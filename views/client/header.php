<?php
require_once __DIR__ . '/../public/header.php';
?>

<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="<?= BASE_URL ?>/client/dashboard.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?= BASE_URL ?>/client/reservations.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'reservations.php' ? 'active' : '' ?>">
                <i class="bi bi-calendar-check"></i> Reservations
            </a>
            <a href="<?= BASE_URL ?>/client/contracts.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'contracts.php' ? 'active' : '' ?>">
                <i class="bi bi-file-text"></i> Contracts
            </a>
            <a href="<?= BASE_URL ?>/client/payments.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'active' : '' ?>">
                <i class="bi bi-credit-card"></i> Payments
            </a>
        </div>
    </div>
    <div class="col-md-9">

