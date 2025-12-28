<?php
/**
 * Logout
 */

require_once __DIR__ . '/../app/core/auth.php';

startSession();
logout();
redirect(BASE_URL . '/index.php');

