<?php
/**
 * Admin Index - Redirect to dashboard
 */

session_start();
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard/');
} else {
    header('Location: login/');
}
exit;
