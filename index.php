<?php
require_once 'db/connection.php';
startSession();

// Redirect to dashboard if logged in, otherwise to login
if (isLoggedIn()) {
    redirect('user/dashboard.php');
} else {
    redirect('auth/login.php');
}
?>

