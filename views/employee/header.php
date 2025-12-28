<?php
require_once __DIR__ . '/../public/header.php';
?>

<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="<?= BASE_URL ?>/employee/dashboard.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?= BASE_URL ?>/employee/cars.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'cars.php' ? 'active' : '' ?>">
                <i class="bi bi-car-front"></i> Cars
            </a>
            <a href="<?= BASE_URL ?>/employee/reservations.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'reservations.php' ? 'active' : '' ?>">
                <i class="bi bi-calendar-check"></i> Reservations
            </a>
            <a href="<?= BASE_URL ?>/employee/contracts.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'contracts.php' ? 'active' : '' ?>">
                <i class="bi bi-file-text"></i> Contracts
            </a>
            <?php if (hasRole('admin')): ?>
                <a href="<?= BASE_URL ?>/employee/locations.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'locations.php' ? 'active' : '' ?>">
                    <i class="bi bi-geo-alt"></i> Locations
                </a>
                <a href="<?= BASE_URL ?>/employee/users.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Users
                </a>
                <a href="<?= BASE_URL ?>/employee/audit-logs.php" class="list-group-item list-group-item-action <?= basename($_SERVER['PHP_SELF']) == 'audit-logs.php' ? 'active' : '' ?>">
                    <i class="bi bi-journal-text"></i> Audit Logs
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-9">

