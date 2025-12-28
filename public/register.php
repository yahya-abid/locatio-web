<?php
/**
 * Registration Page
 */

require_once __DIR__ . '/../app/core/auth.php';
require_once __DIR__ . '/../app/core/helpers.php';

startSession();

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(BASE_URL . '/index.php');
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        
        // Validation
        if (empty($email) || empty($password) || empty($firstName) || empty($lastName)) {
            $error = 'Please fill in all required fields.';
        } elseif (!isValidEmail($email)) {
            $error = 'Please enter a valid email address.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
            $error = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
        } else {
            $result = register($email, $password, $firstName, $lastName, $phone ?: null);
            
            if ($result['success']) {
                setFlashMessage('success', 'Registration successful! Please login.');
                redirect(BASE_URL . '/login.php');
            } else {
                $error = $result['error'] ?? 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Register';
include __DIR__ . '/../views/public/header.php';
include __DIR__ . '/../views/auth/register.php';
include __DIR__ . '/../views/public/footer.php';

