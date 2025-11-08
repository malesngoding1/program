<?php
/**
 * Authentication Check
 * Cek apakah user sudah login
 */

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Cek timeout session (30 menit)
$timeout_duration = 1800; // 30 menit dalam detik
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header('Location: ../login.php?timeout=1');
    exit();
}

// Update login time
$_SESSION['login_time'] = time();
?>
