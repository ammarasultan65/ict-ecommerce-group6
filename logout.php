<?php
/**
 * Logout Script (logout.php)
 * Clears user session data while preserving a confirmation flash message.
 */

require_once __DIR__ . '/includes/functions.php';

// Clear authentication session keys while leaving clean session for flash message
unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']);
session_regenerate_id(true);

set_flash('info', 'You have been signed out safely. We look forward to welcoming you again.');
header('Location: ' . BASE_URL . '/index.php');
exit;
