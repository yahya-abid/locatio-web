<?php
/**
 * Login Page
 */

require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/core/helpers.php';

startSession();

// Redirect if already logged in
if (isLoggedIn()) {
    $redirect = $_SESSION['redirect_after_login'] ?? BASE_URL . '/index.php';
    unset($_SESSION['redirect_after_login']);
    redirect($redirect);
}

$error = null;
$success = getFlashMessage('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $error = 'Please enter both email and password.';
        } else {
            if (login($email, $password)) {
                $redirect = $_SESSION['redirect_after_login'] ?? BASE_URL . '/index.php';
                unset($_SESSION['redirect_after_login']);
                
                // Redirect based on role
                if (hasRole('admin') || hasRole('employee')) {
                    $redirect = BASE_URL . '/employee/dashboard.php';
                } elseif (hasRole('client')) {
                    $redirect = BASE_URL . '/client/dashboard.php';
                }
                
                redirect($redirect);
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}

$pageTitle = 'Login';
include __DIR__ . '/../views/public/header.php';
include __DIR__ . '/../views/auth/login.php';
include __DIR__ . '/../views/public/footer.php';

